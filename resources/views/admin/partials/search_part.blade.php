<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header border-bottom">
    <h5 class="offcanvas-title" id="offcanvasRightLabel"><i class="bi bi-funnel"></i> @lang('main.search')</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div>
        
        <form action="{{ $route }}" method="get" class="filter-form">
            <div class="row g-3 row-cols-1 align-items-end">
                @if(request()->segment(2) == 'reports' || request()->segment(2) == 'orders')
                <input type="hidden" name="type" value="{{isset($type)}}">
                <input type="hidden" name="report_period" value="{{isset($report_period)}}">
                <div class="col">
                    <label for="vendor_id">@lang('main.vendor_name')</label>
                    <select class="form-select" name="vendor_id" id="vendor_id">
                        <option value="" hidden>@lang('main.vendor_name')</option>
                        @foreach(\App\Models\User::where('account_type','vendors')->get() as $vendor)
                        <option value="{{$vendor->id}}" @if($vendor->id == request()->vendor_id) selected @endif>{{$vendor->name}}</option>
                        @endforeach
                    </select>        
                </div>
                @endif
                
                @if(request()->segment(2) == 'car_models')
                <div class="col">
                    <label for="brand_id">@lang('main.brand_id')</label>
                    <select class="form-select" name="brand_id" id="brand_id">
                        <option value="" hidden>@lang('main.brand_id')</option>
                        @foreach(\App\Models\CarBrand::get() as $brand)
                        <option value="{{$brand->id}}" @if($brand->id == request()->brand_id) selected @endif>{{$brand->brand_name}}</option>
                        @endforeach
                    </select>        
                </div>
                @endif
              
                @if(request()->segment(2) != 'user_rates' && request()->segment(2) != 'categorys' &&  request()->segment(2) != 'hall_discounts' &&  request()->segment(2) != 'reservations' && request()->segment(2) != 'products' && request()->segment(2) != 'settings' && request()->segment(2) != 'car_models' && request()->segment(2) != 'locations' && request()->segment(2) != 'subscribers' && request()->segment(2) != 'contacts' && request()->segment(2) != 'pending_vendors' && request()->segment(2) != 'orders' && request()->segment(2) != 'users' && request()->segment(2) != 'roles')
                <div class="col">
                    <label for="status">@lang('main.filterByStatus')</label>
                    <select class="form-select" name="status" id="status">
                        <option value="" hidden>@lang('main.filterBy')</option>
                        <option @if('show' == request()->status) selected @endif value="show">@lang('main.show')</option>
                        <option @if('hide' == request()->status) selected @endif value="hide">@lang('main.hide')</option>
                    </select>        
                </div>
                @endif
                @if(request()->segment(2) != 'user_rates' && request()->segment(2) != 'hall_discounts' && request()->segment(2) != 'reservations' && request()->segment(2) != 'abouts' && request()->segment(2) != 'brands' && request()->segment(2) != 'banners' && request()->segment(2) != 'subscribers' && request()->segment(2) != 'categorys' &&  request()->segment(2) != 'products' &&  request()->segment(2) != 'settings' && request()->segment(2) != 'locations' && request()->segment(2) != 'pages' && request()->segment(2) != 'car_models' && request()->segment(2) != 'users' && request()->segment(2) != 'pending_vendors'&& request()->segment(2) != 'reports' && request()->segment(2) != 'contacts' && request()->segment(2) != 'orders' && request()->segment(2) != 'roles')
                <div class="col">
                    <label for="in_home">@lang('main.filterByHome')</label>
                    <select class="form-select" name="in_home" id="in_home">
                        <option value="" hidden>@lang('main.filterBy')</option>
                        <option @if('yes' == request()->in_home) selected @endif value="yes">@lang('main.yes')</option>
                        <option @if('no' == request()->in_home) selected @endif value="no">@lang('main.no')</option>
                    </select>        
                </div>
                @endif
                @if(request()->segment(2) == 'pending_vendors')

                <div class="col">
                    <label for="status">@lang('main.filterByPendingVendorsStatus')</label>
                    <select class="form-select" name="status" id="status">
                        <option value="" hidden>@lang('main.filterByPendingVendorsStatus')</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>@lang('main.pending_vendors.pending')</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>@lang('main.pending_vendors.accepted')</option>
                        <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>@lang('main.pending_vendors.declined')</option>
                    </select>        
                </div>
                @endif
                @if(request()->segment(2) == 'products')
                <div class="col">
                    <label for="is_in_home">@lang('main.filterByHome')</label>
                    <select class="form-select" name="is_in_home" id="is_in_home">
                        <option value="" hidden>@lang('main.filterBy')</option>
                        <option @if('yes' == request()->is_in_home) selected @endif value="yes">@lang('main.yes')</option>
                        <option @if('no' == request()->is_in_home) selected @endif value="no">@lang('main.no')</option>
                    </select>        
                </div>
                <div class="col">
                    <label for="added_by">@lang('main.vendor_name')</label>
                    <select class="form-select" name="added_by" id="added_by">
                    <option value="" hidden>@lang('main.vendor_name')</option>
                    @foreach(\App\Models\User::where('account_type','admins')->get() as $admin)
                        <option value="{{ $admin->id }}" @if($admin->id == request()->added_by) selected @endif>
                            {{ $admin->name }} (الإدارة)
                        </option>
                    @endforeach

                    @foreach(\App\Models\User::whereNotNull('pending_vendor_id')->where('account_type','users')->get() as $vendor)
                        <option value="{{ $vendor->id }}" @if($vendor->id == request()->added_by) selected @endif>
                            {{ $vendor->name }}
                        </option>
                    @endforeach
                </select>
                </div>
                <div class="col">
                    <label for="status">@lang('main.filterByProductStatus')</label>
                    <select class="form-select" name="status" id="status">
                        <option value="" hidden>@lang('main.filterByProductStatus')</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>@lang('main.products.pending')</option>
                        <option value="shared_onsite" {{ request('status') == 'shared_onsite' ? 'selected' : '' }}>@lang('main.products.shared_onsite')</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>@lang('main.products.rejected')</option>
                    </select>        
                </div>
                
                <div class="col">
                    <label for="type">الحالة للسيارة</label>
                    <select class="form-select" name="type" id="type">
                        <option value="" hidden>@lang('main.filterBy')</option>
                        <option @if('used' == request()->type) selected @endif value="used">@lang('main.products.used')</option>
                        <option @if('new' == request()->type) selected @endif value="new">@lang('main.products.new')</option>
                    </select>        
                </div>
                @endif
                @if(request()->segment(2) == 'contacts' )
                <div class="col">
                    <label for="is_viewed">@lang('main.filterByViewes')</label>
                    <select class="form-select" name="is_viewed" id="is_viewed">
                        <option value="" hidden>@lang('main.filterBy')</option>
                        <option @if('yes' == request()->is_viewed) selected @endif value="yes">@lang('main.yes')</option>
                        <option @if('no' == request()->is_viewed) selected @endif value="no">@lang('main.no')</option>
                    </select>        
                </div>
                @endif
                
                @if(request()->segment(2) == 'reservations')
                <div class="col">
                    <label for="country_id"> @lang('main.searchByorder_no') </label>
                    <input type="text" name="order_no" value="{{ request()->order_no }}" class="form-control"
                        placeholder="@lang('main.searchByorder_no')">
                </div>
                
                 <div class="col">
                    <label for="pending_vendor_id">@lang('main.filterByPendingVendors')</label>
                    <select class="form-select" name="pending_vendor_id" id="pending_vendor_id">
                        <option value="" hidden>@lang('main.filterByPendingVendors')</option>
                        @foreach(\App\Models\PendingVendor::where('status','accepted')->get() as $vendo)
                            <option @if($vendo->id == request()->pending_vendor_id) selected @endif value="{{$vendo->id}}">{{$vendo->club_name}}</option>
                        @endforeach
                    </select>        
                </div>
                
                <div class="col">
                    <label for="user_id">@lang('main.user_name')</label>
                    <select class="form-select" name="user_id" id="user_id">
                        <option value="" hidden>@lang('main.vendor_name')</option>
                        @foreach(\App\Models\User::where('account_type','users')->get() as $user)
                        <option value="{{$user->id}}" @if($user->id == request()->user_id) selected @endif>{{$user->name}}</option>
                        @endforeach
                    </select>        
                </div>
                
                <div class="col">
                    <label for="payment_method">@lang('main.filterByPaymentMethod')</label>
                    <select class="form-select" name="payment_method" id="payment_method">
                        <option value="">@lang('main.filterBy')</option>
                        <option @if('cash' == request()->payment_method) selected @endif value="cash">@lang('main.orders.cash')</option>
                        <option @if('online' == request()->payment_method) selected @endif value="online">@lang('main.orders.online')</option>
                    </select>        
                </div>
                
                <div class="col">
                    <label for="sport_type">@lang('main.filterBySportType')</label>
                    <select class="form-select" name="sport_type" id="sport_type">
                        <option value="">@lang('main.filterBy')</option>
                        <option @if('football' == request()->sport_type) selected @endif value="football">@lang('main.pending_vendors.football')</option>
                        <option @if('paddle' == request()->sport_type) selected @endif value="paddle">@lang('main.pending_vendors.paddle')</option>
                    </select>        
                </div>
                @endif
                @if(request()->segment(2) != 'reports' && request()->segment(2) != 'reservations')
                <div class="col">
                    <label for="country_id">@if(request()->segment(2) == 'coupons') @lang('main.searchByCouponCodeOrText') @else @lang('main.searchKeyword') @endif</label>
                    <input type="text" name="search" value="{{ request()->search }}" class="form-control"
                        placeholder="@lang('main.search')">
                </div>
                @endif
                                @if(request()->segment(2) == 'users')
                                <input type="hidden" name="account_type" value="{{request()->account_type}}">
                @endif
                @if(request()->segment(2) == 'users' && request()->account_type == 'users')
                <div class="col">
                    <label for="is_vendor">@lang('main.filterByIsVendor')</label>
                    <select class="form-select" name="is_vendor" id="is_vendor">
                        <option value="" hidden>@lang('main.filterBy')</option>
                        <option @if('yes' == request()->is_vendor) selected @endif value="yes">@lang('main.yes')</option>
                        <option @if('no' == request()->is_vendor) selected @endif value="no">@lang('main.no')</option>
                    </select>        
                </div>

                @if(request()->segment(2) != 'reports')
                <div class="col">
                    <label for="from_date">@lang('main.fromDate')</label>
                    <input type="date" name="from_date" id="from_date" value="{{ request()->from_date }}" class="form-control">
                </div>
                <div class="col">
                    <label for="to_date">@lang('main.toDate')</label>
                    <input type="date" name="to_date" id="to_date" value="{{ request()->to_date }}" class="form-control">
                </div>
                @endif
                @endif
                
                @if(request()->segment(2) == 'hall_discounts')
                
                <div class="col">
                    <label for="pending_vendor_id">@lang('main.filterByPendingVendors')</label>
                    <select class="form-select" name="pending_vendor_id" id="pending_vendor_id">
                        <option value="" hidden>@lang('main.filterByPendingVendors')</option>
                        @foreach(\App\Models\PendingVendor::where('status','accepted')->get() as $vendo)
                            <option @if($vendo->id == request()->pending_vendor_id) selected @endif value="{{$vendo->id}}">{{$vendo->club_name}}</option>
                        @endforeach
                    </select>        
                </div>
                
                <div class="col">
                    <label for="start_date">@lang('main.coupons.start_date')</label>
                    <input type="date" name="start_date" id="start_date" value="{{ request()->start_date }}" class="form-control">
                </div>
                <div class="col">
                    <label for="end_date">@lang('main.coupons.end_date')</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request()->end_date }}" class="form-control">
                </div>
                @endif
                <div class="col">
                    <button type="submit" class="btn btn-primary w-100">
                        <li class="fa fa-search"></li>
                        <span>@lang('main.search')</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
  </div>
</div>