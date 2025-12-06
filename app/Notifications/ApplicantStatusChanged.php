<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class ApplicantStatusChanged extends Notification
{
    use Queueable;

    public $applicant;
    public $status;

    public function __construct($applicant, $status)
    {
        $this->applicant = $applicant;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['broadcast', 'database'];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => "{$this->applicant->full_name} has been {$this->status}",
            'applicant_id' => $this->applicant->id,
            'status' => $this->status
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "{$this->applicant->full_name} has been {$this->status}",
            'applicant_id' => $this->applicant->id,
            'status' => $this->status
        ];
    }
}
