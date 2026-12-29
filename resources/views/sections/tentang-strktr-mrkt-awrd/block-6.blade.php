<section class="cms-clearfix cms-shading cms-section-3" id="block-6">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <h2 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-1">{{ $s->text('t1') }}</h2>
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-col">@foreach($s->items('r1')->chunk(4) as $row)<div class="cms-size-30">
                <div class="cms-layout-row">@foreach($row as $it)@if($it->template === 0)<div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="100">
                    <div class="cms-container-layout cms-container-layout-1">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-1" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-align-center cms-text cms-text-custom-color-3 cms-text-2">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-text cms-text-default cms-text-3">{{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 1)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                    <div class="cms-container-layout cms-container-layout-2">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-2" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-4">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-5"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 2)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="300">
                    <div class="cms-container-layout cms-container-layout-3">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-3" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-6">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-7"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 3)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-4" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                    <div class="cms-container-layout cms-container-layout-4">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-4" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-8">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-9"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 4)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-5" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                    <div class="cms-container-layout cms-container-layout-5">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-5" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-10">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-11"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 5)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-6" data-reveal data-reveal-duration="1000" data-reveal-delay="300">
                    <div class="cms-container-layout cms-container-layout-6">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-6" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-12">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-13"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 6)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-7" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                    <div class="cms-container-layout cms-container-layout-7">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-7" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-14">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-15"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@elseif($it->template === 7)<div class="cms-align-center cms-container-align-center cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-size-30-md cms-white cms-layout-cell-8" data-reveal data-reveal-duration="1000" data-reveal-delay="500">
                    <div class="cms-container-layout cms-container-layout-8">
                      <img loading="lazy" class="cms-image cms-image-circle cms-image-8" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-16">{{ $it->text('t1') }} </h5>
                      <h5 class="cms-align-center cms-text cms-text-default cms-text-17"> {{ $it->text('t2') }}</h5>
                    </div>
                  </div>@endif@endforeach</div></div>@endforeach</div>
          </div>
        </div>
      </div>
    </section>