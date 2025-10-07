@extends('site.index')
@section('title',$blog->name )
@section('content')
@include('site.includes.breadcrumb-section',['title' => $blog->name])
<!------------- blogs section -------------->
<section class="blogs py-5">
      <div class="single_blog">
        <div class="container-fluid">
          <div class="row gy-3">
            <div class="col-12 col-md-8">
              <div class="blog_details">
                <div class="card-img-top w-100 mb-4">
                  @if($blog->getFirstMediaUrl('blogs_image','thumb'))
                  <img src="{{$blog->getFirstMediaUrl('blogs_image','thumb')}}" loading="lazy" alt="{{$blog->name}}" />
                  @else
                  <img src="{{url('/storage/'.app(App\Models\GeneralSettings::class)->favicon)}}" loading="lazy" alt="{{$blog->name}}" />
                  @endif
                </div>
                <div class="blog-head">
                  <small>{{$blog->created_at->format('d-m-Y')}}</small>
                </div>
                <h1 class="blog-title fs-4 fw-bold">
                  {{$blog->name}}
                </h1>
                {!! $blog->content !!}
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="blog-search mb-4">
                <form action="{{route('blogs')}}" method="get" >
                  <div class="input-group">
                    <input
                      type="text" name="search"
                      class="form-control border-0"
                      placeholder="@lang('site.search for blog')"
                    />
                    <button
                      type="submit"
                      class="input-group-text border-0 bg-transparent"
                    >
                      <i class="bi bi-search"></i>
                    </button>
                  </div>
                </form>
              </div>
              @if($similars->count() > 0)
                @foreach($similars as $related_blog)
                  @include('site.includes.blog-section',['blog' => $related_blog])
                @endforeach
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection