<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
    
       html, body {
    direction: rtl;
    unicode-bidi: embed;
}

        body {
            font-family: 'amiri';
            direction: rtl;
            text-align: right;
                width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h2 class="header">تقرير اشتراكات المعرض: {{ $vendor->name }}</h2>

    <table>
        <thead>
            <tr>
                <th>تاريخ البداية</th>
                <th>تاريخ النهاية</th>
                <th>السعر</th>
                <th>نوع الاشتراك</th>
                <th>هل تجديد؟</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subscriptions as $sub)
                <tr>
                    <td>{{ $sub->start_at }}</td>
                    <td>{{ $sub->end_at }}</td>
                    <td>{{ number_format($sub->package_price) }} ج.م</td>
                    <td>{{ $sub->type ?? '---' }}</td>
                    <td>{{ $sub->is_renewal ? 'نعم' : 'لا' }}</td>
                    <td>{{ $sub->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
