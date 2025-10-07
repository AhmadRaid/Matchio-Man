<div
      class="modal"
      id="OTP_ForgotModal"
      tabindex="-1"
      aria-labelledby="OTP_ForgotModalLabel"
      aria-modal="true"
      role="dialog"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title text-center main fs-4" id="OTP_ForgotModalLabel">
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
                <form id="verify-forgoot-code-form" action="javascript:void(0)">
                    @csrf
                    <input type="hidden" id="email_reset" name="email_reset" value="{{ session()->get('email_reset') }}">
                    <div class="row g-3">

                        <div class="col-12">
                            <div id="verification-input" class="verification-input">
                                <input type="text" name="otp[]" maxlength="1" size="1" min="0" max="9"
                                    pattern="[0-9]{1}">
                                <input type="text" name="otp[]" maxlength="1" size="1" min="0" max="9"
                                    pattern="[0-9]{1}">
                                <input type="text" name="otp[]" maxlength="1" size="1" min="0" max="9"
                                    pattern="[0-9]{1}">
                                <input type="text" name="otp[]" maxlength="1" size="1" min="0" max="9"
                                    pattern="[0-9]{1}">
                            </div>
                            <small class="text-danger code-error"></small>
                        </div>
                        
                        <div class="col-12">
                            <div class="loading-indicator">
                                <p style="display:none">جاري التحقق...</p>
                                <button type="submit" class="main-outline-btn brdrt w-100 send-forgotcode-btn">
                                    @lang('site.confirm code') <i class="bi bi-arrow-left"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-3">
                            <button type="button" class="btn btn-link f_resend-btn text-dark" disabled>
                                إعادة إرسال الكود
                            </button>
                            <p class=" timer">يمكنك إعادة الإرسال خلال <span id="countdown">30</span> ثانية</p>
                            <small class="text-success resend-msg"></small>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('custom-js')
    <script type="text/javascript">
    
     $('#OTP_ForgotModal').on('show.bs.modal', function () {
    $.ajax({
        url: "{{ route('session.email_reset') }}",
        method: "GET",
        success: function (response) {
            if(response.email_reset){
                console.log(response.email_reset);
                $('#email_reset').val(response.email_reset); 
            } else {
                console.log("No mobile found in session");
            }
        }
    });
});
        $(document).ready(function () {
            const submitButton = $(".send-forgotcode-btn");
            const resendButton = $(".f_resend-btn");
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
            $('#verify-forgoot-code-form').on('submit', function (e) {
                e.preventDefault();

                $('.code-error').text('');
                submitButton.prop('disabled', true);
                loadingIndicator.show();

                $.ajax({
                    url: "{{ route('password.mobile.verify') }}",
                    type: "POST",
                    data: {
                        _token: $("input[name='_token']").val(),
                        email: $("input[name='email_reset']").val(),
                        otp: $("input[name='otp[]']").map(function () {
                            return $(this).val();
                        }).get().join('')
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'الكود صحيح',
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
                               $('#OTP_ForgotModal').modal('hide');
                                $('#changePassModal').modal('show');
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
                    email: $("input[name='email_reset']").val()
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