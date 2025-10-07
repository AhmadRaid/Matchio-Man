@extends('site.index')
@push('custom-css')
<style>
  .time-slot {
  display: inline-block;
  margin: 4px;
  cursor: pointer;
}
.time-slot input {
  display: none;
}
.time-slot span {
  padding: 6px 12px;
  border: 1px solid #007bff;
  border-radius: 6px;
  transition: 0.2s;
}
.time-slot input:checked + span {
  background: #007bff;
  color: #fff;
}

</style>

@endpush
@section('title', $product->club_name)
@section('content')
@include('site.includes.breadcrumb-section',['title' => $product->club_name])
<!-- تفاصيل الملعب -->
  <div class="stadium-single py-5">
    <div class="container-fluid">
      <div class="stadium-wrapper">
        <main class="main-side col-12 col-lg-8">
          <!-- slider images -->
          @if ($product->getFirstMediaUrl('document','thumb'))
          <div class="slider">
            <div class="owl-carousel owl-theme one">
              @foreach($product->getMedia('document') as $val)
                <?php $imageUrl=url('/storage/pending_vendors_images/'.$val->id.'/'.$val->file_name);?>
                <div class="item-box">
                  <img loading="lazy" src="{{ $imageUrl}}" alt="image of {{$product->club_name}}" />
                </div>
              @endforeach
            </div>
          </div>
          @endif
          <!-- car information -->

                @include('site.includes.court-reservation',['product' => $product])
          

          <div class="card mt-4">

            <div class="card-header bg-transparent px-0 main">
              الوصف
            </div>
            <div class="card-body px-0">
              ملعب رياضي مجهز بالكامل يناسب جميع الفئات، يتميز بأرضية عالية الجودة من النجيل الصناعي، مع إضاءة ليلية
              قوية تتيح اللعب في أي وقت. يوفر الملعب مرافق متكاملة تشمل غرف تبديل ملابس، حمامات نظيفة، ومنطقة استراحة
              تشمل كافيه يقع في موقع مميز يسهل الوصول إليه، ويُعد خيارًا مثاليًا للمباريات الودية، التدريبات، أو
              البطولات الصغيرة
            </div>
          </div>
        </main>
        <!-- sticky aside -->
        <aside class="sticky-side col-12 col-lg-4">
          <div class="stadiums stadium_details">
            <div class="card mb-3" data-aos="fade-up">
              <div class="card-body px-0">
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="card-title m-0">ملعب ساحة الرياضة</h5>
                  <button class="fav bg-transparent position-relative z-3" type="button">
                    <i class="bi bi-heart"></i>
                  </button>
                </div>
                <div class="badge position-relative top-0 ">
                  <i class="bi bi-star-fill"></i>
                  4.7
                </div>
                <div class="row g-2 my-2">
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <img src="images/stadium.svg" alt />
                      ملعب كرة القدم
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-geo-alt"></i>
                      مسقط
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-flex align-items-center gap-2">
                      <img src="images/currency.svg" alt />
                      <div class="prices d-flex gap-2 align-items-center justify-content-center">
                        <p class="card-price">
                          <span> 40 ريال عماني</span>
                        </p>
                        <p class="old-price">45.00 ريال عماني</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mb-3" data-aos="fade-up">
                <div class="card-header bg-transparent px-0 main">
                  اوقات العمل
                </div>
              <div class="card-body px-0">
                @foreach($product->working_hours as $val)
                <div class="d-flex align-items-center justify-content-between"><span>{{__('main.'.$val->day)}}</span> <span>- {{__('main.'.$val->type)}}</span></div>
                @endforeach
              </div>
            </div>
            <div class="card" data-aos="fade-up">
                <div class="card-header bg-transparent px-0 main">
                العنوان على الخريطة 
                </div>
              <div class="card-body px-0">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d25692.56802154913!2d53.37387106820343!3d16.815285392625675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3dd69f66a9d59bbf%3A0x3a064c7665b1a817!2z2LnZhdin2YY!5e0!3m2!1sar!2seg!4v1756122150674!5m2!1sar!2seg" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
@endsection
