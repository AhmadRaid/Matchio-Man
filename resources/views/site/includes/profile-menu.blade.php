<aside class="col-md-4 col-lg-3">
  <div class="profile-nav">
    <div class="profile-header d-md-none">
      <h6 class="text-white">@lang('site.my profile')</h5>
      <button class="btn-close"></button>
    </div>
    <!-- profile-picture -->
    @include('site.includes.profile-header',['user' => $user])
    <!-- user info -->
    <div class="user_info">
      <b>{{$user->name}}</b>
      <b class="d-block">{{$user->pending_vendor?-> club_name}}</b>
      <p class="mt-md-2">{{$user->email}}</p>
    </div>
    <!-- profile navigation -->
    @if($user->hasPendingVendorRequest())
    <ul class="nav w-100 flex-column">
        <li class="nav-item text-white px-3 mb-3">
        <b> اعدادات الملعب</b>
      </li>
        <li class="nav-item">
        <a href="{{route('vendor-dashboard')}}" class="nav-link @if(\Request::route()->getName() == 'vendor-dashboard') active @endif">
          <i class="bi bi-unlock2"></i>
          <span>@lang('site.dashboard')</span>
        </a>
      </li>
        <li class="nav-item">
          <a href="{{route('vendor-reservations')}}" class="nav-link @if(\Request::route()->getName() == 'vendor-reservations') active @endif">
            <i class="bi bi-journal-text"></i>
            <span>@lang('site.reservations')</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{route('vendor-club')}}" class="nav-link @if(\Request::route()->getName() == 'vendor-club') active @endif">
            <i class="bi bi-info-circle"></i>
            <span>@lang('site.club info')</span>
          </a>
        </li>
    </ul>
    @endif
    
    <ul class="nav w-100 flex-column">
      <li class="nav-item">
        <a
        class="nav-link @if(\Request::route()->getName() == 'profile') active @endif"
        aria-current="page"
        href="{{route('profile')}}"
        >
        <i class="bi bi-person"></i>
        <span> @lang('site.my profile') </span>
      </a>
    </li>
    <li class="nav-item">
      <a href="{{route('change-password')}}" class="nav-link @if(\Request::route()->getName() == 'change-password') active @endif">
        <i class="bi bi-lock"></i>
        <span>@lang('site.change-password')</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="{{route('favorites')}}" class="nav-link @if(\Request::route()->getName() == 'favorites') active @endif">
        <i class="bi bi-heart"></i>
        <span>@lang('site.my-favorites')</span>
      </a>
    </li>

    <li class="nav-item">
      <a href="{{route('myOrders',['status' => 'upcoming'])}}" class="nav-link @if(\Request::route()->getName() == 'my-orders') active @endif">
        <i class="bi bi-journal-text"></i>
        <span>@lang('site.my-orders')</span>
      </a>
    </li>
    
    <li class="nav-item">
      <form method="post" action="{{ route('ulogout') }}">
        @csrf
        <button type="submit" class="logout nav-link">@lang('site.logout')</button>
      </form>
    </li>
  </ul>
</div>
</aside>