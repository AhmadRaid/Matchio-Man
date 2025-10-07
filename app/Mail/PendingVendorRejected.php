<?php
namespace App\Mail;

use App\Models\PendingVendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PendingVendorRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;

    public function __construct(PendingVendor $vendor)
    {
        $this->vendor = $vendor;
    }

    public function build()
    {
        return $this->subject('تم رفض طلب تسجيل المعرض')
            ->view('emails.vendor_package_rejected');
    }
}
