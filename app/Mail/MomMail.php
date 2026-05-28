<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;
use App\Models\MomRecord;

class MomMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mom;

    public function __construct(MomRecord $mom)
    {
        $this->mom = $mom;
    }

    public function build()
    {
        return $this->from('priyankapriyadarshini262@gmail.com', 'OSMC MOM System')
            ->subject('Minutes of Meeting - ' . ($this->mom->meeting->meeting_name ?? 'Meeting'))
            ->view('emails.mom_report');
    }
}