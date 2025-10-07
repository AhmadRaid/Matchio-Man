@extends('site.index')
@push('custom-css')
<style>
    .flatpickr-calendar.animate.open {
        min-width: 45%;
    }
    .past-time{
        background: #767676; 
        color: var(--white) !important;
    }
</style>

@endpush
@section('title', trans('site.my-orders') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.my-orders')])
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
            <div class="profile-data py-0 ps-3 bg-transparent">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <p class="fs-5 fw-bold main mb-4">حجوزاتي</p>
                <div class="filter-orders d-flex flex-wrap align-items-center gap-md-3 gap-2 mb-4">
                    <a href="{{ route('myOrders', ['status' => 'upcoming']) }}" 
                       class="{{ request('status') == 'upcoming' ? 'active' : '' }}">
                       @lang('site.pending orders')
                    </a>
                    <a href="{{ route('myOrders', ['status' => 'past']) }}" 
                       class="{{ request('status') == 'past' ? 'active' : '' }}">
                       @lang('site.completed orders')
                    </a>
                    <a href="{{ route('myOrders', ['status' => 'cancelled']) }}" 
                       class="{{ request('status') == 'cancelled' ? 'active' : '' }}">
                       @lang('site.cancelled orders')
                    </a>
                  </div>

              </div>@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

              <div class="profile-data p-3" data-aos="fade-up" data-aos-delay="300">
                <div class="table-responsive">
                  <table class="table table-hover m-0">
                    <thead>
                      <tr>
                        <th>@lang('site.order_no')</th>
                        <th>@lang('site.club_title')</th>
                        <th>@lang('site.date_selected')</th>
                        <th> @lang('site.duration_time')</th>
                        <th>@lang('site.product price') (شامل الإضافات والمدة)</th>
                        <th>@lang('site.actions')</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($orders as $order)
                      
@php
    $reservationDateTime = \Carbon\Carbon::parse($order->date_selected . ' ' . $order->start_time);
    $hoursDiff = now()->diffInHours($reservationDateTime, false);
@endphp

                        <tr>
                          <td>
                            #{{ $order->order_no }}
                          </td>
                          <td>
                            <div class="d-flex flex-column">
                              <a href="{{ route('product-single', [\Illuminate\Support\Str::slug($order->pending_vendor?->club_name),'type' => $order->hall?->sport_type,'court' => $order->hall_id]) }}">
                                {{ $order->hall->name ?? '---' }}
                              </a>
                              <span>{{ __('main.pending_vendors.'.$order->hall->sport_type) ?? '' }}</span>
                              <span> {{ $order->pending_vendor->club_name ?? '' }}</span>
                            </div>
                          </td>
                          <td>
                            <div class="d-flex flex-column">
                              <span>{{ $order->date_selected }}</span>
                              <span>{{ \Carbon\Carbon::parse($order->start_time)->format('h:i A') }}</span>
                            </div>
                          </td>
                          <td>
                            {{ $order->duration_hours }} @lang('site.hour')
                          </td>
                          <td>
                            <div class="d-flex flex-column">
                              <span>{{ number_format($order->grand_total, 2) }} @lang('main.riyal')</span>
                              <span>{{ $order->payment_method ?? '---' }}</span>
                            </div>
                          </td>
                          <td>
                            @if(request('status') == 'upcoming')
                            <div class="d-flex flex-wrap flex-md-nowrap justify-content-center gap-1">
                                @if($hoursDiff <= 2)
                                @if($order->change_time == 'yes')
                                    <div class="alert alert-warning">تم تقديم طلب بتغيير المعاد برجاء الانتظار</div>
                                @else
                                    <form id="changeDateForm-{{ $order->id }}" action="{{ route('users.orders.edit', $order->id) }}" method="POST" onsubmit="return confirm('هل تريد تغيير موعد الحجز؟');">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-outline-warning btn-sm"
                                           data-bs-toggle="tooltip" title="تعديل">
                                           <i class="fa fa-edit mr-0"></i>
                                        </button>
                                    </form>
                                
                                    <form action="{{ route('users.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الإلغاء؟');">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="tooltip" title="إلغاء الحجز">
                                          <i class="fa fa-trash mr-0"></i>
                                        </button>
                                    </form>
                                @endif
                                @else
                                <button type="button" class="btn btn-outline-warning btn-sm edit-order-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editOrderModal"
                                        data-order-id="{{ $order->id }}"
                                        data-order-date="{{ $order->date_selected }}"
                                        data-order-duration="{{ $order->duration_hours }}"
                                        data-hall-id="{{ $order->hall_id }}"
                                        data-club-id="{{ $order->pending_vendor_id }}" data-has-products="{{ $order->pending_vendor?->supports_products}}"  data-club-products='@json($order->pending_vendor?->products)'
                                        data-hall-name="{{ $order->hall->name ?? '' }}"
                                        data-sport-type="{{ $order->hall->sport_type ?? '' }}"
                                        data-single-price="{{ $order->price ?? 0 }}"
                                        data-hall-price="{{ $order->duration_hours * $order->price ?? 0 }}"
                                        data-hour-price="{{ $order->grand_total ?? 0 }}"
                                        data-products='@json($order->products)'
                                        data-working_hours='@json($order->pending_vendor?->working_hours)'
                                        data-slots='{{$order->slots}}'>
                                           <i class="fa fa-edit mr-0"></i>
                                </button>
                                
                                
@foreach($order->pending_vendor->working_hours as $key => $days)          
  <input type="hidden" 
         class="dayoff-{{ $order->id }}" 
         value="{{ $days->type }}" 
         name="{{ days_trans($days->day) }}">
@endforeach

                                    <form action="{{ route('users.orders.cancelDate') }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الإلغاء؟');">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="reservation_id" value="{{$order->id}}">
                                        <button type="submit" 
                                                class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="tooltip" title="إلغاء الحجز">
                                          <i class="fa fa-trash mr-0"></i>
                                        </button>
                                    </form>


                                @endif
                            </div>
                            @else
                             --
                            @endif
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="5" class="text-center">@lang('site.no orders')</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </main>
        </div>
      </div>
    </section>
    
<div class="modal fade" id="editOrderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="editOrderForm" method="POST" action="{{ route('users.orders.updateDate') }}">
      @csrf
      @method('PUT')
      <input type="hidden" name="order_id" id="modalOrderId">
      <input type="hidden" name="hall_id" id="modalHallId">
      <input type="hidden" name="slots" id="slotsInput">
      <input type="hidden" name="price" id="pricesInput">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">تعديل موعد الحجز</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label class="my-3">اختر اليوم الجديد:</label>
          <input type="text" id="modalNewDate" class="form-control" name="new_date" required>

            <label class="my-3">اختر عدد الساعات:</label>
            <div id="duration-box" class="row align-items-center row-cols-2 row-cols-md-5 g-2">
                <!-- يتم ملؤها بالـ JS -->
            </div>
            <input type="hidden" id="modalDuration" name="duration_hours">
            <div>
                <label class="my-3">اختر الوقت :</label>
                <div id="modal-time-slots" class="row align-items-center row-cols-2 row-cols-md-5 g-2"></div>
            </div>
        <div id="halls-box" style="display:none;">
  <label class="my-3">@lang('site.select hall')</label>
                       <div id="halls-list" class="sport_holls row align-items-center row-cols-md-5 g-2">
                        </div>
</div>
          <div id="productsContainer"></div>

          <div class="mt-3" id="bookingInfo"></div>
          <ul id="productsSummary"></ul>
          <p>الإجمالي: <span id="totalPrice">0</span> عماني</p>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn main-btn">حفظ التغيير</button>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection
@push('custom-js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let selectedSlots = [];
    let reservedSlots = [];
    let mySlots = [];
    let workingHours = [];
    let slotPrice = 0;
    let slotTotalPrice = 0;
    let currentSportType = "";
    let currentDuration = 0;
    let selectedDate = null;
    let clubId = null;
    let singlePrice = 0;
    let orderId = null;

    const productsContainer = document.getElementById('productsContainer');

    $(document).on("click", ".edit-order-btn", function () {
        let button = $(this);

        orderId = button.data("order-id");
        let orderDate = button.data("order-date");
        let duration = button.data("order-duration");
        let hallId = button.data("hall-id"); 
        clubId = button.data("club-id");
        let hallName = button.data("hall-name");
        currentSportType = button.data("sport-type");
        workingHours = button.data("working_hours") || [];

        slotPrice = parseFloat(button.data("hour-price")) || 0;
        slotTotalPrice = parseFloat(button.data("hall-price")) || 0;
        singlePrice = parseFloat(button.data("single-price")) || 0;

        // إعادة ضبط البيانات
        $("#pricesInput").val(singlePrice);
        $("#totalPrice").text(slotPrice);

        $("#modalOrderId").val(orderId);
        $("#modalHallId").val(hallId);
        $("#modalNewDate").val(orderDate);
        $("#duration-box").empty();
        $("#modal-time-slots").empty();
        $("#productsSummary").empty();

        mySlots = button.data("slots") || [];
        console.log(mySlots)
        $("#slotsInput").val(JSON.stringify(mySlots));
        currentDuration = 0;
            fetchAvailableHalls(orderDate, mySlots);
            $("#halls-box").show();
        //     let productsRaw=[];
        // if(this.getAttribute("data-products") == '[]'){
        //      productsRaw = this.getAttribute("data-club-products");
        // }else{
        //      productsRaw = this.getAttribute("data-products");
        // }
        // // products handling
        // let productsObj = [];
        // try {
        //     productsObj = JSON.parse(productsRaw);
        // } catch(e) {
        //     productsObj = [];
        // }
        // productsContainer.innerHTML = "";
        // if (productsObj && Object.keys(productsObj).length > 0) {
        //     Object.entries(productsObj).forEach(([id, product]) => {
        //         // product may be object or stringified object
        //         if (typeof product === 'string') product = JSON.parse(product);
        //         productsContainer.innerHTML += `
        //             <div class="input-group mb-3 mt-3">
        //                 <span class="input-group-text">${product.title ?? ''}</span>
        //                 <input type="hidden" name="products[${id}][title]" value="${product.title}">
        //                 <input type="hidden" name="products[${id}][price]" value="${product.price}">
        //                 <input type="number" 
        //                       class="form-control product-qty" 
        //                       name="products[${id}][qty]" 
        //                       min="0" 
        //                       value="${product.qty ?? 0}" 
        //                       data-title="${product.title}" 
        //                       data-price="${product.price}">
        //                 <span class="input-group-text">${product.price} ريال</span>
        //             </div>
        //         `;
        //     });
        // }


let clubProductsRaw = this.getAttribute("data-club-products") || '[]';
let orderProductsRaw = this.getAttribute("data-products") || '[]';

let clubProducts = [];
let orderProducts = [];

try { clubProducts = JSON.parse(clubProductsRaw); } catch(e){ clubProducts = []; }
try { orderProducts = JSON.parse(orderProductsRaw); } catch(e){ orderProducts = []; }

// خريطة الكميات من الحجز
let orderProductsMap = {};
orderProducts.forEach(p => {
    orderProductsMap[p.title] = p.qty || 0;
});

productsContainer.innerHTML = "";

clubProducts.forEach((product, index) => {
    if (typeof product === 'string') product = JSON.parse(product);
    console.log(product)
    // الكمية = من الحجز لو موجود، وإلا 0
    let qty = orderProductsMap[product.title] ?? 0;

    productsContainer.innerHTML += `
        <div class="input-group mb-3 mt-3">
            <span class="input-group-text">${product.title ?? ''}</span>
            <input type="hidden" name="products[${index}][title]" value="${product.title}">
            <input type="hidden" name="products[${index}][price]" value="${product.price}">
            <input type="number" 
                   class="form-control product-qty" 
                   name="products[${index}][qty]" 
                   min="0" 
                   value="${qty}" 
                   data-title="${product.title}" 
                   data-price="${product.price}">
            <span class="input-group-text">${product.price} ريال</span>
        </div>
    `;
});

        renderDurationRadios(duration, currentSportType);
        // fetch reserved slots for this date and this hall
        renderSlots(orderDate); // initial render with server provided mySlots/reservedSlots if any
        fetchReservedSlots(orderDate, hallId);

        let daysOff = [];
        $(`.dayoff-${orderId}`).each(function (i, obj) {
            if (obj.value === "off") {
                daysOff.push(Number(obj.name));
            }
        });

        // init flatpickr
        flatpickr("#modalNewDate", {
            dateFormat: "Y-m-d",
            disable: [
                function (date) {
                    return daysOff.includes(date.getDay());
                }
            ],
            minDate: "today",
            maxDate: new Date(
                new Date().getFullYear(),
                new Date().getMonth() + 2,
                new Date().getDate()
            ),
            onChange: function(selectedDates) {
                if (!selectedDates.length) return;
                let d = selectedDates[0];
                selectedDate = d.getFullYear() + "-" + 
                               ("0" + (d.getMonth() + 1)).slice(-2) + "-" + 
                               ("0" + d.getDate()).slice(-2);
                fetchReservedSlots(selectedDate, hallId);
            }
        });

    });

    function fetchAvailableHalls(date, slots, selectedHallId = null) {
        $.ajax({
            url: "{{ route('users.reservations.getAvailableHalls') }}",
            type: "GET",
            data: {
                date: date,
                slots: JSON.stringify(slots || []),
                sport_type: currentSportType,
                club_id: clubId,
                reservation_id:orderId
            },
            success: function(response) {
                renderHalls(response.halls, selectedHallId);
            }
        });
    }

    function fetchReservedSlots(date, hallId = null) {
        // accept date as Date object or string
        if (date instanceof Date) {
            date = date.toISOString().slice(0,10);
        }
        $.ajax({
            url: "{{ route('users.reservations.getReservedSlots') }}",
            type: "GET",
            data: {
                pending_vendor_id: clubId,
                date: date
            },
            success: function(response) {
                reservedSlots = response.reserved || [];
                mySlots = response.mine || [];
                renderSlots(date);
            }
        });
    }

    // function renderHalls(halls, selectedHallId = null) {
    //     $("#halls-box").show();
    //     let container = $("#halls-list");
    //     container.empty();

    //     halls.forEach(hall => {
    //         let disabled = hall.is_reserved ? "disabled" : "";
    //         let extraClass = hall.is_reserved ? "booked bg-secondary text-white" : "";
    //         let checked = hall.id == selectedHallId ? "checked" : "";

    //         container.append(`
    //             <div class="col">
    //                 <label class="${extraClass}">
    //                     <input type="radio" name="hall_id" value="${hall.id}" ${checked} ${disabled}>
    //                     <span>${hall.name}</span>
    //                 </label>
    //             </div>
    //         `);
    //     });

    //     $("input[name=hall_id]").on("change", function() {
    //         let hallId = $(this).val();
    //         let hall = halls.find(h => h.id == hallId);

    //         if(hall) {
    //             slotTotalPrice = hall.final_price; // from server
    //         }

    //         $("input[type=hidden][name=hall_id]").val(hallId);
    //         $("input[type=hidden][name=price]").val(slotTotalPrice);

    //         updateModal();
    //     });
    // }
function renderHalls(halls) {
  $("#halls-box").show();
  let container = $("#halls-list");
  container.empty();
  $(".book-now-btn").prop("disabled", true);

  halls.forEach(hall => {
    let disabled = "";
    let style = "";
    let hall_status = "";
    let checked="";
    if (hall.is_reserved && !hall.is_mine) {
      // محجوز من غيري → مقفولة
      disabled = "disabled";
      style = "style='background:#767676;color:var(--white)'";
      hall_status = "hall_disabled";
    } else if (hall.is_reserved && hall.is_mine) {
      // محجوز مني → مسموح أختاره مع تمييز اللون
      style = "style='color:#000'"; // أزرق أو أي لون مميز
      hall_status = "hall_mine";
      checked = "checked";
    }

    container.append(`
      <div class="col">
        <label class="${hall_status}">
          <input type="radio" name="hall_id" value="${hall.id}" ${disabled} ${checked}>
          <span ${style}>${hall.name}</span>
        </label>
      </div>
    `);
  });

  $("input[name=hall_id]").on("change", function() {
    let hallId = $(this).val();
    selectedHall = $(this).siblings("span").text();
    let hall = halls.find(h => h.id == hallId);

    if(hall) {
        slotPrice = hall.final_price; 
    }
    $("input[type=hidden][name=hall_id]").val(hallId);
    $("input[type=hidden][name=price]").val(slotPrice);

    console.log("Selected Hall: ", selectedHall, "Price:", slotPrice);
    $(".book-now-btn").prop("disabled", false);
            updateModal(slotPrice);

  });
}

    function renderDurationRadios(current, sportType) {
        let container = $("#duration-box");
        container.empty();

        let options = sportType === "football" ? [1, 2] : [1, 2, 3, 4];

        options.forEach(val => {
            container.append(`
                <div class="col">
                    <label class="me-3">
                        <input type="radio" name="duration" value="${val}" id="duration_${val}" ${val == current ? "checked" : ""}> 
                        <span>${val} ساعة</span>
                    </label>
                </div>
            `);
        });

        currentDuration = current || options[0];
        $("#modalDuration").val(currentDuration);
    }

    $(document).on("change", "input[name=duration]", function () {
        currentDuration = parseInt($(this).val());
        $("#modalDuration").val(currentDuration);
        selectedSlots = [];
        $("#modal-time-slots input[type=checkbox]").prop("checked", false);
        updateModal();
    });

    function renderSlots(date) {
        if (!date) return;
        // Ensure date string in YYYY-MM-DD
        let d;
        if (typeof date === 'string') {
            d = new Date(date + 'T00:00:00');
        } else {
            d = new Date(date);
        }

        let dayIndex = d.getDay();
        let days = ["sunday","monday","tuesday","wednesday","thursday","friday","saturday"];
        let dayName = days[dayIndex];
        let dayWork = workingHours.find(w => w.day === dayName && w.type === "periods");
        let nowOman = new Date().toLocaleString("en-US", { timeZone: "Asia/Muscat" });
        nowOman = new Date(nowOman);
    
        let currentHour = nowOman.getHours();
        let isToday = d.toDateString() === nowOman.toDateString();

        let slotsContainer = $("#modal-time-slots");
        slotsContainer.empty();

        if (dayWork) {
            // consider morning & evening if needed; currently using morning_from/evening_to
            let startHour = parseInt(dayWork.morning_from.split(":")[0]);
            let endHour   = parseInt(dayWork.evening_to.split(":")[0]) - 1; // end exclusive if necessary

            for(let h = startHour; h <= endHour; h++) {
                let timeLabel = `${("0"+h).slice(-2)}:00`;
    
                let isReserved = reservedSlots.includes(timeLabel); // كل القاعات مقفولة
                let isMine     = mySlots.includes(timeLabel);       // الحجز بتاعي
                let isPast     = isToday && h < currentHour;        // وقت فات
    console.log(isReserved)
                // disabled لو الوقت فات، أو لو كل القاعات محجوزة ومش الحجز بتاعي
                let disabledAttr = ((isReserved) || isPast) ? 'disabled' : '';
    
                // صاحب الحجز يبان checked (لكن مش مقفول لو هو نفسه)
                let checkedAttr = (isReserved && !isMine) ? 'checked' : '';
    
                // classes للتنسيق — ممكن تكون مركبة (مثلاً: booked-all + my-booking)
                let classes = [];
                if (isReserved) classes.push('booked');
                if (isMine) classes.push('my-booking');
                if (isPast) classes.push('past-time');
                let extraClass = classes.join(' ');
                // if (extraClass) extraClass += ' text-white';
    
                // title توضيحي عند hover
                let title = '';
                if (isPast) title = 'Time passed';
                else if (isReserved && isMine) title = 'All halls booked (you have a booking)';
                else if (isReserved) title = 'All halls booked';
                else if (isMine) title = 'Your booking';
                let formattedTime = formatTimeTo12Hour(timeLabel);
                slotsContainer.append(`
                  <div class="col">
                    <label class="time-slot ${extraClass}" title="${title}">
                      <input type="checkbox" value="${timeLabel}" ${disabledAttr} data-time="${timeLabel}" data-mine="${isMine ? 1 : 0}" ${isMine ? 'checked': ''}>
                      <span>${formattedTime}</span>
                    </label>
                  </div>
                `);
            }
        } else {
            slotsContainer.append(`<p class="text-danger">لا يوجد مواعيد متاحة لهذا اليوم</p>`);
        }
        updateModal();
    }

    $(document).on("change", "#modal-time-slots input[type=checkbox]", function () {
        if (!currentDuration) {
            alert("⚠️ من فضلك اختر عدد الساعات أولاً");
            $(this).prop("checked", false);
            return;
        }

        let time = $(this).val();
        // create contiguous selection starting from selected time
        let currentHour = parseInt(time.split(":")[0]);
        let candidate = [];
        let valid = true;

        for (let i = 0; i < currentDuration; i++) {
            let hour = currentHour + i;
            let slot = ("0" + hour).slice(-2) + ":00";

            // if slot element not found or disabled and not mine -> invalid
            let input = $(`#modal-time-slots input[value='${slot}']`);
            if (!input.length || input.prop("disabled")) {
                valid = false;
                break;
            }
            candidate.push(slot);
        }

        if (!valid) {
            alert(`⚠️ يجب اختيار ${currentDuration} ساعات متتالية ومتاحة`);
            // reset all
            $("#modal-time-slots input[type=checkbox]").prop("checked", false);
            selectedSlots = [];
            updateModal();
            return;
        }

        // mark them checked
        $("#modal-time-slots input[type=checkbox]").prop("checked", false);
        selectedSlots = [];
        candidate.forEach(s => {
            $(`#modal-time-slots input[value='${s}']`).prop("checked", true);
            selectedSlots.push(s);
        });

        updateModal();

        if (selectedSlots.length > 0) {
            $("#slotsInput").val(JSON.stringify(selectedSlots));
            fetchAvailableHalls($("#modalNewDate").val(), selectedSlots);
            $("#halls-box").show();
        }
    });

    function updateModal(hallSubtotal=0) {
        let list = $("#productsSummary");
        list.empty();

        let total = 0;

        // سعر الصالة
        //  hallSubtotal = 0;
        if (hallSubtotal === 0) {
            if (slotTotalPrice > 0) {
                hallSubtotal = parseFloat(slotTotalPrice);
            } else {
                hallSubtotal = parseFloat(currentDuration || 1) * parseFloat(singlePrice || 0);
            }
        } else {
            hallSubtotal = parseFloat(hallSubtotal) || 0;
        }
        list.append(`<li>سعر الملعب (${currentDuration} ساعة) = ${hallSubtotal.toFixed(2)} ريال</li>`);
        total += hallSubtotal;

        // سعر المنتجات
        $(".product-qty").each(function () {
            let qty = parseInt($(this).val()) || 0;
            if (qty > 0) {
                let title = $(this).data("title");
                let price = parseFloat($(this).data("price"));
                let subtotal = qty * price;
                list.append(`<li>${title} × ${qty} = ${subtotal.toFixed(2)} ريال</li>`);
                total += subtotal;
            }
        });
        // عرض الإجمالي
        $("#totalPrice").text(total.toFixed(2) + " ريال");
        // إدخال القيم في hidden inputs
        $("#pricesInput").val(hallSubtotal);
        // $("#slotsInput").val(JSON.stringify(mySlots));
        $("#modalDuration").val(currentDuration);
    }

    // helpers to keep inputs in sync
    $(document).on("input", ".product-qty", function () {
        updateModal();
    });

});
</script>
@endpush
