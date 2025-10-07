@extends('site.index')
@section('title', trans('site.change-password') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.change-password')])
<section class="profile py-5 mb-5">
      <div class="container-fluid">
        <div class="row">
          @include('site.includes.profile-menu')
          <main class="col col-md-8 col-lg-9">
            <!-- action : open profile nav @ sm media -->
            <button id="profile_nav" class="d-md-none">
              <h6>صفحات @lang('site.my profile')</h6>
              <i class="bi bi-list"></i>
            </button>
            <!-- end -->
            <div class="profile-data">
              <h2 class="fs-5 fw-bold mb-4">@lang('site.change password')</h2>
              <form method="post" id="update-password-form" action="{{route('update-password-profile')}}">
                @csrf
                <div class="row gy-4 mb-4">
                  <div class="col-12">
                    <div class="input-group mb-2">
                      <input
                        type="password" name="current_password"
                        class="form-control"
                        placeholder="@lang('site.password')"
                      />
                      <button
                        type="button"
                        class="input-group-text pass bg-transparent"
                        id="basic-addon2"
                      >
                        <i class="bi bi-lock"></i>
                      </button>
                    </div>
                    <span class="text-danger" id="current_password_error"></span>
                    <a  data-bs-toggle="modal" data-bs-target="#forgotPassModal" class="forgot text-decoration-underline"> <small> @lang('site.forgot password')</small></a>
                  </div>
                  <div class="col-12">
                    <div class="input-group">
                      <input
                        type="password" name="password"
                        class="form-control"
                        placeholder="@lang('site.password')"
                      />
                      <button
                        type="button"
                        class="input-group-text pass bg-transparent"
                        id="basic-addon2"
                      >
                        <i class="bi bi-lock"></i>
                      </button>
                    </div>
                    <span class="text-danger" id="password_error"></span>
                  </div>
                  <div class="col-12">
                    <div class="input-group">
                      <input
                        type="password" 
                        name="password_confirmation"
                        class="form-control"
                        placeholder="@lang('site.password_confirmation')"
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
                    <span class="text-danger" id="password_confirmation_error"></span>
                  </div>
                  <div class="col-md-4">
                    <button
                      type="submit"
                      class="main-outline-btn brdrt w-100 mt-3"
                    >
                      @lang('site.save edits')
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </main>
        </div>
      </div>
    </section>
@endsection
@push('custom-js')
<script>
$(document).on('submit', '#update-password-form', function(e) {
    e.preventDefault();

    let form = $(this);
    let submitBtn = form.find('button[type="submit"]');
    let formData = new FormData(this);

    submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.ajax({
        url: "{{ route('update-password-profile') }}",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(res) {
            submitBtn.prop('disabled', false).text('حفظ');
            form.find('small.text-danger').remove();
            if (res.errors) {
                $.each(res.errors, function(key, value) {
                    form.find('[name="' + key + '"]').closest('.input-group').after(
                        '<small class="text-danger d-block mt-1">' + value[0] + '</small>'
                    );
                });
            } else if (res.data === 3) {
                Swal.fire({
                            icon: 'error',
                            title: 'كلمة المرور الحالية ليست صحيحة',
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
            } else if (res.data === 1) {
                Swal.fire({
                            icon: 'success',
                            title: 'تم التحديث',
                            text: '@lang('site.updated done')',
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
                form[0].reset(); 
            }
        },

        error: function(xhr) {
            submitBtn.prop('disabled', false).text('حفظ');
            alert('حدث خطأ غير متوقع!');
        }
    });
});
</script>
@endpush