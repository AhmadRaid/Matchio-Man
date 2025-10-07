@extends('admin.index')
@section('content')
<div class="content-wrapper"> 
    <div class="container-fluid">
        @if(auth('admin')->user()->account_type == 'admins')
        <!-- Content Header (Page header) -->
        <section class="content"><!-- Main content -->
            <div class="card statistic mb-3">
                <div class="card-header">
                    <h3 class="card-title">@lang('main.statistics')</h3>
                </div>
                <div class="card-body">
                    <!-- Small boxes (Stat box) -->
                    <div class="row row-cols-lg-5 g-3">
                        <div class="col">
                            <a class="info-box shadow-none bg-transparent d-flex align-items-center gap-2 justify-content-between" href="{{url('/admin/users?account_type=admins')}}">
                                <span class="info-box-icon">
                                    <i class="bi bi-shop-window"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-number">{{ $adminsCount }}</span>
                                    <span class="info-box-text">عدد المديرين</span>
                                </div>
                            </a>
                        </div>
                        <div class="col">
                            <a class="info-box shadow-none bg-transparent d-flex align-items-center gap-2 justify-content-between" href="{{url('/admin/users?account_type=users&is_vendor=no')}}">
                                <span class="info-box-icon">
                                    <i class="bi bi-shop-window"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-number">{{ $usersCount }}</span>
                                    <span class="info-box-text">عدد المستخدمين</span>
                                </div>
                            </a>
                        </div>

                        <div class="col">
                            <a class="info-box shadow-none bg-transparent d-flex align-items-center gap-2 justify-content-between" href="{{url('/admin/pending_vendors?status=accepted')}}">
                                <span class="info-box-icon">
                                    <i class="bi bi-shop-window"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-number">{{ $vendorsCount }}</span>
                                    <span class="info-box-text">عدد أصحاب الملاعب</span>
                                </div>
                            </a>
                        </div>


                        <div class="col">
                            <a class="info-box shadow-none bg-transparent d-flex align-items-center gap-2 justify-content-between" href="{{url('/admin/contacts?is_viewed=no')}}">
                                <span class="info-box-icon">
                                    <i class="bi bi-shop-window"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-number">{{ $contactsCount }}</span>
                                    <span class="info-box-text">عدد الرسائل غير مقروءة</span>
                                </div>
                            </a>
                        </div>

                        
                    </div>
                </div>
            </div>
            <div class="row  row-cols-1 row-cols-lg-3 g-3 mb-3">
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">أكثر الملاعب نشاطًا <small>(حسب عدد الحجوزات)</small></h3>
                        </div>
                        <div class="card-body py-1">
                            @forelse($reservations as $vendor)
                            <div class="info-box h-auto shadow-none bg-transparent d-flex align-items-center py-2 px-0 gap-2">
                                <div class="info-box-icon bg-secondary rounded-circle text-white d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <div>
                                    <a href="{{route('reservations.index',['pending_vendor_id' => $vendor->pending_vendor_id])}}"> <p class="mb-0 fw-bold">{{ $vendor->club_name }}</p>
                                    <small>عدد الحجوزات: {{ $vendor->total }}</small>
                                     </a>
                                </div>
                            </div>
                            @empty
                                <h5>@lang('main.no data')</h5>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">أكثر العملاء نشاطًا <small>(حسب عدد الحجوزات)</small></h3>
                        </div>
                        <div class="card-body py-1">
                            @forelse($topCustomers as $user)
                            <div class="info-box h-auto shadow-none bg-transparent d-flex align-items-center py-2 px-0 gap-2">
                                <div class="info-box-icon bg-secondary rounded-circle text-white d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <div>
                                    <a href="{{route('reservations.index',['user_id' => $user->id])}}"> <p class="mb-0 fw-bold">{{ $user->name }}</p>
                                    <small>سعر الحجز: {{ $user->total_paid *$user->duration_hours}} @lang('main.riyal')</small>
                                    <small>عدد الحجوزات: {{ $user->total_bookings }}</small>
                                     </a>
                                </div>
                            </div>
                            @empty
                                <h5>@lang('main.no data')</h5>
                            @endforelse
                        </div>
                    </div>
                </div>
                @if(auth('admin')->user()->id == 1)
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">️ روابط مختصرة</h3>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions mt-4">
                              <div class="d-flex flex-wrap gap-3">
                                <a href="{{ route('pending_vendors.create') }}" class="btn btn-primary">
                                  <i class="bi bi-person-plus"></i> إضافة ملعب جديد
                                </a>
                                <a href="{{ route('subscriptions.pending') }}" class="btn btn-warning">
                                  <i class="bi bi-hourglass-split"></i> تأكيد الاشتراكات المعلقة
                                </a>
                                <a href="{{route('sending_notifications.index')}}" class="btn btn-success">
                                  <i class="bi bi-megaphone"></i> إرسال إشعار جماعي
                                </a>
                                <a href="{{ route('reservations.index', ['status' => 'pending']) }}" class="btn btn-success">
                                    <i class="bi bi-cash-stack text-yellow-600 text-3xl"></i>طلبات الحجوزات
                                </a>
            
                              </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

        <div class="card">
            <div class="card-header d-flex d-flex flex-wrap gap-3 justify-content-between align-items-center">
                <h3 class="card-title">@lang('main.latest reservation')</h3>

                <div class="d-flex align-items-center gap-2">
                    <form method="GET" action="{{ route('dashboard') }}">
                        <select name="month" class="form-select" onchange="this.form.submit()">
                            @foreach($months as $m)
                                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::createFromFormat('Y-m', $m)->translatedFormat('F Y') }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <a href="{{route('reservations.index')}}" class="btn btn-primary btn-sm">
                        @lang('main.orders.all orders')
                    </a>
                </div>
            </div>

            <div class="card-body px-0">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <th>#</th>
                            <th>@lang('main.orders.order_no')</th>
                            <th>@lang('main.orders.pending_vendor')</th>
                            <th>@lang('main.orders.mobile')</th>
                            <th>@lang('main.orders.status')</th>
                            <th>@lang('main.orders.created_at')</th>
                            <th>@lang('main.actions')</th>    
                        </thead>
                        <tbody>
                            @forelse($latestReservations as $order)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $order->order_no }}</td>
                                    <td>
                                        <a href="{{ route('pending_vendors.show',$order->pending_vendor_id) }}">
                                            {{ $order->pending_vendor?->club_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <span>@lang('main.users.name'): {{ $order->user?->name }}</span>
                                        <a href="tel:+{{$order->user?->mobile}}">{{ $order->user?->mobile }}+</a>
                                    </td>
                                    <td>{{ __('main.orders.'.$order->status) }}</td>
                                    <td>{{ $order->created_at->diffForHumans() }}</td>
                                    <td width="250px">
                                        @can('reservations-list')
                                            <a href="{{ route('reservations.show',$order->id) }}" class="btn btn-primary btn-sm">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <td class="text-center text-muted" style="font-size: 25px" colspan="7">
                                    {{ trans('main.NoOrdersations') }}
                                </td>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>         
        </div>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">توزيع الحجوزات على الملاعب</h5>
        {!! $chart->container() !!}
    </div>
</div>

<script src="{{ $chart->cdn() }}"></script>
{{ $chart->script() }}


        </section><!-- /.content -->
        @endif
    </div><!-- /.container-fluid -->  
</div><!-- /.content-wrapper -->
@endsection
