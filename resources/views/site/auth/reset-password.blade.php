<div
      class="modal"
      id="changePassModal"
      tabindex="-1"
      aria-labelledby="changePassModalLabel"
      aria-modal="true"
      role="dialog"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1
              class="modal-title text-center main fs-4"
              id="changePassModalLabel"
            >
              تغيير كلمة المرور
            </h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
                <form id="verify-forgoot-reset" action="javascript:void(0)">
                    @csrf

            <div class="row gy-3">
              <div class="col-12">
                <div class="input-group">
                  <input
                    type="password"
                    name="reset_password"
                    placeholder="كلمة المرور"
                    class="form-control"
                  />
                  <button
                    type="button"
                    class="input-group-text pass bg-transparent"
                    title="show pass"
                  >
                    <i class="bi bi-lock"></i>
                  </button>
                </div>

                <small class="text-danger code-error"></small>
              </div>
              <div class="col-12">
                <div class="input-group">
                  <input
                    type="password"
                    name="reset_password_confirmation"
                    placeholder="تأكيد كلمة المرور"
                    class="form-control"
                  />
                  <button
                    type="button"
                    class="input-group-text bg-transparent pass"
                    title="show pass"
                    aria-label="اظهار كلمة المرور"
                  >
                    <i class="bi bi-lock"></i>
                  </button>
                </div>
                <small
                  class="text-danger error-msg password_confirmation-error"
                ></small>
              </div>
              <div class="col-12">
                <div class="loading-indicator">
                  <p style="display: none">Loading...</p>
                  <button type="submit" class="main-btn w-100 send-reset-btn">
                    تغيير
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
            const submitButton = $(".send-reset-btn");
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
            $('#verify-forgoot-reset').on('submit', function (e) {
                e.preventDefault();

                $('.code-error').text('');
                submitButton.prop('disabled', true);
                loadingIndicator.show();

                $.ajax({
                    url: "{{ route('password.reset') }}",
                    type: "POST",
                    data: {
                        _token: $("input[name='_token']").val(),
                        password: $("input[name='reset_password']").val(),
                        password_confirmation: $("input[name='reset_password_confirmation']").val(),
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم تغيير كلمة المرور بنجاح',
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
                            fetch("{{ route('ulogout') }}", {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Content-Type": "application/json",
                                }
                            }).then(() => {
                                window.location.href = "{{ route('home') }}";
                            });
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

        });

    </script>
@endpush
