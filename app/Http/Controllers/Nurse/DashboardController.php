<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentReferral;

class DashboardController extends Controller
{
    public function index()
    {
        return view('nurse_dashboard');
    }

    public function appointments()
    {
        return view('today_appointment');
    }

    public function records()
    {
        return view('student_health_rec');
    }

    public function medication()
    {
        return view('medication_log');
    }

    public function referrals()
    {
        $stats = [
            'total_active' => StudentReferral::where('status', 'active')->count(),
            'pending_appt' => StudentReferral::where('status', 'pending_appointment')->count(),
            'completed' => StudentReferral::where('status', 'completed')->count(),
            'urgent_cases' => StudentReferral::where('urgency', 'urgent')->count(),
        ];

        $referrals = StudentReferral::with('student')
            ->latest()
            ->paginate(10);

        return view('nurse.referrals', compact('stats', 'referrals'));
    }

    public function reports()
    {
        return view('clinical_reports');
    }
}