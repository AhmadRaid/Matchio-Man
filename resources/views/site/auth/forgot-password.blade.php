<!-- forgot password -->
    <div
      class="modal"
      id="forgotPassModal"
      tabindex="-1"
      aria-labelledby="forgotPassModalLabel"
      aria-modal="true"
      role="dialog"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1
              class="modal-title text-center main fs-4"
              id="forgotPassModalLabel"
            >
              نسيت كلمة المرور
            </h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form id="forgot-form" method="POST" action="javascript:void(0)">
                    @csrf
                <div class="row gy-3">
                  <div class="col-12">
                    <div class="input-group">
                      <input
                        type="email"
                        name="forgot_email"
                        class="form-control"
                        placeholder="@lang('site.email')"
                        required="" @if(auth('web')->check()) value="{{auth('web')->user()->email}}" readonly @endif
                      />
                    </div>
                     @error('email')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                  </div>
    
                  <div class="col-12">
                    <div class="loading-indicator">
                      <p style="display: none">Loading...</p>
                      <button type="submit" class="main-btn w-100 send-forgot-btn">
                        إرسال رابط التحقق
                      </button>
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
        $(document).ready(function () {
            const submitButton = $(".send-forgot-btn");
            const resendButton = $(".resend-btn");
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
            $('#forgot-form').on('submit', function (e) {
                e.preventDefault();

                $('.code-error').text('');
                submitButton.prop('disabled', true);
                loadingIndicator.show();

                $.ajax({
                    url: "{{ route('password.mobile') }}",
                    type: "POST",
                    data: {
                        _token: $("input[name='_token']").val(),
                        email: $("input[name='forgot_email']").val(),
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم إرسال كود التحقق',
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
                               $('#forgotPassModal').modal('hide');
                                $('#OTP_ForgotModal').modal('show');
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
                    email: $("input[name='forgot_email']").val()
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
