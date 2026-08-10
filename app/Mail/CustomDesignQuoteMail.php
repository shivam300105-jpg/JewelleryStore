<?php

namespace App\Mail;

use App\Models\CustomDesignRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomDesignQuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public CustomDesignRequest $customRequest;

    public function __construct(CustomDesignRequest $customRequest)
    {
        $this->customRequest = $customRequest;
    }

    public function build()
    {
        return $this->subject('Your Custom Design Quote is Ready — ' . ($this->customRequest->title ?? 'A.S Jewellers'))
            ->view('emails.custom-design-quote');
    }
}