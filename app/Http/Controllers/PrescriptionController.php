<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prescription;

class PrescriptionController extends Controller
{
    public function prescriptions(Request $request)
    {
        $search = $request->input('search');

        $prescriptions = Prescription::with('student')
            ->when($search, fn($query) => $query->where('medication_name', 'like', "%{$search}%")
                ->orWhereHas('student', fn($sub) => $sub->where('name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(10);

        $stats = [
            'adherence' => 94.2,                              // example – you can calculate this later
            'total_issued' => Prescription::count(),
            'students_treated' => Prescription::distinct('student_id')->count('student_id'),
            'refills_needed' => Prescription::where('status', 'refill_due')->count(),
        ];

        return view('doctor.prescriptions', compact('prescriptions', 'stats'));
    }
}
