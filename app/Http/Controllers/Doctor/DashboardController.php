<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\Prescription;
use App\Models\StudentReferral;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $todayDate = now();

        $stats = [
            'pending_consults' => ConsultationRequest::pending()->count(),
            'prescriptions_written' => Prescription::whereDate('created_at', today())->count(),
            'follow_ups' => ConsultationRequest::where('requires_followup', true)->count(),
            'students_referred' => StudentReferral::whereMonth('created_at', now()->month)->count(),
        ];

        $pendingConsultations = ConsultationRequest::with('student')
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        $recentPrescriptions = Prescription::with('student')
            ->latest()
            ->take(5)
            ->get();

        $weeklyChart = [
            'MON' => ['telemed' => 40, 'clinic' => 60],
            'TUE' => ['telemed' => 30, 'clinic' => 80],
            'WED' => ['telemed' => 50, 'clinic' => 40],
            'THU' => ['telemed' => 20, 'clinic' => 90],
            'FRI' => ['telemed' => 60, 'clinic' => 70],
        ];

        return view('doctor_dashboard', compact(
            'user',
            'stats',
            'pendingConsultations',
            'recentPrescriptions',
            'weeklyChart',
            'todayDate'
        ));
    }

    public function consultations()
    {
        return view('consultation_request');
    }

    public function prescriptions()
    {
        return view('prescription_history');
    }

    public function history()
    {
        return view('student_health_rec');
    }

    public function referral_responses()
    {
        return view('referral_list');
    }

    public function schedule()
    {
        return view('today_appointment');
    }
}