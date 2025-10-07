@extends('site.index')
@section('title', trans('site.profile') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.profile')])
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
                <p class="fs-5 fw-bold main mb-4">@lang('site.my profile')</p>
                <form id="update-profile-form" enctype="multipart/form-data" method="post">
                    @csrf
                <div class="row gy-4 mb-4">
                  <!-- الاسم -->
                  <div class="col-12">
                    <input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" type="text" placeholder="@lang('site.name write here')"/>
                    <div class="invalid-feedback d-block" id="name_error"></div>
                  </div>
                  <!-- البريد الالكتروني -->
                    <div class="col-12">
                        <input class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" type="email" placeholder="@lang('site.email write here')">
                        <div class="invalid-feedback d-block" id="email_error"></div>
                    </div>
                  <!-- رقم الجوال -->
                  <div class="col-12">
                    <div class="input-group">
                        <input class="form-control" id="mobile" name="mobile" value="{{ old('mobile', $user->mobile) }}" type="text" placeholder="@lang('site.mobile write here')" />
                        <span class="input-group-text bg-transparent"> +968 </span>
                    </div>
                    <div class="invalid-feedback d-block" id="mobile_error"></div>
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
$(document).on('submit', '#update-profile-form', function(e) {
    e.preventDefault();

    let form = $(this);
    let btn = form.find('button[type="submit"]');
    let formData = new FormData(this);

    // Reset errors
    $('.invalid-feedback').text('');
    form.find('.is-invalid').removeClass('is-invalid');

    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.ajax({
        url: "{{ route('user.update_profile') }}", 
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            btn.prop('disabled', false).text('@lang("site.save")');

            if (res.errors) {
                $.each(res.errors, function(key, val) {
                    let input = form.find('[name="' + key + '"]');
                    input.addClass('is-invalid');
                    form.find('#' + key + '_error').text(val[0]);
                });
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'تم التحديث',
                    text: res.message || '@lang('site.updated done')',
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
        error: function() {
            btn.prop('disabled', false).text('@lang("site.save")');
            alert('حدث خطأ غير متوقع!');
        }
    });
});
</script>
@endpush