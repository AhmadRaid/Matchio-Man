 @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<style>
.booking_info{
    color: #676767;
    margin-block: 10px;
}
.past-time{
        background: #767676; 
        color: var(--white) !important;
    }
</style>

<ul class="nav nav-tabs justify-content-center mt-4 sport_type">
  @if($product->football_halls_count && $product->halls()->where('sport_type', 'football')->count() > 0)
  <li class="nav-item">
    <a class="nav-link {{ $type === 'football' ? 'active' : '' }}" aria-current="page" href="{{ route('product-single', [\Illuminate\Support\Str::slug($product->club_name),'type' =>'football']) }}">@lang('site.football')</a>
  </li>
  @endif
  @if($product->paddle_halls_count && $product->halls()->where('sport_type', 'paddle')->count() > 0)
  <li class="nav-item">
    <a class="nav-link {{ $type === 'paddle' ? 'active' : '' }}" href="{{ route('product-single', [\Illuminate\Support\Str::slug($product->club_name),'type' => 'paddle']) }}">@lang('site.paddle')</a>
  </li>
  @endif
</ul>

<div class="card reservation">

                      @foreach($product->working_hours as $key => $days)          
                      <input type="hidden" class="dayoff" value="{{$days->type}}" name="{{days_trans($days->day)}}">
                      @endforeach
                       
                      @foreach($product->halls->where('sport_type',$type) as $hall)
          
                          @if($court == $hall->id)
                            <form action="{{ route('users.reservations.store') }}" method="POST">
                                @csrf
                                <input type="hidden" id="productsInput" name="products">
                                <input type="hidden" name="current_hall_id" value="{{ $hall->id }}">
                                <input type="hidden" name="hall_id" value="{{ $hall->pending_vendor_id }}">
                                <input type="hidden" name="pending_vendor_id" value="{{ $product->id }}">
                                <input type="hidden" name="price" value="{{ $hall->final_price }}">
                                <input type="hidden" name="slots" id="slotsInput">
                    @if($hall->activeDiscount)
                                <input type="hidden" name="discount_type" value="{{$hall->activeDiscount?->discount_type}}">
                                <input type="hidden" name="discount_value" value="{{$hall->activeDiscount?->discount_value}}">
                    @endif
                                <div class="booking-box py-4">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="form-group">
                                            <h5 class="mb-3 px-2 px-md-0">@lang('site.select date')</h5>
                                            <input type="text" name="date_selected" class="form-control d-none" id="Mydate">
                                        </div>
                                            
                                        </div>
                                        <div id="duration-box" class="mt-3" style="display:none;">
                                          <h5 class="mb-3">@lang('site.select time')</h5>
                                          <div class="row align-items-center row-cols-2 row-cols-md-5 g-2">
                                              <div class="col">
                                                <label class="me-3">
                                            <input type="radio" name="duration" value="1"> 
                                            <span>@lang('site.hour')</span>
                                          </label>
                                                  
                                              </div>
                                              <div class="col">
                                                <label>
                                            <input type="radio" name="duration" value="2"> 
                                            <span> @lang('site.hour two')</span>
                                          </label>
                                                  
                                              </div>
                                              @if($type == 'paddle')
                                              
                                              <div class="col">
                                                <label>
                                            <input type="radio" name="duration" value="3"> 
                                            <span> @lang('site.hour three')</span>
                                          </label>
                                                  
                                              </div>
                                              <div class="col">
                                                <label>
                                            <input type="radio" name="duration" value="4"> 
                                            <span> @lang('site.hour four')</span>
                                          </label>
                                                  
                                              </div>
                                              @endif
                                          </div>
                                        </div>
                                        
                                        <div id="time-slots-box" style="display:none;">
                                          <h5 class="mb-3">@lang('site.select hour')</h5>
                                          <div class="av-times row row-cols-3 row-cols-md-5 g-2 mb-3" id="time-slots"></div>
                                        </div>

                                    </div>


                                </div>
                            </form>
                        @endif

                      @endforeach

</div>
<div class="modal fade" id="slotsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">@lang('site.select hour')</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul class="slots-info">
          <li class="d-flex align-items-center">
            <div class="slot-shape available"></div>
            <span>@lang('site.available')</span>
          </li>
          <li class="d-flex align-items-center">
            <div class="slot-shape booked"></div>
            <span>@lang('site.reserved')</span>
          </li>
          <li class="d-flex align-items-center">
            <div class="slot-shape selected"></div>
            <span>@lang('site.selected')</span>
          </li>
        </ul>  
        <div class="row row-cols-3 row-cols-md-5 g-2 mb-3" id="modal-time-slots"></div>
        
        <div id="halls-box" style="display:none;">
  <h5 class="mb-3">@lang('site.select hall')</h5>
                       <div id="halls-list" class="sport_holls row align-items-center row-cols-md-5 g-2">
                        </div>
</div>

                                    <input type="hidden" name="start_time" id="selected-time">
    
                                    <div class="col-md-6 m-auto mt-5">
                                        @if(auth('web')->check())
                                            <button type="button" class="main-btn book-btn w-100 book-now-btn" id="openConfirmModal">
                                                @lang('site.book now')
                                            </button>

                                        @else
                                            <button type="button" class="main-btn book-btn w-100" data-bs-toggle="modal" data-bs-target="#loginModal">
                                                @lang('site.book now')
                                            </button>
                                        @endif

                                    </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">@lang('site.confirm reservation')</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
        <div class="modal-body">
            <div id="bookingInfo"></div>
            <div class="booking_info d-flex align-items-center">
                <span>
                  @lang('site.time'):
                </span> 
                <ul id="slotList"></ul>
            </div>
            <hr/>
            @if($product->supports_products == 1)
            <div class="booking_info">
                <!--<h6 class="mt-3">@lang('site.adds'):</h6>-->
                <div class="mt-3">
                    <label class="fw-bold mb-2">@lang('site.add products')</label>
                    @foreach(\App\Models\Category::get() as $cat)
                    <div class="input-group mb-3">
                        <span class="input-group-text">{{ $cat->title }}</span>
                        <input type="hidden" name="products[{{ $cat->id }}][title]" value="{{ $cat->title }}">
                        <input type="hidden" name="products[{{ $cat->id }}][price]" value="{{ $cat->price }}">
        
                        <input type="number"
                               class="form-control product-qty font_num"
                               name="products[{{ $cat->id }}][qty]"
                               data-price="{{ $cat->price }}"
                               data-title="{{ $cat->title }}"
                               min="0" value="{{ old('products.'.$cat->id.'.qty', 0) }}">
                        <span class="input-group-text"> <span class="font_num">{{ $cat->price }}</span> @lang('main.riyal')</span>
                    </div>
                    @endforeach
                    <!--<div class="row">-->
                    <!--        <div class="col-md-4 mb-3">-->
                    <!--            <label class="form-label d-block">{{ $cat->title }} - {{ $cat->price }} @lang('main.riyal')</label>-->
                    <!--            <input type="hidden" name="products[{{ $cat->id }}][title]" value="{{ $cat->title }}">-->
                    <!--            <input type="hidden" name="products[{{ $cat->id }}][price]" value="{{ $cat->price }}">-->
                
                    <!--            <input type="number"-->
                    <!--                   class="form-control product-qty"-->
                    <!--                   name="products[{{ $cat->id }}][qty]"-->
                    <!--                   data-price="{{ $cat->price }}"-->
                    <!--                   data-title="{{ $cat->title }}"-->
                    <!--                   min="0" value="{{ old('products.'.$cat->id.'.qty', 0) }}">-->
                    <!--        </div>-->
                    <!--</div>-->
                </div>
            </div>
            <hr/>
            @endif
            
            <ul id="productsSummary" class="booking_info"></ul>
        
            <p class="booking_info">@lang('site.grand total'): <span id="totalPrice" class="font_num">0</span> ريال</p>
            <hr/>
            <div class="payment_method booking_info" id="paymentMethods"></div>
            <hr/>
            <div class="notes booking_info">
                <ul>
                    <li class="mb-2">
                        
                        <label class="fw-bold mb-2">الشروط والاحكام</label>
                        <p class="mb-2">برجاء الالتزام بالحضور في الوقت المحدد ⁠ودفع الحجز</p>
                    </li>
                    <li>
                        <label class="fw-bold mb-2">
                            سياسة التعديل والإلغاء
                            
                        </label>
                        <p>
يمكنك تعديل أو إلغاء الحجز في أي وقت، باستثناء آخر ساعتين قبل موعد الحجز، حيث لا يُسمح بالتعديل أو الإلغاء إلا عبر إرسال طلب خاص
                        </p>
                    </li>   
                </ul>
            </div>
        </div>
        
      <div class="modal-footer">
        <!--<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">رجوع</button>-->
        <button type="submit" class="main-btn w-100" id="confirmReservationBtn">@lang('site.confirm')</button>
      </div>
    </div>
  </div>
</div>

@push('custom-js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
<!-- ملف اللغة العربية -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>
<script>
let selectedStadium = "{{$product->club_name}}"; // اسم النادي/الملعب من الباك
let selectedHall = null;
let selectedDate = null;
  let daysOff = [];
  $('.dayoff').each(function(i, obj) {
      if(obj.value === 'off') {
          daysOff.push(parseInt(obj.name));
      }
  });

  let workingHours = @json($product->working_hours);
  let slotPrice = {{ $court ? $product->halls->where('id',$court)->first()->final_price : 0 }};
  console.log(slotPrice)
  let selectedSlots = [];
  let reservedSlots = [];  
  let mySlots = [];        

  {{--function toggleReserveButton() {
      if ($("#time-slots input[type=checkbox]").length === 0 || selectedSlots.length === 0) {
          $(".book-now-btn").prop("disabled", true);
      } else {
          $(".book-now-btn").prop("disabled", false);
      }
  }--}}

{{--function renderSlots(date) {
    if(!date) return;

    let dayIndex = date.getDay();
    let days = ["sunday","monday","tuesday","wednesday","thursday","friday","saturday"];
    let dayName = days[dayIndex];
    let dayWork = workingHours.find(w => w.day === dayName && w.type === 'periods');

    let slotsContainer = $("#modal-time-slots");
    slotsContainer.empty();

    if(dayWork) {
        let startHour = parseInt(dayWork.morning_from.split(':')[0]);
        let endHour   = parseInt(dayWork.evening_to.split(':')[0]);

        for(let h = startHour; h < endHour; h++) {
            let timeLabel = `${("0"+h).slice(-2)}:00`;

            let isReserved = reservedSlots.includes(timeLabel);
            let isMine     = mySlots.includes(timeLabel);

            // let disabledAttr = isReserved ? 'disabled' : '';
            let extraClass   = isReserved ? 'bg-secondary text-white' : '';
            if(isMine){
                // disabledAttr = 'disabled';
                extraClass = 'booked text-white';
            }
            slotsContainer.append(`
                <div class="col">
                  <label class="time-slot ${extraClass}">
                    <input type="checkbox" value="${timeLabel}" >
                    <span>${timeLabel}</span>
                  </label>
                </div>
            `);
        }
    } else {
        slotsContainer.append(`<p class="text-danger">لا يوجد مواعيد متاحة لهذا اليوم</p>`);
    }
}--}}
function fetchReservedSlots(date, isModal = false) {
    $.ajax({
        url: "{{ route('users.reservations.getReservedSlots') }}",
        type: "GET",
        data: {
            // hall_id: $("input[name=current_hall_id]").val(),
            pending_vendor_id: $("input[name=pending_vendor_id]").val(),
            date: date.toLocaleDateString('en-CA')
        },
        success: function(response) {
            console.log(response)
            reservedSlots = response.reserved || [];
            mySlots = response.mine || [];
            renderSlots(date, isModal);
        }
    });
}

// function renderSlots(date, isModal = false) {
//     if(!date) return;

//     let dayIndex = date.getDay();
//     let days = ["sunday","monday","tuesday","wednesday","thursday","friday","saturday"];
//     let dayName = days[dayIndex];
//     let dayWork = workingHours.find(w => w.day === dayName && w.type === 'periods');
// console.log(dayWork)

//     let slotsContainer = isModal ? $("#modal-time-slots") : $("#time-slots");
//     slotsContainer.empty();

//     if(dayWork) {
//     let startHour = parseInt(dayWork.morning_from.split(':')[0]);
//     let endHour   = parseInt(dayWork.evening_to.split(':')[0]);

//     // الوقت الحالي بتوقيت عمان
//     let nowOman = new Date().toLocaleString("en-US", { timeZone: "Asia/Muscat" });
//     nowOman = new Date(nowOman);

//     let currentHour = nowOman.getHours();
//     let isToday = date.toDateString() === nowOman.toDateString();

//     for(let h = startHour; h <= endHour; h++) {
//         let timeLabel = `${("0"+h).slice(-2)}:00`;

//         let isReserved = reservedSlots.includes(timeLabel);
//         let isMine     = mySlots.includes(timeLabel);

//         // ✅ الشرط الجديد: لو الوقت أقل من الحالي والنهارده → ممنوع
//         let isPast = isToday && h < currentHour;

//         let disabledAttr = (isReserved || isMine || isPast) ? 'disabled' : '';
//         let extraClass   = (isReserved || isMine || isPast) ? 'booked text-white' : '';

//         slotsContainer.append(`
//           <div class="col">
//             <label class="time-slot ${extraClass}">
//               <input type="checkbox" value="${timeLabel}" ${disabledAttr}>
//               <span>${timeLabel}</span>
//             </label>
//           </div>
//         `);
//     }
// }
//  else {
//         slotsContainer.append(`<p class="text-danger">لا يوجد مواعيد متاحة لهذا اليوم</p>`);
//     }
// }


function renderSlots(date, isModal = false) {
    if(!date) return;

    let dayIndex = date.getDay();
    let days = ["sunday","monday","tuesday","wednesday","thursday","friday","saturday"];
    let dayName = days[dayIndex];
    let dayWork = workingHours.find(w => w.day === dayName && w.type === 'periods');

    let slotsContainer = isModal ? $("#modal-time-slots") : $("#time-slots");
    slotsContainer.empty();

    if(dayWork) {
        let startHour = parseInt(dayWork.morning_from.split(':')[0]);
        let endHour   = parseInt(dayWork.evening_to.split(':')[0]);

        // الوقت الحالي بتوقيت عمان
        let nowOman = new Date().toLocaleString("en-US", { timeZone: "Asia/Muscat" });
        nowOman = new Date(nowOman);

        let currentHour = nowOman.getHours();
        let isToday = date.toDateString() === nowOman.toDateString();

        for(let h = startHour; h <= endHour; h++) {
            let timeLabel = `${("0"+h).slice(-2)}:00`;

            let isReserved = reservedSlots.includes(timeLabel); // كل القاعات مقفولة
            let isMine     = mySlots.includes(timeLabel);       // الحجز بتاعي
            let isPast     = isToday && h < currentHour;        // وقت فات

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
                  <input type="checkbox" value="${timeLabel}" ${disabledAttr} data-time="${timeLabel}" data-mine="${isMine ? 1 : 0}">
                  <span>${formattedTime}</span>
                </label>
              </div>
            `);
        }
    } else {
        slotsContainer.append(`<p class="text-danger">لا يوجد مواعيد متاحة لهذا اليوم</p>`);
    }
}

let today = new Date();
let isDayOff = daysOff.includes(today.getDay());

let fp = $("#Mydate").flatpickr({
    inline: true,
    locale: "ar",
    disable: [
        function(date) {
            return (daysOff.includes(date.getDay()));
        }
    ],
    minDate: "today",
    // maxDate: new Date(
    //     new Date().getFullYear(),
    //     new Date().getMonth() + 2,
    //     new Date(new Date().getFullYear(), new Date().getMonth() + 2, 0).getDate()
    // ),
    maxDate: new Date(
        new Date().getFullYear(),
        new Date().getMonth() + 2,
        new Date().getDate()
    ),
    defaultDate: isDayOff ? null : "today", 
    onChange: function(selectedDates) {
        if (!selectedDates.length) return;
        selectedDate = selectedDates[0].toLocaleDateString('en-EG'); // خزن التاريخ
        $("#duration-box").show();  
        $("#time-slots-box").hide(); 
        $("#halls-box").hide(); 
        selectedSlots = [];
        $("input[name=duration]").prop("checked", false); 
    },
    onReady: function(selectedDates, dateStr, instance) {
        if (!isDayOff) {
            instance.setDate(new Date(), true);
            let yearElement = instance.calendarContainer.querySelector(".numInputWrapper");
            if (yearElement) {
                yearElement.style.display = "none";
            }
        }
    }
});

$(document).on("change", "input[name=duration]", function() {
    let date = fp.selectedDates[0];
    if (!date) return;

    fetchReservedSlots(date, true);
    $("#slotsModal").modal("show");
});



  fetchReservedSlots(new Date());
$(document).on("change", "#modal-time-slots input[type=checkbox]", function() {
    let duration = parseInt($("input[name=duration]:checked").val());
    let time = $(this).val();

    $("#modal-time-slots input[type=checkbox]").prop("checked", false);
    selectedSlots = [];

    let currentHour = parseInt(time.split(":")[0]);
    let valid = true;

    for (let i = 0; i < duration; i++) {
        let hour = currentHour + i;
        let slot = ("0" + hour).slice(-2) + ":00";

        if (reservedSlots.includes(slot)) {
            valid = false;
            break;
        }

        let input = $(`#modal-time-slots input[value='${slot}']`);
        if (input.length && !input.prop("disabled")) {
            input.prop("checked", true);
            selectedSlots.push(slot);
        } else {
            valid = false;
            break;
        }
        if (selectedSlots.length === 0) {
            $("#book-now-btn").prop("disabled", true);
        } else {
            $("#book-now-btn").prop("disabled", false);
        }

    }

    if (!valid || selectedSlots.length !== duration) {
        alert("⚠️ لا يمكن حجز " + duration + " ساعات متتالية لأن بعض الأوقات محجوزة مسبقًا.");
        $("#modal-time-slots input[type=checkbox]").prop("checked", false);
        selectedSlots = [];
    }

    updateModal();
    // toggleReserveButton();

    if (selectedSlots.length > 0) {
        fetchAvailableHalls($("#Mydate").val(), selectedSlots);
        $("#halls-box").show();
    }
});
function fetchAvailableHalls(date, slots) {
  $.ajax({
    url: "{{ route('users.reservations.getAvailableHalls') }}",
    type: "GET",
    data: {
      date: date,
      slots: slots,
      sport_type: "{{ $type }}",
      club_id: "{{$product->id}}"
    },
    success: function(response) {
      renderHalls(response.halls);
    }
  });
}

function renderHalls(halls) {
  $("#halls-box").show();
  let container = $("#halls-list");
  container.empty();
  $(".book-now-btn").prop("disabled", true);

  halls.forEach(hall => {
    let disabled = hall.is_reserved ? "disabled" : "";
    let style = hall.is_reserved ? "style='background:#767676;color:var(--white)'" : "";
    let hall_status = hall.is_reserved ? "hall_disabled" : "";
    container.append(`
      <div class="col">
        <label class="${hall_status}">
          <input type="radio" name="hall_id" value="${hall.id}" ${disabled}>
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
});


}
$(document).on('input', '.product-qty', function () {
    updateModal();
});

$("#openConfirmModal").on("click", function () {
    let hasSlot = $("#modal-time-slots input[type=checkbox]:checked").length > 0;
    let hasHall = $("#halls-list input[type=radio]:checked").length > 0;
    if (hasSlot && hasHall) {
        updateModal(); 
        let modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        modal.show();
    } else {
        alert("من فضلك اختر على الأقل موعد واحد وصالة واحدة.");
    }
});

$("#confirmReservationBtn").on("click", function() {
        let productsData = [];

    $(".product-qty").each(function () {
        let qty = parseInt($(this).val()) || 0;
        if (qty > 0) {
            let title = $(this).data("title") || $(this).closest('.col-md-4').find("input[name$='[title]']").val();
            let price = parseFloat($(this).data("price")) || 0;

            productsData.push({
                title: title,
                price: price,
                qty: qty
            });
        }
    });

    $("#productsInput").val(JSON.stringify(productsData));

    $("form")[0].submit(); 
});

function updateModal() {
    let list = $("#slotList");
    let total = 0;
    list.empty();
    $("#bookingInfo").html(`
        <p class="booking_info"><span>الملعب:</span> ${selectedStadium ?? "غير محدد"}</p>
        <p class="booking_info"><span>ملعب:</span> <span class="font_num"> ${selectedHall ?? "غير محددة"}</span></p>
        <p class="booking_info"><span>التاريخ:</span> <span class="font_num"> ${selectedDate ?? "غير محدد"}</span></p>
    `);

    if (selectedSlots.length > 0) {
        let sortedSlots = [...selectedSlots].sort();

        let startTime = formatTimeTo12Hour(sortedSlots[0]);
        let endTime = formatTimeTo12Hour(getNextHour(sortedSlots[sortedSlots.length - 1])); // نهاية آخر ساعة
        let duration = sortedSlots.length;
        let totalPriceSlot = duration * Number(slotPrice);

        list.html(`
            <li>من (<span class="font_num">${startTime}</span> - <span class="font_num">${endTime}</span>) = <span class="font_num">${totalPriceSlot}</span> ريال</li>
        `);

        total += totalPriceSlot;
    }
    let productsList = $("#productsSummary");
    productsList.empty();

    $(".product-qty").each(function () {
        let qty = parseInt($(this).val()) || 0;

        let title = $(this).data("title") || $(this).closest('.col-md-4').find("input[name$='[title]']").val();
        let price = parseFloat($(this).data("price"));
        if (isNaN(price)) {
            price = parseFloat($(this).closest('.col-md-4').find("input[name$='[price]']").val()) || 0;
        }

        if (qty > 0) {
            let subtotal = qty * price;
            productsList.append(`<li>${title} × ${qty} = ${subtotal.toFixed(2)} ريال</li>`);
            total += subtotal;
        }
    });
    $("#totalPrice").text(Number(total.toFixed(2)));
    $("#slotsInput").val(JSON.stringify(selectedSlots));

    $("#paymentMethods").html(`
        <input type="radio" checked name="payment_method" value="cash">
          الدفع يكون عند الوصول (كاش - فيزا) 
    `);
}
function getNextHour(time) {
    let [hour, minute] = time.split(":").map(Number);
    hour += 1;
    if (hour < 10) hour = "0" + hour;
    return `${hour}:${minute.toString().padStart(2, "0")}`;
}


  
</script>

@endpush