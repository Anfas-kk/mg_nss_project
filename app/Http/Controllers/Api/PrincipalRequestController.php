<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

use App\Models\PrincipalRequest;
use App\Models\Principal;
use App\Models\User;
use App\Models\RemovedPrincipal;

class PrincipalRequestController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | REGISTER PRINCIPAL (TEMPORARY TABLE)
    |--------------------------------------------------------------------------
    */
    public function register(Request $request)
    {
        $request->validate([
            'principal_name' => 'required|string|max:255',
            'principal_id'   => 'required|string|max:255',
            'college_name'   => 'required|string|max:255',
            'college_id'     => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'email'          => 'required|email|unique:principal_requests,email',
            'phone'          => 'required|string|max:20',
            'password'       => 'required|min:6',
        ]);

        PrincipalRequest::create([
            'principal_name' => $request->principal_name,
            'principal_id'   => $request->principal_id,
            'college_name'   => $request->college_name,
            'college_id'     => $request->college_id,
            'location'       => $request->location,  // ✅ ADD THIS
            'email'          => $request->email,
            'phone'          => $request->phone,
            'password'       => Hash::make($request->password),
            'status'         => 'pending',
        ]);

        return response()->json([
            'message' => 'Registration submitted successfully. Awaiting admin approval.'
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | GET ALL REQUESTS (Pending Only - Latest First)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = PrincipalRequest::orderBy('created_at', 'desc');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('principal_name', 'like', "%{$request->search}%")
                  ->orWhere('college_name', 'like', "%{$request->search}%");
            });
        }

        return response()->json(
            $query->paginate(10)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE REQUEST
    |--------------------------------------------------------------------------
    */
    public function approve($id)
    {
        DB::transaction(function () use ($id) {

            $requestData = PrincipalRequest::findOrFail($id);

            // 1️⃣ Insert into principals table
            Principal::create([
                'principal_name' => $requestData->principal_name,
                'principal_id'   => $requestData->principal_id,
                'college_name'   => $requestData->college_name,
                'college_id'     => $requestData->college_id,
                'location'       => $requestData->location,
                'email'          => $requestData->email,
                'phone'          => $requestData->phone,
            ]);

            // 2️⃣ Insert into users table (for authentication)
            User::create([
                'name'     => $requestData->principal_name,
                'email'    => $requestData->email,
                'password' => $requestData->password,
                'role'     => 'principal',
                'phone'    => $requestData->phone,
                // 'colle0ge_id'=> $requestData->college_id,
            ]);
                
            // 3️⃣ Send approval email
            Mail::raw(
                "Congratulations! Your Principal registration has been approved. You may now login.",
                function ($message) use ($requestData) {
                    $message->to($requestData->email)
                            ->subject('Principal Registration Approved');
                }
            );

            // 4️⃣ Delete from request table
            $requestData->delete();
        });

        return response()->json([
            'message' => 'Principal approved successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REJECT REQUEST
    |--------------------------------------------------------------------------
    */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string'
        ]);

        DB::transaction(function () use ($request, $id) {

            $requestData = PrincipalRequest::findOrFail($id);

            // Store in removed_principals table
            RemovedPrincipal::create([
                'principal_name' => $requestData->principal_name,
                'principal_id'   => $requestData->principal_id,
                'college_name'   => $requestData->college_name,
                'college_id'     => $requestData->college_id,
                'email'          => $requestData->email,
                'phone'          => $requestData->phone,
                'reason'         => $request->reason,
                'type'           => 'rejected'
            ]);

            // Send rejection email
            Mail::raw(
                "Your Principal registration has been rejected. Reason: " . $request->reason,
                function ($message) use ($requestData) {
                    $message->to($requestData->email)
                            ->subject('Principal Registration Rejected');
                }
            );

            // Delete from request table
            $requestData->delete();
        });

        return response()->json([
            'message' => 'Principal rejected successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REMOVE APPROVED PRINCIPAL
    |--------------------------------------------------------------------------
    */
    public function removePrincipal(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string'
        ]);

        DB::transaction(function () use ($request, $id) {

            $principal = Principal::findOrFail($id);

            // Store in removed_principals
            RemovedPrincipal::create([
                'principal_name' => $principal->principal_name,
                'principal_id'   => $principal->principal_id,
                'college_name'   => $principal->college_name,
                'college_id'     => $principal->college_id,
                'email'          => $principal->email,
                'phone'          => $principal->phone,
                'reason'         => $request->reason,
                'type'           => 'removed'
            ]);

            // Delete from users table
            User::where('email', $principal->email)->delete();

            // Delete from principals table
            $principal->delete();
        });

        return response()->json([
            'message' => 'Principal removed successfully'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET APPROVED PRINCIPALS
    |--------------------------------------------------------------------------
    */
    public function approvedPrincipals()
    {
        return response()->json(
            Principal::latest()->get()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GET REMOVED / REJECTED PRINCIPALS
    |--------------------------------------------------------------------------
    */
    public function removedPrincipals()
    {
        return response()->json(
            RemovedPrincipal::latest()->get()
        );
    }
}
