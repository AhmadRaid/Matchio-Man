    <div class="modal" id="joinUsModal" tabindex="-1" aria-labelledby="joinUsModalLabel" aria-modal="true" role="dialog">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1
              class="modal-title text-center main fs-4"
              id="joinUsModalLabel"
            >
              @lang('site.join now text')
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
              <div class="col-md-6">
                <div class="input-group">
                  <input
                    type="text"
                    name="join_name"
                    value="{{ old('join_name', auth('web')->check() ? auth('web')->user()->name : '') }}"
                    class="form-control"
                    aria-label=""
                    placeholder="@lang('site.full_name')"
                    aria-describedby=""
                  />
                </div>
                <small class="text-danger error-msg name-join-error"></small>
              </div>
              <div class="col-md-6">
                <div class="input-group">
                  <span class="input-group-text bg-transparent"> +968 </span>
                  <input
                    type="text"
                    name="join_mobile"
                    value="{{old('join_mobile', auth('web')->check() ? auth('web')->user()->mobile : '') }}"
                    class="form-control"
                    placeholder="@lang('site.mobile')"
                    aria-describedby="phone_num"
                  />
                </div>
                <small class="text-danger error-msg mobile-join-error"></small>
              </div>
              <div class="col-md-6">
                <div class="input-group">
                  <input
                    type="email"
                    name="join_email"
                    value="{{old('join_email', auth('web')->check() ? auth('web')->user()->email : '') }}"
                    class="form-control"
                    aria-label=""
                    placeholder="@lang('site.email')"
                    aria-describedby=""
                  />
                </div>
                <small class="text-danger error-msg email-join-error"></small>
              </div>
              <div class="col-md-6">
                <div class="input-group">
                  <input
                    type="text"
                    name="join_club_name"
                    value="{{old('club_name')}}"
                    class="form-control"
                    aria-label=""
                    placeholder="@lang('site.club_name')"
                    aria-describedby=""
                  />
                </div>
                <small class="text-danger error-msg club_name-join-error"></small>
              </div>
              <div class="col-md-6">
                <div class="input-group">
                  <select name="join_sport_type" id="sport_type" class="form-select">
                    <option value="" hidden>@lang('site.sport_type')</option>
                    <option value="">@lang('main.choose')</option>
                    <option value="football" @if(old('sport_type') == 'football') selected @endif>@lang('main.pending_vendors.football')</option>
                    <option value="paddle" @if(old('sport_type') == 'paddle') selected @endif>@lang('main.pending_vendors.paddle')</option>
                    <option value="both" @if(old('sport_type') == 'both') selected @endif>@lang('main.pending_vendors.both')</option>
                  </select>
                  
                </div>
                <small class="text-danger error-msg sport_type-join-error"></small>
              </div>
              <div class="col-md-6">
                <div class="input-group">
                  <select name="join_location_id" id="location_id" class="form-select">
                    <option value="" hidden>@lang('site.location')</option>
                    @foreach(\App\Models\Location::get() as $value)
                    <option value="{{$value->id}}" @if($value->id == old('location_id')) selected @endif>{{$value->name}}</option>
                    @endforeach
                  </select>
                  
                </div>
                <small class="text-danger error-msg location_id-join-error"></small>
              </div>
              <div class="col-md-4">
                <div class="loading-indicator mt-3">
                  <p style="display: none">Loading...</p>
                  <button type="submit" class="main-btn w-100 send-joinus-form">
                    @lang('site.join')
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
            var submitButton = $(".send-joinus-form");
            var loadingIndicator = $(".loading-indicator p");
            submitButton.prop("disabled", false);
            loadingIndicator.hide();

            $(".send-joinus-form").click(function (e) {
                e.preventDefault();

                var data = {
                    _token: "{{ csrf_token() }}",
                    full_name: $("input[name='join_name']").val(),
                    email: $("input[name='join_email']").val(),
                    mobile: $("input[name='join_mobile']").val(),
                    club_name: $("input[name='join_club_name']").val(),
                    location_id: $("select[name='join_location_id']").val(),
                    sport_type: $("select[name='join_sport_type']").val(),

                };
                $('.error-msg').text('');
                $.ajax({
                    url: "{{ route('vendor.store') }}",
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
                                title: 'تم إرسال طلبك بنجاح، سنقوم بمراجعته قريباً',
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
                                location.reload();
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
                                $('.' + key + '-join-error').text(value[0]);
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