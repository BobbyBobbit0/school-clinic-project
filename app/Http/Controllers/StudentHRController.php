<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class StudentHRController extends Controller
{
    public function records(Request $request)
    {
        $search = $request->input('search');

        $stats = [
            'weekly_visits' => 142,                    // or calculate real data
            'urgent_notifications' => 3,
            'active_files' => User::count(),
        ];

        $students = User::query()
            ->when($search, function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('student_id', 'like', "%{$search}%")
                    ->orWhere('grade', 'like', "%{$search}%");
            })
            ->latest('last_visit')
            ->paginate(10);          // 10 per page

        return view('nurse.records', compact('stats', 'students'));
    }
}
