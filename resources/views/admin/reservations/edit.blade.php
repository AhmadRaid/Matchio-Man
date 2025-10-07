@extends('admin.index')
@section('content')
<style>
    #duration-box label,
#halls-list label,
#modal-time-slots label{
    width: 100%;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    color: var(--black);
    margin: 0;
}
#duration-box label input,
#halls-list label input,
#modal-time-slots label input {
    display: none;
}

#duration-box label span,
#halls-list label span,
#modal-time-slots label span {
    display: block;
    padding: 8px 12px;
    border-radius: 2px;
    font-weight: normal;
    transition: all .3s;
    cursor: pointer;
}
#halls-list label.hall_disabled,
#modal-time-slots label.booked,
#modal-time-slots label.booked span {
    cursor: not-allowed;
}
#modal-time-slots label.booked{
    border: 1px solid #767676;
}
#modal-time-slots label.booked span {
    background-color: #767676;
}

#modal-time-slots label span:before {
    display: none;
}
#duration-box label input:checked+span,
#halls-list label input:checked+span,
#modal-time-slots label input:checked+span {
    background-color: var(--secondary);
    color: var(--main);
    transition: all .3s;
}

#halls-list label.hall_disabled:after,
#halls-list label.hall_disabled:before{
    content: '';
    display: block;
    width: 100%;
    height: 1px;
    position: absolute;
    top: 46%;
    background: var(--white);
    transform: rotate(15deg);
}
#halls-list label.hall_disabled:after{
    transform: rotate(-15deg);
}
.slots-info {
    list-style: none;
    padding: 0;
    margin: 0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: .65rem;
    color: var(--black);
}

.slots-info li {
  margin-bottom: 6px;
  font-size: 14px;
}

.slot-shape {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  margin-left: 8px;
  border: 1px solid #ccc;
}

/* الألوان */
.slot-shape.available {
  background-color: var(--white);
}

.slot-shape.booked {
  background-color: #767676;
}

.slot-shape.selected {
  background-color: var(--secondary);
}


.sport_type{
    border-radius: 30px 30px 0px 0px;
    width: fit-content;
    margin: auto;
    overflow: hidden;
    border-bottom: unset;
}

.sport_type.nav-tabs .nav-link{
    padding: .85rem 3rem;
    color: var(--main);
    background: rgba(var(--mainOp), .07);
}
body.dark-theme .card.reservation,
body.dark-theme .sport_type.nav-tabs .nav-link {
    color: var(--white);
}
body.dark-theme .main-btn {
    background-color: var(--white) !important;
    color: var(--main) !important;
}

body.dark-theme #modal-time-slots label{
    color: #000;
}
.sport_type.nav-tabs .nav-link.active{
    background: var(--main);
    color: var(--white);
    border: unset !important;
    border-radius: 0 !important;
}
.sport_holls.nav-pills .nav-link{
    width: 40px;
    height: 40px;
    border-radius: 12px;
    padding: .5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--main);
    color: var(--main);
}

body.dark-theme .sport_holls.nav-pills .nav-link {
    border: 1px solid var(--white);
    color: var(--white);
}
.sport_holls.nav-pills .nav-link.active{
    background: var(--secondary) !important;
    border-color: var(--secondary) !important;
    color: var(--main) !important;
}

.flatpickr-calendar.inline {
    margin: 0;
    top: auto;
    padding: 0;
    width: 100%;
    border-radius: 10px;
    font-family: sans-serif;
}
.flatpickr-innerContainer {
    border-radius: 0 0 10px 10px;
    background: var(--main);
}

.numInputWrapper{
    display: none !important;
}
.flatpickr-months {
    background-color: var(--main);
    border-radius: 10px 10px 0 0;
}

.flatpickr-months .flatpickr-month {
    color: #fff;
    fill: #fff;
    height: 55px;
}
.flatpickr-current-month {
    padding: 12px 0 0 0; 
    height: 43px;
}
.flatpickr-months .flatpickr-prev-month,
.flatpickr-months .flatpickr-next-month {
    color: #fff;
    height: 45px;
    line-height: 35px;
}

.flatpickr-months .flatpickr-prev-month svg,
.flatpickr-months .flatpickr-next-month svg {
    fill: #fff;
}
span.flatpickr-weekday {
    border: 1px solid var(--main) !important;
    background: var(--main);
    color: var(--white) !important;
}

.flatpickr-current-month .numInputWrapper span.arrowUp:after {
    border-bottom-color: rgb(255 255 255 / 90%);
}

.flatpickr-current-month .numInputWrapper span.arrowDown:after {
    border-top-color: rgb(255 255 255 / 90%);
}

.flatpickr-current-month input.cur-year {
    color: #fff;
}



.flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover {
    cursor: not-allowed;
    color: rgb(255 255 255 / 25%);
    border: unset !important;
    /*border: 1px solid rgb(255 255 255 / 25%);*/
}
.flatpickr-weekdays {
    background: #FCFCFC;
    height: 40px;
    width: 100%;
}
span.flatpickr-weekday {
    border: 1px solid #ffffff;
    height: 40px;
    line-height: 40px;
    color: #2d2d2d;
    font-size: 15px;
}

.flatpickr-day {
    text-align: center;
    max-width: unset;
    width: 34px;
    height: 34px;
    margin: auto;
    border: 1px solid var(--white);
    background-color: transparent;
    border-radius: 50%;
    line-height: 32px;
    display: inline-block;
    color: var(--white);
    font-family: 'Rubik', sans-serif;
}

.flatpickr-day.selected {
    background: var(--secondary) !important;
    border-color: var(--secondary) !important;
    color: var(--main) !important;
}
.flatpickr-day:hover, .flatpickr-day.nextMonthDay:hover {
    background-color: var(--white);
    border-color: var(--white);
    color: var(--main);
}
.flatpickr-day.prevMonthDay,
.flatpickr-day.nextMonthDay{
    color: rgb(255 255 255 / 39%);
    border: 1px solid rgb(255 255 255 / 39%);
}
/*.flatpickr-day.today {*/
/*    background-color: #fcfcfc;*/
/*    border-color: #fcfcfc;*/
/*}*/
.flatpickr-rContainer,
.flatpickr-days {
    /*display: flex;*/
    width: 100%;
}
.dayContainer {
    width: 100%;
    padding-block: 2rem;
     min-width: unset; 
    max-width: unset;
    display: grid;
    gap: 8px;
    align-items: center;
    grid-template-columns: repeat(7, 1fr);
    background: url('{{ url('site') }}/images/line.svg') var(--main);
    background-size: cover;
}


</style>
    <div class="content-wrapper">
        <div class="container-fluid add-form-list">
            <div class="content-header">
                @include('admin.partials.breadcrumb')
            </div>
            <div class="content">
                @include('admin.reservations.reservation_upper_section',['reservation' => $reservation])
                
                <div class="card my-3">
                    <div class="card-header">
                        <h4 class="card-title">تعديل الحجز</h4>
                                                <p>نوع الرياضه: {{ __('main.pending_vendors.'.$reservation->hall?->sport_type) }}</p>

                    </div>
                    <div class="card-body">
                                <button type="hidden" class="btn btn-outline-warning btn-sm edit-order-btn"
                                         data-order-id="{{ $reservation->id }}"
                                        data-order-date="{{ $reservation->date_selected }}"
                                        data-order-duration="{{ $reservation->duration_hours }}"
                                        data-hall-id="{{ $reservation->hall_id }}"
                                        data-club-id="{{ $reservation->pending_vendor_id }}" data-has-products="{{ $reservation->pending_vendor?->supports_products}}"  data-club-products='@json($reservation->pending_vendor?->products)'
                                        data-hall-name="{{ $reservation->hall->name ?? '' }}"
                                        data-sport-type="{{ $reservation->hall->sport_type ?? '' }}"
                                        data-single-price="{{ $reservation->price ?? 0 }}"
                                        data-hall-price="{{ $reservation->duration_hours * $reservation->price ?? 0 }}"
                                        data-hour-price="{{ $reservation->grand_total ?? 0 }}"
                                        data-products='@json($reservation->products)'
                                        data-working_hours='@json($reservation->pending_vendor?->working_hours)'
                                        data-slots='{{$reservation->slots}}'> اضغط لتعديل الحجز
                                </button>
                                
                                
@foreach($reservation->pending_vendor->working_hours as $key => $days)          
  <input type="hidden" 
         class="dayoff-{{ $reservation->id }}" 
         value="{{ $days->type }}" 
         name="{{ days_trans($days->day) }}">
@endforeach


                        
    <form id="editOrderForm" method="POST" action="{{ route('reservations.updateResult') }}" class="d-none">
      @csrf
      @method('PUT')
            <input type="hidden" name="order_id" id="modalOrderId" value="{{$reservation->id}}">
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

            
             
                @include('admin.reservations.reservation_down_section',['reservation' => $reservation])

                <!-- reservation action -->
                <div class="reservation-action d-flex gap-4 justify-content-center">
                
                    <form method="DELETE" action="{{route('reservations.destroy',$reservation->id)}}">
                        @csrf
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
                
            </div>
        </div>
    </div>
    <!-- Page end  -->
@endsection
@push('custom-js')
<script type="text/javascript">
$(document).ready(function () {
        $('#assign_to').on('change', function () {
            const selectedValue = $(this).val(); 
            const reservationId = "{{$reservation->id}}"; 
            if (selectedValue) {
                $.ajax({
                    url: '{{ route("reservations.updateAssignTo") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        assign_to: selectedValue,
                        reservation_id: reservationId 
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        alert('An error occurred while updating the reservation assignment.');
                    }
                });
            }
        });

    
        $('#client_options').on('change', function () {
            const selectedValue = $(this).val(); 
            const userId = '{{ $reservation->user_id ?? null }}'; 

            if (!selectedValue) return;

            if (selectedValue === "1") {
                window.location.href = 
                '{{ route("users.show", ":id") }}'.replace(':id', userId) +'?account_type=users';
            } else if (selectedValue === "2") {
                if (confirm("هل تريد حظر العميل؟")) {
                    $.ajax({
                        url: '{{ route("users.block") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: userId
                        },
                        success: function (response) {
                            if (response.success) {
                                toastr.success(response.message);
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function (xhr) {
                            console.error(xhr.responseText);
                            alert('حدث خطأ أثناء الحظر.');
                        }
                    });
                }
            } else if (selectedValue === "3") {
                $.ajax({
                    url: '{{ route("users.copyReviewLink") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        user_id: userId
                    },
                    success: function (response) {
                        if (response.success && response.link) {
                            const tempInput = document.createElement('input');
                            tempInput.value = response.link;
                            document.body.appendChild(tempInput);
                            tempInput.select();
                            document.execCommand('copy');
                            document.body.removeChild(tempInput);

                            alert('تم نسخ رابط التقييم بنجاح.');
                        } else {
                            alert('فشل في إنشاء رابط التقييم.');
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        alert('حدث خطأ أثناء نسخ الرابط.');
                    }
                });
            }
        });
    
    });
$('#body').summernote({
        height: 200,
    });
</script>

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
 function formatTimeTo12Hour(time) {
        // نفترض time = "13:00"
        let [hour, minute] = time.split(":").map(Number);
        let period = hour >= 12 ? "PM" : "AM";
        hour = hour % 12 || 12; // تحويل 0 -> 12
        return `${hour}:${minute.toString().padStart(2, '0')} ${period}`;
    }
    const productsContainer = document.getElementById('productsContainer');

    $(document).on("click", ".edit-order-btn", function () {
        let button = $(this);
        $('#editOrderForm').removeClass('d-none');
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
        // products handling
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
                date: date,
                orderId: orderId,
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