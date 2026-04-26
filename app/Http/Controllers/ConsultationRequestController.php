<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConsultationRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ConsultationRequestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $stats = [
            'waiting_patients' => ConsultationRequest::pending()->count(),
            'avg_wait_time' => ConsultationRequest::pending()->avg('wait_minutes') ?: 0 . 'm',
            'urgent_cases' => ConsultationRequest::urgent()->count(),
        ];

        $consultationRequests = ConsultationRequest::with('student')
            ->pending()
            ->when($search, fn($q) => $q->whereHas('student', fn($sub) => $sub->where('name', 'like', "%{$search}%")))
            ->orderBy('created_at')
            ->get();

        $processedToday = ConsultationRequest::processedToday()->with('student')->latest('processed_at')->get();

        return view('consultation_request', compact('stats', 'consultationRequests', 'processedToday'));
    }

    public function show(ConsultationRequest $consultationRequest)
    {
        return view('consultation_request', compact('consultationRequest'));
    }

    public function accept(ConsultationRequest $consultationRequest)
    {
        $consultationRequest->update([
            'status' => 'in_progress',
            'processed_at' => now(),
        ]);

        return redirect()->route('doctor.consultations')->with('success', 'Consultation request accepted.');
    }

    public function decline(ConsultationRequest $consultationRequest)
    {
        $consultationRequest->update([
            'status' => 'cancelled',
            'processed_at' => now(),
        ]);

        return redirect()->route('doctor.consultations')->with('success', 'Consultation request declined.');
    }
}
