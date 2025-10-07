<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Traits\FcmFirebase;
use App\Models\PendingVendor;

class NotifyNewVendorNotification extends Notification
{
    use Queueable, FcmFirebase;

    private $vendor;
    private $body_data;

    public function __construct(PendingVendor $vendor)
    {
        $this->vendor = $vendor;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $this->body_data = [
            'title'     => 'طلب تسجيل جديد لصاحب ملعب',
            'text'      => 'قام صاحب الملعب ' . $this->vendor->name . ' بطلب تسجيل جديد. برجاء المراجعة.',
            'redirect'  => 'pending_vendors/' . $this->vendor->id,
            'data'      => [
                'notification_type' => 4,
                'vendor_id'         => $this->vendor->id,
                'vendor_name'       => $this->vendor->name,
                'vendor_email'      => $this->vendor->email,
            ],
            'created_at' => now(),
        ];

        if ($notifiable && $notifiable->fcm_id) {
            // $this->sendFcmNotification([$notifiable->fcm_id], $this->body_data);
        }

        return $this->body_data;
    }

    public function toArray($notifiable)
    {
        return $this->body_data;
    }
}
