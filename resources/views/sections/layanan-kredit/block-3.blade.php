<section class="cms-clearfix cms-gradient cms-section-3" id="block-3">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <h2 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-1">{{ $s->text('t1') }}</h2>
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-30 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-gutter-0 cms-layout">
            <div class="cms-layout-col">@foreach($s->items('r1')->chunk(4) as $row)<div class="cms-size-60">
                <div class="cms-layout-row">@foreach($row as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-hover-feature cms-layout-cell cms-radius cms-size-15 cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-1">
                      <img loading="lazy" class="cms-align-left cms-image cms-image-contain cms-image-default cms-preserve-proportions cms-image-1" src="{{ $it->img('i1', 'images/kre-tepat-guna-LIGHT-GREY1.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-1">
                        <div class="cms-container-layout cms-container-layout-2">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-2">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-hover-none cms-none cms-text-custom-color-3 cms-btn-1"> {{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-3"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-hover-feature cms-layout-cell cms-radius cms-size-15 cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-3">
                      <img loading="lazy" class="cms-align-left cms-image cms-image-contain cms-image-default cms-preserve-proportions cms-image-2" src="{{ $it->img('i1', 'images/kre-musiman-LIGHT-GREY.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-2">
                        <div class="cms-container-layout cms-container-layout-4">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-4">
                            <a class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-2" href="{{ $it->href('l1') }}"> {{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-5"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="600">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-5">
                      <img loading="lazy" class="cms-align-left cms-image cms-image-contain cms-image-default cms-preserve-proportions cms-image-3" src="{{ $it->img('i1', 'images/kre-harmoni-1-LIGHT-GREY.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-3">
                        <div class="cms-container-layout cms-container-layout-6">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-6">
                            <a class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-3" href="{{ $it->href('l1') }}"> {{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-7"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-layout-cell-4" data-reveal data-reveal-duration="1000" data-reveal-delay="800">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-7">
                      <img loading="lazy" class="cms-align-left cms-image cms-image-contain cms-image-default cms-preserve-proportions cms-image-4" src="{{ $it->img('i1', 'images/kre-harmoni-2-LIGHT-GREY.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-4">
                        <div class="cms-container-layout cms-container-layout-8">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-8">
                            <a class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-4" href="{{ $it->href('l1') }}"> {{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-9"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@endif@endforeach</div></div>@endforeach</div>
          </div>
        </div>
      </div>
      
      
      
      
    </section>