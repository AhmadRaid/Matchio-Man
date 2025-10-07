<form class="table-filter d-flex gap-md-2 justify-content-between gap-1">
    <div class="col-auto">
        <button type="button" class="form-control" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
        <i class="bi bi-funnel d-md-inline d-none"></i> @lang('main.search')
        </button>
    </div>
    <div class="d-flex gap-md-2 gap-1">
        <div class="col-auto">
            <select name="per_page" id="per_page" class="col-md-1 form-select">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>@lang('main.number') : 10</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>@lang('main.number') : 20</option>
                <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>@lang('main.number') : 30</option>
                <option value="40" {{ request('per_page') == 40 ? 'selected' : '' }}>@lang('main.number') : 40</option>
                <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>@lang('main.all')</option>
            </select>
        </div>
        <div class="col-auto">
            <button id="sortButton" type="button" class="form-control" 
            @if(request('sortBy') === null) data-sort="asc" @else data-sort="{{request('sortBy')}}" @endif>
                <i id="sortIcon" class="bi {{ request('sortBy') === null ? 'bi-sort-numeric-down-alt' : (request('sortBy') == 'desc' ? 'bi-sort-numeric-down-alt' : 'bi-sort-numeric-down') }} d-md-inline d-none"></i>
                <span>@lang('main.sorting')  {{ request('sortBy') === null ? __('main.the latest') : (request('sortBy') == 'desc' ? __('main.the latest') : __('main.the oldest')) }} </span>
            </button>
        </div>

    </div>
</form>
@if(!empty($_GET) && count($_GET) > 0 && ! request('per_page') && ! request('page') && ! request('sortBy') && ! request('account_type') ) 
<div class="selected-filters">
    <span style="min-width: max-content;line-height: 2.1;">
        {{__('main.search')}}
        :</span>
    <ul id="selected-filters-list">
        @if(request('status'))
            <li data-filter="status">
                @if(request()->segment(2) == 'pending_vendors')
                    {{__('main.pending_vendors.'.request('status'))}}
                @elseif(request()->segment(2) == 'products')
                    {{__('main.products.'.request('status'))}}
                @elseif(request()->segment(2) == 'reservations')
                    {{__('main.reservations.'.request('status'))}}
                @else
                    {{__('main.'.request('status'))}}
                @endif
                <a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['status' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('in_home'))
            <li data-filter="in_home">
                {{__('main.blogs.in_home')}}: {{__('main.'.request('in_home'))}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['in_home' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('added_by'))
            <li data-filter="added_by">
                @php
    $user = getUser(request('added_by'));
@endphp

{{ $user ? $user->name : 'الإدارة' }}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['added_by' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('area_id'))
            <li data-filter="area_id">
                {{getArea(request('area_id'))->name}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['area_id' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('coupon_id'))
            <li data-filter="coupon_id">
                {{__('main.home.coupon')}} {{getCoupon(request('coupon_id'))->coupon_code}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['coupon_id' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        
        @if(request('payment_method'))
            <li data-filter="payment_method">
                {{__('main.orders.'.request('payment_method'))}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['payment_method' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        
        @if(request('sport_type'))
            <li data-filter="sport_type">
                {{__('main.pending_vendors.'.request('sport_type'))}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['sport_type' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('package_id'))
            <li data-filter="package_id">
                {{getCategory(request('package_id'))->title}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['package_id' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        
        
        @if(request('user_id'))
            <li data-filter="user_id">
                {{getUser(request('user_id'))->name}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['user_id' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        
        @if(request('pending_vendor_id'))
            <li data-filter="pending_vendor_id">
                {{getVendor(request('pending_vendor_id'))->club_name}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['pending_vendor_id' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        
        
        @if(request('brand_id'))
            <li data-filter="brand_id">
                {{getCarBrand(request('brand_id'))->brand_name}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['brand_id' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        
        
        @if(request('is_viewed'))
            <li data-filter="is_viewed">
                {{__('main.is_viewed-'.request('is_viewed'))}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['is_viewed' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif

        @if(request('type'))
            <li data-filter="type">
                {{__('main.products.'.request('type'))}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['type' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('filter'))
            <li data-filter="filter">
                {{__('main.reservations.'.request('filter'))}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['filter' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('from_date'))
            <li data-filter="from_date">
                {{__('main.from_date')}} {{request('from_date')}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['from_date' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('to_date'))
            <li data-filter="to_date">
                {{__('main.to_date')}} {{request('to_date')}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['to_date' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif

        @if(request('role'))
            <li data-filter="role">
                {{__('main.role')}} {{request('role')}}<a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['role' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('search'))
            <li data-filter="search"> {{__('main.search for')}} {{request('search')}} <a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['search' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif
        @if(request('subscription_status'))
            <li data-filter="subscription_status"> {{__('main.search for')}} {{__('main.subs-'.request('subscription_status'))}} <a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['subscription_status' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif

        @if(request('renewed_this_month'))
            <li data-filter="renewed_this_month"> {{__('main.search for')}} {{__('main.renewed_this_month')}} <a class="remove-filter-btn" href="{{request()->fullUrlWithQuery(['renewed_this_month' => null])}}"><i class="fas fa-times"></i></a></li>    
        @endif

    </ul>
        <a href="{{ request()->url() }}" id="clear-all-filters" class="btn btn-outline-danger">@lang('main.delete all filters')</a>
</div>
@endif
@php 

if(request()->segment(2) == 'abouts'){
    $model1 = 'blogs'; 
}
else{
    $model1 = $model; 
}
@endphp
<div class="table-responsive">
    <table class="data-table table mb-0 tbl-server-info text-center" id="">
        <thead class="bg-white text-uppercase">
        <tr>
            @if(request()->segment(2) == 'categorys'  )
            <th><i class="fa fa-sort text-muted"></i></th>
            @endif
            <th><input type="checkbox" id="master" class="sub_chk"></th>
            @foreach($fields as $field)
                @if ($field === 'price' && request()->segment(2) == 'products')
                <th>{{ ucfirst(__('main.'.$model.'.'.$field)) }}</th>
                @else
                <th>{{ ucfirst(__('main.'.$model.'.'.$field)) }}</th>
                @endif
            @endforeach
            @if(request()->segment(3) != 'activity-logs')
            <th>@lang('main.actions')</th>
            @endif
        </tr>
        </thead>
        <tbody @if(request()->segment(2) == 'categorys' ) id="tablecontents" @endif>
            @forelse($result as $item)
            <tr class="row1" data-id="{{ $item->id }}">
                @if(request()->segment(2) == 'categorys' )
                <td><i class="fa fa-sort text-muted"></i></td>
                @endif
                @if(request()->segment(2) == 'reservations')
                <td><input type="checkbox" class="sub_chk order-checkbox"  name="order_ids[]" data-id="{{ $item->id }}" value="{{ $item->id }}"></td>
                @elseif(!(request()->segment(2) == 'users' && $item->id == 1))
                <td><input type="checkbox" class="sub_chk" data-id="{{ $item->id }}"></td>
                @else
                <td></td>
                @endif
                @foreach($fields as $field)
                @if ($field === 'username')
                <td>{{ $item->user?->name ?? 'N/A' }}</td>
                @elseif ($field === 'title_ar')
                <td>{!! $item->title_ar !!}</td>
                @elseif ($field === 'title_en')
                <td>{!! $item->title_en !!}</td>
                @elseif ($field === 'name_'.\App::getLocale())
                <td>
                    <p class="mb-1">{{ $item->name ?? 'N/A' }}</p>
                    @if(request()->segment(2) == 'products')
                    <small><i class="fa fa-star"></i>{{$item->avg_rate}}</small>
                    <small>({{$item->product_reviews()->count()}} @lang('main.products.no_reviews'))</small>
                    @endif
                </td>
                @elseif ($field === 'name')
                <td>
                    <p class="mb-0">{{ $item->name }}</p>
                </td>
                @elseif ($field === 'hall_id')
                <td>
                    <p class="mb-0">{{ $item->hall?->name }}</p>
                </td>
                @elseif ($field === 'sport_type')
                <td>
                    <p class="mb-0">{{ $item->hall?->sport_type }}</p>
                </td>
                @elseif ($field === 'pending_vendor_id')
                <td>
                    <p class="mb-0">{{ $item->hall?->pending_vendor?->club_name }}</p>
                </td>
                @elseif ($field === 'pending_vendor')
                <td>
                    <p class="mb-0">{{ $item->pending_vendor?->club_name }}</p>
                </td>
                @elseif ($field === 'admin')
                <td>
                    <p class="mb-0">{{ $item->owner_name  }}</p>
                </td>
                @elseif ($field === 'brand_name')
                <td>{{ $item->brand?->brand_name ?? 'N/A' }}</td>
                                
                @elseif ($field === 'added_by')
                <td>{{ $item->admin?->store?->name ?? 'كوبون من الإدارة' }}</td>
                @elseif ($field === 'stock')
                <td>{{ ($item->stock == 'on')? 'available':'not available' }}</td>
                @elseif ($field === 'childrens')

                <td>
                    <ul class="d-flex align-items-center justify-content-center gap-1">
                        @forelse($item->children as $child)
                            <li class="tag">{{ $child }}</li>
                            @empty
                            -
                        @endforelse
                    </ul>
                </td>
                @elseif ($field === 'title' && request()->segment(2) == 'products')
                <td>
                    {{$item->title}} - {{$item->listing_number}}
                </td>
                @elseif ($field === 'type' && request()->segment(2) == 'products')
                <td>
                    {{__('main.products.'.$item->type)}}
                </td>
                @elseif ($field === 'comments')
                <td>{{ $item->comments?->count() ?? 'N/A' }}</td>
                @elseif ($field === 'mobile')
                <td><a href="tel:+968{{ $item->mobile }}">968{{ $item->mobile }}+</a></td>
                @elseif ($field === 'products')
                <td>{{ $item->products?->count() ?? 'N/A' }}</td>
                @elseif ($field === 'price' && request()->segment(2) == 'products')
                <td>
                    {{ $item->real_price}} @lang('main.currency')</td>
                @elseif ($field === 'price')
                <td>{{ $item->price}} @lang('main.currency')</td>
                @elseif ($field === 'role')
                <td>@if ($item->roles->isNotEmpty() && request('account_type') != 'users')
                            {{ $item->roles->pluck('name')->join(', ') }}
                        @elseif(request('account_type') == 'users')
                        <span>@lang('main.user')</span>
                        @else
                            No Role
                        @endif</td>
                @elseif (($field === 'status' || $field === 'is_viewed') && request()->segment(2) != 'reservations' && request()->segment(2) != 'pending_vendors'&& request()->segment(2) != 'locations')
                <td>

                    <form method="post" action="{{route($model.'.changeStatus',[$item->id, 'parent_id' => request('parent_id')])}}"> @csrf
                    <input type="checkbox" class="cm-toggle status-checkbox" data-url="{{route($model.'.changeStatus',$item->id)}}" data-id="{{ $item->id }}" id="customSwitch-{{$item->id}}" name="status" @if($item->status == 'show' || $item->is_viewed == 'yes') checked="" @endif>
                    {{--<label class="" for="customSwitch-{{$item->id}}"></label>--}}
                    </form>  
                </td>
                
                @elseif ($field === 'visible')
                <td>

                    <form method="post"> @csrf
                    <input type="checkbox" class="cm-toggle status-checkbox" data-url="{{route($model.'.changeVisible',$item->id)}}" data-id="{{ $item->id }}" id="customSwitch-{{$item->id}}" name="visible" @if($item->visible == 'show') checked="" @endif>
                    {{--<label class="" for="customSwitch-{{$item->id}}"></label>--}}
                    </form>  
                </td>
                
                @elseif ($field === 'property_status' && request()->segment(2) == 'products')
                <td>
                    
                    <form method="post" action=""> @csrf
                            <select name="status" class="form-select status-select" data-id="{{ $item->id }}" data-url="{{ route($model.'.changeStatus', [$item->id, 'parent_id' => request('parent_id')]) }}">
                                <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>@lang('main.products.pending')</option>
                                <option value="shared_onsite" {{ $item->status == 'shared_onsite' ? 'selected' : '' }}>@lang('main.products.shared_onsite')</option>
                                <option value="rejected" {{ $item->status == 'rejected' ? 'selected' : '' }}>@lang('main.products.rejected')</option>
                            </select>
                    </form> 
                </td>
                @elseif($field === 'p_status')
                <td>
                    <div class="status-tag {{$item->status}}">
                        <i class="highlight"></i>
                        <p class="status-tag__txt">{{ __('main.pending_vendors.'.$item->status)}}</p>
                    </div>
                </td>
                @elseif($field === 'status')
                <td>
                    <div class="status-tag {{$item->status}}">
                        <i class="highlight"></i>
                        <p class="status-tag__txt">{{ __('main.reservations.'.$item->status)}}</p>
                    </div>
                </td>
                @elseif ($field === $model.'_image')
                <td>
                    @if($item->getFirstMediaUrl($model.'_image','thumb'))
                    <img loading="lazy" class="cursor-img" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $item->id }}"
                    id="image" src="{{$item->getFirstMediaUrl($model.'_image','thumb')}}" style="width:70px;"
                    alt="@lang('main.NoImageUploaded')">
                    @include('admin.components.modal_photo', [
                    'image' => $item->getFirstMediaUrl($model.'_image','thumb'),
                    'id' => $item->id,
                    ])
                    @else
                    <img loading="lazy" id="image" src="{{ url('dashboard/dist/img/no-photo.png') }}"
                    style=" width: 60px;">
                    @endif
                </td>

                @else
                <td>{{ $item[$field] }}</td>
                @endif
                @endforeach
                @if(request()->segment(3) != 'activity-logs')
                <td>
                    <div class="d-flex flex-wrap flex-md-nowrap justify-content-center gap-1">

                        @php
                        $query = http_build_query($queryParameters);
                        $editUrl = route($model.'.edit', $item->id) . ($query ? '?' . $query : '');
                        $showUrl = route($model.'.show', $item->id) . ($query ? '?' . $query : '');
        
                        @endphp
                        @if( request()->segment(2) == 'products')
        @can($model1.'-create')
                        {!! Form::open(['method' => 'POST', 'route' => [$model.'.cloneProduct',$item->id],'style' => 'display:inline',]) !!}
                        <button type="submit" class="btn btn-outline-success btn-sm show_dupconfirm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.duplicate product')"><i class="fa fa-copy mr-0"></i></button>
                        {!! Form::close() !!}
        @endcan
                        {{--@can($model1.'-list')
                        @if($item->status == 'show')
                        <a class="btn btn-sm btn-outline-info" target="_blank" href="{{url('/'.$model.'/'.$item->slug)}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.products.preview')"><i class="fa-solid fa-box-open"></i></a>
                        @else
                        <a class="btn btn-sm btn-outline-info" target="_blank" href="{{url('/'.$model.'/'.encrypt(strtolower($item->slug)))}}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.products.preview')"><i class="fa-solid fa-box-open"></i></a>
                        @endif
                        @endcan --}}
                        @endif
                        @if(request()->segment(2) == 'stores')
                        @can('products-list')
                        <a href="{{route('products.index', ['store_id' => $item->id]) }}" class="btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.show all products')"><i class="fa-solid fa-boxes-stacked"></i></a>
                        @endcan
                        @endif
        
                        @if(!(request()->segment(2) == 'roles' && ($item->id == 1 || $item->id == 2 )) && request()->segment(2) != 'hall_discounts' && request()->segment(2) != 'abouts' && request()->segment(2) != 'brands' && request()->segment(2) != 'banners' && request()->segment(2) != 'subscribers' && request()->segment(2) != 'settings'  && request()->segment(2) != 'categorys' && request()->segment(2) != 'car_brands' && request()->segment(2) != 'car_models' )
                            @php if(request('account_type')){ $model1 =  request('account_type'); } @endphp 
                        @can($model1.'-list')
                        <a href="{{$showUrl}}" class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.show')"><i class="fa fa-eye mr-0"></i></a>
                        @endcan
                        @endif
        
                        @if(request()->segment(2) == 'settings')
                        @can($model1.'-list')
                        <a href="{{route($model.'.show', $item->id) }}" class="btn btn-outline-primary btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.show product details')"><i class="fa fa-eye mr-0"></i></a>
                        @endcan
        
                        @can($model1.'-delete')
                        {!! Form::open(['method' => 'POST', 'route' => [$model.'.restore',$item->id],'style' => 'display:inline',]) !!}
                        <button type="submit" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.recycle')"><i class="fa fa-recycle mr-0"></i></button>
                        {!! Form::close() !!}
        
        
                        {!! Form::open(['method' => 'DELETE', 'route' => [$model.'.destroy',$item->id],'style' => 'display:inline',]) !!}
                        <button type="submit" class="btn btn-outline-danger btn-sm show_confirm"  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.delete')"><i class="fa fa-trash mr-0"></i></button>
                        {!! Form::close() !!}
        
                        @endcan
                        @else
                        
                        @can($model1.'-edit')
                        <a href="{{ $editUrl }}" class="btn btn-outline-warning btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.edit')"><i class="fa fa-edit mr-0"></i></a>
                        @endcan
                        @can($model1.'-delete')
                            @if(!(request()->segment(2) == 'users' && $item->id == 1)  && !(request()->segment(2) == 'roles' && ($item->id == 1 || $item->id == 2 )) && request()->segment(2) != 'pages' && request()->segment(2) != 'abouts' && request()->segment(2) != 'reservations'  && request()->segment(2) != 'categorys')
                            @if(request('account_type'))
                            {!! Form::open(['method' => 'DELETE', 'route' => [$model.'.destroy',[$item->id,'account_type' => request('account_type')]],'style' => 'display:inline',]) !!}
                            @else
                            {!! Form::open(['method' => 'DELETE', 'route' => [$model.'.destroy',$item->id],'style' => 'display:inline',]) !!}
                            @endif

                            <button type="submit" class="btn btn-outline-danger btn-sm show_confirm"  data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="custom-tooltip" data-bs-title="@lang('main.delete')"><i class="fa fa-trash mr-0"></i></button>
                            {!! Form::close() !!}
                            @endif
                        @endcan
                        @endif
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <td class="text-center text-muted" style="font-size: 25px" colspan="10">
                <i class="fa-regular fa-trash-can" style="
        font-size: 100px;
        color: #d3d3d3;
        display: block;"></i>            
                <h5>{{ trans('main.noData') }}</h5>
            </td>
            @endforelse
        </tbody>
    </table>
</div>
@if(request('per_page') != 'all' )
{{ $result->withQueryString()->links() }}
@endif