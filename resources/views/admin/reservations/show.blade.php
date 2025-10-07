@extends('admin.index') @section('content')
<style>
  .bg-primary {
    background: #171717 !important;
  }

  .bg-primary .mb-0 {
    color: #fff !important;
  }

  .section-title {
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
    margin-bottom: 15px;
    font-weight: bold;
  }

  .info-item {
    margin-bottom: 8px;
  }

  .info-label {
    font-weight: bold;
    color: #555;
  }

  .info-value {
    color: #000;
  }
</style>

<div class="content-wrapper">
  <div class="container-fluid add-form-list">
    <div class="content-header">@include('admin.partials.breadcrumb')</div>

    <div class="content">
        @include('admin.reservations.reservation_upper_section',['reservation' => $reservation])

      <div class="card mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <div class="order-number-wrapper text-center">
              <label for="">
                <i class="fa-solid fa-hashtag"></i>
                طلب الحجز
              </label>
              <p>#{{ $reservation->order_no }}</p>
            </div>
            <div class="order-date-wrapper text-center">
              <label for="">
                <i class="bi bi-calendar-event"></i>
                تاريخ الطلب
              </label>
              <div class="d-flex align-items-center gap-2">
                <p class="mb-1">
                  <i class="bi bi-calendar4-event"></i>
                  {{ $reservation->created_at->format('d-m-Y') }}
                </p>
                <p class="mb-1">
                  <i class="bi bi-clock"></i>
                  {{ $reservation->created_at->format('h:i A') }} {{-- 12 ساعة: 02:35
                  PM --}}
                </p>
              </div>
            </div>
            @if($reservation->assign_to)
            <div class="order-number-wrapper text-center">
              <label for="status"><i class="bi bi-flag"></i>اسناد الطلب إلى</label>
              <a href="{{route('users.show',['account_type'=> 'admins',$reservation->assign_to])}}"
                style="display: block; text-decoration: underline !important">{{ $reservation->subadmin?->name ?? 'غير مخصص'
                }}</a>
            </div>
            @endif @if(auth('admin')->user()->id == 1)
            <form action="{{ route('orders.assign') }}" method="POST">
              @csrf
              <input type="hidden" name="order_ids" value="{{$reservation->id}}" />
              <label for="assign_to">إعادة إسناد الطلب إلى:</label>
              <div class="input-group">
                <select name="assign_to" id="assign_to" class="form-select form-control">
                @foreach(\App\Models\User::where('account_type','admins')->where('id','!=',1)
                                        ->permission('reservations-assign')
                                        ->get() as $subadmin)
                  <option value="{{ $subadmin->id }}" {{ $reservation->
                    assign_to == $subadmin->id ? 'selected' : '' }}> {{
                    $subadmin->name }}
                  </option>
                  @endforeach
                </select>
                <button type="submit" class="btn btn-primary">حفظ</button>
              </div>
            </form>
            @endif
          </div>
        </div>
      </div>

      <div class="main-section row g-3">
        <div class="main-side col-md-8">
          <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h6 class="card-title">بيانات العميل</h6>
            </div>
            <div class="card-body">
            
              <div class="row row-cols-2 g-3">

                <div class="col">
                  <div class="data-box d-flex gap-2">
                    <i class="bi bi-person"></i>
                    <div class="data-box-txt">
                      <small class="fw-bold mb-1">الاسم <a href="{{ route('users.show', ['account_type' => 'users', $reservation->user_id]) }}" class="text-primary text-decoration-underline">
                            <!--<i class="fa fa-info"></i>-->
                          </a></small>
                      <p class="m-0">{{ $reservation->user?->name }}</p>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="data-box d-flex gap-2">
                    <i class="bi bi-phone"></i>
                    <div class="data-box-txt">
                      <small class="fw-bold mb-1">الجوال</small>
                      <p class="m-0">{{ $reservation->user?->mobile }}</p>
                    </div>
                  </div>
                </div>

                <div class="col">
                  <div class="data-box d-flex gap-2">
                    <i class="bi bi-envelope-at"></i>
                    <div class="data-box-txt">
                      <small class="fw-bold mb-1">الإيميل</small>
                      <p class="m-0">{{ $reservation->user?->email }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          @if($reservation->pending_vendor)
          <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h6 class="card-title">بيانات حجز الملعب</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table">
                <thead>
                  <tr>
                    <th> الملعب</th>
                    <!--<th>اسم الصالة</th>-->
                    <th>موعد الحجز	 </th>
                    <th> المدة</th>
                    <th>سعر الساعه</th>
                    <th>السعر الإجمالي</th>
                    <th>الخصم إن وجد</th>
                    <!--<th>المعاد المختار </th>-->
                    <th>المنتجات الإضافية إن وجد</th>
                    <th>طريقة الدفع</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <a href="{{ route('pending_vendors.show', $reservation->pending_vendor_id) }}" class="text-primary">
                        {{ $reservation->pending_vendor?->club_name }}
                      </a>
                        <p>صالة: {{ $reservation->hall?->name }}</p>
                        <p>نوع الرياضه: {{ __('main.pending_vendors.'.$reservation->hall?->sport_type) }}</p>

                    </td>
                   
                    <td>
                        {{ $reservation->date_selected }} 
                        @php
                            $start = \Carbon\Carbon::parse($reservation->start_time);
                            $end = $start->copy()->addHours($reservation->duration_hours);
                        @endphp
                        
                        <p>من {{ $start->format('H:i') }} - {{ $end->format('H:i') }}</p>
                    </td>
                    <td>{{ $reservation->duration_hours }}</td>
                    <td>{{ number_format($reservation->price, 2) }} ريال</td>
                    <td>{{ number_format($reservation->total, 2) }} ريال</td>
                    <td>{{$reservation->discount_value}}  {{__('main.orders.'.$reservation->discount_type)}}</td>
                    {{--<td>
                        @if(is_array($reservation->slots))
                            @foreach($reservation->slots as $slot)
                                <div>{{ $slot['day'] }} - {{ $slot['time'] }}</div>
                            @endforeach
                        @else
                            --
                        @endif
                    </td>--}}
                    <td>
                        @if(is_array($reservation->products))
                            @foreach($reservation->products as $product)
                                <div>{{ $product['title'] }} (x{{ $product['qty'] }}) - (السعر{{ $product['price'] }})</div>
                            @endforeach
                        @else
                          --
                        @endif
                    </td>
                    <td>{{ __('main.reservations.'.$reservation->payment_method) }}</td>
                  </tr>
                </tbody>
              </table>
              </div>
                @if($reservation->notes)
              <div>
                @lang('main.reservations.notes') : {{$reservation->notes}}
              </div>
              @endif
            </div>
          </div>
          @endif
        </div>

        <div class="sticky-side col-md-4">
          <div class="card mb-3">
            <div class="card-header">
              <h3 class="card-title">
                تحديث حالة الطلب
                <small class="text-info">*توضيح: في حالة تحديث حالة الطلب سيتم إرسال إشعار إلي الإدارة
                  وصاحب الطلب
                </small>
              </h3>
            </div>
            <div class="card-body">
              <form action="{{ route('reservations.update_status') }}" method="POST">
                @csrf @if ($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
                @endif
                <input type="hidden" name="id" value="{{$reservation->id}}">
                <label for="status" class="col-form-label">
                  الحالة الحالية:
                </label>

                <div class="d-flex gap-2">
                  <select name="status" id="status" class="form-select" required>
                    <option value="pending" {{ $reservation->
                      status == 'pending' ? 'selected' : '' }}>جديد
                    </option>
                    <option value="completed" {{ $reservation->
                      status == 'completed' ? 'selected' : '' }}>منتهي
                    </option>
                    <option value="cancelled" {{ $reservation->
                      status == 'cancelled' ? 'selected' : '' }}>ملغي
                    </option>
                  </select>
                  <button type="submit" class="btn btn-primary">تحديث</button>
                </div>

                {{--<div class="form-group mt-2" id="rejection_reason_group" style="display: none">
                  <label for="rejection_reason" class="d-block col-form-label">سبب الرفض:</label>
                  <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="3">
                    {{ old('rejection_reason', $reservation->rejection_reason) }}
                  </textarea>
                </div>--}}
              </form>
            </div>
          </div>
        </div>
      </div>
 <!-- reservation action -->
                <div class="reservation-action d-flex gap-4 justify-content-center">
                
                    <form method="post" action="{{route('reservations.destroy',$reservation->id)}}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4 show_confirm rounded-pill" data-toggle="tooltip" data-placement="top" title="" data-original-title="حذف"><i    class="fa fa-trash"></i>
                            <span>@lang('main.reservations.delete reservation')</span>
                        </button>
                    </form>
                    <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle px-4 rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-printer"></i>
                        @lang('main.reservations.download fatoorah')
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('download-pdf',['id' =>$reservation->id,'type' => 'admin']) }}">@lang('main.reservations.download fatoorah')</a></li>
                    </ul>
                </div>
                </div>
                
      <!-- Modal -->
      <div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <form method="post" action="{{route('reservations.update_tracker', $reservation->id)}}">
              @csrf
              <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="noteModalLabel">
                  إضافة ملاحظة للطلب
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                  aria-label="إغلاق"></button>
              </div>
              <div class="modal-body">
                <p>هل ترغب في إضافة ملاحظة قبل تحديث حالة الطلب؟</p>

                <label for="">حالة الطلب الحالية</label>
                <input type="text" class="form-control" readonly value="{{__('main.reservations.'.$reservation->status)}}" />

                <input type="hidden" class="form-control" readonly name="status" value="{{$reservation->status}}" />

                <input type="hidden" readonly name="user_id" value="{{auth()->user()->id}}" />

                <div class="form-group">
                  <label for="note_modal">ملاحظة الموظف:</label>
                  <textarea class="form-control" name="note" id="note_modal" rows="4"></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                  إلغاء
                </button>
                <button type="submit" class="btn btn-primary" id="confirmStatusUpdate">
                  تأكيد وتحديث الحالة
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection @push('custom-js')
<script>
  function toggleRejectionReason() {
    const status = document.getElementById("status").value;
    const reasonGroup = document.getElementById("rejection_reason_group");
    reasonGroup.style.display = status === "cancelled" ? "block" : "none";
  }

  document.addEventListener("DOMContentLoaded", function () {
    document
      .getElementById("status")
      .addEventListener("change", toggleRejectionReason);
    toggleRejectionReason();
  });
</script>
@endpush