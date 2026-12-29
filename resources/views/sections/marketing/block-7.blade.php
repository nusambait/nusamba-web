<section class="cms-clearfix cms-gradient cms-section-3" id="block-7">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-30 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-gutter-0 cms-layout">
            <div class="cms-layout-col">@foreach($s->items('r1')->chunk(4) as $row)<div class="cms-size-30">
                <div class="cms-layout-row">@foreach($row as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-size-15 cms-layout-cell-1">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-1">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-1" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-1">
                        <div class="cms-container-layout cms-container-layout-2">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-1">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-1">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-2">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-size-15 cms-layout-cell-2">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-3">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-2" src="{{ $it->img('i1', 'images/Asset53x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-2">
                        <div class="cms-container-layout cms-container-layout-4">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-3">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-2">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-4">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-size-15 cms-layout-cell-3">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-5">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-3" src="{{ $it->img('i1', 'images/Asset13x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-align-left cms-container-align-center cms-container-style cms-gradient cms-group cms-radius cms-group-3">
                        <div class="cms-container-layout cms-container-layout-6">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-5">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-3">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-6">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-layout-cell cms-radius cms-size-15 cms-layout-cell-4">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-7">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-4" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-4">
                        <div class="cms-container-layout cms-container-layout-8">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-7">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-4">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-8">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 4)<div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-white cms-layout-cell-5">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-valign-bottom-xxl cms-container-layout-9">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-5" src="{{ $it->img('i1', 'images/Asset33x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-5">
                        <div class="cms-container-layout cms-container-layout-10">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-9">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-5">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-10">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 5)<div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-white cms-layout-cell-6">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-11">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-6" src="{{ $it->img('i1', 'images/Asset53x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-container-style cms-gradient cms-group cms-radius cms-group-6">
                        <div class="cms-container-layout cms-container-layout-12">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-11">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-6">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-12">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 6)<div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-white cms-layout-cell-7">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-valign-bottom-xxl cms-container-layout-13">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-7" src="{{ $it->img('i1', 'images/Asset13x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-align-left cms-container-align-center cms-container-style cms-gradient cms-group cms-radius cms-group-7">
                        <div class="cms-container-layout cms-container-layout-14">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-13">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-7">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-14">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@elseif($it->template === 7)<div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-white cms-layout-cell-8">
                    <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-valign-bottom-xxl cms-container-layout-15">
                      <img loading="lazy" class="cms-align-center cms-image cms-image-circle cms-image-8" src="{{ $it->img('i1', 'images/Asset53x.png') }}" alt="{{ $it->alt('i1', "") }}">
                      <div class="cms-align-left cms-container-align-center cms-container-style cms-gradient cms-group cms-radius cms-group-8">
                        <div class="cms-container-layout cms-container-layout-16">
                          <h4 class="cms-text cms-text-custom-color-3 cms-text-15">
                            <a href="{{ $it->href('l1') }}" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-8">{{ $it->text('t1') }}</a>
                          </h4>
                          <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-16">{{ $it->text('t2') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>@endif@endforeach</div></div>@endforeach</div>
          </div>
        </div>
      </div>
      
      
      
      
    </section>