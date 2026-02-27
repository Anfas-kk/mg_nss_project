<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\StudentProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Helpers\ActivityLogger;

class ReportController extends Controller
{
    public function generateReport()
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalEvents = Event::count();
        $totalAnnouncements = Announcement::count();

        $studentsByCollege = StudentProfile::selectRaw('college, COUNT(*) as total')
            ->groupBy('college')
            ->get();

        $studentsByYear = StudentProfile::selectRaw('year, COUNT(*) as total')
            ->groupBy('year')
            ->get();

        $studentsByDepartment = StudentProfile::selectRaw('department, COUNT(*) as total')
            ->groupBy('department')
            ->get();

        $pdf = Pdf::loadView('reports.dashboard', [
            'totalStudents' => $totalStudents,
            'totalEvents' => $totalEvents,
            'totalAnnouncements' => $totalAnnouncements,
            'studentsByCollege' => $studentsByCollege,
            'studentsByYear' => $studentsByYear,
            'studentsByDepartment' => $studentsByDepartment,
            'date' => Carbon::now()->format('d M Y'),
        ]);

        ActivityLogger::log('Download Report', 'Dashboard report downloaded');

        return $pdf->download('nss_report.pdf');
    }
}
