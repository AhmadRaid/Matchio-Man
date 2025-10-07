@extends('site.index')
@section('title', trans('site.edit my club') )
@push('custom-css')
<style>
    .invalid-feedback{
        display:block !important;
    }
</style>
@endpush

@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.edit my club')])
@php $user = auth('web')->user();
$club = $user->pending_vendor;
@endphp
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
              <h2 class="fs-5 fw-bold mb-4">@lang('site.club info')</h2>
              <form action="{{ route('vendor.updateClub', $club->id) }}" method="POST">
                @csrf
                 @method('PUT')
                <div class="row gy-4 mb-4">
                  <!-- الاسم -->
                  <div class="col-12">
                    <input
                      class="form-control"  @error('club_name') is-invalid @enderror
                      name="club_name"
                      value="{{old('club_name', $club->club_name)}}"
                      type="text"
                      placeholder="@lang('site.club_name')"
                    />
                    @error('club_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                   {{--<div class="col-md-12">
                    <div class="input-group">
                      <span class="input-group-text bg-transparent"> +968 </span>
                      <input
                        type="text"
                        name="mobile"
                        value="{{old('mobile', $club->mobile) }}"
                        class="form-control"  @error('mobile') is-invalid @enderror
                        placeholder="@lang('site.mobile')"
                        aria-describedby="phone_num"
                      />
                    </div>
                    @error('mobile')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  
                  
                  <div class="col-md-12">
                    <div class="input-group">
                      <span class="input-group-text bg-transparent"> +968 </span>
                      <input
                        type="text"
                        name="another_mobile"
                        value="{{old('another_mobile', $club->another_mobile) }}"
                        class="form-control"  @error('another_mobile') is-invalid @enderror
                        placeholder="رقم الهاتف"
                        aria-describedby="phone_num"
                      />
                    </div>
                    @error('another_mobile')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div> --}}
                  <!-- المدينة / الموقع -->
                  <div class="col-12">
                      <select name="location_id" id="location_id" class="form-select"  @error('location_id') is-invalid @enderror>
                        <option value="" hidden>@lang('site.location')</option>
                        @foreach(\App\Models\Location::get() as $value)
                        <option value="{{$value->id}}" @if($value->id == old('location_id') || $value->id == $club->location_id) selected @endif>{{$value->name}}</option>
                        @endforeach
                      </select>
                      @error('location_id')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                  </div>
                  <!-- نوع الرياضة المتوفرة -->
                  <div class="col-12">
                      <select name="sport_type" id="sport_type" class="form-select"  @error('sport_type') is-invalid @enderror>
                        <option value="" hidden>@lang('site.sport_type')</option>
                        <option value="">@lang('main.choose')</option>
                        <option value="football" @if(old('sport_type',$club->sport_type) == 'football') selected @endif>@lang('main.pending_vendors.football')</option>
                        <option value="paddle" @if(old('sport_type',$club->sport_type) == 'paddle') selected @endif>@lang('main.pending_vendors.paddle')</option>
                        <option value="both" @if(old('sport_type',$club->sport_type) == 'both') selected @endif>@lang('main.pending_vendors.both')</option>
                      </select>
                      @error('sport_type')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                  </div>
                  <div class="col-md-4">
                    <button
                      type="submit"
                      class="main-outline-btn brdrt w-100 mt-3"
                    >@lang('site.save and edit')
                      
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

</script>
@endpush
