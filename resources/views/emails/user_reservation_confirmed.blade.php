<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if($type == 'new')
    <title> حجز جديد - MATCHI</title>
    @elseif($type == 'update')
    <title>تعديل موعد الحجز - MATCHI</title>
    @elseif($type == 'complete')
    <title>تأكيد الحجز - MATCHI</title>
    @else
    <title>إلغاء الحجز - MATCHI</title>
    @endif
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');
    </style>
</head>
<body style="margin: 0; padding: 0 10px; font-family: Arial, sans-serif; background-color: #f5f8fa; color: #333333;">
        @php
    use Carbon\Carbon;
$start_time = $order->start_time;
$duration_hours = $order->duration_hours; 
$end_time = Carbon::parse($start_time)->addHours($duration_hours)->format('H:i');

@endphp

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse;">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width: 650px; border-collapse: collapse; background-color: #ffffff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td bgcolor="#1e8449" style="padding: 25px; text-align: center; background: #1e8449; border-radius: 12px 12px 0 0;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="color: #ffffff; font-size: 32px; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">MATCHI</td>
                                </tr>
                                <tr>
                                    <td style="color: rgba(255, 255, 255, 0.9); font-size: 16px; padding-top: 8px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">منصة حجز الملاعب الرياضية</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            <!-- Arabic Section -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td>
                                        @if($type == 'new')
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">حجز جديد</h2>
                                        @elseif($type == 'update')
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">تغيير موعد  الحجز</h2>
                                        @elseif($type == 'complete')
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">تأكيد الحجز</h2>
                                        @else
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">إلغاء الحجز</h2>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 5px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>مرحبًا {{ $order->user->name }}،</strong></p>
                                        <p style="margin: 0 0 5px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>رقم الحجز: {{ $order->order_no }}</strong></p>
                                        <p style="margin: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">شكرًا لاستخدامك نظام <strong>MATCHI</strong>.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 15px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">
                                        @if($type == 'new')
                                            تم استلام طلب حجزك
                                        @elseif($type == 'update')
                                            تم تعديل موعد حجزك 
                                        @elseif($type == 'complete')
                                        تم تأكيد حجزك في الملعب عند وصولك عبر نظام MATCHI
                                        @else
                                         تم إلغاء حجزك عبر منصة Matchi 
                                        @endif
                                        بالتفاصيل التالية:</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div style="border-radius: 8px; border-right: 4px solid #1e8449;">
                                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#f8f9fa" style="border-collapse: collapse; margin: 20px 0; border-radius: 8px">
                                                <tr>
                                                    <td style="padding: 10px;">
                                                        <!-- الملعب -->
                                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">الملعب:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $order->pending_vendor?->club_name }}</td>
                                                            </tr>
                                                        </table>
                                                        
                                                        <!-- التاريخ والوقت -->
                                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                            @if($type == 'new' || $type == 'cancel' || $type == 'complete')
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">التاريخ والوقت:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $order->date_selected }} ({{ $order->start_time }} – {{ $end_time }})</td>
                                                            </tr>
                                                            @else
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">الموعد الجديد:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $order->date_selected }} ({{ $order->start_time }} – {{ $end_time }})</td>
                                                            </tr>

                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">الموعد السابق:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $oldData['old_date'] }} ({{ $oldData['old_start'] }} )</td>
                                                            </tr>

                                                            @endif
                                                        </table>
                                                        
                                                        <!-- المنتجات الإضافية -->
                                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">المنتجات الإضافية:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">
                                                                    @if(!empty($extras))
                                                                        @foreach($extras as $extra)
                                                                            <div style="padding: 0 0 8px 0;">• {{ $extra['title'] }} ({{ $extra['qty'] }} × {{ $extra['price'] }} ر.ع)</div>
                                                                        @endforeach
                                                                    @else
                                                                        لا يوجد
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        
                                                        <!-- السعر الإجمالي -->
                                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">السعر الإجمالي:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>{{ $order->total }} ريال عماني</strong></td>
                                                            </tr>
                                                            @if($type == 'complete')
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">طريقة الدفع:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>{{ __('main.orders.'.$order->payment_method) }}</strong></td>
                                                            </tr>
                                                            @endif
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                        </div>
                                    </td>
                                </tr>
                                @if($type != 'cancel')
                                <tr>
                                    <td bgcolor="#fff9e6" style="padding: 15px; border-right: 3px solid #ffc107; border-radius: 8px;">
                                        <p style="margin: 0; font-size: 14px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">ℹ️ سيتم تأكيد الحجز بعد الدفع أو اعتماد الحجز.</p>
                                    </td>
                                </tr>
                                @endif
                            </table>
                            
                            <!-- Divider -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td height="1" bgcolor="transparent" style="padding: 20px 0;"></td>
                                </tr>
                            </table>
                            
                            <!-- English Section -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td>
                                        @if($type == 'new')
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">New Reservation</h2>
                                        @elseif($type == 'update')
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Change your booking date</h2>
                                        @elseif($type == 'complete')
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Confirmation your booking</h2>
                                        @else
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Cancellation of reservation</h2>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 5px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>Hello {{ $order->user->name }},</strong></p>
                                        <p style="margin: 0 0 5px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>Booking No {{ $order->order_no }}</strong></p>
                                        <p style="margin: 0 0 0px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Thank you for using <strong>MATCHI</strong>.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 15px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">
                                        @if($type == 'new')
                                        Receive your reservation request
                                        @elseif($type == 'update')
                                            Your reservation date has been modified.
                                        @elseif($type == 'complete')
                                        Your veneue reservation has been confirmed upon arrival via the MATCHI 
                                        @else
                                            Your reservation has been cancelled via Matchi
                                        @endif
                                        with the following details:</p>
                                    </td>
                                </tr>
                                <tr>
                                        
                                    <td>
                                        <div style="border-radius: 8px; border-right: 4px solid #1e8449">
                                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#f8f9fa" style="border-collapse: collapse; margin: 20px 0; border-radius: 8px; ">
                                                        <tr>
                                                            <td style="padding: 10px;">
                                                                <!-- Venue -->
                                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Venue:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $order->pending_vendor?->club_name }}</td>
                                                                    </tr>
                                                                </table>
                                                                
                                                                <!-- Date & Time -->
                                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                                    @if($type == 'new' || $type == 'cancel' || $type == 'complete')
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Date & Time:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $order->date_selected }} ({{ $order->start_time }} – {{ $end_time }})</td>
                                                                    </tr>
                                                                    @else
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">New Date & Time:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $order->date_selected }} ({{ $order->start_time }} – {{ $end_time }})</td>
                                                                    </tr>
        
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Previous Date & Time:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">{{ $oldData['old_date'] }} ({{ $oldData['old_start'] }} )</td>
                                                                    </tr>
        
                                                                    @endif
                                                                </table>
                                                                
                                                                <!-- Extra Products -->
                                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Extra Products:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">
                                                                            @if(!empty($extras))
                                                                                @foreach($extras as $extra)
                                                                                    <div style="padding: 0 0 8px 0;">• {{ $extra['title'] }} ({{ $extra['qty'] }} × {{ $extra['price'] }} OMR)</div>
                                                                                @endforeach
                                                                            @else
                                                                                None
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                
                                                                <!-- Total Price -->
                                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Total Price:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>{{ $order->total }} OMR</strong></td>
                                                                    </tr>
                                                                    @if($type == 'complete')
                                                                    <tr>
                                                                        <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Payment Method:</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>{{ __('main.orders.'.$order->payment_method) }}</strong></td>
                                                                    </tr>
                                                                    @endif
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                        </div>
                                    </td>
                                </tr>
                                @if($type != 'cancel')
                                <tr>
                                    <td bgcolor="#fff9e6" style="padding: 15px; border-right: 3px solid #ffc107; border-radius: 8px;">
                                        <p style="margin: 0; font-size: 14px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">Please arrive early to prepare before your booking.</p>
                                    </td>
                                </tr>
                                @endif
                            </table>
                            
                            <!-- Divider -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td height="1" bgcolor="transparent" style="padding: 20px 0;"></td>
                                </tr>
                            </table>
                            
                            <!-- Final Message -->
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    @if($type == 'cancel')
                                    <td style="text-align: center; padding: 0 0 20px 0;">
                                        <p style="margin: 0; font-size: 18px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>نتمنى أن نراك قريبًا </strong></p>
                                        <p style="margin: 15px 0 0 0; font-size: 18px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>We hope to see you soon at the venue. </strong></p>
                                    </td>
                                    @else
                                    <td style="text-align: center; padding: 0 0 20px 0;">
                                        <p style="margin: 0; font-size: 18px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>نتمنى لك وقتًا ممتعًا في الملعب 🎉</strong></p>
                                        <p style="margin: 15px 0 0 0; font-size: 18px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>We wish you an enjoyable time at the venue 🎉</strong></p>
                                    </td>
                                    @endif
                                </tr>
                                <tr>
                                    <td style="text-align: center; color: #1e8449; font-weight: bold; padding: 0 0 25px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">
                                        #احجز_بضغطة_زر
                                        <br>
                                        #Book_with_one_click
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; font-size: 12px; color: #7f8c8d;">
                                        <p style="margin: 0 0 5px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">هذا البريد مرسل آليًا من نظام <strong>MATCHI</strong>، لذا نرجو عدم الرد عليه.</p>
                                        <p style="margin: 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">This email was sent automatically from <strong>MATCHI</strong>, please do not reply.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td bgcolor="#f8f9fa" style="padding: 25px; text-align: center; border-radius: 0 0 12px 12px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                <tr>
                                    <td style="padding: 0 0 15px 0;">
                                        <img src="{{url('/storage/' . app(App\Models\GeneralSettings::class)->favicon)}}" alt="MATCHI Logo" width="80" style="display: block; margin: 0 auto;">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="color: #1e8449; font-weight: bold; padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">MATCHI - منصة حجز الملاعب الرياضية</td>
                                </tr>
                                <tr>
                                    <td style="color: #666666; font-size: 14px; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">© 2025 MATCHI - جميع الحقوق محفوظة</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>