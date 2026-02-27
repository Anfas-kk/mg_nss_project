<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\PrincipalController;
use App\Http\Controllers\Api\SliderController;
use App\Http\Controllers\Api\OfficerController;
use App\Http\Controllers\Api\PrincipalRequestController;

use App\Models\User;
use App\Models\RemovedPrincipal;


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/events', [EventController::class, 'index']);
Route::get('/announcements', [AnnouncementController::class, 'index']);
Route::get('/slider', [SliderController::class, 'getImages']);
Route::get('/officers', [OfficerController::class, 'index']);

// Principal temporary registration
Route::post('/principal/register', [PrincipalRequestController::class, 'register']);


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Welcome Admin']);
        });

        Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('/dashboard/report', [ReportController::class, 'generateReport']);


        /*
        |--------------------------------------------------------------------------
        | Students
        |--------------------------------------------------------------------------
        */
        Route::get('/students', [StudentController::class, 'allStudents']);


        /*
        |--------------------------------------------------------------------------
        | Events
        |--------------------------------------------------------------------------
        */
        Route::post('/events', [EventController::class, 'store']);
        Route::put('/events/{id}', [EventController::class, 'update']);
        Route::delete('/events/{id}', [EventController::class, 'destroy']);


        /*
        |--------------------------------------------------------------------------
        | Announcements
        |--------------------------------------------------------------------------
        */
        Route::post('/announcements', [AnnouncementController::class, 'store']);
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update']);
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy']);


        /*
        |--------------------------------------------------------------------------
        | Activity Logs
        |--------------------------------------------------------------------------
        */
        Route::get('/activity-logs', [ActivityLogController::class, 'index']);


        /*
        |--------------------------------------------------------------------------
        | Slider
        |--------------------------------------------------------------------------
        */
        Route::post('/slider/{id}', [SliderController::class, 'updateImage']);


        /*
        |--------------------------------------------------------------------------
        | Officers
        |--------------------------------------------------------------------------
        */
        Route::post('/officers/{designation}', [OfficerController::class, 'update']);


        /*
        |--------------------------------------------------------------------------
        | Principal Requests (Temporary Table)
        |--------------------------------------------------------------------------
        */

        // All requests (with pagination + search)
        Route::get('/principal-requests', [PrincipalRequestController::class, 'index']);

        // Approve request
        Route::post('/principal-requests/{id}/approve', [PrincipalRequestController::class, 'approve']);

        // Reject request
        Route::post('/principal-requests/{id}/reject', [PrincipalRequestController::class, 'reject']);


        /*
        |--------------------------------------------------------------------------
        | Approved Principals (users table)
        |--------------------------------------------------------------------------
        */
             
        Route::get('/principals', [PrincipalRequestController::class, 'approvedPrincipals']);

        // Remove approved principal
        Route::post('/principals/{id}/remove', [PrincipalRequestController::class, 'removePrincipal']);


        /*
        |--------------------------------------------------------------------------
        | Removed / Rejected Principals
        |--------------------------------------------------------------------------
        */

        Route::get('/removed-principals', function () {
            return RemovedPrincipal::latest()->get();
        });

    });



/*
|--------------------------------------------------------------------------
| PRINCIPAL ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('principal')
    ->middleware(['auth:sanctum', 'role:principal'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Welcome Principal']);
        });

        Route::get('/students', [PrincipalController::class, 'students']);
    });



/*
|--------------------------------------------------------------------------
| STUDENT ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('student')
    ->middleware(['auth:sanctum', 'role:student'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Welcome Student']);
        });

        Route::get('/profile', [StudentController::class, 'myProfile']);
        Route::put('/profile', [StudentController::class, 'updateProfile']);
    });

