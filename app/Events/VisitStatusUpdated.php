<?php

namespace App\Events;

use App\Models\Visit;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VisitStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $visitData;

    public string $tenantId;

    public function __construct(Visit $visit)
    {
        $this->tenantId = tenant('id');
        $this->visitData = $visit->toArray();
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("tenant.{$this->tenantId}.visits"),
        ];
    }

    public function broadcastWith(): array
    {
        return $this->visitData;
    }

    public function broadcastAs(): string
    {
        return 'visit.status.updated';
    }
}
