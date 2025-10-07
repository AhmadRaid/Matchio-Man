<!DOCTYPE html>
{{--<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $subject }}</title>
</head>
<body>
    <h2>تنبيه بخصوص الحجز</h2>
    <p>مرحباً {{ $name }},</p>
    <p>{!! $messageContent !!}</p>

    <p>شكراً لاستخدامك موقعنا.</p>
</body>
</html>--}}


<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> {{ $subject }} - MATCHI</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');
    </style>
</head>
<body style="margin: 0; padding: 0 10px; font-family: Arial, sans-serif; background-color: #f5f8fa; color: #333333;">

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
                                        <h2 style="color: #1e8449; font-size: 22px; margin: 0 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #e6f4ea; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"> تنبيه بخصوص الحجز</h2>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 5px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;"><strong>مرحبًا {{ $name }}،</strong></p>
                                        <p style="margin: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">شكرًا لاستخدامك منصة <strong>MATCHI</strong>.</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div style="border-radius: 8px; border-right: 4px solid #1e8449;">
                                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#f8f9fa" style="border-collapse: collapse; margin: 20px 0; border-radius: 8px">
                                                <tr>
                                                    <td style="padding: 10px;">
                                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                            <tr>
                                                                <td style="padding: 0 0 5px 0; color: #1e8449; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">تم تغيير حالة الطلب الخاص بك الى:</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="padding: 0 0 10px 0; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">حالة الطلب : {{__('main.reservations.'.$reservation->status)}}</td>
                                                            </tr>
                                                        </table>
 
                                                        
                                                        <!-- السعر الإجمالي -->
                                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
                                                            <tr>
                                                                <td colspan="2" style="padding: 0 0 5px 0; font-weight: bold; font-family: 'Tajawal', Tahoma, Arial, sans-serif;">الملاحظه ان وجدت : {{$reservation->notes}}</td>
                                                            </tr>
                                                            
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                        </div>
                                    </td>
                                </tr>
                                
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
