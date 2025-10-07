@extends('site.index')
@section('title', trans('site.vendor cars') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.vendor cars')])
@php $user = auth('web')->user();
  $user->pending_vendor;
 $query = \App\Models\Reservation::where('pending_vendor_id', $user->pending_vendor?->id)
        ->with(['hall'])
        ->latest();

    if (request()->filled('date')) {
        $query->whereDate('date_selected', request()->date); 
    }
    if(request('status') == 'upcoming'){
        $query->where('status','pending')->whereDate('date_selected', '>=', now()->toDateString());
    }
    elseif(request('status') == 'past'){
        $query->whereDate('date_selected', '<', now()->toDateString());
    }
    elseif(request('status') == 'cancelled'){
        $query->where('status', 'cancelled'); 
    }

    $latestReservations = $query->get();

  @endphp
  
<section class="profile py-5 mb-5">
      <div class="container-fluid">
        <div class="row">
        @include('site.includes.profile-menu')
          <main class="col col-md-8 col-lg-9">
            <!-- action : open profile nav @ sm media -->
            <button id="profile_nav" class="d-md-none">
              <h6>صفحات @lang('site.my profile')</h6>
              <i class="bi bi-list"></i>
            </button>
            <!-- end -->

            <div class="d-flex align-items-center justify-content-between mb-3">
              <h2 class="fs-5 main"> @lang('site.reservations') ( {{$latestReservations->count()}} )</h2>
              <form action="{{route('vendor-reservations')}}" method="GET" id="filterForm">
                <div class="reservation_filter d-flex align-items-center gap-2">
                 <input type="date" name="date" class="form-control" value="{{request()->date}}"
               onchange="document.getElementById('filterForm').submit();">
                  <select name="status" id="" class="form-select form-control" 
               onchange="document.getElementById('filterForm').submit();">
                    <option value="" hidden="">@lang('site.product status')</option>
                    <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>@lang('site.pending orders')</option>
                    <option value="past" {{ request('status') == 'past' ? 'selected' : '' }}>@lang('site.completed orders')</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>@lang('site.cancelled orders')</option>
                  </select>
                </div>
              </form>
            </div>
            <div class="profile-data p-3">
              <div class="table-responsive">
                <table class="table table-hover m-0">
                  <thead>
                    <tr>
                      <th>@lang('site.order_no')</th>
                      <th>@lang('site.visitor')</th>
                      <th>@lang('site.hall_name')</th>
                      <th>@lang('site.date_selected')</th>
                      <th>@lang('site.duration_time')</th>
                      <th>@lang('site.product price') (السعر شامل المدة المطلوبة والمنتجات إن وجد)</th>
                      <th>@lang('site.product status')</th>
                    </tr>
                  </thead>
                    <tbody>
                      @forelse($latestReservations as $reservation)
                          @php
                            $now = \Carbon\Carbon::now();
                            $start = \Carbon\Carbon::parse($reservation->date_selected.' '.$reservation->start_time);
                            $end = $start->copy()->addHours($reservation->duration_hours);

                            $isLive = $now->between($start, $end);
                          @endphp
                        <tr class="{{ $isLive ? 'live' : '' }}" @if($isLive) style="background: antiquewhite;" @endif>
                          <td>
                            #{{ $reservation->order_no }}
                          </td>
                          <td>{{ $reservation->user?->name }}</td>
                          <td>
                            <div class="d-flex flex-column">
                              <span>{{ $reservation->hall?->name }}</span>
                            </div>
                          </td>
                          <td>
                            <div class="d-flex flex-column">
                              <span>{{ \Carbon\Carbon::parse($reservation->date_selected)->format('d/m/Y') }}</span>
                              <span>{{ $reservation->start_time }}</span>
                            </div>
                          </td>
                          <td>{{ $reservation->duration_hours }} @lang('site.hour')</td>
                          <td>
                            <div class="d-flex flex-column">
                              <span>{{ $reservation->grand_total }} @lang('main.riyal')</span>
                              <span>{{ $reservation->payment_method ?? 'غير محدد' }}</span>
                            </div>
                          </td>
                          <td>
                            <form action="{{ route('vendor.reservations.updateStatus', $reservation->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <select class="form-select" name="status" onchange="this.form.submit()">
                                    <option value="pending" @selected($reservation->status == 'pending')>{{ __('main.reservations.pending') }}</option>
                                    <option value="completed" @selected($reservation->status == 'completed')>{{ __('main.reservations.completed') }}</option>
                                    <option value="cancelled" @selected($reservation->status == 'cancelled')>{{ __('main.reservations.cancelled') }}</option>
                                </select>
                            </form>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="6" class="text-center">@lang('site.no reservations')</td>
                        </tr>
                      @endforelse
                    </tbody>
                </table>
              </div>
            </div>
          </main>
        </div>
      </div>
    </section>
@endsection