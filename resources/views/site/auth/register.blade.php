 <!-- register modal -->
    <div class="modal" id="registerModal"
      tabindex="-1" aria-labelledby="registerModalLabel" aria-modal="true" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1
              class="modal-title text-center main fs-4"
              id="registerModalLabel">
              @lang('site.create new account')
            </h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form onsubmit="return false;">
              @csrf
              <div class="row gy-3">
                <div class="col-12">
                  <div class="input-group">
                    <input
                      type="text"
                      name="reg_name" value="{{old('name')}}"
                      class="form-control"
                      aria-label=""
                      placeholder="@lang('site.name')"
                      aria-describedby=""
                    />
                  </div>
                  <small class="text-danger error-msg name-error"></small>
                </div>
                <div class="col-12">
                  <div class="input-group">
                    <input
                      type="text"
                      name="reg_mobile" value="{{old('mobile')}}"
                      class="form-control"
                      placeholder="@lang('site.mobile')"
                      aria-describedby="phone_num"
                    />
                    <span class="input-group-text bg-transparent"> +968 </span>
                  </div>
                  <small class="text-danger error-msg mobile-error"></small>
                </div>
                <div class="col-12">
                  <div class="input-group">
                    <input
                      type="email"
                      name="reg_email"
                      value="{{old('email')}}"
                      class="form-control"
                      aria-label=""
                      placeholder="@lang('site.email')"
                      aria-describedby=""
                    />
                  </div>
                  <small class="text-danger error-msg email-error"></small>
                </div>
                <div class="col-12">
                  <div class="input-group">
                    <input
                      type="password"
                      name="reg_password" 
                      placeholder="@lang('site.password')"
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

                  <small class="text-danger error-msg password-error"></small>
                </div>
                <div class="col-12">
                  <div class="input-group">
                    <input
                      type="password"
                      name="reg_password_confirmation"
                      placeholder="@lang('site.password_confirmation')"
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
                    <button type="submit" class="main-btn w-100 send-form">
                      @lang('site.next')
                    </button>
                  </div>
                </div>
                <div class="col-12 text-center">
                  <p class="login_replace text-center">
                    @lang('site.are u not account')
                    <a
                      role="button"
                      data-bs-target="#loginModal"
                      data-bs-toggle="modal"
                    >
                      <span class="main">@lang('site.login')</span>
                    </a>
                  </p>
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
            var submitButton = $(".send-form");
            var loadingIndicator = $(".loading-indicator p");
            submitButton.prop("disabled", false);
            loadingIndicator.hide();

            $(".send-form").click(function (e) {
                e.preventDefault();

                var data = {
                    _token: "{{ csrf_token() }}",
                    name: $("input[name='reg_name']").val(),
                    email: $("input[name='reg_email']").val(),
                    mobile: $("input[name='reg_mobile']").val(),
                    password: $("input[name='reg_password']").val(),
                    password_confirmation: $("input[name='reg_password_confirmation']").val(),
                };
                $('.error-msg').text('');
                $.ajax({
                    url: "{{ route('clientSignup') }}",
                    type: 'POST',
                    data: data,
                    beforeSend: function () {
                        submitButton.prop("disabled", true);
                        loadingIndicator.show();
                    },
                    success: function (response) {
                        if (response.errors) {
                            $.each(response.errors, function (key, messages) {
                                $(`[name="${key}"]`).after(`<small class="text-danger">${messages[0]}</small>`);
                            });
                        } else if (response.data == 1) {
                            Swal.fire({
                                icon: 'success',
                                title: '@lang('site.registeration done')',
                                text: data.message || '@lang('site.registeration done')',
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
                            setTimeout(function () {
                               $('#registerModal').modal('hide');
                                $('#OTP_Modal').modal('show');
                            }, 2000);
                        } else if (response.data == 2) {
                            Swal.fire({
                                icon: 'error',
                                text: 'تم تسجيل الحساب بنجاح ولكن هناك مشكلة في إرسال البريد للتأكيد',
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
                        } else if (response.data == 0) {
                            Swal.fire({
                                icon: 'error',
                                text: data.message || '@lang('site.email already registerd')',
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
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                $('.' + key + '-error').text(value[0]);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '@lang('site.error')',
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
                        submitButton.prop("disabled", false);
                        loadingIndicator.hide();
                    }
                });
            });
        });
    </script>
@endpush