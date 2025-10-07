<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <title>فاتورة الحجز</title>
  <link rel="stylesheet" href="{{url('site')}}/css/bootstrap.rtl.min.css" />
  <style>
    body { background:#fff !important; }
    .invoice { padding: 2rem 0; background:#fff; }
    .table { width: 100%; }
    .table thead tr th { background: #e9e9e9; }
    .table tr td, .table tr th { text-align: center; padding: 10px; }
    footer img{
        width: 90px;
    }
  </style>
</head>
<body>
    @php
        $settings = app(App\Models\GeneralSettings::class);
        $logoUrl = asset('storage'.$settings->favicon);
        $siteName = $settings->site_name_ar;
        $products = is_array($invoice->products) ? $invoice->products : (array) $invoice->products;
        $products = collect($products);
        $productsTotal = $products->reduce(function($carry, $p) {
            return $carry + (($p['qty'] ?? 0) * ($p['price'] ?? 0));
        }, 0);
        $grandTotal = $invoice->grand_total;
    @endphp

  <main class="invoice">
    <div class="container-lg">
      <h3 class="mb-3">فاتورة الحجز رقم #{{ $invoice->order_no }}</h3>
      <table class="table">
        <tbody>
          <tr>
            <th>اسم القاعة</th>
            <td>{{ $invoice->hall?->name }}</td>
            <th>التاريخ</th>
            <td>{{ $invoice->date_selected }}</td>
          </tr>
          <tr>
            <th>بداية الحجز</th>
            <td>{{ $invoice->start_time }}</td>
            <th>عدد الساعات</th>
            <td>{{ $invoice->duration_hours }} ساعة/ساعات</td>
          </tr>
          <tr>
            <th>سعر القاعة</th>
            <td>{{ $invoice->price }} @lang('main.riyal')</td>
            <th>إجمالي سعر القاعة* المدة</th>
            <td>{{ $invoice->price * $invoice->duration_hours}} @lang('main.riyal')</td>
          </tr>
          <tr>
            <th>المستخدم</th>
            <td>{{ $invoice->user?->name }} ({{ $invoice->user?->email }})</td>
            <th>الملعب</th>
            <td>{{ $invoice->pending_vendor?->club_name }}</td>
          </tr>
        </tbody>
      </table>
      @if($products->count())
      <h5 class="mt-4 mb-2">المنتجات المضافة</h5>
      <table class="table">
        <thead>
          <tr>
            <th>المنتج</th>
            <th>الكمية</th>
            <th>سعر الوحدة</th>
            <th>الإجمالي</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
          <tr>
            <td>{{ $product['title'] ?? '-' }}</td>
            <td>{{ $product['qty'] ?? 0 }}</td>
            <td>{{ $product['price'] ?? 0 }} @lang('main.riyal')</td>
            <td>{{ ($product['qty'] ?? 0) * ($product['price'] ?? 0) }} @lang('main.riyal')</td>
          </tr>
          @endforeach
          <tr>
            <th colspan="3">إجمالي الفاتورة</th>
            <th>{{ $grandTotal }} @lang('main.riyal')</th>
          </tr>
        </tbody>
      </table>
      @endif
    </div>
  </main>

  <footer>
    @if($invoice->notes) 
      <p>ملاحظات الفاتورة: {{$invoice->notes}}</p> 
    @endif 
     <div class="footer" style="text-align:center">
        <img src="{{ $logoUrl }}" alt="{{ $siteName }}" />
        <p class="content-block powered-by">
          Powered by <a href="{{ url('/') }}">{{$siteName}} Team</a>.
        </p>
    </div>
  </footer>
</body>
</html>
