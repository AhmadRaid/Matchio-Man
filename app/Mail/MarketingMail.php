<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MarketingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $title;
    public $body;
    public $user;

    public function __construct($title, $body,$user)
    {
        $this->title = $title;
        $this->body = $body;
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject($this->title)
                    ->view('emails.marketing');
    }
}
