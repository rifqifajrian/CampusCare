<?php

namespace App\Notifications;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ComplaintStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Complaint $complaint,
        public string $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => 'Pembaruan Pengaduan',
            'pesan' => $this->message,
            'complaint_id' => $this->complaint->id,
            'status' => $this->complaint->status,
        ];
    }
}
