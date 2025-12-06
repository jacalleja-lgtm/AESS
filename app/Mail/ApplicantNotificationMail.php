<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Applicant;

class ApplicantNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $applicant;
    public $messageText;

    public function __construct(Applicant $applicant, $messageText)
    {
        $this->applicant = $applicant;
        $this->messageText = $messageText;
    }

    public function build()
    {
        return $this->subject('Application Update Notification')
                    ->view('emails.applicant-notification');
    }
}
