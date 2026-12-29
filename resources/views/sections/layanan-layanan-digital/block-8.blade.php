<section class="cms-clearfix cms-section-3" id="block-8">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <h2 class="cms-align-center cms-text cms-text-custom-color-3 cms-text-1">{{ $s->text('t1') }}</h2>
        <div class="data-layout-selected cms-align-left cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-row">
              <div class="cms-container-style cms-layout-cell cms-radius cms-shading cms-shape-round cms-size-15 cms-layout-cell-1">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-1">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-1" src="{{ $s->img('i1', 'images/NUSAMBA-layanan-digital-nusambamobile2x.png') }}" alt="{{ $s->alt('i1', "") }}">
                  <div class="cms-align-center cms-container-align-center cms-container-style cms-group cms-radius cms-shape-round cms-white cms-group-1">
                    <div class="cms-container-layout cms-container-layout-2">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-2">{{ $s->text('t2') }}</h5>
                      <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-3">{{ $s->text('t3') }}</p>
                      <div class="custom-expanded cms-list cms-list-1">
                        <div class="cms-repeater cms-repeater-1">@foreach($s->items('r1') as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-1">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-3">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-4"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-1"></div>
                            </div>
                          </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-2">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-4">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-5"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-2"></div>
                            </div>
                          </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-3">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-5">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-6"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-3"></div>
                            </div>
                          </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-4">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-6">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-7"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-4"></div>
                            </div>
                          </div>@elseif($it->template === 4)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-5">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-7">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-8"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-5"></div>
                            </div>
                          </div>@endif@endforeach</div>
                      </div>
                      <a href="{{ $s->href('l1') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-1">{{ $s->text('t4') }} </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-radius cms-shading cms-shape-round cms-size-15 cms-layout-cell-2">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-8">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-2" src="{{ $s->img('i2', 'images/NUSAMBA-layanan-digital-QRIS2x.png') }}" alt="{{ $s->alt('i2', "") }}">
                  <div class="cms-align-center cms-container-align-center cms-container-style cms-group cms-radius cms-shape-round cms-white cms-group-2">
                    <div class="cms-container-layout cms-container-layout-9">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-9">{{ $s->text('t5') }}</h5>
                      <p class="cms-small-text cms-text cms-text-default cms-text-grey-80 cms-text-variant cms-text-10">{{ $s->text('t6') }}</p>
                      <div class="custom-expanded cms-list cms-list-2">
                        <div class="cms-repeater cms-repeater-2">@foreach($s->items('r2') as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-6">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-10">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-11"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-6"></div>
                            </div>
                          </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-7">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-11">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-12"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-7"></div>
                            </div>
                          </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-8">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-12">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-13"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-8"></div>
                            </div>
                          </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-9">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-13">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-14"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-9"></div>
                            </div>
                          </div>@elseif($it->template === 4)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-10">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-14">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-15"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-10"></div>
                            </div>
                          </div>@endif@endforeach</div>
                      </div>
                      <a href="{{ $s->href('l2') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-2"> {{ $s->text('t7') }} </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-radius cms-shading cms-shape-round cms-size-15 cms-layout-cell-3">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-15">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-3" src="{{ $s->img('i3', 'images/NUSAMBA-layanan-digital-internetbanking2x.png') }}" alt="{{ $s->alt('i3', "") }}">
                  <div class="cms-align-center cms-container-align-center cms-container-style cms-group cms-radius cms-shape-round cms-white cms-group-3">
                    <div class="cms-container-layout cms-container-layout-16">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-16"> {{ $s->text('t8') }}</h5>
                      <p class="cms-small-text cms-text cms-text-default cms-text-grey-80 cms-text-variant cms-text-17"> {{ $s->text('t9') }}</p>
                      <div class="custom-expanded cms-list cms-list-3">
                        <div class="cms-repeater cms-repeater-3">@foreach($s->items('r3') as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-11">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-17">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-18"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-11"></div>
                            </div>
                          </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-12">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-18">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-19"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-12"></div>
                            </div>
                          </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-13">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-19">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-20"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-13"></div>
                            </div>
                          </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-14">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-20">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-21"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-14"></div>
                            </div>
                          </div>@elseif($it->template === 4)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-15">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-21">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-22"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-15"></div>
                            </div>
                          </div>@endif@endforeach</div>
                      </div>
                      <a href="{{ $s->href('l3') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-3"> {{ $s->text('t10') }} </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="cms-container-style cms-layout-cell cms-radius cms-shading cms-shape-round cms-size-15 cms-layout-cell-4">
                <div class="cms-border-1 cms-border-custom-color-3 cms-container-layout cms-container-layout-22">
                  <img loading="lazy" class="cms-image cms-image-default cms-preserve-proportions cms-image-4" src="{{ $s->img('i4', 'images/NUSAMBA-layanan-digital-VA2x.png') }}" alt="{{ $s->alt('i4', "") }}">
                  <div class="cms-align-center cms-container-align-center cms-container-style cms-group cms-radius cms-shape-round cms-white cms-group-4">
                    <div class="cms-container-layout cms-container-layout-23">
                      <h5 class="cms-text cms-text-custom-color-3 cms-text-23"> {{ $s->text('t11') }}</h5>
                      <p class="cms-small-text cms-text cms-text-grey-80 cms-text-variant cms-text-24"> {{ $s->text('t12') }}</p>
                      <div class="custom-expanded cms-list cms-list-4">
                        <div class="cms-repeater cms-repeater-4">@foreach($s->items('r4') as $it)@if($it->template === 0)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-16">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-24">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-25"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-16"></div>
                            </div>
                          </div>@elseif($it->template === 1)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-17">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-25">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-26"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-17"></div>
                            </div>
                          </div>@elseif($it->template === 2)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-18">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-26">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-27"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-18"></div>
                            </div>
                          </div>@elseif($it->template === 3)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-19">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-27">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-28"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-19"></div>
                            </div>
                          </div>@elseif($it->template === 4)<div class="cms-container-style cms-gradient cms-hover-feature cms-list-item cms-repeater-item cms-shape-rectangle cms-list-item-20">
                            <div class="cms-container-layout cms-similar-container cms-valign-bottom cms-container-layout-28">
                              <p class="cms-text cms-text-custom-color-3 cms-text-default cms-text-29"> {{ $it->text('t1') }}</p>
                              <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-20"></div>
                            </div>
                          </div>@endif@endforeach</div>
                      </div>
                      <a href="{{ $s->href('l4') }}" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-4">{{ $s->text('t13') }} </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
      
    </section>