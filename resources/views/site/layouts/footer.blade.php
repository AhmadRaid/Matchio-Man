<!-- النشرة البريدية -->
    <section class="subscribe main-bg py-5">
      <div class="container-fluid py-4">
        <div class="send-email">
          <div
            class="row align-items-center justify-content-md-between justify-content-center"
          >
            <div class="col-12 col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
              <div class="d-flex flex-column gap-4 fw-semibold">
                <span class="text-md-start fs-4"
                  >@lang('site.go ahead')</span
                >
                <a href="{{route('clubs')}}" class="white-btn py-3 rounded-pill">
                  <span class="px-5">@lang('site.book and join now')</span>
                </a>
              </div>
            </div>
            <div class="col-12 col-lg-5" data-aos="fade-left">
              <div
                class="d-flex align-items-center gap-2 fs-4 fw-semibold mb-4"
              >
                <span>@lang('site.subscribe now')</span>
                <i class="fa-regular fa-hand-point-right"></i>
              </div>
                      <form id="subscribeForm" action="{{ route('subscriber.store') }}" method="post">
          @csrf

              <div class="send-email-box">
                <input type="email" name="email" placeholder="@lang('site.write ur email')" />
                <button><i class="bi bi-arrow-up-left"></i></button>
              </div>
              </form>
                      <div id="subscribe_msg" class="mt-2 text-success fw-bold"></div>

            </div>
          </div>
        </div>
      </div>
    </section>

    <a href="#" aria-label="الذهاب للأعلى" id="scrollUp">
      <i class="fa-solid fa-chevron-up"></i>
    </a>

    <a
      href="https://api.whatsapp.com/send?phone=+{{app(App\Models\GeneralSettings::class)->whatsapp_phone}}"
      target="_blank"
      aria-label="تواصل معنا عن الواتساب"
      id="whatsapp"
    >
      <i class="bi bi-whatsapp"></i>
    </a>

    <footer>
      <div class="container-fluid">
        <div class="logo-wrapper">
          <div data-aos="fade-left" class="aos-init aos-animate"></div>
          <img src="{{url('/storage/' . app(App\Models\GeneralSettings::class)->favicon)}}" alt="{{app(App\Models\GeneralSettings::class)->site_name()}}" data-aos="zoom-in"
            class="aos-init aos-animate"
          />
          <div data-aos="fade-right" class="aos-init aos-animate"></div>
        </div>
        <div
          class="d-flex flex-wrap gap-3 justify-content-md-between justify-content-center py-3 mb-3"
        >
          <ul class="nav justify-content-md-start justify-content-center">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="{{route('home')}}"
                >@lang('site.home')</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('aboutus')}}">@lang('site.aboutus')</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('clubs')}}">@lang('site.clubs')</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('blogs')}}">@lang('site.blogs')</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('contactus')}}">@lang('site.contactus')</a>
            </li>
          </ul>

           <nav aria-label="Social Media Links">
        <ul class="social-icons flex-wrap">
          @if(app(App\Models\SocialSettings::class)->twitter_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->twitter_link}}" class="col" target="_blank"
          aria-label="Visit our twitter">
          <i class="fa-brands fa-x-twitter"></i>
        </a>
        </li>
      @endif
          @if(app(App\Models\SocialSettings::class)->facebook_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->facebook_link}}" class="col" target="_blank"
          aria-label="Visit our facebook">
          <i class="fa-brands fa-facebook-f"></i>
        </a>
        </li>
      @endif
          @if(app(App\Models\SocialSettings::class)->linkedin_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->linkedin_link}}" class="col" target="_blank"
          aria-label="Visit our linkedin">
          <i class="fa-brands fa-linkedin-in"></i>
        </a>
        </li>
      @endif
          @if(app(App\Models\SocialSettings::class)->snapchat_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->snapchat_link}}" class="col" target="_blank"
          aria-label="Visit our snapchat">
          <i class="fa-brands fa-snapchat"></i>
        </a>
        </li>
      @endif

          @if(app(App\Models\SocialSettings::class)->tiktok_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->tiktok_link}}" class="col" target="_blank"
          aria-label="Visit our tiktok">
          <i class="fa-brands fa-tiktok"></i>
        </a>
        </li>
      @endif
          @if(app(App\Models\SocialSettings::class)->instagram_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->instagram_link}}" class="col" target="_blank"
          aria-label="Visit our instagram">
          <i class="fa-brands fa-instagram"></i>
        </a>
        </li>
      @endif
          @if(app(App\Models\SocialSettings::class)->youtube_link)
        <li>
        <a href="{{app(App\Models\SocialSettings::class)->youtube_link}}" class="col" target="_blank"
          aria-label="Visit our YouTube channel">
          <i class="fa-brands fa-youtube"></i>
        </a>
        </li>
      @endif
        </ul>
      </nav>
        </div>

        <div class="copyrights">
          <div
            class="d-flex flex-wrap gap-3 w-100 align-items-center justify-content-md-between justify-content-center"
          >
            <div class="d-flex gap-4">
                @if ($termExists)
                  <a href="{{route('pages', 'term-conditions')}}"> <span>@lang('site.terms')</span></a>
                @endif
                    <span>|</span>
                    @if ($privacyExists)
                  <a href="{{route('pages', 'privacy-policy')}}"> <span>@lang('site.privacy')</span></a>
                @endif            
            </div>
            <div>
              <span>@lang('site.rights')</span>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <!-- login modal -->
   @include('site.auth.login')

   @include('site.auth.register')
   @include('site.auth.forgot-password')


    <!-- otp password -->
    @include('site.auth.verify-otp')
    @include('site.auth.verify-forgot-otp')

    <!-- changePass modal -->
    @include('site.auth.reset-password')

    <!-- join us modal -->
    @include('site.auth.join-us')
    

    <!-- jQuery script -->
    <script src="{{url('site')}}/js/jquery-3.6.0.min.js"></script>
    <!-- bootstrap script -->
    <script src="{{url('site')}}/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    <!-- owl-carousel script -->
    <script src="{{url('site')}}/js/owl.carousel.min.js"></script>

    <!-- select2 script -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('custom-js')

    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"
      integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- custom js file link  -->
    <script src="{{url('site')}}/js/script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.0/js/toastr.js"></script>
<script>
  function changeLanguage(lang) {
    window.location = '{{ url('/change-language') }}/' + lang;
  }
 function formatTimeTo12Hour(time) {
        // نفترض time = "13:00"
        let [hour, minute] = time.split(":").map(Number);
        let period = hour >= 12 ? "PM" : "AM";
        hour = hour % 12 || 12; // تحويل 0 -> 12
        return `${hour}:${minute.toString().padStart(2, '0')} ${period}`;
    }
  $(document).ready(function () {

  {{--(() => {
    const prefsReduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // CONFIG: phrases and speeds
    const phrases = @json($home_banners);
    const charDelay = 50;      // ms per character (typing)
    const backspaceDelay = 35; // ms per character when deleting
    const phrasePause = 1000;  // ms pause when phrase complete
    const loop = true;         // loop phrases

    // elements
    const el = document.getElementById('typeText');
    const caret = document.getElementById('caret');

    // state
    let running = true;       // pause/resume on hover
    let currentPhrase = 0;
    let charIndex = 0;
    let deleting = false;
    let timeoutId = null;

    const sleep = (ms) => new Promise(res => { timeoutId = setTimeout(res, ms); });

    // Reduced motion fallback: show first phrase fully
    if (prefsReduce) {
      el.textContent = phrases[0];
      caret.style.opacity = 0.9;
      return;
    }

    // Pause on hover
    const container = document.querySelector('.type-wrap');
    if (container) {
      container.addEventListener('mouseenter', () => running = false);
      container.addEventListener('mouseleave', () => running = true);
    }

    // Main async typing loop
    async function typeLoop() {
      while (true) {
        const phrase = phrases[currentPhrase];

        // Type forward
        while (charIndex < phrase.length) {
          if (!running) { await sleep(100); continue; }
          charIndex++;
          el.textContent = phrase.slice(0, charIndex);
          await sleep(charDelay);
        }

        // after finishing phrase
        await sleep(phrasePause);

        if (!loop) break;

        // delete back (optional loop effect)
        deleting = true;
        while (charIndex > 0) {
          if (!running) { await sleep(100); continue; }
          charIndex--;
          el.textContent = phrase.slice(0, charIndex);
          await sleep(backspaceDelay);
        }
        deleting = false;

        // next phrase
        currentPhrase = (currentPhrase + 1) % phrases.length;
        await sleep(250);
      }
    }

    // start
    typeLoop();

    // expose minimal API if needed later
    window.SimpleTypewriter = {
      pause: () => running = false,
      resume: () => running = true,
      setPhrases: (arr) => { if (Array.isArray(arr) && arr.length) { phrases.length = 0; phrases.push(...arr); currentPhrase = 0; charIndex = 0; el.textContent = ''; } }
    };
  })();--}}

    toastr.options = {
      "closeButton": true,
      "debug": false,
      "newestOnTop": false,
      "progressBar": true,
      "positionClass": "toast-top-center",  // Positioning at the top center
      "preventDuplicates": false,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": 10000,
      "extendedTimeOut": 1000,
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    };
    toastr.options.timeOut = 10000;
    @if (Session::has('error'))
    Swal.fire({
      icon: 'error',
      text: '{{ session('error') }}',
      timer: 3000,
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
    });
  @endif
    @if (Session::has('success'))
    Swal.fire({
      icon: 'success',
      text: '{{ session('success') }}',
      timer: 3000,
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
    });

  @endif
            });  
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.13.0/lottie.min.js" integrity="sha512-uOtp2vx2X/5+tLBEf5UoQyqwAkFZJBM5XwGa7BfXDnWR+wdpRvlSVzaIVcRe3tGNsStu6UMDCeXKEnr4IBT8gA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
$(document).ready(function () {
   
    $('input[name="has_commitments"]').on('change', function() {
        if ($(this).val() === 'yes') {
            $('#commitments-wrapper').show();
            $('#commitments').prop('disabled', false);
            $('#hidden_commitments').prop('disabled', true);
        } else {
            $('#commitments-wrapper').hide();
            $('#commitments').val('');
            $('#commitments').prop('disabled', true);
            $('#hidden_commitments').prop('disabled', false);
        }
    });
    $('input[name="has_housing_support"]').on('change', function() {
        if ($(this).val() === 'yes') {
            $('#housing_supports-wrapper').show();
            $('#housing_support').prop('disabled', false);
            $('#hidden_housing_support').prop('disabled', true);
        } else {
            $('#housing_supports-wrapper').hide();
            $('#housing_support').val('');
            $('#housing_support').prop('disabled', true);
            $('#hidden_housing_support').prop('disabled', false);
        }
    });
        $('input[name="has_commitments"]:checked').trigger('change');
    $('input[name="has_housing_support"]:checked').trigger('change');

  $(document).on('click', '.open-financing-request', function () {
    let btn = $(this);
    let productId = btn.data('id');
    let productName = btn.data('name');
    let productPrice = btn.data('price');
    let productImg = btn.data('img');
    let modal = $('#financingRequest_modal');
    modal.find('input[name="product_id"]').val(productId);
    modal.find('.modal-title').text('طلب تمويل - ' + productName);
    modal.find('input[name="car_price"]').val(productPrice);
    modal.find('.product-img-preview').attr('src', productImg);
    // modal.modal('show');
  });            
 
});
  $('#subscribeForm').on('submit', function (e) {
    e.preventDefault();

    let form = $(this);
    let url = form.attr('action');
    let formData = form.serialize();

    $.ajax({
      type: 'POST',
      url: url,
      data: formData,
      dataType: 'json',
      success: function (response) {
        if (response === 1) {
          $('#subscribe_msg')
            .removeClass('text-danger')
            .addClass('text-white')
            .text('تم الاشتراك بنجاح');
          form[0].reset();
        } else if (response === 2) {
          $('#subscribe_msg')
            .removeClass('text-success')
            .addClass('text-danger')
            .text('حدث خطأ أثناء الحفظ، حاول مرة أخرى.');
        } else if (response.errors) {
          $('#subscribe_msg')
            .removeClass('text-success')
            .addClass('text-danger')
            .html(response.errors.join('<br>'));
        }
      },
      error: function (xhr) {
        $('#subscribe_msg')
          .removeClass('text-success')
          .addClass('text-danger')
          .text('فشل في الاتصال بالسيرفر');
      }
    });
  });

document.querySelectorAll('.fav-guest').forEach(function (el) {
  el.addEventListener('click', function (e) {
    e.preventDefault();

    Swal.fire({
      title: 'تسجيل الدخول مطلوب',
      text: "يجب تسجيل الدخول لإضافة الملعب إلى المفضلة. هل تريد تسجيل الدخول الآن؟",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'نعم، تسجيل الدخول',
      cancelButtonText: 'إلغاء',
      customClass: {
        popup: 'swal2-popup-custom',
        title: 'swal2-title-custom',
        content: 'swal2-content-custom'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        let loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
      }
    });
  });
});
  $(document).on('click', '.open-financing-calculator', function () {
    const productId = $(this).data('id');
    const productName = $(this).data('name');
    const productPrice = $(this).data('price');

    $('#product_id').val(productId);
    $('#car_price').val(productPrice);
  });
  $('#calculate-installment-btn').on('click', function () {
    let car_price = parseFloat($('#car_price').val());
    let down_payment = parseFloat($('#down_payment').val());
    let final_payment = parseFloat($('#final_payment').val());
    let years = parseFloat($('#years').val());
    let interest = parseFloat($('#interest').val());
    let age = parseInt($('#age').val());

    $.ajax({
      url: "{{url('/calculate-installment')}}",
      method: 'POST',
      data: {
        car_price,
        down_payment,
        final_payment,
        years,
        annual_interest: interest,
        age,
        _token: '{{ csrf_token() }}'
      },
      success: function (res) {
        let resultModal = $('#financingResult_modal');
        resultModal.find('.modal-body').html(`
                <div class="row g-3 mb-3"><div class="col-8">سعر السيارة :</div><div class="col-4">${car_price} ريال سعودي</div></div>
                <div class="row g-3 mb-3"><div class="col-8">الدفعة الأولى :</div><div class="col-4">${down_payment} ريال سعودي</div></div>
                <div class="row g-3 mb-3"><div class="col-8">الدفعة الأخيرة :</div><div class="col-4">${final_payment} ريال سعودي</div></div>
                <div class="row g-3 mb-3"><div class="col-8">مدة التمويل :</div><div class="col-4">${years} سنة</div></div>
                <div class="row g-3 mb-3"><div class="col-8">القسط الشهري :</div><div class="col-4">${res.monthly_payment} ريال سعودي</div></div>
                <div class="row g-3 mb-3"><div class="col-8">التأمين :</div><div class="col-4">${res.insurance} ريال سعودي</div></div>
                <div class="row g-3 mb-3"><div class="col-8">الرسوم الكلية :</div><div class="col-4">${res.total_cost_including_insurance} ريال سعودي</div></div>
              `);
        $('#financingCalculator_modal').modal('hide');
        setTimeout(function () {
          resultModal.modal('show');
        }, 300);
      },
      error: function (xhr) {
        alert('حدث خطأ أثناء الحساب، من فضلك تحقق من البيانات.');
        console.error(xhr.responseText);
      }
    });
  });


  $(document).on('click', '.add-to-wish', function () {
    var id = $(this).attr('data-id');
    $.get($(this).attr('href'), function (data) {

      if (data[0] == 1) {
        Swal.fire({
          icon: 'success',
          title: 'تمت الإضافة',
          text: data.message || '@lang('site.add to wishlist')',
          showConfirmButton: false,
          timer: 2000,
          position: 'top-end',
          toast: true,
          customClass: {
            popup: 'swal2-popup-custom',
            title: 'swal2-title-custom',
            content: 'swal2-content-custom'
          }
        });
        $('.fav-' + id).removeClass('bi-heart');
        $('.fav-' + id).addClass('bi-heart-fill');
        $('.btn-' + id).css('color', 'red');
        var inc = $(".favcount").text();
        inc++;
        $(".favcount").text(inc)
      }
      else {
        if ('{{url()->full()}}' == '{{url("favorites")}}') {
          $('.produ-section' + id).remove();
        }
        $('.fav-' + id).addClass('bi-heart');
        $('.fav-' + id).removeClass('bi-heart-fill');
        $('.btn-' + id).css('color', '#000');
        var inc = $(".favcount").text();
        inc--;
        $(".favcount").text(inc)
        Swal.fire({
          icon: 'error',
          title: 'تم الحذف',
          text: data.message || '@lang('site.remove from wishlist')',
          showConfirmButton: false,
          timer: 2000,
          position: 'top-end',
          toast: true,
          customClass: {
            popup: 'swal2-popup-custom',
            title: 'swal2-title-custom',
            content: 'swal2-content-custom'
          }
        });
      }

    });
    return false;
  });

  $(document).on("click", ".add-to-cart", function () {
    var button = $(this);
    var pid = button.attr('data-id');
    var pprice = button.attr('data-price');
    var pqty = button.attr('data-qty') || 1;
    var pstock = button.attr('data-stock');
    var route = button.attr('data-route');
    if (pstock === 'on') {
      $.ajax({
        type: "POST",
        url: route,
        data: {
          _token: '{{ csrf_token() }}',
          id: pid,
          stock: pstock,
          qty: pqty,
          price: pprice
        },
        beforeSend: function () {
          button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');
        },
        success: function (data) {
          if (data.errors) {
          } else if (data.data === false) {
            Swal.fire({
              icon: 'error',
              title: '@lang('site.already_in_cart')',
              text: data.message || '@lang('site.already_in_cart')',
              showConfirmButton: false,
              timer: 2000,
              position: 'top-end',
              toast: true
            });

          } else {
            let countEl = $("#cart-count");
            let currentCount = parseInt(countEl.text()) || 0;
            countEl.text(currentCount + 1);
            $("#cart-items").load("{{ url('/carts/view') }}");

            $('.installment-type-cart').remove();
            button.replaceWith(`
                    <button class="btn btn-secondary" disabled>
                      <i class="bi bi-check-circle"></i> تمت الإضافة
                    </button>
                  `);
            Swal.fire({
              icon: 'success',
              title: '@lang('site.add to cart')',
              text: data.message || '@lang('site.add to cart')',
              showConfirmButton: false,
              timer: 2000,
              position: 'top-end',
              toast: true
            });
          }
        },
        error: function () {
          Swal.fire({
            icon: 'error',
            title: 'خطأ',
            text: 'حدث خطأ غير متوقع',
            showConfirmButton: false,
            timer: 2000,
            position: 'top-end',
            toast: true
          });
        }
      });
    } else {
      Swal.fire({
        icon: 'error',
        title: '@lang('site.no stock')',
        text: '@lang('site.no stock')',
        showConfirmButton: false,
        timer: 2000,
        position: 'top-end',
        toast: true
      });
    }
  });
  

</script>
  </body>
</html>