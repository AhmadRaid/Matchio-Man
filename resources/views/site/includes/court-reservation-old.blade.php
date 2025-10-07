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
    .av-times {
    text-align: center;
    /*background-color: #fff;*/
    border-radius: 10px;
    /*padding: 15px 15px 5px;*/
}

/*.av-times label {*/
/*    margin: 0 0 10px 6px;*/
/*}*/
.av-times label{
    width: 100%;
    text-align: center;
}
.av-times label input {
    display: none;
}

.av-times label span {
    background-color: #ededed;
    display: block;
    padding: 2px 10px;
    border-radius: 2px;
    transition: all .3s;
    cursor: pointer;
}

.av-times label.booked,
.av-times label.booked span {
    cursor: not-allowed;
}
.av-times label.booked{
    border: 1px solid #ebc7c7;
}
.av-times label.booked span {
    background-color: #e3c2c2;
}

.av-times label span:before {
    display: none;
}

.av-times label input:checked+span {
    background-color: rgba(var(--mainOp),.35);
    color: var(--main);
    transition: all .3s;
}

.slots-info {
  list-style: none;
  padding: 0;
  margin: 0;
  padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.slots-info li {
  margin-bottom: 6px;
  font-size: 14px;
}

.slot-shape {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  margin-left: 8px; /* عشان الكتابة تيجي بعد المربع */
}

/* الألوان */
.slot-shape.available {
  background-color: #ededed;
}

.slot-shape.booked {
  background-color: #e3c2c2;
}

.slot-shape.selected {
  background-color: rgba(var(--mainOp),.35);
}


.sport_type{
    border-radius: 30px 30px 0px 0px;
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

body.dark-theme .av-times label{
    color: #000;
}
.sport_type.nav-tabs .nav-link.active{
    background: var(--main);
    color: var(--white);
    border: unset !important;
    border-radius: 0 !important;
}
.sport_holls.nav-pills .nav-link{
    border-radius: 70px;
    padding: .5rem 1.25rem;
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
     padding: 0px 0 0 0; 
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


.flatpickr-current-month .numInputWrapper span.arrowUp:after {
    border-bottom-color: rgb(255 255 255 / 90%);
}

.flatpickr-current-month .numInputWrapper span.arrowDown:after {
    border-top-color: rgb(255 255 255 / 90%);
}

.flatpickr-current-month input.cur-year {
    color: #fff;
}


.flatpickr-weekdays {
    background: #FCFCFC;
    height: 40px;
}

span.flatpickr-weekday {
    border: 1px solid #ffffff;
    height: 40px;
    line-height: 40px;
    color: #2d2d2d;
    font-size: 15px;
}

.flatpickr-day {
    width: 40px;
    background-color: #fcfcfc;
    border-radius: 50%;
    height: 40px;
    line-height: 40px;
    display: inline-block;
    border: 1px solid #fff;
}
.flatpickr-day.selected{
    background-color: var(--main);
}
.flatpickr-day.today {
    background-color: #fcfcfc;
    border-color: #fcfcfc;
}

</style>

<ul class="nav nav-tabs mt-4 sport_type">
  @if($product->football_halls_count)
  <li class="nav-item">
    <a class="nav-link {{ request('type') === 'football' ? 'active' : '' }}" aria-current="page" href="{{ request()->fullUrlWithQuery(['type' => 'football']) }}">Football</a>
  </li>
  @endif
  @if($product->paddle_halls_count)
  <li class="nav-item">
    <a class="nav-link {{ request('type') === 'paddle' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => 'paddle']) }}">paddle</a>
  </li>
  @endif
</ul>

<div class="card reservation" style="border-start-start-radius: 0">
 @if(request('type') === 'football' && $product->football_halls_count)
                      
                      @foreach($product->working_hours as $key => $days)          
                      <input type="hidden" class="dayoff" value="{{$days->type}}" name="{{days_trans($days->day)}}">
                      @endforeach
                      
                        <ul class="sport_holls nav gap-2 nav-pills">
                          @foreach($product->halls->where('sport_type','football') as $hall)
                          <li class="nav-item">
                            <a class="nav-link {{ request('court') == $hall->id ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => 'football','court' => $hall->id]) }}">
                                {{ $hall->name }} 
                                <small>
                                ({{ $hall->final_price }} ريال/ساعة)
                                </small>
                            </a>
                          </li>
                          @endforeach
                        </ul>
                      @foreach($product->halls->where('sport_type','football') as $hall)
          
                          @if(request('court') == $hall->id)
                            <form action="{{ route('users.reservations.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="hall_id" value="{{ $hall->id }}">
                                <input type="hidden" name="pending_vendor_id" value="{{ $product->id }}">
                                <input type="hidden" name="price" value="{{ $hall->final_price }}">
                                <input type="hidden" name="slots" id="slotsInput">

                                <div class="booking-box py-4">
                                    <div class="row g-3">
                                        <div class="col">
                                            <div class="form-group">
                                            <h5 class="mb-3">اختار التاريخ</h5>
                                            <input type="text" name="date_selected" class="form-control mb-2" id="Mydate">
                                        </div>
                                            
                                        </div>
                                        <div class="col">
                                            <div class="form-group h-100" id="time-slots-box" style="display:none;">
                                                <h5 class="mb-3"> اختار الوقت</h5>
                                                <div class="av-times row row-cols-3 g-2 mb-3" id="time-slots">
                                                    
                                                </div>
                                                <ul class="slots-info">
                                                  <li class="d-flex align-items-center">
                                                    <div class="slot-shape available"></div>
                                                    <span>متاح</span>
                                                  </li>
                                                  <li class="d-flex align-items-center">
                                                    <div class="slot-shape booked"></div>
                                                    <span>محجوز</span>
                                                  </li>
                                                  <li class="d-flex align-items-center">
                                                    <div class="slot-shape selected"></div>
                                                    <span>مختار</span>
                                                  </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>


                                    <input type="hidden" name="start_time" id="selected-time">

                                    <div class="col-md-6 m-auto mt-5">
                                        @if(auth('web')->check())
                                            <button type="submit" class="main-btn book-btn w-100 book-now-btn" disabled>
                                                احجز الآن
                                            </button>
                                        @else
                                            <button type="button" class="main-btn book-btn w-100" data-bs-toggle="modal" data-bs-target="#loginModal">
                                                احجز الآن
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </form>
                        @endif

                      @endforeach
                  @endif



 @if(request('type') === 'paddle' && $product->paddle_halls_count)      
                      
                      @foreach($product->working_hours as $key => $days)          
                      <input type="hidden" class="dayoff" value="{{$days->type}}" name="{{days_trans($days->day)}}">
                      @endforeach
                      
                      <ul class="sport_holls nav gap-2 nav-pills">
                          @foreach($product->halls->where('sport_type','paddle') as $hall)
                          <li class="nav-item">
                            <a class="nav-link {{ request('court') == $hall->id ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => 'paddle','court' => $hall->id]) }}">{{ $hall->name }} 
                            <small>
                                ({{ $hall->final_price }} ريال/ساعة)
                                </small>
                            </a>
                          </li>
                          @endforeach
                        </ul>
                      @foreach($product->halls->where('sport_type','paddle') as $hall)
                       
                          @if(request('court') == $hall->id)
                              <form action="{{ route('users.reservations.store') }}" method="POST">
                                  @csrf
                                  <input type="hidden" name="hall_id" value="{{ $hall->id }}">
                                  <input type="hidden" name="pending_vendor_id" value="{{ $product->id }}">
                                  <input type="hidden" name="price" value="{{ $hall->final_price }}">
                                  <input type="hidden" name="slots" id="slotsInput">

                                  <div class="booking-box py-3">
                                      <div class="row g-3">
                                        <div class="col">
                                            <div class="form-group">
                                          <h5 class="mb-3">اختار التاريخ</h5>
                                          <input type="text" name="date_selected" class="form-control mb-3" id="Mydate">
                                      </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group mt-3" id="time-slots-box" style="display:none;">
                                          <h5 class="mb-3"> اختار الوقت</h5>
                                          <div class="av-times row row-cols-3 g-2 mb-3" id="time-slots">
                                              
                                          </div>
                                          <ul class="slots-info">
                                              <li class="d-flex align-items-center">
                                                <div class="slot-shape available"></div>
                                                <span>متاح</span>
                                              </li>
                                              <li class="d-flex align-items-center">
                                                <div class="slot-shape booked"></div>
                                                <span>محجوز</span>
                                              </li>
                                              <li class="d-flex align-items-center">
                                                <div class="slot-shape selected"></div>
                                                <span>مختار</span>
                                              </li>
                                            </ul>

                                      </div>
                                        </div>


                                      <input type="hidden" name="start_time" id="selected-time">

                                      <div class="col-md-6 m-auto mt-5">
                                          @if(auth('web')->check())
                                              <button type="submit" class="main-btn book-btn w-100 book-now-btn" disabled>
                                                  احجز الآن
                                              </button>
                                          @else
                                              <button type="button" class="main-btn book-btn w-100" data-bs-toggle="modal" data-bs-target="#loginModal">
                                                  احجز الآن
                                              </button>
                                          @endif

                                      </div>
                                  </div>
                                  </div>
                              </form>
                          @endif

                      @endforeach
                  @endif
</div>

<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">تأكيد الحجز</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul id="slotList"></ul>
        <h4>المجموع الكلي: <span id="totalPrice">0</span> ريال</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">رجوع</button>
        <button type="submit" class="btn btn-success" id="confirmReservationBtn">تأكيد الحجز</button>
      </div>
    </div>
  </div>
</div>

@push('custom-js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
<script>
  let daysOff = [];
  $('.dayoff').each(function(i, obj) {
      if(obj.value === 'off') {
          daysOff.push(parseInt(obj.name));
      }
  });

  let workingHours = @json($product->working_hours);
  let slotPrice = {{ request('court') ? $product->halls->where('id',request('court'))->first()->final_price : 0 }};
  let selectedSlots = [];
  let reservedSlots = [];  
  let mySlots = [];        

  function toggleReserveButton() {
      if ($("#time-slots input[type=checkbox]").length === 0 || selectedSlots.length === 0) {
          $(".book-now-btn").prop("disabled", true);
      } else {
          $(".book-now-btn").prop("disabled", false);
      }
  }

  function renderSlots(date) {
      if(!date) return;

      let dayIndex = date.getDay();
      let days = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];
      let dayName = days[dayIndex];
      let dayWork = workingHours.find(w => w.day === dayName && w.type === 'periods');

      let slotsContainer = $("#time-slots");
      slotsContainer.empty();

      if(dayWork) {
          let start = dayWork.morning_from;
          let end   = dayWork.morning_to;  

          let startHour = parseInt(start.split(':')[0]);
          let endHour   = parseInt(end.split(':')[0]);

          for(let h = startHour; h < endHour; h++) {
              let timeLabel = `${("0"+h).slice(-2)}:00`;

              let isReserved = reservedSlots.includes(timeLabel);
              let isMine     = mySlots.includes(timeLabel);

              let disabledAttr = isReserved ? 'disabled' : '';
              let extraClass   = isReserved ? 'bg-secondary text-white' : '';
              if(isMine){
                  disabledAttr = 'disabled';
                  extraClass = 'booked text-white';
              }
              slotsContainer.append(`
                  <div class="col"><label class="time-slot ${extraClass}" style="padding:5px;border:1px solid #ccc;border-radius:5px">
                      <input type="checkbox" value="${timeLabel}" ${disabledAttr}>
                      <span>${timeLabel}</span>
                  </label></div>
              `);
          }

          $("#time-slots-box").show(); 
      } else {
          slotsContainer.append(`<p class="text-danger"> لا يوجد مواعيد متاحة لهذا اليوم</p>`);
          $("#time-slots-box").show();
      }

      toggleReserveButton(); 
  }
  function fetchReservedSlots(date) {
      $.ajax({
          url: "{{ route('users.reservations.getReservedSlots') }}",
          type: "GET",
          data: {
              hall_id: "{{ request('court') }}",
              date: date.toLocaleDateString('en-CA').split('T')[0]
          },
          success: function(response) {
            console.log(response)
              reservedSlots = response.reserved || [];
              mySlots = response.mine || [];
              renderSlots(date);
          }
      });
  }

  let fp = $("#Mydate").flatpickr({
    inline: true,
    disable: [
        function(date) {
            return (daysOff.includes(date.getDay()));
        }
    ],
    minDate: "today",
    defaultDate: "today", // اليوم الحالي
    onChange: function(selectedDates) {
        fetchReservedSlots(selectedDates[0]);
    },
    onReady: function(selectedDates, dateStr, instance) {
        // يضمن أن اليوم الحالي يتعلم تلقائيًا بعد ما يجهز الكالندر
        instance.setDate(new Date(), true);
    }
});
  fetchReservedSlots(new Date());
  $(document).on('change', '#time-slots input[type=checkbox]', function() {
      let time = $(this).val();

      if ($(this).is(":checked")) {
          selectedSlots.push(time);
      } else {
          selectedSlots = selectedSlots.filter(t => t !== time);
      }

      updateModal();
      toggleReserveButton(); 
  });

  function updateModal() {
      let list = $("#slotList");
      let total = 0;
      list.empty();

      selectedSlots.forEach(time => {
          list.append(`<li>${time} - ${slotPrice} ريال</li>`);
          total += slotPrice;
      });

      $("#totalPrice").text(Number(total.toFixed(2)));
      $("#slotsInput").val(JSON.stringify(selectedSlots));
  }
  $("form").on("submit", function(e) {
      e.preventDefault();
      let modal = new bootstrap.Modal(document.getElementById('confirmModal'));
      modal.show();
  });
  $("#confirmReservationBtn").on("click", function() {
    alert('vbnn')
      $("form")[0].submit();
  });
</script>

@endpush