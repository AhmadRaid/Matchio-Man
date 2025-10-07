                         @php
                if($product->football_halls_count != null){
                  $type = 'football';
                }else{
                   $type = 'paddle';
                }
                  $maxDiscount = null;

                  foreach ($product->halls as $hall) {
                      if ($hall->maxDiscount) {
                          if ($hall->maxDiscount->discount_type === 'percent') {
                              $value = $hall->maxDiscount->discount_value . '%';
                          } else {
                                $value = $hall->maxDiscount->discount_value . ' ' . __('main.riyal');
                          }
                          if (!$maxDiscount || $hall->maxDiscount->discount_value > (int) filter_var($maxDiscount, FILTER_SANITIZE_NUMBER_INT)) {
                              $maxDiscount = $value;
                          }
                      }
                  }
              @endphp

            <div class="card" data-aos="fade-up" data-aos-delay="300">
              <a href="{{ route('product-single', [\Illuminate\Support\Str::slug($product->club_name),'type' => $type]) }}" class="link"></a>
              <div class="card-img-top">
              @if($maxDiscount)
                <div class="ribbon">
                  <span>@lang('site.discount over') {{ $maxDiscount }}
                  </span>
                </div>
              @endif

                <div class="badge">
                  <i class="bi bi-star-fill"></i>
                  {{$product->avg_rate ?? 0}}
                </div>
                <div class="inner-carousel owl-carousel">
                  @if ($product->getFirstMediaUrl('document','thumb'))
                    @foreach($product->getMedia('document') as $val)
                      <?php $imageUrl=url('/storage/pending_vendors_images/'.$val->id.'/'.$val->file_name);?>
                      <img loading="lazy" src="{{ $imageUrl}}" alt="image of {{$product->club_name}}" />
                    @endforeach
                  @else
                  <img loading="lazy" src="{{url('storage/'.app(App\Models\GeneralSettings::class)->favicon)}}" alt="{{$product->club_name}}" class="no-img" style="object-fit: contain;"/>
                  @endif
                </div>
              </div>
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="card-title m-0">{{$product->club_name}}</h5>
                      @auth('web')
                      <a aria-label="fav bg-transparent position-relative z-3" href="{{ route('user-wishlist-add',$product->id) }}" class="fav bg-transparent position-relative z-3 add-to-wish" data-id="{{$product->id}}">
                          <i class="bi @if($product->is_fav()) bi-heart-fill @else bi-heart @endif me-1"></i> 
                      </a>
                      @else
                      <a href="#" class="fav bg-transparent position-relative z-3 fav-guest" data-bs-target="#loginModal">
                        <i class="bi bi-heart me-1"></i>
                      </a>
                      @endauth


                  @if(Route::currentRouteName() == 'favorites')
                    <button class="btn del-fav" data-id="{{ $product->id }}" data-parent=".col">
                        <i class="bi bi-trash"></i>@lang('site.delete from fav') 
                    </button>
                    @endif
                </div>
                <div class="row g-2 my-2">
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <img src="{{url('site')}}/images/stadium.svg" alt />
                      {{__('main.pending_vendors.'.$product->sport_type)}}
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-geo-alt"></i>
                      {{$product->location?->name}}
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <img src="{{url('site')}}/images/currency.svg" alt />
                      <div
                        class="prices d-flex gap-2 align-items-center justify-content-center"
                      >
                        <p class="card-price">
                          <span>@lang('site.product price'): {{$product->avg_price}}  @lang('main.riyal per hour') </span>
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer mt-3 pb-1">
                  <a href="{{ route('product-single', [\Illuminate\Support\Str::slug($product->club_name),'type' => $type]) }}" class="main-btn book-btn m-auto">
                    <span>@lang('site.book now')</span>
                  </a>
                </div>
              </div>
            </div>

