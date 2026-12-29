<section class="cms-clearfix cms-gradient cms-section-3" id="block-3">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <h2 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-1">{{ $s->text('t1') }}</h2>
        <div class="data-layout-selected cms-clearfix cms-expanded-width cms-gutter-20 cms-layout-wrap cms-radius cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-row">
              <div class="cms-container-style cms-image cms-image-round cms-layout-cell cms-radius cms-size-15 cms-image-1" data-reveal data-reveal-duration="1000" data-reveal-delay="0">
                <div class="cms-container-layout cms-container-layout-1"></div>
              </div>
              <div class="cms-align-left cms-container-align-left cms-container-style cms-custom-color-3 cms-layout-cell cms-radius cms-shape-round cms-size-15 cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="100">
                <div class="cms-container-layout cms-valign-top-xxl cms-container-layout-2">
                  <h3 class="cms-text cms-text-2">{{ $s->text('t2') }}</h3>
                  <p class="cms-custom-font cms-text cms-text-3"> {{ $s->text('t3') }}</p>
                </div>
              </div>
              <div class="cms-container-style cms-custom-color-8 cms-layout-cell cms-radius cms-shape-round cms-size-30 cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                <div class="cms-container-layout cms-container-layout-3">
                  <h2 class="cms-align-left cms-custom-font cms-text cms-text-4">{{ $s->text('t4') }}</h2><ul class="cms-misi-list">@foreach (['t5' => 'i1', 't6' => 'i2', 't7' => 'i3', 't8' => 'i4', 't9' => 'i5'] as $text => $icon)<li class="cms-misi-item"><span class="cms-file-icon cms-icon"><img loading="lazy" src="{{ $s->img($icon, 'images/NUSAMBAARROW-33x.png') }}" alt="{{ $s->alt($icon, "") }}"></span><p class="cms-custom-font cms-text">{{ $s->text($text) }}</p></li>@endforeach</ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>