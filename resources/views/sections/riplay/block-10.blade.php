<section class="cms-clearfix cms-gradient cms-section-5" id="block-10">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-row">
              <div class="cms-size-21-lg cms-size-21-xl cms-size-21-xxl cms-size-29-sm cms-size-29-xs cms-size-60-md">
                <div class="cms-layout-col">
                  <div class="cms-align-left cms-container-align-left cms-container-style cms-gradient cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-60 cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                    <div class="cms-container-layout cms-container-layout-1">
                      <h3 class="cms-align-left cms-text cms-text-custom-color-3 cms-text-1">{{ $s->text('t1') }}</h3>
                      <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-1" src="{{ $s->img('i1', 'images/NILAIBUDAYA-INTEGRITAS2x.png') }}" alt="{{ $s->alt('i1', "") }}">
                      <h3 class="cms-text cms-text-custom-color-3 cms-text-2">{{ $s->text('t2') }}</h3>
                      <p class="cms-text cms-text-3"> {{ $s->text('t3') }}</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="cms-size-31-sm cms-size-31-xs cms-size-39-lg cms-size-39-xl cms-size-39-xxl cms-size-60-md">
                <div class="cms-layout-col">@foreach($s->items('r1')->chunk(2) as $row)<div class="cms-size-20">
                    <div class="cms-layout-row">@foreach($row as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="300">
                        <div class="cms-container-layout cms-container-layout-2">
                          <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-2" src="{{ $it->img('i1', 'images/NILAIBUDAYA-CERDAS2x.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h3 class="cms-text cms-text-custom-color-3 cms-text-4">{{ $it->text('t1') }}</h3>
                          <p class="cms-text cms-text-5"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                        <div class="cms-container-layout cms-container-layout-3">
                          <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-3" src="{{ $it->img('i1', 'images/NILAIBUDAYA-RAMAH2x.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h3 class="cms-text cms-text-custom-color-3 cms-text-6"> {{ $it->text('t1') }}</h3>
                          <p class="cms-text cms-text-7"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-4" data-reveal data-reveal-duration="1000" data-reveal-delay="500">
                        <div class="cms-container-layout cms-container-layout-4">
                          <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-4" src="{{ $it->img('i1', 'images/NILAIBUDAYA-OPTIMIS2x.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h3 class="cms-text cms-text-custom-color-3 cms-text-8">{{ $it->text('t1') }}</h3>
                          <p class="cms-text cms-text-9"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-5" data-reveal data-reveal-duration="1000" data-reveal-delay="600">
                        <div class="cms-container-layout cms-container-layout-5">
                          <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-5" src="{{ $it->img('i1', 'images/NILAIBUDAYA-LOYAL2x.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h3 class="cms-text cms-text-custom-color-3 cms-text-10">{{ $it->text('t1') }}</h3>
                          <p class="cms-text cms-text-11"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 4)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-6" data-reveal data-reveal-duration="1000" data-reveal-delay="700">
                        <div class="cms-container-layout cms-valign-top cms-container-layout-6">
                          <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-6" src="{{ $it->img('i1', 'images/NILAIBUDAYA-IKHLAS2x.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h3 class="cms-text cms-text-custom-color-3 cms-text-12">{{ $it->text('t1') }}</h3>
                          <p class="cms-text cms-text-13"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 5)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-7" data-reveal data-reveal-duration="1000" data-reveal-delay="800">
                        <div class="cms-container-layout cms-valign-top cms-container-layout-7">
                          <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-7" src="{{ $it->img('i1', 'images/NILAIBUDAYA-MULIA2x.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h3 class="cms-text cms-text-custom-color-3 cms-text-14">{{ $it->text('t1') }}</h3>
                          <p class="cms-text cms-text-15"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@endif@endforeach</div></div>@endforeach</div>
              </div>
            </div>
          </div>
        </div>
        <div class="cms-clearfix cms-group-elements cms-group-elements-1">
          <div class="cms-border-1 cms-border-custom-color-3 cms-radius cms-shape cms-shape-round cms-shape-1"></div>
          <a href="{{ $s->href('l1') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-1">{{ $s->text('t4') }} </a>
        </div>
      </div>
      
      
    </section>