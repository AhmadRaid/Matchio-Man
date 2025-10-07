@extends('site.index')
@push('custom-css')
<style>
/*  .time-slot {*/
/*  display: inline-block;*/
/*  margin: 4px;*/
/*  cursor: pointer;*/
/*}*/
/*.time-slot input {*/
/*  display: none;*/
/*}*/
/*.time-slot span {*/
/*  padding: 6px 12px;*/
/*  border: 1px solid #007bff;*/
/*  border-radius: 6px;*/
/*  transition: 0.2s;*/
  
/*}*/

/*.time-slot input:checked + span {*/
/*  background: #007bff;*/
/*  color: #fff;*/
/*}*/
.auth-icon{
    padding-block: 8px !important;
}
</style>

@endpush
@section('title', $product->club_name)
@section('content')
  <section class="breadcrumb-wrapper single" aria-label="breadcrumb">
    <div class="container-fluid">
      <ol class="breadcrumb m-0">
        <li class="breadcrumb-item active" aria-current="page">{{$product->club_name}}</li>
      </ol>
    </div>
  </section>
@php
                        $hall = $product->halls()->first();
                    @endphp
<!-- تفاصيل الملعب -->
  <div class="stadium-single py-5">
    <div class="container-fluid">
      <div class="fixed-price d-md-none d-block main-bg text-white p-3 rounded-3 mb-3" style="background-image:unset !important">
             <div class="d-flex align-items-center gap-2">
                      <img src="{{url('site')}}/images/currency.svg" alt style="width: 20px;
    filter: brightness(0) invert(1);" />
                        <p>سعر الساعة</p>
                      <div class="prices d-flex gap-2 align-items-center justify-content-center">
                          
                        @if($hall->discount)
                            <p class="card-price font_num">
                                <span>{{ number_format($hall->discounted_price, 2) }} @lang('main.riyal')</span>
                            </p>
                            <p class="old-price font_num">{{ number_format($hall->price_per_hour, 2) }} @lang('main.riyal')</p>
                        @else
                            <p class="card-price font_num">
                                <span>{{ number_format($hall->price_per_hour, 2) }} @lang('main.riyal')</span>
                            </p>
                        @endif
                    </div>

                    </div> 
          </div>
      <div class="stadium-wrapper">
        <main class="main-side col-12 col-lg-8">
          <!-- slider images -->
          @if ($product->getFirstMediaUrl('document','thumb'))
          <div class="slider">
            <div class="owl-carousel owl-theme one">
              @foreach($product->getMedia('document') as $val)
                <?php $imageUrl=url('/storage/pending_vendors_images/'.$val->id.'/'.$val->file_name);?>
                <div class="item-box">
                  <img loading="lazy" src="{{ $imageUrl}}" alt="image of {{$product->club_name}}" />
                </div>
              @endforeach
            </div>
          </div>
          @endif
          @include('site.includes.court-reservation',['product' => $product])
          @if($product->description)
          <div class="card mt-4">
            <div class="card-header bg-transparent px-0 main">
              @lang('site.description')
            </div>
            <div class="card-body px-0">
                {{$product->description}}
            </div>
          </div>
          @endif
        </main>
        <!-- sticky aside -->
        <aside class="sticky-side col-12 col-lg-4">
          <div class="stadiums stadium_details">
            <div class="card mb-3">
              <div class="card-body px-0">
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="card-title m-0">  {{$product->club_name}}</h5>
                </div>
                @if($hall->activeDiscount)
                <div class="ribbon">
                  <span> {{ $hall->activeDiscount?->discount_value }} {{__('main.orders.'.$hall->activeDiscount?->discount_type)}} </span>
                </div>
                @endif
                
                <div class="d-flex align-items-center gap-1 mt-2">
                    @auth('web')
                      <a aria-label="fav bg-transparent position-relative z-3" href="{{ route('user-wishlist-add',$product->id) }}" class="fav bg-transparent position-relative z-3 add-to-wish" data-id="{{$product->id}}">
                          <i class="bi @if($product->is_fav()) bi-heart-fill @else bi-heart @endif me-1"></i> 
                      </a>
                      @else
                      <a href="#" class="fav bg-transparent position-relative z-3 fav-guest" data-bs-target="#loginModal">
                        <i class="bi bi-heart me-1"></i>
                      </a>
                    @endauth
                    <div class="badge position-relative top-0 m-0">
                      <i class="bi bi-star-fill"></i>
                      <span>
                        {{$product->avg_rate ?? 0}}
                      </span>
                    </div>
                </div>
                <div class="row g-2 my-2">
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <img src="{{url('site')}}/images/stadium.svg" alt />
                      {{__('main.pending_vendors.'.$product->sport_type)}}

                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-geo-alt"></i>
                      {{$product->location?->name}}
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <img src="{{url('site')}}/images/currency.svg" alt />
                      <div class="prices d-flex gap-2 align-items-center justify-content-center">
                        @if($hall->discount)
                            <p class="card-price font_num">
                                <span>{{ number_format($hall->discounted_price, 2) }} @lang('main.riyal')</span>
                            </p>
                            <p class="old-price font_num">{{ number_format($hall->price_per_hour, 2) }} @lang('main.riyal')</p>
                        @else
                            <p class="card-price font_num">
                                <span>{{ number_format($hall->price_per_hour, 2) }} @lang('main.riyal')</span>
                            </p>
                        @endif
                    </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-transparent px-0 main">
                  @lang('site.working hours')
                </div>
              <div class="card-body px-0">
                @foreach($product->working_hours as $val)
                    <div class="d-flex align-items-center justify-content-between my-2">
                        <span>{{ __('main.'.$val->day) }}</span> 
                        <span>
                            @if($val->type == 'off')
                                {{ __('main.'.$val->type) }}
                            @else
                                @php
                                    $from = \Carbon\Carbon::parse($val->morning_from)->format('h:i A');
                                    $to = \Carbon\Carbon::parse($val->evening_to)->format('h:i A');
                                    $from = str_replace(['AM', 'PM'], [__('main.am'), __('main.pm')], $from);
                                    $to = str_replace(['AM', 'PM'], [__('main.am'), __('main.pm')], $to);
                                @endphp
                                <span>
                                    {{ $from }} - {{ $to }}
                                </span>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>


            </div>
            @if($product->map_location != null)
            <div class="card">
                <div class="card-header bg-transparent px-0 main">
                 @lang('site.map_location')
                </div>
              <div class="card-body px-0">
                  {!! $product->map_location !!}
              </div>
            </div>
            @endif
          </div>
        </aside>
      </div>
    </div>
  </div>
@endsection
