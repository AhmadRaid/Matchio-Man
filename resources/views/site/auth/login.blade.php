    <div
      class="modal"
      id="loginModal"
      tabindex="-1" aria-labelledby="loginModalLabel" aria-modal="true" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title text-center main fs-4" id="loginModalLabel">
              @lang('site.login')
            </h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form method="post" onsubmit="return false;">
                    @csrf
            <div class="row gy-3">
              <div class="col-12">
                <div class="input-group">
                  <input
                    type="text"
                    name="login_mobile" value="{{old('mobile')}}"
                    class="form-control"
                    placeholder="@lang('site.mobile')"
                    aria-describedby="phone_num"
                  />
                  <span class="input-group-text bg-transparent"> +968 </span>
                </div>
                <small class="text-danger mobile"></small>
              </div>
              <div class="col-12">
                <div class="input-group">
                  <input
                    type="password"
                    name="login_password"
                    placeholder="@lang('site.password')"
                    class="form-control"
                  />
                  <button
                    type="button"
                    class="input-group-text pass bg-transparent"
                  >
                    <i class="bi bi-lock"></i>
                  </button>
                </div>

                <small class="text-danger password"></small>
                <div>
                    
                  <a
                    role="button"
                    data-bs-target="#forgotPassModal"
                    data-bs-toggle="modal"
                    class="forgot text-decoration-underline"
                  >
                    @lang('site.forgot password')
                  </a>
                </div>
              </div>
              <div class="col-12">
                <div class="loading-indicator">
                  <p style="display: none">Loading...</p>
                   <button type="submit" class="main-btn w-100 send-login-form">
                        @lang('site.signin') <i class="bi bi-arrow-left"></i>
                    </button>
                </div>
              </div>
              <div class="col-12 text-center">
                <p class="login_replace text-center">
                  @lang('site.are u not have account')
                  <a
                    role="button"
                    data-bs-target="#registerModal"
                    data-bs-toggle="modal"
                  >
                    <span class="main">@lang('site.create new account')</span>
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
            const submitButton = $(".send-login-form");
            const loadingIndicator = $(".loading-indicator p");
            loadingIndicator.hide();

            // AJAX login
            $(".send-login-form").on("click", function (e) {
                e.preventDefault();

                submitButton.prop("disabled", true);
                loadingIndicator.show();

                let _token = $("input[name='_token']").val();
                let mobile = $("input[name='login_mobile']").val();
                let password = $("input[name='login_password']").val();

                // Clear previous errors
                $(".mobile").text('');
                $(".password").text('');

                $.ajax({
                    url: "{{ route('clientSignin') }}",
                    type: 'POST',
                    data: {
                        _token: _token,
                        mobile: mobile,
                        password: password,
                    },
                    success: function (data) {
                        if (data.data == 1) {
                            $("input[name='password']").val('');
                            $("input[name='mobile']").val('');
                            Swal.fire({
                                icon: 'success',
                                title: '@lang('site.login done')',
                                text: data.message || '@lang('site.login done')',
                                showConfirmButton: false,
                                timer: 2000,
                                position: 'top-end',
                                toast: true
                            });

                            setTimeout(function () {
                                location.reload();
                            }, 2000);

                        } else if (data.data == 2 || data.data == 3 || data.data == 4 ) {
                            if (data.data == 2 || data.data == 3) {
                            Swal.fire({
                                icon: 'error',
                                title: data.message || '@lang('site.error')',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 2000,
                                position: 'top-end',
                                toast: true
                            });
                            }
                            if (data.data == 4 ) {
                                $('#loginModal').modal('hide');
                                $('#OTP_Modal').modal('show');
                            }
                        }else if ( data.data == 5) {
                            Swal.fire({
                                icon: 'error',
                                title: 'هذا الحساب محظور، برجاء التواصل مع الإدارة',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 2000,
                                position: 'top-end',
                                toast: true
                            });
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.mobile) {
                                $(".mobile").text(errors.mobile[0]);
                            }
                            if (errors.password) {
                                $(".password").text(errors.password[0]);
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '@lang('site.error')',
                                text: '@lang('site.error')',
                                showConfirmButton: false,
                                timer: 2000,
                                position: 'top-end',
                                toast: true
                            });
                        }
                    },
                    complete: function () {
                        loadingIndicator.hide();
                        submitButton.prop("disabled", false);
                    }
                });
            });
        });
    </script>
@endpush