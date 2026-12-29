<section class="cms-clearfix cms-section-2" id="block-11">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <h2 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-1">{{ $s->text('t1') }}</h2>
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-col">@foreach($s->items('r1')->chunk(3) as $row)<div class="cms-size-30">
                <div class="cms-layout-row">@foreach($row as $it)@if($it->template === 0)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                    <div class="cms-border-1 cms-border-color-var cms-container-layout cms-valign-top-xl cms-container-layout-1">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-default cms-preserve-proportions cms-image-1" src="{{ $it->img('i1', 'images/NUSAMBA-LAYANAN-KREDIT-23x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="custom-expanded cms-container-style cms-gradient cms-group cms-radius cms-shape-round cms-group-1">
                        <div class="cms-container-layout cms-container-layout-2">
                          <h3 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-2"> {{ $it->text('t1') }}</h3>
                          <p class="cms-custom-font cms-text cms-text-grey-70 cms-text-3"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 1)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                    <div class="cms-border-1 cms-border-color-var cms-container-layout cms-valign-bottom-xl cms-container-layout-3">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-default cms-preserve-proportions cms-image-2" src="{{ $it->img('i1', 'images/NUSAMBA-LAYANAN-TABUNGAN-23x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="custom-expanded cms-container-style cms-gradient cms-group cms-radius cms-shape-round cms-group-2">
                        <div class="cms-container-layout cms-container-layout-4">
                          <h3 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-4"> {{ $it->text('t1') }}</h3>
                          <p class="cms-custom-font cms-text cms-text-grey-70 cms-text-5"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 2)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="600">
                    <div class="cms-border-1 cms-border-color-var cms-container-layout cms-valign-bottom-xl cms-container-layout-5">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-default cms-preserve-proportions cms-image-3" src="{{ $it->img('i1', 'images/NUSAMBA-LAYANAN-DEPOSITO-23x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="custom-expanded cms-container-style cms-gradient cms-group cms-radius cms-shape-round cms-group-3">
                        <div class="cms-container-layout cms-container-layout-6">
                          <h3 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-6"> {{ $it->text('t1') }}</h3>
                          <p class="cms-custom-font cms-text cms-text-grey-70 cms-text-7"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 3)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-layout-cell-4" data-reveal data-reveal-duration="1000" data-reveal-delay="600">
                    <div class="cms-border-1 cms-border-color-var cms-container-layout cms-valign-bottom-xl cms-container-layout-7">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-default cms-preserve-proportions cms-image-4" src="{{ $it->img('i1', 'images/NUSAMBA-LAYANAN-PELATIHAN-23x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="custom-expanded cms-container-style cms-gradient cms-group cms-radius cms-shape-round cms-group-4">
                        <div class="cms-container-layout cms-container-layout-8">
                          <h3 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-8"> {{ $it->text('t1') }}</h3>
                          <p class="cms-custom-font cms-text cms-text-grey-70 cms-text-9"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 4)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-layout-cell-5" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                    <div class="cms-border-1 cms-border-color-var cms-container-layout cms-valign-bottom-xl cms-container-layout-9">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-default cms-preserve-proportions cms-image-5" src="{{ $it->img('i1', 'images/NUSAMBA-LAYANAN-DIGITAL-23x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="custom-expanded cms-container-style cms-gradient cms-group cms-radius cms-shape-round cms-group-5">
                        <div class="cms-container-layout cms-container-layout-10">
                          <h3 class="cms-align-center cms-text cms-text-custom-color-3 cms-text-10"> {{ $it->text('t1') }}</h3>
                          <p class="cms-custom-font cms-text cms-text-grey-70 cms-text-11"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 5)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-layout-cell-6" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                    <div class="cms-border-1 cms-border-color-var cms-container-layout cms-valign-bottom-xl cms-container-layout-11">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-default cms-preserve-proportions cms-image-6" src="{{ $it->img('i1', 'images/NUSAMBA-LAYANAN-KEMITRAAN-23x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="custom-expanded cms-container-style cms-gradient cms-group cms-radius cms-shape-round cms-group-6">
                        <div class="cms-container-layout cms-container-layout-12">
                          <h3 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-12"> {{ $it->text('t1') }}</h3>
                          <p class="cms-custom-font cms-text cms-text-grey-70 cms-text-13"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@endif@endforeach</div></div>@endforeach</div>
          </div>
        </div>
      </div>
      
      
      
      
      
      
    </section>