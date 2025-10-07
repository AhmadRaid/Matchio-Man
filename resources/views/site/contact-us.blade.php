@extends('site.index')
@section('title', trans('site.contactus'))
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.contactus')])

  <section class="contact py-5">
      <div class="container-fluid">
        <div class="contact-data">
          <div class="row gy-4 gx-md-5">
            <!-- location -->
             @if(app(App\Models\GeneralSettings::class)->whatsapp_phone)
            <div class="col">
              <div class="contact-info">
                <i class="bi bi-whatsapp"></i>
                <div
                  class="d-flex flex-column gap-2 align-content-center justify-content-center"
                >
                  <a href="https://api.whatsapp.com/send?phone=+{{app(App\Models\GeneralSettings::class)->whatsapp_phone}}" target="_blank">{{app(App\Models\GeneralSettings::class)->whatsapp_phone}}+</a>
                </div>
              </div>
            </div>
            @endif
            @if(app(App\Models\GeneralSettings::class)->phone)
            <!-- phone -->
            <div class="col">
              <!-- call -->
              <div class="contact-info">
                <i class="bi bi-telephone"></i>
                <div
                  class="d-flex flex-column gap-2 align-content-center justify-content-center"
                >
                  <a href="tel:+{{app(App\Models\GeneralSettings::class)->phone}}">{{app(App\Models\GeneralSettings::class)->phone}}+</a>
                </div>
              </div>
            </div>
            @endif
            @if(app(App\Models\GeneralSettings::class)->email)
            <!-- e-mail -->
            <div class="col">
              <div class="contact-info">
                <i class="bi bi-envelope"></i>
                <div
                  class="d-flex flex-column gap-2 align-content-center justify-content-center"
                >
                  <a href="mailto:{{ app(App\Models\GeneralSettings::class)->email }}">{{ app(App\Models\GeneralSettings::class)->email }}</a>
                </div>
              </div>
            </div>
            @endif
          </div>
          <div class="contact-form mt-5">
            <h2 class="fs-5 text-center fw-bold main mb-4">
              @lang('site.contact with')
            </h2>
            <!------- form  -------->
              <form id="contactUsForm" class="form">
                {{ csrf_field() }}
                  <div class="alert alert-danger print-contacterror-msg" style="display:none">
                            <ul></ul>
                  </div>
                <input type="hidden" name="recaptcha_token" id="recaptcha_token">
              <div class="row justify-content-center gy-4">
                <!-- الاسم -->
                <div class="col-lg-6 col-12">
                  <input type="text"  name="name" value="{{old('name')}}" class="form-control" placeholder="@lang('site.name')" />
                </div>
                <!-- البريد الإلكتروني -->
                <div class="col-lg-6 col-12">
                  <input
                     type="email" name="email" value="{{old('email')}}"
                    class="form-control"
                    placeholder="@lang('site.email')"
                  />
                </div>
                <!-- عنوان الرسالة -->
                <div class="col-12">
                  <select name="type"
                    class="form-select"
                    placeholder="@lang('site.type of msg')"
                  >
                  <option value="" hidden>@lang('site.request_type')</option>
                  <option value="inquiry">@lang('site.inquiry')</option>
                  <option value="request">@lang('site.request')</option>
                  <option value="complaint">@lang('site.complaint')</option>

                </select>
                </div>
                <!-- رسالتك -->
                <div class="col-12">
                  <textarea name="message" value="{{old('message')}}"
                    cols="40"
                    rows="6"
                    class="form-control"
                    placeholder="@lang('site.message')"
                  ></textarea>
                </div>
              </div>
              <button type="submit" id="loadingIndicator" class="main-outline-btn brdrt ms-auto mt-4 send-contact">
                                    <span class="spinner-border spinner-border-sm" aria-hidden="true"  style="display: none;"></span>
                @lang('site.send')
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
@endsection
@push('custom-js')
<script type="text/javascript">
$(document).ready(function() {
    var submitButton = $(".send-contact");
    var loadingIndicator = $(".loading-indicator p");
    submitButton.prop("disabled", false);
    loadingIndicator.hide();

        // Add reCAPTCHA token and submit the form via AJAX
        $('form').on('submit', function(event) {
            event.preventDefault(); // Prevent form submission to generate the token first
            
            // Execute reCAPTCHA and get the token
            // grecaptcha.ready(function() {
            //     grecaptcha.execute('{{ env('RECAPTCHA_SITE_KEY') }}', { action: 'submit' }).then(function(token) {
            //         // Set the token in the hidden input field
            //         $('#recaptcha_token').val(token);
                    
            //         // Trigger the form submit after the token is added
            //         handleFormSubmission();
            //     });
            // });
            handleFormSubmission();

        });

        // Function to handle the form submission via AJAX
        function handleFormSubmission() {
            var submitButton = $(".send-contact");
            var loadingIndicator = $(".loading-indicator p");
            var _token = $("input[name='_token']").val();
            var name = $("input[name='name']").val();
            var email = $("input[name='email']").val();
            var type = $("select[name='type']").val();
            var message = $("textarea[name='message']").val();
            var recaptcha_token = $("input[name='recaptcha_token']").val();

            $.ajax({
                url: "{{ route('storeContact') }}",
                type: 'POST',
                data: {
                    _token: _token,
                    name: name,
                    email: email,
                    type: type,
                    message: message,
                    // recaptcha_token: recaptcha_token
                },
                beforeSend: function() {
                    submitButton.prop("disabled", true);
                    loadingIndicator.show(); // Show loading indicator
                },
                success: function(data) {
                    if (data.errors) {
                        printContactErrorMsg(data.errors);
                    }
                    if (data == 1) {
                        // Reset form fields
                        $("input[name='name']").val('');
                        $("input[name='email']").val('');
                        $("input[name='mobile']").val('');
                        $("textarea[name='message']").val('');
                        $(".print-contacterror-msg").css('display', 'none');
                        Swal.fire({
                            icon: 'success',
                            text: '@lang('site.message-sent')',
                            showConfirmButton: false,
                            timer: 4000,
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
                error: function (data) {
                    toastr.error("@lang('site.error')");
                    Swal.fire({
                            icon: 'error',
                            text: '@lang('site.add to wishlist')',
                            showConfirmButton: false,
                            timer: 4000,
                            position: 'top-end',
                            toast: true,
                            customClass: {
                                popup: 'swal2-popup-custom',
                                title: 'swal2-title-custom',
                                content: 'swal2-content-custom'
                            }
                        });
                },
                complete: function() {
                    loadingIndicator.hide(); // Hide the loading indicator
                    submitButton.prop("disabled", false); // Re-enable the submit button
                }
            });
        }

        // Function to print error messages
        function printContactErrorMsg(msg) {
            $(".print-contacterror-msg").find("ul").html('');
            $(".print-contacterror-msg").css('display', 'block');
            $.each(msg, function(key, value) {
                $(".print-contacterror-msg").find("ul").append('<li>' + value + '</li>');
            });
        }
    });
</script>

@endpush