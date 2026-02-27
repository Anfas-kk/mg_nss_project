<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    // PUBLIC - View All Announcements
    public function index()
    {
        $announcements = Announcement::latest()->get();
        return response()->json($announcements);
    }

    // ADMIN - Create Announcement
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required'
        ]);

        $announcement = Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'created_by' => auth()->id()
        ]);

        return response()->json([
            'message' => 'Announcement created successfully',
            'announcement' => $announcement
        ], 201);
    }

    // ADMIN - Update Announcement
    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->update($request->only(['title', 'content']));

        return response()->json([
            'message' => 'Announcement updated successfully',
            'announcement' => $announcement
        ]);
    }

    // ADMIN - Delete Announcement
    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return response()->json([
            'message' => 'Announcement deleted successfully'
        ]);
    }
}
