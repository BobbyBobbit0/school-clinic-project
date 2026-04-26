<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConsultationRequest;

class NurseDashboard extends Controller
{
    public function appointments()
    {
        $today = now()->toDateString();

        $appointments = ConsultationRequest::with('student')
            ->whereDate('created_at', $today)
            ->orderBy('created_at')
            ->get();

        $stats = [
            'total_scheduled' => $appointments->count(),
            'currently_waiting' => $appointments->where('status', 'waiting')->count(),
            'completed_today' => $appointments->where('status', 'completed')->count(),
            'avg_wait' => 12, // or calculate from logs
            'target' => 20,
        ];

        return view('nurse.appointments', compact('appointments', 'stats', 'today'));
    }
}
