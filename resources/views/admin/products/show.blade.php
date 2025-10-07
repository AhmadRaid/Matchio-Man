@extends('admin.index')
@push('custom-css')
<!-- <style type="text/css">
   .card-body{
      display: inline-flex;
    text-align: justify;
   }
   .cursor-img{
      margin: 42px;
   }
   .nav-link.active{
      color: #fff !important;
   }
</style> -->
@endpush
@section('content')
   <div class="content-wrapper">
      <div class="container-fluid">
         <!-- Content Header (Page header) -->
         <div class="content-header">
            @include('admin.partials.breadcrumb')
         </div>
         <div class="content">
            <div class="main-section row g-3">
               <div class="sticky-side col-md-4">
                  <div class="card">
                     <div class="card-body">
                        <div class="customer-avatar-section position-relative overflow-hidden border-bottom pb-3">
                           <div class="d-flex align-items-center flex-column">
                              @if($product->getFirstMediaUrl('products_image','thumb'))
                              <img src="{{$product->getFirstMediaUrl('products_image','thumb')}}" class="img-fluid rounded-circle mb-3" width="120" alt="product">
                              @else
                              <img src="{{ url('/dashboard') }}/dist/img/no-photo.png" class="img-fluid rounded-circle mb-3" alt="@lang('main.users.NoOfferImage')">
                              @endif
                              <div class="customer-info text-center mb-2">
                                 <h5 class="mb-1">{{$product->name}}</h5>
                                 <div class="Stars" style="--rating:;"></div>
                                 @if($product->discount)
                                 <div class="d-flex gap-2">
                                    <small class="text-decoration-line-through">{{$product->price}} @lang('main.egp')</small>
                                    <b>{{$product->real_price}} @lang('main.egp')</b>
                                 </div>
                                 @else
                                 <span>{{$product->price}} @lang('main.egp')</span>
                                 @endif
                              </div>

                              <button type="button" id="statusButton" class="status-tag {{ $product->status == 'show' ? 'accepted' : 'declined' }} border-0">
                                 <i class="highlight" style="--iteration-count: infinite;"></i>
                                 <p class="status-tag__txt">
                                 @lang('main.products.status')
                                 {{__('main.products.'.$product->status)}}
                                 </p>
                              </button>
                           </div>
                        </div>

                        <div class="customer-details py-3">
                           <div class="d-flex flex-column gap-2">
                              <div class="d-flex gap-2">
                                 <i class="bi bi-tag"></i>
                                 <div>
                                    <small class="fw-bold mb-1"> @lang('main.products.type')</small>
                                    <p class="m-0">{{__('main.products.'.$product->type)}}</p>
                                 </div>
                              </div>
                              <div class="d-flex gap-2">
                                 <i class="bi bi-eye"></i>
                                 <div>
                                    <small class="fw-bold mb-1"> @lang('main.products.views')</small>
                                    <p class="m-0">{{$product->views}}</p>
                                 </div>
                              </div>

                              <div class="d-flex gap-2">
                                 <i class="bi bi-patch-check"></i>
                                 <div>
                                    <small class="fw-bold mb-1">@lang('main.products.created_at')</small>
                                    <p class="m-0">{{$product->created_at}}</p>
                                 </div>
                              </div>
                           </div>
                        </div>  
                     </div>
                  </div>
               </div>
                <div class="main-side col-md-8">
                    @if($product->admin?->pending_vendor)
                    <div class="card mt-3">
                       <div class="card-header">
                          <h5>@lang('main.car pending_vendor')</h5>
                       </div>
                       <div class="card-body">
                            <a class="text-decoration-underline" href="{{route('pending_vendors.show',$product->admin?->pending_vendor_id)}}"><i class="bi bi-person-badge"></i>{{$product->admin?->pending_vendor?->full_name}}</a>
                        </div>
                    </div>
                    @endif
                    <div class="card mt-3">

                       <div class="card-header">
                          <h5>@lang('main.products.details')</h5>
                       </div>
                       <div class="card-body">
                          <dl class="row">
                             <dt class="col-sm-4">@lang('main.products.price')</dt>
                             <dd class="col-sm-8">{{ $product->price }} @lang('main.sar')</dd>
                    
                             <dt class="col-sm-4">@lang('main.products.description_ar')</dt>
                             <dd class="col-sm-8">{{ $product->description_ar }}</dd>
                    
                             <dt class="col-sm-4">@lang('main.products.car_brand')</dt>
                             <dd class="col-sm-8">{{ $product->car_brand?->brand_name }}</dd>
                    
                             <dt class="col-sm-4">@lang('main.products.car_model')</dt>
                             <dd class="col-sm-8">{{ $product->car_model?->model_name }}</dd>
                    
                             <dt class="col-sm-4">@lang('main.products.car_model_year')</dt>
                             <dd class="col-sm-8">{{ $product->car_model_year }}</dd>
                    
                             <dt class="col-sm-4">@lang('main.products.car_kilometers')</dt>
                             <dd class="col-sm-8">{{ $product->car_kilometers }}</dd>

                             <dt class="col-sm-4">@lang('main.products.fuel_type')</dt>
                             <dd class="col-sm-8">{{ __('main.products.'.$product->fuel_type) }}</dd>
                                              </dl>
                       </div>
                    </div>
                </div>
            </div>
         </div>
      </div>
   </div>
@endsection
