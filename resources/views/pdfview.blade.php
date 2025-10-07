<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservations Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; direction: ltr; text-align: left; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; font-size: 13px; }
        th { background: #f2f2f2; }
        h2, h4 { margin: 0; padding: 0; }
    </style>
</head>
<body>
    <h2>Reservations Report - {{$club_name}}</h2>
    <h4>From {{ $from }} to {{ $to }}</h4>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Order No</th>
                <th>Visitor</th>
                <th>Hall</th>
                <th>Date</th>
                <th>Duration</th>
                <th>Total</th>
                <th>Payment Method</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reservations as $i => $res)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $res->order_no }}</td>
                    <td>{{ $res->user?->name }}</td>
                    <td>{{ $res->hall?->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($res->date_selected)->format('d/m/Y') }} {{ $res->start_time }}</td>
                    <td>{{ $res->duration_hours }} hours</td>
                    <td>{{ number_format($res->grand_total, 2) }} OMR</td>
                    <td>{{ $res->payment_method ?? 'Not defined' }}</td>
                    <td>{{ $res->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">No reservations in this period</td>
                </tr>
            @endforelse
        </tbody>
        @if($reservations->count() > 0)
        <tfoot>
            <tr>
                <th colspan="6" style="text-align: right;">Total Amount</th>
                <th colspan="3">{{ number_format($totalAmount, 2) }} OMR</th>
            </tr>
        </tfoot>
        @endif
    </table>
</body>
</html>
