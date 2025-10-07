<!-- pagination -->
<div class="custom-pagination">
    <nav aria-label="Page navigation example">
        <ul class="pagination gap-5 justify-content-between">
        @php
            $prev = (\App\Models\reservation::where('id', '<', $reservation->id)->orderBy('id', 'desc')->pluck('id')->first());
            $next = (\App\Models\reservation::where('id', '>', $reservation->id)->orderBy('id', 'asc')->pluck('id')->first());
        @endphp
        @if($prev)
        <li class="page-item">
            <a
            class="page-link"
            href="{{route('reservations.show',[$prev])}}"
            aria-label="@lang('main.goto')   @lang('main.reservations.previous')"
            >
                <i class="bi bi-arrow-right"></i>
                <p class="m-0"> @lang('main.reservations.previous')</p>
            </a>
        </li>
        @endif
        @if($next)
        <li class="page-item">
            <a
            class="page-link"
            href="{{route('reservations.show',[$next])}}"
            aria-label="@lang('main.goto')  @lang('main.reservations.next')"
            >
                <p class="m-0">@lang('main.reservations.next')</p>
                <i class="bi bi-arrow-left"></i>
            </a>
        </li>
        @endif
        </ul>
    </nav>
</div>
<!-- reservation Officer  -->
<div class="card mb-3">
    
    @if(auth()->user()->hasRole(3)) 
    <div class="card-header d-flex gap-2">
        <h4 class="card-title">@lang('main.reservations.assign_to') </h4>
        <p>{{$reservation->subadmin?->name}}</p>
    </div>
    @endif
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between">
            <div class="reservation-number-wrapper text-center">
                <label for="">
                <i class="fa-solid fa-hashtag"></i>
                    @lang('main.reservations.order_no')
                </label>
                <p>#{{$reservation->order_no}}</p>
            </div>
            <div class="reservation-date-wrapper text-center">
                <label for="">
                    <i class="bi bi-calendar-event"></i>
                    تاريخ الطلب
                </label>
                <div class="d-flex align-items-center gap-2">
                    <p class="mb-1"><i class="bi bi-calendar4-event"></i> 
                    {{ \Carbon\Carbon::parse($reservation->created_at)->format('d/m/Y') }}
                    </p>
                    <p class="mb-1"><i class="bi bi-clock"></i> 
                        {{ \Carbon\Carbon::parse($reservation->created_at)->format('h:i A') }}
                    </p>
                </div>
            </div>
            <div class="reservation-date-wrapper text-center">
                <label for="">
                    <i class="bi bi-calendar-event"></i>
                     @lang('main.reservations.date_selected')
                </label>
                <div class="d-flex align-items-center gap-2">
                    <p class="mb-1"><i class="bi bi-calendar4-event"></i> 
                    {{ \Carbon\Carbon::parse($reservation->date_selected)->format('d/m/Y') }}
                    </p>
                </div>
            </div>
            <div class="reservation-status-wrapper text-center">
                <label for="status"><i class="bi bi-flag"></i>@lang('main.reservations.status')</label>
                <button type="button" id="statusButton" class="status-tag {{$reservation->status}} breservation-0" data-bs-toggle="modal" data-bs-target="#reservationStatusModal">
                <i class="highlight" style="--iteration-count: infinite;"></i>
                    <p class="status-tag__txt">{{__('main.reservations.'.$reservation->status)}}</p>
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div class="modal fade" id="reservationStatusModal" tabindex="-1" aria-labelledby="reservationStatusModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="reservationStatusModalLabel">#{{$reservation->order_no}}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <form method="post" action="{{ route('reservations.update_status') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{$reservation->id}}"> 
                      <div class="modal-body">
                        <div class="modal-body">
                            <div class="form-group mb-2">
                                <label> @lang('main.reservations.choose status') </label>
                                <select name="status" id="up_status" id="status" class="form-select">
                                    <option value="">@lang('main.choose')</option>
                                    <option value="pending">{{__('main.reservations.pending')}}</option>
                                    <option value="completed">{{__('main.reservations.completed')}}</option>
                                    <option value="cancelled">{{__('main.reservations.cancelled')}}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label> @lang('main.reservations.notes') </label>
                                <textarea name="notes" id="up_notes" placeholder="@lang('main.reservations.write notes')" class="form-control"></textarea>
                            </div>
                          </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('main.close')</button>
                        <button type="submit" id="saveChangesButton" class="btn btn-primary">@lang('main.save changes')</button>
                      </div>
                  </form>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- reservation main info -->

@include('admin.reservations.reservation_info',['reservation' => $reservation])
