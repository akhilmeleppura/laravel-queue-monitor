<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessJobEvent;
use App\Models\Tenant;
use App\Models\MonitoredJob;
use Illuminate\Http\Request;

class JobEventController extends Controller
{



public function index(Request $request)
{
    $tenantId = auth()->user()->tenant_id;

    return MonitoredJob::where('tenant_id', $tenantId)
        ->latest()
        ->take(50)
        ->get();
}

    public function store(Request $request)
    {
        $token = $request->bearerToken();

        $tenant = Tenant::where('api_token', $token)->firstOrFail();

        $data = $request->validate([
            'uuid' => 'required|uuid',
            'name' => 'required|string',
            'status' => 'required|string',
            'payload' => 'nullable|array',
            'exception' => 'nullable|string',
            'started_at' => 'nullable|date',
            'finished_at' => 'nullable|date',
        ]);

        ProcessJobEvent::dispatch($tenant->id, $data);

        return response()->json(['message' => 'Accepted'], 202);
    }
}
