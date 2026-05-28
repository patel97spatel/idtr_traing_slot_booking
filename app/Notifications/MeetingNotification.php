<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MeetingNotification extends Notification
{
    use Queueable;

    private $meeting;

    public function __construct($meeting)
    {
        $this->meeting = $meeting;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'meeting_id' => $this->meeting->id,
            'meeting_name' => $this->meeting->meeting_name,
            'meeting_date' => $this->meeting->meeting_date,
            'meeting_time' => $this->meeting->meeting_time,
            'message' => 'Meeting Scheduled : ' . $this->meeting->meeting_name
        ];
    }
}