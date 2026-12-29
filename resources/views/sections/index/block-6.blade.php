<section class="cms-clearfix cms-section-11" id="block-6">
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <h2 class="cms-align-center cms-custom-font cms-text cms-text-custom-color-3 cms-text-default cms-text-1"> {{ $s->text('t1') }}</h2>
        <div class="custom-expanded data-layout-selected cms-clearfix cms-gutter-10 cms-layout-wrap cms-layout-wrap-1">
          <div class="cms-layout">
            <div class="cms-layout-row">
              @if($s->img('i1'))
              <div class="cms-container-style cms-layout-cell cms-size-15 cms-size-30-md cms-layout-cell-1" data-reveal data-reveal-duration="1000" data-reveal-delay="800">
                <div class="cms-container-layout cms-valign-middle-xl cms-valign-middle-xxl cms-container-layout-1">
                  <img loading="lazy" class="cms-image cms-image-contain cms-image-default cms-image-1" src="{{ $s->img('i1') }}" alt="{{ $s->alt('i1', '') }}">
                </div>
              </div>
              @endif
              @if($s->img('i2'))
              <div class="cms-container-style cms-layout-cell cms-size-15 cms-size-30-md cms-layout-cell-2" data-reveal data-reveal-duration="1000" data-reveal-delay="600">
                <div class="cms-container-layout cms-valign-middle-xl cms-valign-middle-xxl cms-container-layout-2">
                  <img loading="lazy" class="cms-image cms-image-contain cms-image-default cms-image-2" src="{{ $s->img('i2') }}" alt="{{ $s->alt('i2', '') }}">
                </div>
              </div>
              @endif
              @if($s->img('i3'))
              <div class="cms-container-style cms-layout-cell cms-size-15 cms-size-30-md cms-layout-cell-3" data-reveal data-reveal-duration="1000" data-reveal-delay="400">
                <div class="cms-container-layout cms-valign-middle-xl cms-valign-middle-xxl cms-container-layout-3">
                  <img loading="lazy" class="cms-image cms-image-contain cms-image-default cms-image-3" src="{{ $s->img('i3') }}" alt="{{ $s->alt('i3', '') }}">
                </div>
              </div>
              @endif
              @if($s->img('i4'))
              <div class="cms-container-style cms-layout-cell cms-size-15 cms-size-30-md cms-layout-cell-4" data-reveal data-reveal-duration="1000" data-reveal-delay="200">
                <div class="cms-container-layout cms-valign-middle-xl cms-valign-middle-xxl cms-container-layout-4">
                  <img loading="lazy" class="cms-image cms-image-contain cms-image-default cms-image-4" src="{{ $s->img('i4') }}" alt="{{ $s->alt('i4', '') }}">
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>