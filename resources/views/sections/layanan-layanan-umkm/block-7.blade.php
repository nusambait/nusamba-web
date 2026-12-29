<section class="cms-clearfix cms-shading cms-section-3" id="block-7">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <h2 class="cms-align-center cms-text cms-text-custom-color-3 cms-text-1"><span style="font-weight: 700;"></span>{{ $s->text('t1') }}
        </h2>
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-row">
              <div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-white cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="0">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-1">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-1" src="{{ $s->img('i1', 'images/NUSAMBA-layananUMKM-produk-2-event2x.png') }}" alt="{{ $s->alt('i1', "") }}">
                  <div class="custom-expanded cms-align-center cms-container-align-center cms-container-style cms-group cms-radius cms-shape-round cms-white cms-group-1">
                    <div class="cms-container-layout cms-container-layout-2">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-2">{{ $s->text('t2') }}</h5>
                      <p class="cms-small-text cms-text cms-text-default cms-text-grey-80 cms-text-variant cms-text-3">{{ $s->text('t3') }}</p>
                      <div class="custom-expanded cms-list cms-list-1">
                        <div class="cms-repeater cms-repeater-1">@foreach($s->items('r1') as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-1">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-3">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-4">{{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-1"></div>
                            </div>
                          </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-2">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-4">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-5">{{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-2"></div>
                            </div>
                          </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-3">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-5">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-6">{{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-3"></div>
                            </div>
                          </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-4">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-6">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-7">{{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-4"></div>
                            </div>
                          </div>@elseif($it->template === 4)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-5">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-7">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-8">{{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-5"></div>
                            </div>
                          </div>@endif@endforeach</div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ $s->href('l1') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-1">{{ $s->text('t4') }} </a>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-white cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-8">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-2" src="{{ $s->img('i2', 'images/NUSAMBA-layananUMKM-produk-1-jenis2x.png') }}" alt="{{ $s->alt('i2', "") }}">
                  <div class="cms-align-center cms-container-align-center cms-container-style cms-group cms-shape-rectangle cms-group-2">
                    <div class="cms-container-layout cms-container-layout-9">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-9">{{ $s->text('t5') }}</h5>
                      <p class="cms-small-text cms-text cms-text-default cms-text-grey-80 cms-text-variant cms-text-10">{{ $s->text('t6') }}</p>
                    </div>
                  </div>
                  <a href="{{ $s->href('l2') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-2">{{ $s->text('t7') }} </a>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-radius cms-shape-round cms-size-20 cms-white cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-10">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-3" src="{{ $s->img('i3', 'images/NUSAMBA-layananUMKM-produk-3-produk2x.png') }}" alt="{{ $s->alt('i3', "") }}">
                  <div class="cms-align-center cms-container-align-center cms-container-style cms-group cms-shape-rectangle cms-group-3">
                    <div class="cms-container-layout cms-container-layout-11">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-11">{{ $s->text('t8') }}</h5>
                      <p class="cms-small-text cms-text cms-text-default cms-text-grey-80 cms-text-variant cms-text-12">{{ $s->text('t9') }}</p>
                      <div class="cms-expanded-width cms-gallery cms-layout-grid cms-lightbox cms-no-transition cms-show-text-none cms-gallery-1">
                        <div class="cms-gallery-inner cms-gallery-inner-1">
                          <div class="cms-effect-hover-zoom cms-gallery-item">
                            <div class="cms-back-slide">
                              <img loading="lazy" alt="{{ $s->alt('i4', "") }}" class="cms-back-image cms-expanded" src="{{ $s->img('i4', 'images/NUSAMBA-layananUMKM-produkUMKM-12x.png') }}">
                            </div>
                            <div class="cms-over-slide cms-shading cms-over-slide-1"></div>
                          </div>
                          <div class="cms-effect-hover-zoom cms-gallery-item">
                            <div class="cms-back-slide">
                              <img loading="lazy" alt="{{ $s->alt('i5', "") }}" class="cms-back-image cms-expanded" src="{{ $s->img('i5', 'images/NUSAMBA-layananUMKM-produkUMKM-22x.png') }}">
                            </div>
                            <div class="cms-over-slide cms-shading cms-over-slide-2"></div>
                          </div>
                          <div class="cms-effect-hover-zoom cms-gallery-item">
                            <div class="cms-back-slide">
                              <img loading="lazy" alt="{{ $s->alt('i6', "") }}" class="cms-back-image cms-expanded" src="{{ $s->img('i6', 'images/NUSAMBA-layananUMKM-produkUMKM-32x.png') }}">
                            </div>
                            <div class="cms-over-slide cms-shading cms-over-slide-3"></div>
                          </div>
                          <div class="cms-effect-hover-zoom cms-gallery-item">
                            <div class="cms-back-slide">
                              <img loading="lazy" alt="{{ $s->alt('i7', "") }}" class="cms-back-image cms-expanded" src="{{ $s->img('i7', 'images/NUSAMBA-layananUMKM-produkUMKM-42x.png') }}">
                            </div>
                            <div class="cms-over-slide cms-shading cms-over-slide-4"></div>
                          </div>
                          <div class="cms-effect-hover-zoom cms-gallery-item">
                            <div class="cms-back-slide">
                              <img loading="lazy" alt="{{ $s->alt('i8', "") }}" class="cms-back-image cms-expanded" src="{{ $s->img('i8', 'images/NUSAMBA-layananUMKM-produkUMKM-52x.png') }}">
                            </div>
                            <div class="cms-over-slide cms-shading cms-over-slide-5"></div>
                          </div>
                          <div class="cms-effect-hover-zoom cms-gallery-item">
                            <div class="cms-back-slide">
                              <img loading="lazy" alt="{{ $s->alt('i9', "") }}" class="cms-back-image cms-expanded" src="{{ $s->img('i9', 'images/NUSAMBA-layananUMKM-produkUMKM-62x.png') }}">
                            </div>
                            <div class="cms-over-slide cms-shading cms-over-slide-6"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ $s->href('l3') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-3">{{ $s->text('t10') }} </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="custom-expanded data-layout-selected cms-clearfix cms-layout-wrap cms-layout-wrap-2" data-reveal data-reveal-duration="1500" data-reveal-delay="500">
          <div class="cms-layout">
            <div class="cms-layout-col">
              <div class="cms-container-style cms-layout-cell cms-size-20 cms-layout-cell-4">
                <div class="cms-container-layout cms-container-layout-12">
                  <p class="cms-align-center cms-text cms-text-custom-color-3 cms-text-13">{{ $s->text('t11') }}</p>
                  <p class="cms-small-text cms-text cms-text-custom-color-3 cms-text-variant cms-text-14">{{ $s->text('t12') }} </p>
                  <p class="cms-align-center cms-text cms-text-custom-color-3 cms-text-15">{{ $s->text('t13') }}</p>
                  <div class="cms-align-left cms-rotation-parent cms-rotation-parent-1">
                    <div class="cms-border-1 cms-border-grey-40 cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-6"></div>
                  </div>
                  <div class="cms-align-center cms-border-1 cms-border-grey-40 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-7"></div>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-size-20 cms-layout-cell-5">
                <div class="cms-container-layout cms-container-layout-13">
                  <p class="cms-align-center cms-text cms-text-custom-color-3 cms-text-16">{{ $s->text('t14') }}</p>
                  <p class="cms-small-text cms-text cms-text-custom-color-3 cms-text-variant cms-text-17">{{ $s->text('t15') }}</p>
                  <p class="cms-align-center cms-text cms-text-custom-color-3 cms-text-18">{{ $s->text('t16') }}</p>
                  <div class="cms-align-left cms-rotation-parent cms-rotation-parent-2">
                    <div class="cms-border-1 cms-border-grey-40 cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-8"></div>
                  </div>
                  <div class="cms-align-center cms-border-1 cms-border-grey-40 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-9"></div>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-size-20 cms-layout-cell-6">
                <div class="cms-container-layout cms-container-layout-14">
                  <p class="cms-align-center cms-text cms-text-custom-color-3 cms-text-19">{{ $s->text('t17') }}</p>
                  <p class="cms-align-center cms-text cms-text-custom-color-3 cms-text-20">{{ $s->text('t18') }}</p>
                  <p class="cms-small-text cms-text cms-text-custom-color-3 cms-text-variant cms-text-21">{{ $s->text('t19') }}</p>
                  <div class="cms-rotation-parent cms-rotation-parent-3">
                    <div class="cms-border-1 cms-border-grey-40 cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-10"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      
      
      
      
      
      
      
    </section>