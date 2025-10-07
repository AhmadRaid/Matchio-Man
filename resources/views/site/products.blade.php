@extends('site.index')
@section('title', trans('site.products store') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.products store')])
    <div class="stadiums_filter">
      <div class="container-fluid">
        <form class="col-md-8 co1-12 m-auto" action="{{route('product.filter')}}" method="post">
        @csrf
              @if(!empty( $_GET['location_id']))
              @php
              $filter_locations=explode(',',$_GET['location_id']);
              @endphp
              @endif

          <div class="row g-3">
            <div class="col-md-6">
              <select name="location_id[]" id="location_id" class="form-select">
                <option value="">@lang('site.location')</option>
                @foreach (\App\Models\Location::get() as $city)
                <option value="{{$city->id}}" @if(!empty($filter_locations) && in_array($city->id, $filter_locations)) selected @endif>{{ $city->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              @if(!empty( $_GET['sport_type']))
              @php
              $filter_types=explode(',',$_GET['sport_type']);
              @endphp
              @endif
              <select onchange="this.form.submit();" class="form-select form-control" name="sport_type[]">
                <option value hidden>@lang('site.choose type')</option>
                <option value="football" @if(!empty($filter_types) && in_array('football', $filter_types)) selected @endif>@lang('main.pending_vendors.football')</option>
                <option value="paddle" @if(!empty($filter_types) && in_array('paddle', $filter_types)) selected @endif>@lang('main.pending_vendors.paddle')</option>
                <option value="both" @if(!empty($filter_types) && in_array('both', $filter_types)) selected @endif>@lang('main.pending_vendors.both')</option>
              </select>
            </div>
            <div class="col-12">
              <div class="d-flex align-items-center gap-3">
                <input
                  type="text" name="search" value="{{ request('search') }}"
                  class="form-control"
                  placeholder="@lang('site.search for club')"
                />
                <button class="filter_search">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  <!-- الملاعب -->
       <section class="stadiums py-5">
      <div class="container-fluid">

   @if($products->count()>0)
        <div class="row row-cols-lg-3 row-cols-md-2 row-cols-1 g-3">

        @forelse($products as $value)
        <div class="col">
          @include('site.includes.product-section',['product' => $value])
        </div>
        @empty

        @endforelse
    </div>

            {{$products->appends($_GET)->links('vendor.pagination.custom')}}
                  </div>

        @else

        <h4>@lang('site.no data')</h4>
        <img loading="lazy" src="{{url('site')}}/images/no-data.svg" alt="empty image" class="w-75 m-auto">
        @endif
              </div>

    </section>


@endsection
@push('custom-js')
<script>
  $(function() {
      // let currekncy = "@lang('site.sar')";
    var priceFromInput = document.querySelector("[name='from_price']");
    var priceToInput = document.querySelector("[name='to_price']");
    $( "#slider-range" ).slider({
      range: true,
      min: 0, 
      max: {{getMaxPriceOfProducts()}},
      values: [ 0, {{getMaxPriceOfProducts()}} ],
      slide: function( event, ui ) {
        $("#amount").val("@lang('main.riyal')" + ui.values[0] + " - @lang('main.riyal')" + ui.values[1]);
        priceFromInput.value = ui.values[0] ;
        priceToInput.value = ui.values[1] ;
      }
    });
    $("#amount").val("@lang('main.riyal')" + $("#slider-range").slider("values", 0) + " - @lang('main.riyal')" + $("#slider-range").slider("values", 1));
    priceFromInput.value = ui.values[0] ;
    priceToInput.value = ui.values[1] ;
  });
  document.querySelectorAll('.category-filter').forEach(function (radio) {
    radio.addEventListener('change', function () {
      const url = new URL(window.location.href);
      url.searchParams.delete('subcategory');
      url.searchParams.set('category', this.value); 
      window.location.href = url.toString();
    });
  });
</script>

@endpush