    <div
      class="modal"
      id="OTP_Modal"
      tabindex="-1"
      aria-labelledby="OTP_ModalLabel"
      aria-modal="true"
      role="dialog"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title text-center main fs-4" id="OTP_ModalLabel">
              @lang('site.otp')
            </h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
                            <form id="verify-code-form" action="javascript:void(0)">
                    @csrf
                    <input type="hidden" name="otp_mobile" id="otp_mobile" value="">

            <div class="row gy-3">
              <div class="col-12">
                <div id="verification-input" class="verification-input">
                  <input
                    type="text"
                    name="code[]"
                    maxlength="1"
                    size="1"
                    min="0"
                    max="9"
                    pattern="[0-9]{1}"
                  />
                  <input
                    type="text"
                    name="code[]"
                    maxlength="1"
                    size="1"
                    min="0"
                    max="9"
                    pattern="[0-9]{1}"
                  />
                  <input
                    type="text"
                    name="code[]"
                    maxlength="1"
                    size="1"
                    min="0"
                    max="9"
                    pattern="[0-9]{1}"
                  />
                  <input
                    type="text"
                    name="code[]"
                    maxlength="1"
                    size="1"
                    min="0"
                    max="9"
                    pattern="[0-9]{1}"
                  />
                </div>
                <small class="text-danger error-msg code-error"></small>
              </div>

              <div class="col-12">
                <div class="loading-indicator">
                                <p style="display:none">جاري التحقق...</p>
                                <button type="submit" class="main-btn w-100 send-code-btn">
                                    @lang('site.confirm code') <i class="bi bi-arrow-left"></i>
                                </button>

                </div>
                        <div class="col-12 text-center mt-3">
                                        <button type="button" class="btn btn-link l_resend-btn text-dark" disabled>
                                @lang('site.retry code')
                    </button>
                    <p class=" timer">@lang('site.retry within 30') <span id="countdown">30</span> ثانية</p>
                    <small class="text-success resend-msg"></small>

                </div>
              </div>
            </div>
            </form>
          </div>
        </div>
      </div>
    </div>
@push('custom-js')
    <script type="text/javascript">
    
    $('#OTP_Modal').on('show.bs.modal', function () {
    $.ajax({
        url: "{{ route('session.register_mobile') }}",
        method: "GET",
        success: function (response) {
            if(response.register_mobile){
                console.log(response.register_mobile);
                $('#otp_mobile').val(response.register_mobile); 
            } else {
                console.log("No mobile found in session");
            }
        }
    });
});

        $(document).ready(function () {
            const submitButton = $(".send-code-btn");
            const resendButton = $(".l_resend-btn");
            const timerDisplay = $("#countdown");
            const loadingIndicator = $(".loading-indicator p");
            let seconds = 30;
            let countdown = setInterval(() => {
                seconds--;
                timerDisplay.text(seconds);
                if (seconds <= 0) {
                    clearInterval(countdown);
                    resendButton.prop("disabled", false);
                    $(".timer").hide();
                }
            }, 1000);
            $('#verify-code-form').on('submit', function (e) {
                e.preventDefault();

                $('.code-error').text('');
                submitButton.prop('disabled', true);
                loadingIndicator.show();

                $.ajax({
                    url: "{{ route('verify.mobile.code') }}",
                    type: "POST",
                    data: {
                        _token: $("input[name='_token']").val(),
                        mobile: $("input[name='otp_mobile']").val(),
                        code: $("input[name='code[]']").map(function () {
                            return $(this).val();
                        }).get().join('')
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: res.message,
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
                        setTimeout(() => {
                            window.location.href = "{{ route('home') }}";
                        }, 1000);
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $('.code-error').text(xhr.responseJSON.message || 'كود غير صحيح');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'حدث خطأ غير متوقع',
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
                    },
                    complete: function () {
                        submitButton.prop('disabled', false);
                        loadingIndicator.hide();
                    }
                });
            });

            resendButton.on('click', function () {
                resendButton.prop('disabled', true).text('جاري الإرسال...');
                $(".resend-msg").text('');

                $.post("{{ route('resend.mobile.code') }}", {
                    _token: "{{ csrf_token() }}",
                    mobile: $("input[name='mobile']").val()
                }, function (res) {
                    $(".resend-msg").text(res.message);
                    Swal.fire({
                        icon: 'success',
                        title: 'تم إرسال كود جديد إلى بريدك',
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
                }).fail(function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'فشل في إرسال الكود، حاول لاحقًا',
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
                }).always(function () {
                    resendButton.text('إعادة إرسال الكود');
                    seconds = 30;
                    $(".timer").show();
                    timerDisplay.text(seconds);
                    countdown = setInterval(() => {
                        seconds--;
                        timerDisplay.text(seconds);
                        if (seconds <= 0) {
                            clearInterval(countdown);
                            resendButton.prop("disabled", false);
                            $(".timer").hide();
                        }
                    }, 1000);
                });
            });
        });

    </script>
@endpush