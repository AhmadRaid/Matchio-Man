
 <div class="card" data-aos="fade-left">
              <a href="{{route('site.blogs.show',['slug' =>slug($blog->name_en) ])}}" class="link"></a>
            <div class="card-img-top">
               @if($blog->getFirstMediaUrl('blogs_image','thumb'))
                  <img loading="lazy" src="{{$blog->getFirstMediaUrl('blogs_image','thumb')}}" alt="{{$blog->name}}" />
                  @else
                  <img loading="lazy" src="{{url('storage/'.app(App\Models\GeneralSettings::class)->logo)}}" alt="{{$blog->name}}" />
                  @endif
            </div>
            <div class="card-body">
              <div class="card-title">
                <h3 class="blog-title">{{$blog->name}}</h3>
                  <small>{{$blog->created_at->format('Y-m-d')}}</small>
              </div>
              <p class="blog-desc">
                                                {{$blog->description}}  </p>

            </div>
          </div>