<section class="cms-carousel cms-slide cms-block-1efc-1" id="carousel-0900" data-interval="5000" data-carousel>
      <ol class="cms-absolute-hcenter cms-carousel-indicators cms-block-1efc-2">@foreach($s->items('r1') as $it)<li class="{{ $loop->first ? 'cms-active ' : '' }}cms-grey-30 cms-shape-circle" style="width: 10px; height: 10px;" data-carousel-to="{{ $loop->index }}"></li>@endforeach</ol>
      <div class="cms-carousel-inner" role="listbox">@foreach($s->items('r1') as $it)@if($it->template === 0)<div style="{{ $it->bgStyle() }}" class="{{ $loop->first ? 'cms-active ' : '' }}cms-carousel-item cms-clearfix cms-image cms-section-1-1">
          <div class="cms-clearfix cms-sheet cms-sheet-1">
            <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-1" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
              <div class="cms-container-layout cms-container-layout-1">
                <h1 class="cms-text cms-text-custom-color-3 cms-text-default cms-text-1" data-reveal data-reveal-duration="1000" data-reveal-delay="800"> {{ $it->text('t1') }}<br>{{ $it->text('t2') }} <span class="cms-text-custom-color-10">{{ $it->text('t3') }}</span>
                </h1>
                <h3 class="cms-custom-font cms-text cms-text-default cms-text-grey-50 cms-text-2" data-reveal data-reveal-duration="1000" data-reveal-delay="1000"> {{ $it->text('t4') }}</h3>
                <div class="cms-border-1 cms-border-custom-color-3 cms-radius cms-shape cms-shape-round cms-shape-1"></div>
                <a href="{{ $it->href('l1') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-1">{{ $it->text('t5') }} </a>
              </div>
            </div>
          </div>
        </div>@elseif($it->template === 1)<div style="{{ $it->bgStyle() }}" class="{{ $loop->first ? 'cms-active ' : '' }}cms-carousel-item cms-clearfix cms-image cms-section-1-2">
          <div class="cms-clearfix cms-sheet cms-sheet-1">
            <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-1" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
              <div class="cms-container-layout cms-container-layout-1">
                <h1 class="cms-text cms-text-custom-color-3 cms-text-1" data-reveal data-reveal-duration="1000" data-reveal-delay="800"> {{ $it->text('t1') }} <span class="cms-text-custom-color-8">{{ $it->text('t2') }}</span>
                </h1>
                <h3 class="cms-custom-font cms-text cms-text-default cms-text-grey-50 cms-text-2" data-reveal data-reveal-duration="1000" data-reveal-delay="1000"> {{ $it->text('t3') }}</h3>
                <div class="cms-border-1 cms-border-custom-color-3 cms-radius cms-shape cms-shape-round cms-shape-1"></div>
                <a href="{{ $it->href('l1') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-1">{{ $it->text('t4') }} </a>
              </div>
            </div>
          </div>
        </div>@endif@endforeach</div>
      <a class="cms-absolute-vcenter cms-carousel-control cms-carousel-control-prev cms-text-grey-30 cms-block-1efc-3" href="{{ $s->href('l1') }}" role="button" data-carousel-prev><span aria-hidden="true">
          @verbatim<svg class="cms-svg-link" viewBox="0 0 477.175 477.175"><path d="M145.188,238.575l215.5-215.5c5.3-5.3,5.3-13.8,0-19.1s-13.8-5.3-19.1,0l-225.1,225.1c-5.3,5.3-5.3,13.8,0,19.1l225.1,225
                    c2.6,2.6,6.1,4,9.5,4s6.9-1.3,9.5-4c5.3-5.3,5.3-13.8,0-19.1L145.188,238.575z"></path></svg>@endverbatim</span><span class="sr-only">{{ $s->text('t1') }}</span>
      </a>
      <a class="cms-absolute-vcenter cms-carousel-control cms-carousel-control-next cms-text-grey-30 cms-block-1efc-4" href="{{ $s->href('l2') }}" role="button" data-carousel-next><span aria-hidden="true">
          @verbatim<svg class="cms-svg-link" viewBox="0 0 477.175 477.175"><path d="M360.731,229.075l-225.1-225.1c-5.3-5.3-13.8-5.3-19.1,0s-5.3,13.8,0,19.1l215.5,215.5l-215.5,215.5
                    c-5.3,5.3-5.3,13.8,0,19.1c2.6,2.6,6.1,4,9.5,4c3.4,0,6.9-1.3,9.5-4l225.1-225.1C365.931,242.875,365.931,234.275,360.731,229.075z"></path></svg>@endverbatim</span><span class="sr-only">{{ $s->text('t2') }}</span>
      </a>
      
      
    </section>