@extends('admin.index')
@section('content')
<style>
  
</style>
<div class="content-wrapper">
    <div class="container-fluid add-form-list">
        <div class="content-header">
            @include('admin.partials.breadcrumb')
        </div>
        <div class="content">
            @include('admin.layouts.alerts')
            <div class="iq-edit-list-data">
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="personal-information" role="tabpanel" aria-labelledby="pills-personal-information" tabindex="0">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="customer-avatar-section border-bottom pb-3">
                                            <div class="d-flex align-items-center flex-column">
                                                <img src="{{ url('/dashboard') }}/dist/img/avatar.png" class="img-fluid rounded-circle mb-3" data-toggle="modal" width="120" height="120" alt="User avatar">
                                                <div class="customer-info text-center mb-3">
                                                    <h5 class="mb-1">{{$pending_vendor->full_name}}</h5>
                                                </div>
                                                <button type="button" id="statusButton" class="status-tag border-0 {{$pending_vendor->status}} border-0" data-bs-toggle="modal" data-bs-target="#userStatusModal">
                                                    <i class="highlight" style="--iteration-count: infinite;"></i>
                                                    <p class="status-tag__txt">@lang('main.pending_vendors.p_status') {{__('main.pending_vendors.'.$pending_vendor->status)}}</p>
                                                    <i class="bi bi-chevron-left status-tag__txt"></i>
                                                </button>
                                                
                                                <a href="{{route('pending_vendors.edit',$pending_vendor->id)}}" class="mt-3 status-tag btn btn-warning">اذهب لتعديل بيانات الملعب</a>
                                            </div>
                                        </div>
                                        <div class="customer-details py-3">
                                            <div class="d-flex flex-column gap-2">
                                                <div class="data-box d-flex gap-2">
                                                    <i class="bi bi-envelope"></i>
                                                    <div class="data-box-txt">
                                                        <small class="fw-bold mb-1"> @lang('main.pending_vendors.email')</small>
                                                        <p class="m-0"><a href="mailto:{{$pending_vendor->email}}">{{ $pending_vendor->email }}</a></p>
                                                    </div>
                                                </div>

                                                <div class="data-box d-flex gap-2">
                                                    <i class="bi bi-telephone"></i>
                                                    <div class="data-box-txt">
                                                        <small class="fw-bold mb-1"> @lang('main.pending_vendors.mobile')</small>
                                                        <p class="m-0"><a href="tel:+968{{$pending_vendor->mobile}}">968{{ $pending_vendor->mobile }}+</a></p>
                                                    </div>
                                                </div>
                                                <div class="data-box d-flex gap-2">
                                                    <i class="bi bi-telephone"></i>
                                                    <div class="data-box-txt">
                                                        <small class="fw-bold mb-1"> @lang('main.pending_vendors.another_mobile')</small>
                                                        <p class="m-0"><a href="tel:+968{{$pending_vendor->another_mobile}}">968{{ $pending_vendor->another_mobile }}+</a></p>
                                                    </div>
                                                </div>
                                                <div class="data-box d-flex gap-2">
                                                    <i class="bi bi-calendar-event"></i>
                                                    <div class="data-box-txt">
                                                        <small class="fw-bold mb-1"> @lang('main.pending_vendors.created_at')</small>
                                                        <p class="m-0">{{ $pending_vendor->created_at }}</p>
                                                    </div>
                                                </div>
                                                <div class="data-box d-flex gap-2">
                                              <i class="bi bi-building"></i>
                                              <div class="data-box-txt">
                                                <small class="fw-bold mb-1">@lang('main.pending_vendors.club_name')</small>
                                                <p class="m-0">{{ $pending_vendor->club_name }}</p>
                                              </div>
                                            </div>
                                            <div class="data-box d-flex gap-2">
                                              <i class="bi bi-geo-alt"></i>
                                              <div class="data-box-txt">
                                                <small class="fw-bold mb-1">@lang('main.pending_vendors.city_name')</small>
                                                <p class="m-0">{{ $pending_vendor->location?->name }}</p>
                                              </div>
                                            </div>
                                            <div class="data-box d-flex gap-2">
                                              <i class="bi bi-card-list"></i>
                                              <div class="data-box-txt">
                                                <small class="fw-bold mb-1">@lang('main.pending_vendors.sport_type')</small>
                                                <p class="m-0">{{ $pending_vendor->sport_type }}</p>
                                              </div>
                                            </div>
                                            @if($pending_vendor->paddle_halls_count > 0)
                                            <div class="data-box d-flex gap-2">
                                              <i class="bi bi-card-list"></i>
                                              <div class="data-box-txt">
                                                <small class="fw-bold mb-1">@lang('main.pending_vendors.paddle_halls_count')</small>
                                                <p class="m-0">{{ $pending_vendor->paddle_halls_count }}</p>
                                              </div>
                                            </div>
                                            @endif
                                            @if($pending_vendor->football_halls_count > 0)
                                            <div class="data-box d-flex gap-2">
                                                  <i class="bi bi-card-list"></i>
                                                  <div class="data-box-txt">
                                                    <small class="fw-bold mb-1">@lang('main.pending_vendors.football_halls_count')</small>
                                                    <p class="m-0">{{ $pending_vendor->football_halls_count }}</p>
                                                  </div>
                                                </div>
                                             @endif     
                                                                                         @if($pending_vendor->supports_products == 1)

                                            <div class="data-box d-flex gap-2">
                                                  <i class="bi bi-card-list"></i>                                                  <div class="data-box-txt">

                                        <small class="fw-bold mb-1">يدعم منتجات إضافية</small>
@if(!empty($pending_vendor->products) && is_iterable($pending_vendor->products))

                                               @foreach($pending_vendor->products as $product)
    @php
        $decoded = is_string($product) ? json_decode($product, true) : $product;
    @endphp
    <p class="m-0">{{ $decoded['title'] }} - (السعر {{ $decoded['price'] }})</p><br>
@endforeach

                                                @else
                                                    <p class="text-muted">لا توجد منتجات</p>

                                                @endif
                                            </div>
                                             </div>
                                                                                         @endif
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="row g-3 mb-3">
      <div class="col-md-4 col-12">
      @if(! $pending_vendor->vendor)
        <a role="button" class="info-box text-center" data-bs-toggle="modal" data-bs-target="#linkAccountModal">
          <span class="info-box-icon mb-2">
            <svg class="stroke" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="48" height="" x="0" y="0" viewBox="0 0 511.995 511.995" style="enable-background:new 0 0 512 512" xml:space="preserve"><g><path d="M323.005 232.762h-38.021a4.552 4.552 0 0 0-4.551 4.551v38.021a4.55 4.55 0 0 0 4.551 4.551h38.021a4.55 4.55 0 0 0 4.551-4.551v-38.021a4.552 4.552 0 0 0-4.551-4.551zM382.064 7.5h-38.021a4.552 4.552 0 0 0-4.551 4.551v38.021a4.55 4.55 0 0 0 4.551 4.551h38.021a4.55 4.55 0 0 0 4.551-4.551V12.051a4.552 4.552 0 0 0-4.551-4.551zM462.632 187.639H424.61a4.552 4.552 0 0 0-4.551 4.551v38.021a4.55 4.55 0 0 0 4.551 4.551h38.021a4.55 4.55 0 0 0 4.551-4.551V192.19a4.55 4.55 0 0 0-4.55-4.551zM484.683 67.898h-66.18a4.55 4.55 0 0 0-4.551 4.551v66.18a4.55 4.55 0 0 0 4.551 4.551h66.18a4.55 4.55 0 0 0 4.551-4.551v-66.18a4.552 4.552 0 0 0-4.551-4.551zM217.142 269.313c-22.551 0-40.896 18.346-40.896 40.896 0 22.551 18.346 40.896 40.896 40.896s40.896-18.346 40.896-40.896-18.346-40.896-40.896-40.896zM321.992 112.869h-19.447a4.552 4.552 0 0 0-4.551 4.551v74.181a4.552 4.552 0 0 0 4.551 4.551h74.181a4.552 4.552 0 0 0 4.551-4.551V117.42a4.552 4.552 0 0 0-4.551-4.551h-19.734" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M252.326 147.511v-21.324c0-5.773-4.68-10.452-10.452-10.452h-49.462c-5.773 0-10.452 4.68-10.452 10.452v26.616c0 4.654-3.079 8.742-7.55 10.037a152.329 152.329 0 0 0-31.163 12.922 10.457 10.457 0 0 1-12.452-1.752l-18.83-18.83c-4.082-4.082-10.7-4.082-14.782 0l-34.975 34.975c-4.082 4.082-4.082 10.7 0 14.782l18.83 18.83a10.46 10.46 0 0 1 1.752 12.452 152.358 152.358 0 0 0-12.921 31.163 10.451 10.451 0 0 1-10.037 7.55H33.214c-5.773 0-10.452 4.68-10.452 10.452v49.462c0 5.773 4.68 10.453 10.453 10.453H59.83a10.45 10.45 0 0 1 10.037 7.55 152.373 152.373 0 0 0 12.921 31.162 10.458 10.458 0 0 1-1.752 12.452l-18.83 18.831c-4.082 4.082-4.082 10.7 0 14.782l34.975 34.975c4.082 4.082 10.7 4.082 14.782 0l18.831-18.83a10.458 10.458 0 0 1 12.452-1.751 152.382 152.382 0 0 0 31.163 12.921 10.451 10.451 0 0 1 7.55 10.037v26.616c0 5.773 4.68 10.452 10.452 10.452h49.462c5.773 0 10.452-4.68 10.452-10.452v-26.616c0-4.654 3.079-8.742 7.55-10.037a152.382 152.382 0 0 0 31.163-12.921 10.458 10.458 0 0 1 12.452 1.751l18.83 18.83c4.082 4.082 10.7 4.082 14.782 0l34.975-34.975c4.082-4.082 4.082-10.7 0-14.782l-18.83-18.83a10.46 10.46 0 0 1-1.751-12.453 152.373 152.373 0 0 0 12.921-31.162 10.451 10.451 0 0 1 10.037-7.55h26.615c5.773 0 10.452-4.68 10.452-10.453v-49.462c0-5.773-4.68-10.452-10.452-10.452h-40.864a4.987 4.987 0 0 0-4.987 4.987v25.209a4.987 4.987 0 0 1-4.987 4.987h-27.219c-2.684 0-4.857 2.126-4.982 4.808-2.531 54.022-47.503 96.945-102.326 96.182-54.399-.757-98.795-45.153-99.552-99.552-.785-56.44 44.73-102.438 100.99-102.438 9.992 0 19.644 1.454 28.758 4.158 3.206.951 6.426-1.423 6.426-4.768v-25.994" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path></g></svg>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">ربط الحساب مع الموقع</span>
          </div>
          <!-- /.info-box-content -->
        </a>
        <div class="modal fade" id="linkAccountModal" tabindex="-1" aria-labelledby="linkAccountModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="linkAccountModalLabel">ربط الحساب</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                      </div>
                                      <div class="modal-body">
                                        هل ترغب في إضافة هذا الحساب وربطه بحساب داخل الموقع؟
                                      </div>
                                      <div class="modal-footer">
                                        <div class="alert alert-warning">ملحوظة: عند الربط يتم احتساب رقم الجوال علي انه كلمة المرور</div>
                                        <form method="POST" action="{{ route('vendors.linkAccount', $pending_vendor->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success">نعم، اربطه</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
        @else
        <a href="{{route('users.show',[$pending_vendor->added_by,'account_type' => 'users'])}}" class="info-box text-center">
          <span class="info-box-icon mb-2">
            <svg class="stroke" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="48" height="" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve"><g><path d="M16.602 504.5V223.72h374.83v155.72M391.432 463.78v40.72" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M57.134 252.751h120.874c6.351 0 11.499 5.148 11.499 11.499v40.636c0 6.351-5.148 11.499-11.499 11.499H57.134c-6.351 0-11.499-5.148-11.499-11.499V264.25c-.001-6.35 5.148-11.499 11.499-11.499zM351.502 475.46c-.14.01-.28.01-.42.01h-121.05c-6.35 0-11.5-5.15-11.5-11.5V359.7c0-6.35 5.15-11.5 11.5-11.5h120.88c6.35 0 11.5 5.15 11.5 11.5v48.76M304.656 69.771H16.606V29.78c0-12.303 9.967-22.28 22.28-22.28h330.269c12.313 0 22.28 9.977 22.28 22.28v39.99H339.76M172.393 178.359h0M204.021 178.359h0M235.649 178.359h0" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M391.436 69.771v153.952H16.606V69.771" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="m85.325 178.359-31.612-31.612 31.612-31.613M322.716 178.359l31.613-31.612-31.613-31.613M45.634 367.233h143.872M45.634 411.837h143.872M164.793 456.626h24.713M45.634 456.626h83.986M218.535 262.925h143.872M218.535 307.335h143.872M472.966 382.24l-85.709 85.709-33.118 7.202c-9.717 2.113-18.364-6.534-16.251-16.251l7.202-33.118 85.709-85.709 42.167 42.167zM430.799 340.072l42.166 42.166 17.65-17.65c6.378-6.378 6.378-16.719 0-23.097l-19.07-19.07c-6.378-6.378-16.719-6.378-23.096 0l-17.65 17.651z" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="m387.257 467.949-33.118 7.202c-9.717 2.113-18.364-6.534-16.251-16.251l7.202-33.118 42.167 42.167zM45.634 38.635h0" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path></g></svg>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">مشاهده الحساب </span>
          </div>
          <!-- /.info-box-content -->
        </a>
        @endif
      </div>

      <div class="col-md-4 col-12">
        <a href="{{route('settings.workingHours',['user_id' => $pending_vendor->id])}}" class="info-box text-center">
          <span class="info-box-icon mb-2">
            <svg class="stroke" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="48" height="" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve"><g><path d="M16.602 504.5V223.72h374.83v155.72M391.432 463.78v40.72" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M57.134 252.751h120.874c6.351 0 11.499 5.148 11.499 11.499v40.636c0 6.351-5.148 11.499-11.499 11.499H57.134c-6.351 0-11.499-5.148-11.499-11.499V264.25c-.001-6.35 5.148-11.499 11.499-11.499zM351.502 475.46c-.14.01-.28.01-.42.01h-121.05c-6.35 0-11.5-5.15-11.5-11.5V359.7c0-6.35 5.15-11.5 11.5-11.5h120.88c6.35 0 11.5 5.15 11.5 11.5v48.76M304.656 69.771H16.606V29.78c0-12.303 9.967-22.28 22.28-22.28h330.269c12.313 0 22.28 9.977 22.28 22.28v39.99H339.76M172.393 178.359h0M204.021 178.359h0M235.649 178.359h0" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M391.436 69.771v153.952H16.606V69.771" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="m85.325 178.359-31.612-31.612 31.612-31.613M322.716 178.359l31.613-31.612-31.613-31.613M45.634 367.233h143.872M45.634 411.837h143.872M164.793 456.626h24.713M45.634 456.626h83.986M218.535 262.925h143.872M218.535 307.335h143.872M472.966 382.24l-85.709 85.709-33.118 7.202c-9.717 2.113-18.364-6.534-16.251-16.251l7.202-33.118 85.709-85.709 42.167 42.167zM430.799 340.072l42.166 42.166 17.65-17.65c6.378-6.378 6.378-16.719 0-23.097l-19.07-19.07c-6.378-6.378-16.719-6.378-23.096 0l-17.65 17.651z" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="m387.257 467.949-33.118 7.202c-9.717 2.113-18.364-6.534-16.251-16.251l7.202-33.118 42.167 42.167zM45.634 38.635h0" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path></g></svg>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">@if($pending_vendor->working_hours->isEmpty())
                                            @lang('main.pending_vendors.add working hours')
                                        @else
                                            @lang('main.pending_vendors.show working hours')
                                        @endif</span>
          </div>
          <!-- /.info-box-content -->
        </a>
        <!-- /.info-box -->
      </div>
      
       <div class="col-md-4 col-12">
        <a href="{{route('reservations.index',['pending_vendor_id' => $pending_vendor->id])}}" class="info-box text-center">
          <span class="info-box-icon mb-2">
            <svg class="stroke" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="48" height="" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve"><g><path d="M16.602 504.5V223.72h374.83v155.72M391.432 463.78v40.72" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M57.134 252.751h120.874c6.351 0 11.499 5.148 11.499 11.499v40.636c0 6.351-5.148 11.499-11.499 11.499H57.134c-6.351 0-11.499-5.148-11.499-11.499V264.25c-.001-6.35 5.148-11.499 11.499-11.499zM351.502 475.46c-.14.01-.28.01-.42.01h-121.05c-6.35 0-11.5-5.15-11.5-11.5V359.7c0-6.35 5.15-11.5 11.5-11.5h120.88c6.35 0 11.5 5.15 11.5 11.5v48.76M304.656 69.771H16.606V29.78c0-12.303 9.967-22.28 22.28-22.28h330.269c12.313 0 22.28 9.977 22.28 22.28v39.99H339.76M172.393 178.359h0M204.021 178.359h0M235.649 178.359h0" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="M391.436 69.771v153.952H16.606V69.771" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="m85.325 178.359-31.612-31.612 31.612-31.613M322.716 178.359l31.613-31.612-31.613-31.613M45.634 367.233h143.872M45.634 411.837h143.872M164.793 456.626h24.713M45.634 456.626h83.986M218.535 262.925h143.872M218.535 307.335h143.872M472.966 382.24l-85.709 85.709-33.118 7.202c-9.717 2.113-18.364-6.534-16.251-16.251l7.202-33.118 85.709-85.709 42.167 42.167zM430.799 340.072l42.166 42.166 17.65-17.65c6.378-6.378 6.378-16.719 0-23.097l-19.07-19.07c-6.378-6.378-16.719-6.378-23.096 0l-17.65 17.651z" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path><path d="m387.257 467.949-33.118 7.202c-9.717 2.113-18.364-6.534-16.251-16.251l7.202-33.118 42.167 42.167zM45.634 38.635h0" style="stroke-linecap: round; stroke-linejoin: round; stroke-miterlimit: 10;" fill="none" stroke="#000000" stroke-width="15px" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" data-original="#000000" class=""></path></g></svg>
          </span>
          <div class="info-box-content">
            <span class="info-box-text"> @lang('main.pending_vendors.reservations')
                                  </span>
          </div>
          <!-- /.info-box-content -->
        </a>
        <!-- /.info-box -->
      </div>
      
      
    </div>
                                {{--@if($pending_vendor->added_by == 1 || $pending_vendor->added_by == null)
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#linkAccountModal">
                                   ربط الحساب مع الموقع
                                </button>
                                
                                @else
                                <a href="{{route('users.show',[$pending_vendor->added_by,'account_type' => 'users'])}}" class="btn btn-primary">
                                   مشاهده الحساب 
                                </a>
                                @endif
                                <div class="card statistic mb-3">
                                    <div class="card-header">
                                        <h3 class="card-title">@lang('main.pending_vendors.working_hours')</h3>
                                    </div>
                                    <div class="card-body">
                                        <a href="{{route('settings.workingHours',['user_id' => $pending_vendor->id])}}">
                                        @if($pending_vendor->working_hours->isEmpty())
                                            @lang('main.pending_vendors.add working hours')
                                        @else
                                            @lang('main.pending_vendors.show working hours')
                                        @endif
                                        </a>
                                    </div>
                                </div>--}}
                                
                                <div class="card statistic mb-3">
                                    <div class="card-header">
                                        <h3 class="card-title">@lang('main.pending_vendors.pending_vendors_images')</h3>
                                    </div>
                                    <div class="card-body">
                                        <form class="from-prevent-multiple-submits" method="post" action="{{ route('vendors.update-images',[$pending_vendor->id]) }}" enctype="multipart/form-data">
                                            @csrf @method('PUT')
                                            <div class="upload-wrapper mb-3">
                                                <div class="upload__box">
                                                    <div class="upload__btn-box">
                                                        <button type="button" class="upload__btn d-inline-block">
                                                            <i class="bi bi-cloud-upload text-muted fs-1"></i>
                                                            <h5 class="upload__box_title">
                                                            Drag and Drop Your Files to Start Transfer
                                                            </h5>
                                
                                                            <p class="upload__box_text text-muted m-0">Or click here</p>
                                                            <input type="file" accept="images/*" name="document[]" multiple="" data-max_length="20" class="upload__inputfile">
                                                        </button>
                                                    </div>
                                                    
                                                    <div class="upload__img-wrap row g-3 row-cols-lg-5">
                                                        @if($pending_vendor->getFirstMediaUrl('document','thumb'))
                                                            @foreach($pending_vendor->getMedia('document') as $key => $media)
                                                            <?php $imageUrl=url('/storage/pending_vendors_images/'.$media->id.'/'.$media->file_name);?>
                                                            <div class="col">
                                                                <div class='upload__img-box'>
                                                                    <div 
                                                                    data-number='{{$key+1}}' 
                                                                    data-file='{{$media->file_name}}' 
                                                                    class='img-bg'>
                                                                        <div class='upload__img-close'></div>
                                                                        <img src="{{$imageUrl}}" >
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class=" mt-4 d-flex gap-3">                
                                                <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-regular fa-floppy-disk"></i> @lang('main.save')</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            
                                <div class="card statistic mb-3">
                                    @php
                                        $requiredHalls = 0;
                                        if ($pending_vendor->sport_type == 'football' || $pending_vendor->sport_type == 'both') {
                                            $requiredHalls += $pending_vendor->football_halls_count;
                                        }
                                        if ($pending_vendor->sport_type == 'paddle' || $pending_vendor->sport_type == 'both') {
                                            $requiredHalls += $pending_vendor->paddle_halls_count;
                                        }
                                        $currentHalls = $pending_vendor->halls->count();
                                        $k = 0;
                                    @endphp

                                    <div class="card-header">
                                        <h3 class="card-title">@lang('main.pending_vendors.halls type')</h3>
                                    </div>
                                    <div class="card-body">
                                        @if($currentHalls < $requiredHalls)
                                        <form action="{{ route('halls.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="pending_vendor_id" value="{{ $pending_vendor->id }}">
                                            <input type="hidden" name="added_by" value="{{ auth('admin')->user()->id }}">
                                        
                                            @if($pending_vendor->sport_type == 'football' || $pending_vendor->sport_type == 'both')
                                                <h5>إضافة صالات كرة القدم</h5>
                                                @php
                                                    $existingFootball = $pending_vendor->halls->where('sport_type','football')->values();
                                                @endphp
                                                @for($i = 1; $i <= $pending_vendor->football_halls_count; $i++)
                                                    @if(!$existingFootball->has($i-1))
                                                        <input type="hidden" name="sport_type[{{ $k }}][type]" value="football">
                                                        <div class="row mb-2">
                                                            <div class="col-md-4">
                                                                <input type="text" name="sport_type[{{ $k }}][name_ar]" class="form-control" placeholder="اسم صالة كرة القدم {{ $i }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" name="sport_type[{{ $k }}][name_en]" class="form-control" placeholder="اسم صالة كرة القدم {{ $i }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="number" step="0.1" min="0" name="sport_type[{{ $k }}][morning_price]" class="form-control" placeholder="سعر الساعة  @if($pending_vendor->shifts == 1) (نهار) @endif" required>
                                                            </div>
                                                            @if($pending_vendor->shifts == 1)
                                                            <div class="col-md-4">
                                                                <input type="number" step="0.1" min="0" name="sport_type[{{ $k }}][evening_price]" class="form-control" placeholder="سعر الساعة (ليل)" required>
                                                            </div>
                                                            @endif
                                                        </div>
                                                        @php $k++; @endphp
                                                    @else
                                                        --
                                                    @endif
                                                @endfor
                                            @endif
                                        
                                            @if($pending_vendor->sport_type == 'paddle' || $pending_vendor->sport_type == 'both')
                                                <h5>إضافة صالات البادل</h5>
                                                @php
                                                    $existingPaddle = $pending_vendor->halls->where('sport_type','paddle')->values();
                                                @endphp
                                                @for($v = 1; $v <= $pending_vendor->paddle_halls_count; $v++)
                                                    @if(!$existingPaddle->has($v-1))
                                                        <input type="hidden" name="sport_type[{{ $k }}][type]" value="paddle">
                                                        <div class="row mb-2">
                                                            <div class="col-md-4">
                                                                <input type="text" name="sport_type[{{ $k }}][name_ar]" class="form-control" placeholder="اسم صالة البادل {{ $v }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" name="sport_type[{{ $k }}][name_en]" class="form-control" placeholder="اسم صالة البادل {{ $v }}" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="number" step="0.1" min="0" name="sport_type[{{ $k }}][morning_price]" class="form-control" placeholder="سعر الساعة  @if($pending_vendor->shifts == 1) (نهار) @endif" required>
                                                            </div>
                                                            @if($pending_vendor->shifts == 1)
                                                            <div class="col-md-4">
                                                                <input type="number" step="0.1" min="0" name="sport_type[{{ $k }}][evening_price]" class="form-control" placeholder="سعر الساعة (ليل)" required>
                                                            </div>
                                                            @endif
                                                        </div>
                                                        @php $k++; @endphp
                                                    @else
                                                        --
                                                    @endif
                                                @endfor
                                            @endif
                                        
                                            <button type="submit" class="btn btn-primary">@lang('main.add')</button>
                                        </form>
                                        <hr>
                                        @endif

                                        <table class="table table-bordered mt-3">
                                            <thead>
                                                <tr>
                                                    <th>@lang('main.hall.name')</th>
                                                    <th>@lang('main.hall.type')</th>
                                                    <th>@lang('main.hall.price_per_hour')</th>
                                                    <th>@lang('main.actions')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($pending_vendor->halls as $hall)
                                                    <tr>
                                                        <td>{{ $hall->name_ar }}</td>
                                                        <td>{{ $hall->sport_type }}</td>
                                                        <td>
                                                            @if($pending_vendor->shifts == 1)
                                                                @if($hall->activeDiscount)
                                                                    <span style="text-decoration: line-through;color: #818181;">
                                                                        سعر نهاري {{ $hall->price_per_hour['morning'] }} @lang('main.riyal')
                                                                    </span> 
                                                                    {{ $hall->final_price['morning'] }} @lang('main.riyal')

                                                                    /

                                                                    <span style="text-decoration: line-through;color: #818181;">
                                                                        سعر ليلي {{ $hall->price_per_hour['evening'] }} @lang('main.riyal')
                                                                    </span> 
                                                                    {{ $hall->final_price['evening'] }} @lang('main.riyal')
                                                                @else
                                                                    سعر نهاري {{ $hall->final_price['morning'] }} @lang('main.riyal') /
                                                                    سعر ليلي {{ $hall->final_price['evening'] }} @lang('main.riyal')
                                                                @endif
                                                            @else
                                                                @if($hall->activeDiscount)
                                                                    <span style="text-decoration: line-through;color: #818181;">
                                                                        السعر {{ $hall->price_per_hour['morning'] }} @lang('main.riyal')
                                                                    </span>
                                                                    {{ $hall->final_price['morning'] }} @lang('main.riyal')
                                                                @else
                                                                    السعر {{ $hall->final_price['morning'] }} @lang('main.riyal')
                                                                @endif
                                                            @endif
                                                        </td>

                                                        <td>
                                                            <div class="d-flex flex-wrap flex-md-nowrap justify-content-center gap-1">
                                                                <a href="{{route('halls.show',$hall->id)}}" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.pending_vendors.go to reservation')"><i class="fa fa-eye mr-0"></i>الحجوزات</a>
                                                                <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editHallModal{{ $hall->id }}">
                                                                    <i class="fa fa-edit mr-0"></i>
                                                                </button>
                                                                <button 
                                                                    class="btn btn-outline-danger btn-sm" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#deleteHallModal{{ $hall->id }}" 
                                                                    data-bs-placement="top" 
                                                                    data-bs-custom-class="custom-tooltip" 
                                                                    title="حذف">
                                                                    <i class="fa fa-trash mr-0"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                        <div class="modal fade" id="editHallModal{{ $hall->id }}" tabindex="-1">
                                                            <div class="modal-dialog">
                                                                <form action="{{ route('halls.update', $hall->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title">تعديل الصالة</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="mb-2">
                                                                                <label>الاسم بالعربي</label>
                                                                                <input type="text" name="name_ar" class="form-control" value="{{ $hall->name_ar }}" required>
                                                                            </div>
                                                                            <div class="mb-2">
                                                                                <label>الاسم بالانجليزي</label>
                                                                                <input type="text" name="name_en" class="form-control" value="{{ $hall->name_en }}" required>
                                                                            </div>
                                                                            <div class="mb-2">
                                                                                <label>سعر الساعة</label>
                                                                                <input type="number" step="0.1" min="0" name="morning_price" class="form-control" value="{{ $hall->price_per_hour['morning'] }}" required>
                                                                            </div>

                                                                            @if($pending_vendor->shifts == 1)
                                                                            <div class="mb-2">
                                                                                <label>سعر الساعة</label>
                                                                                <input type="number" step="0.1" min="0" name="evening_price" class="form-control" value="{{ $hall->price_per_hour['evening'] }}" required>
                                                                            </div>
                                                                            @endif

                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-primary">حفظ</button>
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                        <div class="modal fade" id="deleteHallModal{{ $hall->id }}" tabindex="-1" aria-labelledby="deleteHallModal{{ $hall->id }}" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <form action="{{ route('halls.destroy', $hall->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title">تأكيد الحذف</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            هل أنت متأكد أنك تريد حذف <strong>{{ $hall->name_ar }}</strong>؟
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-danger">نعم، حذف</button>
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="userStatusModal" tabindex="-1" aria-labelledby="userStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('pending_vendors.changeStatus', $pending_vendor->id) }}" method="POST">
            @csrf
            @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="userStatusModalLabel">@lang('main.update_status')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <select class="form-control form-select" name="status">
                        <option value="accepted" {{ $pending_vendor->status == 'accepted' ? 'selected' : '' }}>@lang('main.pending_vendors.accepted')</option>
                        <option value="pending" {{ $pending_vendor->status == 'pending' ? 'selected' : '' }}>@lang('main.pending_vendors.pending')</option>
                        <option value="declined" {{ $pending_vendor->status == 'declined' ? 'selected' : '' }}>@lang('main.pending_vendors.declined')</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" id="saveChangesButton" class="btn btn-primary">@lang('main.update_status')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@push('custom-js')
<script>
$(document).ready(function() {
    $('.upload__img-wrap').on('click', '.upload__img-close', function() {
        let $imgBox = $(this).closest('.col');
        let fileName = $imgBox.find('.img-bg').data('file');
        let pending_vendorId = "{{ $pending_vendor->id }}";
        if (confirm("Are you sure you want to delete this image?")) {
            $.ajax({
                url: "{{ route('vendors.image.delete') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    pending_vendor_id: pending_vendorId,
                    file_name: fileName
                },
                success: function(response) {
                    if (response.success) {
                        $imgBox.remove();
                        alert("Image deleted successfully.");
                    } else {
                        alert("Failed to delete image.");
                    }
                },
                error: function() {
                    alert("Error deleting the image.");
                }
            });
        }
    });
});
</script>
@endpush