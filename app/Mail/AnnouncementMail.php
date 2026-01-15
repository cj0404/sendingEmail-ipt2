<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    public $announcementData;

    public function __construct($announcementData)
    {
        $this->announcementData = $announcementData;
    }

    public function build()
    {
        return $this->subject($this->announcementData['title'])
                    ->view('emails.announcement');
    }
}