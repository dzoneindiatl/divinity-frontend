<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    protected string $mailSubject;
    protected string $htmlBody;

    public function __construct(string $subject, string $body)
    {
        $this->mailSubject = $subject;
        $this->htmlBody = $body;
    }

    public function build(): static
    {
        return $this->subject($this->mailSubject)
            ->html($this->htmlBody);
    }
}
