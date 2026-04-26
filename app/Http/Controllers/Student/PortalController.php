<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ConsultationRequest;

class PortalController extends Controller
{
    public function index()
    {
        return view('student_portal');
    }

    public function profile()
    {
        $student = Auth::user();          // or Auth::user()->student if using a relation
        $allergies = $student->allergies; // array / JSON / relation
        $healthStatus = $student->health_status ?? 'Cleared';
        $reminders = $student->medicationReminders; // collection
        $consultations = ConsultationRequest::where('student_id', $student->id)
            ->with('prescriber')    // nurse or doctor
            ->latest()
            ->take(5)
            ->get();

        return view('student.profile', compact('student', 'allergies', 'healthStatus', 'reminders', 'consultations'));
    }

    public function records()
    {
        return view('student_health_rec');
    }

    public function appointments()
    {
        return view('today_appointment');
    }

    public function reminders()
    {
        return view('medication_log');
    }

    public function request()
    {
        return view('consultation_request');
    }
}