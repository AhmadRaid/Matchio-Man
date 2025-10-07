@extends('site.index')
@section('title', trans('site.dashboard') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.dashboard')])
@php
  $user = auth('web')->user();
  $user->pending_vendor;
  $totalReservations = \App\Models\Reservation::where('pending_vendor_id', $user->pending_vendor?->id)->count();
    $confirmedReservations = \App\Models\Reservation::where('pending_vendor_id', $user->pending_vendor?->id)
            ->where('status', 'completed')
            ->count();
    $cancelledReservations = \App\Models\Reservation::where('pending_vendor_id', $user->pending_vendor?->id)
            ->where('status', 'cancelled')
            ->count();
    $latestReservations = \App\Models\Reservation::where('pending_vendor_id', $user->pending_vendor?->id)
            ->with(['hall'])
            ->latest()
            ->take(5)
            ->get();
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

            <div class="profile-data py-4 mb-3">
              <div class="profile-welcome">
                <p class="fs-5 fw-bold">@lang('site.hello') {{$user->pending_vendor?-> club_name}} 👋</p>
                <p>@lang('site.approved at')  {{\Carbon\Carbon::parse($user->pending_vendor->approved_at)->translatedFormat('d F')}}

                </p>
              </div>
            </div>

            <div class="statistics mb-3">
              <div class="row g-3">
                <div class="col">
                  <div
                    class="profile-data d-flex flex-column gap-3 justify-content-center text-center p-3 py-4 h-100"
                  >
                    <p class="fs-5">@lang('site.all reservations')</p>
                    <p class="fw-semibold">{{ $totalReservations }} @lang('site.reservation')</p>
                  </div>
                </div>
                <div class="col">
                  <div
                    class="profile-data d-flex flex-column gap-3 justify-content-center text-center p-3 py-4 h-100"
                  >
                    <p class="fs-5">@lang('site.confirmed reservations')</p>
                    <p class="fw-semibold">{{ $confirmedReservations }} @lang('site.reservation')</p>
                  </div>
                </div>
                <div class="col">
                  <div
                    class="profile-data d-flex flex-column gap-3 justify-content-center text-center p-3 py-4 h-100"
                  >
                    <p class="fs-5">@lang('site.cancelled reservations')</p>
                    <p class="fw-semibold">{{ $cancelledReservations }} @lang('site.reservation')</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-3">
              <h2 class="fs-5 main">@lang('site.latest reservation')</h2>
              
             <form action="{{ route('vendor.reservations.export') }}" method="GET" class="d-flex gap-2">
                <select name="month" class="form-control" required>
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endfor
                </select>
            
                <select name="year" class="form-control" required>
                    @for ($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            
                <button type="submit" class="main-btn">
                    <i class="bi bi-download"></i>
                    <small>@lang('site.download pdf')</small>
                </button>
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
                        <tr>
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
                          <td>{{ __('main.reservations.'.$reservation->status) }}</td>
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