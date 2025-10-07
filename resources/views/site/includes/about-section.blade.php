@if($abouts->count() >0)
 <section class="about-us">
      <div class="wrap">
        <!-- LINE SVG -->
        <svg
          id="rihalSVG"
          viewBox="0 0 800 3140"
          xmlns="http://www.w3.org/2000/svg"
        >
          <!-- CURVED (desktop) -->
          <g id="curvedGroup">
            <!-- base dashed path -->
            <path
              id="curvedBase"
              d="M3 3C45.6084 42.2125 137.999 163.864 220.677 163.864C324.025 163.864 270.175 22.6988 220.677 69.7538C171.179 116.809 163.02 201.632 220.677 272.214C266.803 328.68 308.586 374.069 343 407.5C483 543.5 711.743 965.41 691.727 1259.13C666.705 1626.29 385.184 1908 451 2105.5C516.816 2303.01 853.425 2584.07 600 3117"
              stroke="#E4E4E4"
              stroke-width="8"
              fill="none"
              stroke-dasharray="30 30"
            />
            <!-- animated solid path (drawn on top) -->
            <path
              id="curvedAnim"
              d="M3 3C45.6084 42.2125 137.999 163.864 220.677 163.864C324.025 163.864 270.175 22.6988 220.677 69.7538C171.179 116.809 163.02 201.632 220.677 272.214C266.803 328.68 308.586 374.069 343 407.5C483 543.5 711.743 965.41 691.727 1259.13C666.705 1626.29 385.184 1908 451 2105.5C516.816 2303.01 853.425 2584.07 600 3117"
              stroke="var(--line)"
              stroke-width="8"
              fill="none"
            />
            <!-- steps (curved) -->
            <g id="curvedSteps">
              <g id="c-step1">
                <circle class="stepOuter" cx="307" cy="369.4" r="40" />
                <circle class="stepInner" cx="307" cy="369.4" r="30" />
              </g>
              <g id="c-step2">
                <circle class="stepOuter" cx="692" cy="1187.4" r="40" />
                <circle class="stepInner" cx="692" cy="1187.4" r="30" />
              </g>
              <g id="c-step3">
                <circle class="stepOuter" cx="440" cy="2053" r="40" />
                <circle class="stepInner" cx="440" cy="2053" r="30" />
              </g>
              <g id="c-step4">
                <circle class="stepOuter" cx="610" cy="3090" r="40" />
                <circle class="stepInner" cx="610" cy="3090" r="30" />
              </g>
            </g>
          </g>

          <!-- STRAIGHT (mobile) -->
          <g id="straightGroup">
            <path
              id="straightBase"
              d="M 370 50 V 3130"
              stroke="#E4E4E4"
              stroke-width="4"
              fill="none"
              stroke-dasharray="20 20"
            />
            <path
              id="straightAnim"
              d="M 370 50 V 3130"
              stroke="var(--line)"
              stroke-width="4"
              fill="none"
            />
            <g id="straightSteps">
              <g id="s-step1">
                <circle class="stepOuter" cx="370" cy="369.4" r="40" />
                <circle class="stepInner" cx="370" cy="369.4" r="30" />
              </g>
              <g id="s-step2">
                <circle class="stepOuter" cx="370" cy="1187.4" r="40" />
                <circle class="stepInner" cx="370" cy="1187.4" r="30" />
              </g>
              <g id="s-step3">
                <circle class="stepOuter" cx="370" cy="2053" r="40" />
                <circle class="stepInner" cx="370" cy="2053" r="30" />
              </g>
              <g id="s-step4">
                <circle class="stepOuter" cx="370" cy="3100" r="40" />
                <circle class="stepInner" cx="370" cy="3100" r="30" />
              </g>
            </g>
          </g>

          <!-- marker -->
          <circle id="marker" r="12" fill="var(--active)" cx="-50" cy="-50" />
        </svg>
      </div>
      <div class="about-wrapper">
        <div class="container-fluid py-5">
            <div class="about-content" style="margin-top: 155px;">
              @foreach($abouts as $about)
              <div class="row gy-3 mb-3 justify-content-between">
                <div
                  class="col-12 col-md-6 col-lg-5"
                  data-aos="fade-up-left"
                  data-aos-offset="300"
                  data-aos-easing="ease-in-sine"
                >
                  <div class="about-txt">
                    <h2 data-aos="zoom-in-up" class="section-title">{{ $about->title }}</h2>
                    {!! $about->description !!}
                  </div>
                </div>
                <div class="col-12 col-md-auto" data-aos="fade-up-right">
                  <div class="about-img">
                     @if($about->getFirstMediaUrl('abouts_image','thumb'))
                      <img loading="lazy" src="{{$about->getFirstMediaUrl('abouts_image','thumb')}}" alt="{{$about->title}}" />
                      @else
                      <img loading="lazy" src="{{url('storage/'.app(App\Models\GeneralSettings::class)->logo)}}" alt="{{$about->title}}" />
                      @endif
                    <div class="about-shape" data-aos="fade-right"></div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
        </div>
      </div>
    </section>    
    @endif