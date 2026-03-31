<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\JobStatus;

class MonitoredJob extends Model
{
    protected $fillable = [
        'uuid',
        'name',
        'tenant_id',
        'status',
        'payload',
        'exception',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'status' => JobStatus::class,
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}

