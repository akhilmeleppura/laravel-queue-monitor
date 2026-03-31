<?php

namespace App\Jobs;

use App\Models\MonitoredJob;
use App\Enums\JobStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessJobEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $tenantId,
        public array $data
    ) {}

    public function handle()
    {
        $status = JobStatus::tryFrom($this->data['status'] ?? null)
            ?? JobStatus::PENDING;

        MonitoredJob::updateOrCreate(
            [
                'uuid' => $this->data['uuid'],
                'tenant_id' => $this->tenantId,
            ],
            [
                'name' => $this->data['name'],
                'status' => $status,
                'payload' => $this->data['payload'] ?? null,
                'exception' => $this->data['exception'] ?? null,
                'started_at' => $this->data['started_at'] ?? null,
                'finished_at' => $this->data['finished_at'] ?? null,
            ]
        );
    }
}
