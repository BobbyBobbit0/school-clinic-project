<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConsultationRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        switch ($user->role) {
            case 'nurse':
                return redirect()->route('nurse.dashboard');
            case 'doctor':
                return redirect()->route('doctor.dashboard');
            case 'student':
                return redirect()->route('student.portal');
            default:
                // For admin or other roles, show a general dashboard
                $stats = [
                    'pending' => ConsultationRequest::pending()->count(),
                    'urgent' => ConsultationRequest::urgent()->count(),
                    'processed_today' => ConsultationRequest::whereDate('processed_at', today())->count(),
                    'avg_wait' => ConsultationRequest::pending()->avg('wait_minutes') ?: 0,
                ];

                $recentRequests = ConsultationRequest::with('student')
                    ->latest()
                    ->take(5)
                    ->get();

                return view('dashboard', compact('stats', 'recentRequests'));
        }
    }
}
