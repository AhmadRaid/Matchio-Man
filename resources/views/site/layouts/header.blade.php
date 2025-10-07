<!DOCTYPE html>
<html lang="ar" @if(App::getLocale() == 'en') dir="ltr" @else dir="rtl" @endif>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') </title>
    <link rel="shortcut icon" type="image/x-icon" href="{{url('/storage/' . app(App\Models\GeneralSettings::class)->favicon)}}"
      sizes="65x65" />
    @include('site.includes.meta-section')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(app()->getLocale() == 'ar')
    <link rel="stylesheet" href="{{ url('site') }}/css/bootstrap.rtl.min.css" />
    @else
    <link rel="stylesheet" href="{{url('site')}}/css/bootstrap.min.css" />
    @endif
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css"
      integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    <!-- font awesom link  -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
      integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    <!-- owl-carousel link -->
    <link rel="stylesheet" href="{{url('site')}}/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="{{url('site')}}/css/owl.theme.default.min.css" />

    <link rel="stylesheet" href="{{url('site')}}/css/animate.min.css" />

    <!-- select2 link -->
    <link
      href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
      rel="stylesheet"
    />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css">

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"
      integrity="sha512-1cK78a1o+ht2JcaW6g8OXYwqpev9+6GqOkz9xmBN9iUUhIndKtxwILGWYOSibOKjLsEdjyjZvYDq/cZwNeak0w=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <!-- custom css file link  -->
    <link rel="stylesheet" href="{{url('site')}}/css/style.css" />
    @stack('custom-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css">
    <style>
      /* غطاء يغطي الصفحة كلها */
      #preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #fff; /* ممكن تغيري اللون */
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 1s ease;
      }
    
      #preloader.hide {
        opacity: 0;
        pointer-events: none;
      }
      #loader{
        width: 100%;
        height: 100%; 
      }
      .no-scroll {
          overflow: hidden;
          height: 100vh;   /* يمنع أي سكرول */
        }
    </style>
  </head>
    @if(Route::currentRouteName() == 'home')
    <!-- Loader -->
    <div id="preloader" style="display: none;">
      <div id="loader"></div>
    </div>
    @endif
  <body>
      