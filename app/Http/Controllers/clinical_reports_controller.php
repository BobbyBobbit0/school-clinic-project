<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class clinical_reports_controller extends Controller
{
    public function index()
    {
        // 1. Fetch real inventory data from a DB model
        $inventory = Inventory::all()->map(function ($item) {
            $percentage = ($item->stock / $item->capacity) * 100;

            // Add dynamic logic for colors/labels based on stock
            $item->status_color = $percentage < 20 ? 'bg-error' : ($percentage < 50 ? 'bg-primary' : 'bg-tertiary');
            $item->status_label = $percentage < 20 ? 'Critical' : ($percentage < 50 ? 'Low' : 'Optimal');

            return $item;
        });

        // 2. Mock or fetch stats
        $stats = [
            'seasonal_rate' => 84,
            'trend' => '+12.5%'
        ];

        return view('reports', compact('inventory', 'stats'));
    }
}
    