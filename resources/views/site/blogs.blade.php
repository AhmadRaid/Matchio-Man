@extends('site.index')
@section('title', trans('site.blogs') )
@section('content')
@include('site.includes.breadcrumb-section',['title' => trans('site.blogs')])
     <section class="blogs py-5">
      <div class="container-fluid">
        <div class="row row-cols-lg-3 row-cols-md-2 row-cols-1 g-3">
          @forelse($blogs as $blog)
            <div class="col">
                @include('site.includes.blog-section',['blog' => $blog])
            </div>
            @empty
            <div>
                <span>@lang('site.no data')</span>
            </div>
            @endforelse
        </div>
      
      </div>
    </section>
@endsection
@push('custom-js')

@endpush