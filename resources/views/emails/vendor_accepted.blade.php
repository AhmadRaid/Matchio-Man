<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد طلب الانضمام - MATCHI</title>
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
                            <h2>مبروك 🎉</h2>
                            <p>تم قبول طلبك للإنضمام كصاحب ملعب : {{ $vendor->club_name }}</p>
                            <p>يمكنك الآن الدخول ومتابعة الحجوزات.</p>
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