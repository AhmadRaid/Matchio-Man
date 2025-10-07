@extends('site.index')
@section('title', trans('site.my-favorites') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.my-favorites')])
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
              <div class="stadiums favourite row row-cols-1 g-3">
                @forelse($favorites as $favorite)
                <div class="col">
                  @include('site.includes.product-section',['product' => $favorite->pending_vendor])
                </div>
                @empty
                <div id="no-favorites">
                    <div class="d-flex gap-3 flex-column text-center">
                        <span> @lang('site.no favs')</span>
                        <img src="{{ asset('site/images/no-data.svg') }}" class="w-100" alt="no data found" />
                    </div>
                </div>
                @endforelse
              </div>
            </div>
          </main>
        </div>
      </div>
    </section>
@endsection
@push('custom-js')
<script>
$(document).on("click", ".del-fav", function () {
    let button = $(this);
    let favId = button.data('id');
    let parentSelector = button.data('parent') || '.col';
    $.ajax({
        url: "{{ route('favorite.remove') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: favId
        },
        success: function (res) {
            if (res.status) {
                button.closest(parentSelector).remove(); 
                Swal.fire({
                    icon: 'success',
                    text: 'تم حذف المنتج من المفضلة',
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    showConfirmButton: false
                });

                // لو مفيش عناصر متبقية
                if ($('.cars .col').length === 0) {
                    $('.cars').html('<p class="text-center">لا توجد منتجات مفضلة حالياً</p>');
                }
            }
        }
    });
});
</script>
@endpush
