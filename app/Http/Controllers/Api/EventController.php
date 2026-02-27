<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ActivityLogger;

class EventController extends Controller
{
    // PUBLIC - View All Events
    public function index()
    {
        $events = Event::latest()->get()->map(function ($event) {
            $event->pdf_url = $event->pdf
                ? asset('storage/' . $event->pdf)
                : null;

            return $event;
        });

        return response()->json($events);
    }


    // ADMIN - Create Event
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'event_date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:4096'

        ]);

        $pdfPath = null;

        if ($request->hasFile('pdf')) {

            $file = $request->file('pdf');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/events'), $fileName);

            $pdfPath = 'uploads/events/' . $fileName;
        }


        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'location' => $request->location,
            'pdf' => $pdfPath,
            'created_by' => auth()->id()
        ]);

        ActivityLogger::log('Create Event', 'Event created: ' . $event->title);

        return response()->json([
            'message' => 'Event created successfully',
            'event_name' => $event->title,
            'event' => $event
        ], 201);
    }

    // ADMIN - Update Event
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'pdf' => 'nullable|file|mimes:pdf|max:4096'

        ]);

        if ($request->hasFile('pdf')) {

            // De   lete old file if exists
            if ($event->pdf && file_exists(public_path($event->pdf))) {
                unlink(public_path($event->pdf));
            }

            $file = $request->file('pdf');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/events'), $fileName);

            $event->pdf = 'uploads/events/' . $fileName;
        }


        $event->update($request->only([
            'title',
            'description',
            'event_date',
            'location'
        ]));

        ActivityLogger::log('Update Event', 'Event updated: ' . $event->title);

        return response()->json([
            'message' => 'Event updated successfully',
            'event_name' => $event->title,
            'event' => $event
        ]);
    }

    

    // ADMIN - Delete Event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        ActivityLogger::log('Delete Event', 'Event deleted: ' . $event->title);

        if ($event->pdf && file_exists(public_path($event->pdf))) {
            unlink(public_path($event->pdf));
        }

        $event->delete();

        return response()->json([
            'message' => 'Event deleted successfully'
        ]);
    }

}
