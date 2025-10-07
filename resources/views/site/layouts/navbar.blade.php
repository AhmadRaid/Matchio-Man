 <header>
      
      <nav class="navbar top-nav p-0 @if(Route::currentRouteName() == 'product-single') d-none @endif" data-aos="fade-right">
        <div class="container-fluid">
          <div
            class="helper-links w-100 d-flex align-items-center justify-content-between py-2"
          >
            <ul class="helper-pages m-0 d-flex align-items-center">
              <li class="d-block">
                <a
                  role="button" @auth('web') href="{{ route('profile') }}" @endauth
                  @guest('web') data-bs-toggle="modal"
                  data-bs-target="#loginModal" @endguest
                  aria-label=" الذهاب إلى التسجيل "
                >
                  <div class="auth-icon">
                    <i class="bi bi-person"></i>
                    @auth('web')
                     <span>@lang('site.hello') {{auth('web')->user()->name}}</span>
                     @endauth
                    <i class="bi bi-chevron-left"></i>
                  </div>
                </a>
                 
              </li>
              <li class="d-md-block d-none">
              @if ($termExists)
                <a href="{{route('pages', 'term-conditions')}}"> <span>@lang('site.terms')</span></a>
              @endif
              </li>
              <li class="d-md-block d-none">
              @if ($privacyExists)
                <a href="{{route('pages', 'privacy-policy')}}"> <span>@lang('site.privacy')</span></a>
              @endif 
              </li>
            </ul>
            <ul class="m-0 d-flex gap-4 align-items-center">
              <li>
                <!--=== Dark Mode Toggle Button ===-->
                <div class="theme-toggle">
                  <input
                    id="toggleBtn"
                    type="checkbox"
                    class="d-none"
                    aria-label="تبديل الثيم"
                  />
                  <label
                    for="toggleBtn"
                    class="switch"
                    role="button"
                    aria-pressed="false"
                    tabindex="0"
                  >
                    <i id="themeIcon" class="bi bi-brightness-high fs-5"></i>
                  </label>
                </div>
                <!--=== End===-->
              </li>
              <li>
                  @if(app()->getLocale() == 'ar')
                    <a href="{{ url('change-language/en') }}" id="lang" aria-label="تغيير اللغة إلى الإنجليزية"> <span id="lang-text">English</span>
                  <i class="bi bi-globe"></i></a>
                  @else
                    <a href="{{ url('change-language/ar') }}" id="lang" aria-label="تغيير اللغة إلى الإنجليزية"> <span id="lang-text">العربية</span>
                  <i class="bi bi-globe"></i></a>
                  @endif
              </li>
            </ul>
          </div>
        </div>
      </nav>
      
      <nav
        id="mainNav"
        class="navbar main-nav navbar-expand-lg navbar-light p-0 pt-2 top-0"
        data-aos="fade-left"
      >
        <div class="container-fluid">
          <div class="d-flex align-items-center gap-1">
              @if(Route::currentRouteName() == 'product-single')
              <div class="nav-item d-lg-none">
                  <a
                  role="button" @auth('web') href="{{ route('profile') }}" @endauth
                  @guest('web') data-bs-toggle="modal"
                  data-bs-target="#loginModal" @endguest
                  aria-label=" الذهاب إلى التسجيل "
                >
                  <div class="auth-icon">
                    <i class="bi bi-person"></i>
                    @auth('web')
                 <span>مرحبا {{auth('web')->user()->name}}</span>
                 @endauth
                    <i class="bi bi-chevron-left"></i>
                  </div>
                </a>
              </div>
              @endif
              <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
              >
                <span class="navbar-toggler-icon"></span>
              </button>
          </div>
          <a class="navbar-brand m-0" href="{{route('home')}}">
            <img src="{{url('/storage/' . app(App\Models\GeneralSettings::class)->logo)}}" alt="{{app(App\Models\GeneralSettings::class)->site_name()}}" />
          </a>
          <div
            class="collapse navbar-collapse justify-content-between align-items-center"
            id="navbarSupportedContent"
          >
            <ul class="navbar-nav mb-2 mb-lg-0">
              <li class="nav-item">
                <a href="{{route('home')}}" class="nav-link custom-link active">
                  <i class="fa-regular fa-house"></i>
                  <span class="nav-text">@lang('site.home')</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('aboutus')}}" class="nav-link">@lang('site.aboutus')</a>
              </li>
              <li class="nav-item">
                <a href="{{route('clubs')}}" class="nav-link">@lang('site.clubs')</a>
              </li>
              <li class="nav-item">
                <a href="{{route('blogs')}}" class="nav-link">@lang('site.blogs')</a>
              </li>
              <li class="nav-item">
                <a href="{{route('contactus')}}" class="nav-link">@lang('site.contactus')</a>
              </li>
            </ul>
            <ul class="navbar-nav m-0">
              @if(Route::currentRouteName() == 'product-single')
              <li class="nav-item d-none d-lg-block">
                  <a
                  role="button" @auth('web') href="{{ route('profile') }}" @endauth
                  @guest('web') data-bs-toggle="modal"
                  data-bs-target="#loginModal" @endguest
                  aria-label=" الذهاب إلى التسجيل "
                >
                  <div class="auth-icon">
                    <i class="bi bi-person"></i>
                    @auth('web')
                 <span>مرحبا {{auth('web')->user()->name}}</span>
                 @endauth
                    <i class="bi bi-chevron-left"></i>
                  </div>
                </a>
              </li>
              @else
              <li class="nav-item">
                @auth('web')
                @if(auth('web')->user()->hasPendingRequest())
                <a role="button" class="nav-link white-btn px-3">
                  <small>@lang('site.your form pending')</small>
                </a>
                @elseif(auth('web')->user()->hasPendingVendorRequest())
                <a role="button" href="{{route('vendor-dashboard')}}" class="nav-link white-btn px-3">
                  <small> @lang('site.your dashboard') </small>
                </a>
                @else
                <a role="button" 
                    data-bs-target="#joinUsModal"
                    data-bs-toggle="modal" class="nav-link white-btn px-3">
                  <small> @lang('site.join now text') </small>
                </a>
                @endif
                @endauth

                @guest('web')
                <a role="button" 
                    data-bs-target="#joinUsModal"
                    data-bs-toggle="modal" class="nav-link white-btn px-3">
                  <small>@lang('site.join now text') </small>
                </a>
                @endguest
              </li>
              @endif
            </ul>
          </div>
        </div>
      </nav>
    </header>