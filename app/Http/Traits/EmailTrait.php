<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Mail;

trait EmailTrait
{
    /**
     * Send email notification
     *
     * @param string|array $to   - البريد الإلكتروني (ممكن واحد أو مجموعة)
     * @param string $subject    - عنوان الرسالة
     * @param string $view       - اسم الـ blade view المستخدم للبريد
     * @param array $data        - البيانات المرسلة للـ view
     * @return void
     */
    public function sendEmail($to, string $subject, string $view, array $data = [])
    {
        try{
            Mail::send($view, $data, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
            
        } catch (\Exception $e) {
            // تسجيل الخطأ في اللوج
            \Log::error('Mail sending failed: ' . $e->getMessage());
    
            // ممكن تعملي إشعار داخلي أو تسجليه في DB
            // لكن الأهم ما يظهرش للعميل أي Error
        }
    }
}
