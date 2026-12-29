<section class="cms-clearfix cms-section-9" id="block-16">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xl cms-valign-middle-xxl cms-sheet-1">
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-24 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-gutter-0 cms-layout">
            <div class="cms-layout-row">
              <div class="cms-size-30-sm cms-size-30-xs cms-size-37-lg cms-size-37-xl cms-size-37-xxl cms-size-60-md">
                <div class="cms-layout-col">@foreach($s->items('r1')->chunk(2) as $row)<div class="cms-size-30">
                    <div class="cms-layout-row">@foreach($row as $it)@if($it->template === 0)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-size-30 cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                        <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-1">
                          <img loading="lazy" class="custom-expanded cms-image cms-image-round cms-radius cms-image-1" src="{{ $it->img('i1', 'images/NUSAMBA-beranda-keunggulan-1.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h5 class="cms-align-left cms-text cms-text-1">{{ $it->text('t1') }}</h5>
                          <p class="cms-text cms-text-2"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 1)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-size-30 cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                        <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-2">
                          <img loading="lazy" class="custom-expanded cms-image cms-image-round cms-radius cms-image-2" src="{{ $it->img('i1', 'images/NUSAMBA-beranda-keunggulan-4.jpg') }}" alt="{{ $it->alt('i1', "") }}">
                          <h5 class="cms-align-left cms-text cms-text-3">{{ $it->text('t1') }}</h5>
                          <p class="cms-text cms-text-4"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 2)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-size-30 cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="500">
                        <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-3">
                          <img loading="lazy" class="custom-expanded cms-image cms-image-round cms-radius cms-image-3" src="{{ $it->img('i1', 'images/NUSAMBA-beranda-keunggulan-2.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h5 class="cms-text cms-text-5">{{ $it->text('t1') }}</h5>
                          <p class="cms-text cms-text-6"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@elseif($it->template === 3)<div class="cms-container-style cms-hover-feature cms-layout-cell cms-radius cms-size-30 cms-layout-cell-4" data-reveal data-reveal-duration="1000" data-reveal-delay="300">
                        <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-4">
                          <img loading="lazy" class="custom-expanded cms-image cms-image-round cms-radius cms-image-4" src="{{ $it->img('i1', 'images/NUSAMBA-beranda-keunggulan-3.png') }}" alt="{{ $it->alt('i1', "") }}">
                          <h5 class="cms-text cms-text-7">{{ $it->text('t1') }}</h5>
                          <p class="cms-text cms-text-8"> {{ $it->text('t2') }}</p>
                        </div>
                      </div>@endif@endforeach</div></div>@endforeach</div>
              </div>
              <div class="cms-size-23-lg cms-size-23-xl cms-size-23-xxl cms-size-30-sm cms-size-30-xs cms-size-60-md">
                <div class="cms-layout-col">
                  <div class="cms-container-style cms-layout-cell cms-shape-rectangle cms-size-60 cms-layout-cell-5">
                    <div class="cms-container-layout cms-container-layout-5">
                      <h2 class="cms-align-left cms-custom-font cms-text cms-text-custom-color-3 cms-text-9">{{ $s->text('t1') }}</h2>
                      <p class="cms-align-left cms-custom-font cms-text cms-text-grey-70 cms-text-10"> {{ $s->text('t2') }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      
      
      
    </section>