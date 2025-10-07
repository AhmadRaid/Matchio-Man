@php
    $segments = Request::segments();
@endphp
    <section class="breadcrumb-wrapper" aria-label="breadcrumb">
      <div class="container-fluid">
        <ol class="breadcrumb m-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('site.home')</a></li>
            @if (count($segments) >= 2 && $segments[0] === 'helperpages')
                <li class="breadcrumb-item" aria-current="page">
                    <a href="{{ url('/helperpages/' . $segments[1]) }}">
                        @lang('site.' . $segments[1])
                    </a>
                </li>
            @elseif (count($segments) == 2)
                <li class="breadcrumb-item" aria-current="page">
                    <a href="{{ route($segments[0]) }}">
                        @lang('site.' . $segments[0])
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
        </ol>
      </div>
    </section>