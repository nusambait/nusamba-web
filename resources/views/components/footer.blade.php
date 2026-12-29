<footer class="cms-clearfix cms-footer cms-gradient cms-image cms-footer" id="footer"><div class="cms-clearfix cms-sheet cms-sheet-1">
        <div class="data-layout-selected cms-clearfix cms-expanded-width-lg cms-expanded-width-md cms-expanded-width-sm cms-expanded-width-xl cms-expanded-width-xs cms-gutter-20 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-gutter-0 cms-layout" style="">
            <div class="cms-layout-col" style="">
              <div class="cms-size-30" style="">
                <div class="cms-layout-row" style="">
                  <div class="cms-align-left cms-container-align-left cms-container-style cms-layout-cell cms-shape-rectangle cms-size-23 cms-layout-cell-1">
                    <div class="cms-container-layout cms-container-layout-1">
                      <a href="{{ url('/') }}" aria-label="Beranda" class="cms-image cms-logo cms-image-1">
                        <img loading="lazy" src="{{ $site->logo() }}" alt="{{ $site->get('site_name') }}" class="cms-logo-image cms-logo-image-1">
                      </a>
                      <div class="cms-container-style cms-group cms-hover-feature cms-radius cms-shading cms-group-1">
                        <div class="cms-container-layout cms-container-layout-2">
                          <div class="cms-clearfix cms-group-elements cms-group-elements-1">
                            <img class="cms-image cms-image-contain cms-image-default cms-preserve-proportions cms-image-2" loading="lazy" src="{{ asset('assets/images/WHISTLEBLOWERicon.png') }}" alt="">
                          </div>
                          <p class="cms-text cms-text-default cms-text-1"><a class="cms-footer-link" href="{{ $site->get('whistleblowing_url', '/kontak') }}">Whistleblowing System</a></p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="cms-align-left cms-container-align-left cms-container-style cms-layout-cell cms-shape-rectangle cms-size-15 cms-layout-cell-2">
                    <div class="cms-container-layout cms-container-layout-3"><!--position-->
                      <div class="cms-position cms-position-1"><!--block-->
                        <div class="cms-block">
                          <div class="cms-block-container cms-clearfix"><!--block_content-->
                            <div class="cms-block-content cms-text cms-text-2"><!--block_content_content--><!--/block_content_content--></div><!--/block_content-->
                          </div>
                        </div><!--/block-->
                      </div><!--/position-->
                      <div class="custom-expanded cms-list cms-list-1">
                        <div class="cms-repeater cms-repeater-1">@foreach($footerMenu as $item)<div class="cms-container-style cms-list-item cms-repeater-item cms-list-item-{{ $loop->index % 6 + 1 }}"><div class="cms-container-layout cms-similar-container cms-valign-middle cms-container-layout-{{ $loop->index % 6 + 4 }}"><p class="cms-custom-font cms-hover-feature cms-text cms-text-custom-color-3 cms-text-default cms-text-{{ $loop->index % 6 + 3 }}"><a class="cms-footer-link" href="{{ $item->href() }}">{{ $item->label }}</a></p></div></div>@endforeach</div>
                      </div>
                    </div>
                  </div>
                  <div class="cms-align-left cms-container-align-left cms-container-style cms-layout-cell cms-shape-rectangle cms-size-22 cms-layout-cell-3">
                    <div class="cms-container-layout cms-container-layout-10">
                      <p class="cms-custom-font cms-text cms-text-custom-color-3 cms-text-9"></p>
                      <div class="custom-expanded cms-list cms-list-2">
                        <div class="cms-repeater cms-repeater-2">
                          <div class="cms-container-style cms-list-item cms-repeater-item">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-11"><span class="cms-icon cms-icon-circle cms-palette-1-base cms-text-white cms-icon-1">@verbatim<svg class="cms-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 98.81 98.8" style=""><use xlink:href="#svg-97bc"></use></svg>@endverbatim@verbatim<svg class="cms-svg-content" viewBox="0 0 98.81 98.8" id="svg-97bc"><defs><style> .cls-1 {
        fill: #fff;
      }

      .cls-2 {
        fill: #1b75bc;
      } </style>
</defs><g id="Layer_1-2"><g><path class="cls-2" d="M1.11,39.09C3.86,26.19,11.47,15.13,22.54,7.96,33.61.79,46.81-1.65,59.71,1.11c12.9,2.75,23.96,10.37,31.13,21.44,7.17,11.07,9.61,24.27,6.85,37.17-2.75,12.9-10.37,23.96-21.44,31.13-11.07,7.17-24.27,9.61-37.17,6.85-12.9-2.75-23.96-10.37-31.13-21.44C.79,65.19-1.65,51.99,1.11,39.09Z"></path><g><path class="cls-1" d="M49.4,77.55c6.28-7.93,12.57-15.85,18.85-23.78,6.76-8.53,7.2-20.56.85-29.4-.1-.14-.2-.28-.31-.42-.07-.09-.14-.19-.21-.28-9.7-12.62-28.65-12.62-38.36,0-.07.09-.14.19-.21.28-.1.14-.21.28-.31.42-6.35,8.85-5.91,20.87.85,29.4,6.28,7.93,12.57,15.85,18.85,23.78ZM49.4,25.22c6.54,0,11.84,5.3,11.84,11.84s-5.3,11.84-11.84,11.84-11.84-5.3-11.84-11.84,5.3-11.84,11.84-11.84Z"></path><path class="cls-1" d="M61.73,69.66l-2.74,3.46c1.97.24,3.8.57,5.44.96,4.25,1.01,5.74,2.17,6.01,2.6-.27.43-1.76,1.58-6.01,2.6-3.21.77-7.19,1.26-11.46,1.44-1.17.05-2.37.07-3.57.07s-2.4-.02-3.57-.07c-4.26-.18-8.24-.68-11.46-1.44-4.25-1.01-5.74-2.17-6.01-2.6.27-.43,1.76-1.58,6.01-2.6,1.63-.39,3.47-.71,5.44-.96l-2.74-3.46c-6.68,1.06-12.55,3.17-12.55,7.01,0,6.15,15.1,7.87,24.39,7.93.17,0,.33,0,.49,0s.33,0,.49,0c9.29-.06,24.39-1.78,24.39-7.93,0-3.84-5.88-5.95-12.55-7.01Z"></path>
</g>
</g>
</g></svg>@endverbatim</span>
                              <p class="cms-custom-font cms-text cms-text-custom-color-3 cms-text-default cms-text-10">
                                <a href="{{ $site->get('maps_url', '/kontak') }}" class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-custom-font cms-hover-none cms-none cms-text-palette-1-base cms-btn-1">{{ $site->get('address') }}</a>
                              </p>
                            </div>
                          </div>
                          <div class="cms-container-style cms-list-item cms-repeater-item">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-12"><span class="cms-icon cms-icon-circle cms-palette-1-base cms-text-white cms-icon-2">@verbatim<svg class="cms-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 98.77 98.77" style=""><use xlink:href="#svg-4097"></use></svg>@endverbatim@verbatim<svg class="cms-svg-content" viewBox="0 0 98.77 98.77" id="svg-4097"><defs><style> .cls-1 {
        fill: #fff;
      }

      .cls-2 {
        fill: #1b75bc;
      } </style>
</defs><g id="Layer_1-2"><g><path class="cls-2" d="M98.77,49.39c0,13.19-5.14,25.59-14.47,34.92-9.33,9.33-21.73,14.46-34.92,14.46s-25.59-5.14-34.92-14.46C5.14,74.98,0,62.58,0,49.39S5.14,23.79,14.46,14.46C23.79,5.14,36.19,0,49.39,0s25.59,5.14,34.92,14.46c9.33,9.33,14.47,21.73,14.47,34.92Z"></path><path class="cls-1" d="M74.43,74.49s-.03.03-.12.11c-5.65,5.23-9.35,5.54-9.61,5.5-.02,0-.03,0-.03,0,0,0,0,0,0,0-.43-.07-.84-.18-1.25-.33-5.75-2.15-18.09-7.71-28.14-20.65-9.14-11.76-11.82-23.74-12.72-29.73-.06-.42-.09-.84-.06-1.27,0,0,0,0,0,0,0,0,0-.02,0-.03.02-.26,1.08-3.81,7.36-8.27.09-.07.11-.08.13-.09,3.06-2.1,7.14-.98,8.33,2.27l3.58,9.76c.1.28.19.57.25.86.17.84.24,1.9-.14,2.98-.54,1.56-1.65,2.17-2.25,2.88-2.23,2.65.61,9.17,3.13,12.96,4.25,6.41,11.87,11.44,15.2,9.62.79-.43,1.62-1.41,3.28-1.61,1.12-.14,2.13.13,2.9.46.29.12.57.28.84.44l8.81,5.51c2.94,1.84,3.19,6.06.51,8.62Z"></path>
</g>
</g></svg>@endverbatim</span>
                              <p class="cms-custom-font cms-text cms-text-custom-color-3 cms-text-default cms-text-11">
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->get('phone')) }}" class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-custom-font cms-hover-none cms-none cms-text-palette-1-base cms-btn-2">{{ $site->get('phone') }}</a>
                              </p>
                            </div>
                          </div>
                          <div class="cms-container-style cms-list-item cms-repeater-item">
                            <div class="cms-container-layout cms-similar-container cms-container-layout-13"><span class="cms-icon cms-icon-circle cms-palette-1-base cms-text-white cms-icon-3">@verbatim<svg class="cms-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 98.77 98.77" style=""><use xlink:href="#svg-3520"></use></svg>@endverbatim@verbatim<svg class="cms-svg-content" viewBox="0 0 98.77 98.77" id="svg-3520"><defs><style> .cls-1 {
        fill: #fff;
      }

      .cls-2 {
        fill: #1b75bc;
      } </style>
</defs><g id="Layer_1-2"><g><path class="cls-2" d="M98.77,49.39c0,13.19-5.14,25.59-14.47,34.92-9.33,9.33-21.73,14.46-34.92,14.46s-25.59-5.14-34.92-14.46C5.14,74.98,0,62.58,0,49.39S5.14,23.79,14.46,14.46C23.79,5.14,36.19,0,49.39,0s25.59,5.14,34.92,14.46c9.33,9.33,14.47,21.73,14.47,34.92Z"></path><g><polygon class="cls-1" points="81.95 36.46 81.95 62.21 66.24 49.32 81.95 36.46"></polygon><g><polygon class="cls-1" points="32.64 49.29 16.59 62.4 16.59 36.18 32.64 49.29"></polygon><path class="cls-1" d="M82.14,31.55l-19.58,16.15c-.06.05-.12.1-.18.16l-12.5,10.26-5.23-4.29-7.29-5.98h0s-.05-.05-.08-.07l-1.15-.94-18.53-15.23c.71-1.75,2.05-3.28,3.7-3.83h57.17c1.63.55,2.96,2.05,3.68,3.78Z"></path><path class="cls-1" d="M82.18,66.99c-.74,1.82-2.18,3.23-3.96,4-.08.02-.16-.02-.23-.02H21.77c-.08,0-.16.04-.24.02-1.81-.78-3.22-2.21-3.95-4.06l18.45-15.13,6.07,4.99,6.44,5.29c.25.23.56.4.9.48.14.03.29.05.43.05.45,0,.88-.15,1.24-.44l12.62-10.33,18.44,15.15Z"></path>
</g>
</g>
</g>
</g></svg>@endverbatim</span>
                              <p class="cms-custom-font cms-text cms-text-custom-color-3 cms-text-default cms-text-12">
                                <a href="mailto:{{ $site->get('email') }}" class="cms-active-none cms-border-none cms-btn cms-button-link cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-3">{{ $site->get('email') }}</a>
                              </p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="cms-size-30">
                <div class="cms-layout-row">
                  <div class="cms-container-style cms-layout-cell cms-size-60 cms-layout-cell-4">
                    <div class="cms-container-layout cms-container-layout-14">
                      <div class="cms-border-1 cms-border-custom-color-3 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-1"></div>
                      <p class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-13">{{ $site->get('legal_text') }} <a href="{{ $site->get('lps_url') }}" target="_blank" rel="noopener" class="cms-active-none cms-border-none cms-btn cms-button-style cms-hover-none cms-none cms-text-palette-1-base cms-btn-4"><b>Klik Disini</b>
                        </a>
                      </p>
                      <div class="cms-container-align-center cms-container-style cms-expanded-width cms-gradient cms-group cms-group-2">
                        <div class="cms-container-layout cms-container-layout-15">
                          <p class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-14"> {{ $site->get('copyright') }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div></footer>