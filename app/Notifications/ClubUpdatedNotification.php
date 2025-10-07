<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\PendingVendor;
use App\Http\Traits\FcmFirebase;

class ClubUpdatedNotification extends Notification
{
    use Queueable, FcmFirebase;

    private $hall;

    public function __construct(PendingVendor $hall)
    {
        $this->hall = $hall;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $this->body_data = [
            'title'     => 'تم تعديل بيانات ملعب',
            'text'      => 'تم تعديل بيانات الملعب: ' . $this->hall->club_name,
            'redirect'  => 'pending_vendors/'.$this->hall->id,
            'data'      => [
                'notification_type' => 8, // رقم مخصص لنوع الإشعار
                // 'hall_id'           => $this->hall->id,
                // 'name'              => $this->hall->name,
                'updated_by'        => auth()->user()->id ?? null,
            ],
            'created_at' => now(),
        ];

        // إرسال FCM إذا عنده توكن
        // if ($notifiable->device_token) {
        //     $this->sendFcmNotification($notifiable->device_token, $this->body_data);
        // }
        // if ($notifiable->fcm_id) {
        //     $this->sendFcmNotification($notifiable->fcm_id, $this->body_data);
        // }

        return $this->body_data;
    }

    public function toArray($notifiable)
    {
        return [];
    }
}
