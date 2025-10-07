@if($home_car_brands->count() >0)
    <!-- ماركة السيارات -->
    <section class="partners py-5">
      <div class="container-fluid">
        <h2 class="section-title mb-4 mb-md-5">@lang('site.home brands')</h2>
        <div class="owl-carousel">
          @foreach($home_car_brands as $home_banner)
          <div class="card">
            <div class="card-img-top">
              @if($home_banner->getFirstMediaUrl('banners_image','thumb'))
              <img src="{{$home_banner->getFirstMediaUrl('banners_image','thumb')}}" alt="{{$home_banner->title}}" />
              @else
              <img src="{{url('storage/'.app(App\Models\GeneralSettings::class)->logo)}}" alt="{{$home_banner->brand_title}}" />
              @endif
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif