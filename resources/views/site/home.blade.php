@extends('site.index')
@section('title', app(App\Models\GeneralSettings::class)->site_name())
@section('content')
  <section
      class="hero-sec"
      style="background: url('{{ url('site') }}/images/line.svg') var(--main)"
    >
      <div class="container-fluid h-100">
        <div class="content" data-aos="zoom-out">
          <div class="type-wrap" aria-live="polite">
            <h1 id="typeText" class="type-text">  {!! app(App\Models\LandingSettings::class)->banner_title() !!}</h1>
            <span id="caret" class="caret" aria-hidden="true"></span>
          </div>
          <p class="col-md-7 mx-auto">
              {!! app(App\Models\LandingSettings::class)->banner_text() !!}
          </p>
          <div class="col-lg-auto col-12 mx-auto">
            <a href="{{route('clubs')}}" class="white-btn book-btn w-100 px-md-4">
              <span>@lang('site.book now')</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- من نحن -->
  @include('site.includes.about-section')
    @if($resershed_products->count() > 0)
    <!-- أكثر الملاعب بحثًا -->
    <section class="stadiums main-bg py-5">
      <div class="container-fluid">
        <h2 data-aos="zoom-in-up" class="section-title text-center">
          @lang('site.most researched')
        </h2>

        <div class="owl-carousel outer-carousel">
          @foreach($resershed_products as $value)
          <div class="col">
            @include('site.includes.product-section',['product' => $value])
          </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif
    
    @if($products->count() > 0)
    <!-- الملاعب -->
    <section class="stadiums py-5">
      <div class="container-fluid">
        <h2 data-aos="zoom-in-up" class="section-title text-center">@lang('site.clubs')</h2>

        <div class="row row-cols-lg-3 row-cols-md-2 row-cols-1 g-3">
          @foreach($products as $value)
          <div class="col">
            @include('site.includes.product-section',['product' => $value])
          </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif 
    
    @if($user_rates->count() > 0)
    <!-- نتائج تتحدث عن نفسها -->
    <section class="review py-5">
      <div class="container-fluid">
        <h2 data-aos="zoom-in-up" class="section-title text-center">
          @lang('site.user rates')
        </h2>
        <div class="owl-carousel">
          @foreach($user_rates as $value)
          <div class="card" data-aos="fade-right">
            <div class="card-body p-4">
              <div
                class="d-flex align-items-center justify-content-between mb-3"
              >
                <h5 class="card-title m-0">{{$value->name}}</h5>
                <i class="fa-solid fa-quote-right fs-3"></i>
              </div>
              <p>{{ $value->note }}
              </p>
              <div class="Stars mt-2 text-center" style="--rating: {{$value->star}}"></div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>
    @endif
    <!-- المقالات -->
    <section class="blogs py-5">
      <div class="container-fluid">
        <h2 data-aos="zoom-in-up" class="section-title text-center">@lang('site.blogs')</h2>
        <div class="owl-carousel">
          @forelse($home_blogs as $blog)
                @include('site.includes.blog-section',['blog' => $blog])
            @empty
                <span>@lang('site.no data')</span>
            @endforelse
        </div>
      </div>
  </section>
@endsection