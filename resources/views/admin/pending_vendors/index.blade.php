@extends('admin.index')
@push('custom-css')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
@section('content')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                {{-- search part --}}
                @include('admin.partials.breadcrumb')
            </div>
            <div class="content">
                @include('admin.partials.search_part', ['route' => route($model.'.index')])
                
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#clubsModal">
                    إدارة الأندية المميزة
                </button>
                <div class="modal fade" id="clubsModal" tabindex="-1" aria-labelledby="clubsModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <form id="clubsForm" method="POST" action="{{ route('vendors.updateSpecial') }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h5 class="modal-title" id="clubsModalLabel">اختيار الأندية المميزة</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                        </div>
                        <div class="modal-body">
                            <label>الأندية الأكثر بحثًا</label>
                            <select name="most_searched[]" class="form-control select2" multiple>
                                @foreach(\App\Models\PendingVendor::has('halls')->get() as $club)
                                    <option value="{{ $club->id }}" @if($club->most_searched == 'yes') selected @endif>
                                        {{ $club->club_name }}
                                    </option>
                                @endforeach
                            </select>

                            <label class="mt-3">الأندية المختارة للصفحة الرئيسية</label>
                            <select name="in_home[]" class="form-control select2" multiple>
                                @foreach(\App\Models\PendingVendor::has('halls')->get() as $club1)
                                    <option value="{{ $club1->id }}" @if($club1->in_home == 'yes') selected @endif>
                                        {{ $club1->club_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-success">حفظ</button>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                {{--<div class="owl-carousel">
                    <a class="info-box d-flex align-items-center gap-2 @if(request('subscription_status') == 'active') active @endif " 
                    href="{{url('/admin/pending_vendors?subscription_status=active')}}">
                        <span class="info-box-icon">
                            <i class="bi bi-shop-window"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">@lang('main.subs-active')</span>
                        </div>
                    </a>
                    <a class="info-box d-flex align-items-center gap-2 @if(request('subscription_status') == 'active') active @endif" 
                    href="{{url('/admin/pending_vendors?subscription_status=expired')}}">
                        <span class="info-box-icon">
                            <i class="bi bi-shop-window"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">@lang('main.subs-expired')</span>
                        </div>
                    </a>
                    <a class="info-box d-flex align-items-center gap-2 @if(request('renewed_this_month') == 1) active @endif" 
                                    href="{{url('/admin/pending_vendors?renewed_this_month=1')}}">
                                        <span class="info-box-icon">
                                            <i class="bi bi-shop-window"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">@lang('main.renewed_this_month')</span>
                                        </div>
                                    </a>
                </div>--}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            أصحاب الملاعب
                            <b>({{$result->total()}})</b>
                        </h3>
                        @can($model.'-delete')
                        <div class="btn-group">
                            @include('admin.partials.button_group', [
                            'url' => route($model.'.deleteAll'),
                            ])
                        </div>
                        @endcan
                    </div>
                    <div class="card-body px-0">
                        <div id="crud-table-container">
                            <x-crud-table :result="$result" :fields="$fields" :model="$model" :queryParameters="$queryParameters"/>
                        </div>         
                    </div>         
                </div>       
            </div>
        </div>
    </div>
@endsection