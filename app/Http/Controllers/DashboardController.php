<?php

namespace App\Http\Controllers;

use App\Models\MonitoredJob;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = auth()->user()->tenant_id;

        $jobs = MonitoredJob::where('tenant_id', $tenantId)
            ->latest()
            ->take(50)
            ->get();

        return view('dashboard', compact('jobs'));
    }
}

