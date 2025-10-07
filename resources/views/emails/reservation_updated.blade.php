<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>تغيير في بيانات الحجز</title>
</head>
<body>
<p>قام العميل {{ $order->user->name }} بطلب تغيير ميعاد حجز في ملعب {{ $order->pending_vendor->club_name }}.</p>

<p>بيانات الحجز:</p>
<ul>
    <li>القاعة: {{ $hall_id }}</li>
    <li>المورد: {{ $pending_vendor_id }}</li>
    <li>التاريخ: {{ $date_selected }}</li>
    <li>الوقت: {{ $start_time }}</li>
    <li>عدد الساعات: {{ $duration_hours }}</li>
    <li>السعر: {{ $price }}</li>
    <li>الأوقات المختارة: {{ implode(', ', $slots) }}</li>
</ul>

    <p>شكراً لاستخدامك موقعنا.</p>
</body>
</html>
