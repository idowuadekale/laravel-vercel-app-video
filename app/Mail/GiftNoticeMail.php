<?php

namespace App\Mail;

use App\Models\GiftNotice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GiftNoticeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public GiftNotice $gift)
    {
    }

    public function build()
    {
        return $this->subject('New gift notice from '.$this->gift->displayName())->view('mail.gift-notice');
    }
}
