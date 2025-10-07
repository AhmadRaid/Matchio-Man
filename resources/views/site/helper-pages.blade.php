@extends('site.index')
@section('title',  null )
@section('content')
@include('site.includes.breadcrumb-section',['title' => null  ])
    <section class="bg-main py-5">
      <div class="container-fluid py-4">
       {!! $page->content !!}
      </div>
    </section>
@endsection