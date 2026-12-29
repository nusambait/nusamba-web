<section class="cms-align-center cms-clearfix cms-container-align-center cms-gradient cms-image cms-parallax cms-valign-top-lg cms-valign-top-md cms-section-10" id="block-18" data-parallax data-image-width="2400" data-image-height="812">
      <div id="carousel-32d8" data-interval="5000" data-carousel class="cms-carousel cms-slider cms-slider-1">
        <ol class="cms-absolute-hcenter cms-carousel-indicators cms-carousel-indicators-1">@foreach($s->items('r1') as $it)<li class="{{ $loop->first ? 'cms-active ' : '' }}cms-grey-30" data-carousel-to="{{ $loop->index }}"></li>@endforeach</ol>
        <div class="cms-carousel-inner" role="listbox">@foreach($s->items('r1') as $it)@if($it->template === 0)<div style="{{ $it->bgStyle() }}" class="{{ $loop->first ? 'cms-active ' : '' }}custom-expanded cms-align-center cms-carousel-item cms-container-align-center cms-container-style cms-shape-rectangle cms-slide cms-carousel-item-1">
            <div class="cms-container-layout cms-valign-top-lg cms-valign-top-md cms-valign-top-sm cms-valign-top-xl cms-valign-top-xs cms-container-layout-1">
              <div class="cms-absolute-hcenter cms-expanded cms-radius cms-shape cms-shape-round cms-white cms-shape-1"></div>
              <div alt="" class="cms-image cms-image-circle cms-image-1"></div>
              <p class="cms-align-center cms-custom-font cms-font-dm-sans cms-large-text cms-text cms-text-variant cms-text-1">{{ $it->text('t1') }}</p>
              <h4 class="cms-align-center cms-text cms-text-2">{{ $it->text('t2') }}</h4>
              <h6 class="cms-align-center cms-text cms-text-3">{{ $it->text('t3') }}</h6>
            </div>
          </div>@elseif($it->template === 1)<div style="{{ $it->bgStyle() }}" class="{{ $loop->first ? 'cms-active ' : '' }}custom-expanded cms-align-center cms-carousel-item cms-container-align-center cms-container-style cms-shape-rectangle cms-slide">
            <div class="cms-container-layout cms-valign-top cms-container-layout-2">
              <div class="cms-absolute-hcenter cms-expanded cms-radius cms-shape cms-shape-round cms-white cms-shape-2"></div>
              <div alt="" class="cms-image cms-image-circle cms-image-2"></div>
              <p class="cms-align-center cms-custom-font cms-font-dm-sans cms-large-text cms-text cms-text-variant cms-text-4">{{ $it->text('t1') }}</p>
              <h4 class="cms-align-center cms-text cms-text-5"> {{ $it->text('t2') }}</h4>
              <h6 class="cms-align-center cms-custom-font cms-font-dm-sans cms-text cms-text-6">{{ $it->text('t3') }} </h6>
            </div>
          </div>@elseif($it->template === 2)<div style="{{ $it->bgStyle() }}" class="{{ $loop->first ? 'cms-active ' : '' }}custom-expanded cms-align-center cms-carousel-item cms-container-align-center cms-container-style cms-shape-rectangle cms-slide">
            <div class="cms-container-layout cms-valign-top-lg cms-valign-top-md cms-valign-top-sm cms-valign-top-xl cms-valign-top-xs cms-container-layout-3">
              <div class="cms-absolute-hcenter cms-expanded cms-radius cms-shape cms-shape-round cms-white cms-shape-3"></div>
              <div alt="" class="cms-image cms-image-circle cms-image-3"></div>
              <p class="cms-align-center cms-custom-font cms-font-dm-sans cms-large-text cms-text cms-text-variant cms-text-7">{{ $it->text('t1') }}</p>
              <h4 class="cms-align-center cms-text cms-text-8"> {{ $it->text('t2') }}</h4>
              <h6 class="cms-align-center cms-custom-font cms-font-dm-sans cms-text cms-text-9">{{ $it->text('t3') }}</h6>
            </div>
          </div>@endif@endforeach</div>
        <a class="cms-absolute-vcenter cms-carousel-control cms-carousel-control-prev cms-grey-5 cms-spacing-13 cms-text-grey-30 cms-carousel-control-1" href="{{ $s->href('l1') }}" role="button" data-carousel-prev><span aria-hidden="true">
            @verbatim<svg viewBox="0 0 477.175 477.175"><path d="M145.188,238.575l215.5-215.5c5.3-5.3,5.3-13.8,0-19.1s-13.8-5.3-19.1,0l-225.1,225.1c-5.3,5.3-5.3,13.8,0,19.1l225.1,225
		c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4c5.3-5.3,5.3-13.8,0-19.1L145.188,238.575z"></path></svg>@endverbatim</span><span class="sr-only">
            @verbatim<svg viewBox="0 0 477.175 477.175"><path d="M145.188,238.575l215.5-215.5c5.3-5.3,5.3-13.8,0-19.1s-13.8-5.3-19.1,0l-225.1,225.1c-5.3,5.3-5.3,13.8,0,19.1l225.1,225
		c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4c5.3-5.3,5.3-13.8,0-19.1L145.188,238.575z"></path></svg>@endverbatim</span>
        </a>
        <a class="cms-absolute-vcenter cms-carousel-control cms-carousel-control-next cms-grey-5 cms-spacing-13 cms-text-grey-30 cms-carousel-control-2" href="{{ $s->href('l2') }}" role="button" data-carousel-next><span aria-hidden="true">
            @verbatim<svg viewBox="0 0 477.175 477.175"><path d="M360.731,229.075l-225.1-225.1c-5.3-5.3-13.8-5.3-19.1,0s-5.3,13.8,0,19.1l215.5,215.5l-215.5,215.5
		c-5.3,5.3-5.3,13.8,0,19.1c2.6,2.6,6.1,4,9.5,4c3.4,0,6.9-1.3,9.5-4l225.1-225.1C365.931,242.875,365.931,234.275,360.731,229.075z"></path></svg>@endverbatim</span><span class="sr-only">
            @verbatim<svg viewBox="0 0 477.175 477.175"><path d="M360.731,229.075l-225.1-225.1c-5.3-5.3-13.8-5.3-19.1,0s-5.3,13.8,0,19.1l215.5,215.5l-215.5,215.5
		c-5.3,5.3-5.3,13.8,0,19.1c2.6,2.6,6.1,4,9.5,4c3.4,0,6.9-1.3,9.5-4l225.1-225.1C365.931,242.875,365.931,234.275,360.731,229.075z"></path></svg>@endverbatim</span>
        </a>
      </div>
      <h2 class="cms-align-left cms-custom-font cms-text cms-text-body-alt-color cms-text-10" data-reveal data-reveal-duration="1500" data-reveal-delay="200">{{ $s->text('t1') }}</h2>
    </section>