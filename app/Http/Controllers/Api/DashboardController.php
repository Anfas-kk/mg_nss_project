<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\StudentProfile;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalEvents = Event::count();
        $totalAnnouncements = Announcement::count();

        $upcomingEvents = Event::where('event_date', '>=', Carbon::today())->count();

        $studentsByCollege = StudentProfile::selectRaw('college, COUNT(*) as total')
            ->groupBy('college')
            ->get();

        $studentsByCollegeDepartment = StudentProfile::selectRaw('college, department, COUNT(*) as total')
            ->groupBy('college', 'department')
            ->get();

        $studentsByDepartment = StudentProfile::selectRaw('department, COUNT(*) as total')
            ->groupBy('department')
            ->get();

        $studentsByYear = StudentProfile::selectRaw('year, COUNT(*) as total')
            ->groupBy('year')
            ->get();

        return response()->json([
            'total_students' => $totalStudents,
            'total_events' => $totalEvents,
            'total_announcements' => $totalAnnouncements,
            'upcoming_events' => $upcomingEvents,
            'students_by_department' => $studentsByDepartment,
            'students_by_year' => $studentsByYear,
            'students_by_college' => $studentsByCollege,
            'students_by_college_department' => $studentsByCollegeDepartment,
        ]);

    }
}
