@extends('site.index')
@section('title', trans('site.aboutus'))
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.aboutus')])
  <!-- من نحن -->
  @include('site.includes.about-section')
@endsection
