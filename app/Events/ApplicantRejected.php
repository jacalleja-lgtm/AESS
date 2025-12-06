<?php

namespace App\Events;

use App\Models\Applicant;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ApplicantRejected implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $applicant;

    public function __construct(Applicant $applicant)
    {
        $this->applicant = $applicant;
    }

    public function broadcastOn()
    {
        return new Channel('applicants');
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->applicant->id,
            'name' => $this->applicant->full_name,
            'status' => $this->applicant->status,
            'position' => $this->applicant->position_applied,
        ];
    }
}
