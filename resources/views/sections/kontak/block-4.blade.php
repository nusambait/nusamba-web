<section class="cms-clearfix cms-gradient cms-section-4" id="block-4">
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <div class="cms-container-style cms-expanded-width cms-group cms-radius cms-shape-round cms-group-1">
          <div class="cms-container-layout cms-container-layout-1">
            <img loading="lazy" class="cms-expanded-height cms-image cms-image-round cms-radius cms-image-1" src="{{ $s->img('i1', 'images/LOGOCARD-13x.png') }}" alt="{{ $s->alt('i1', "") }}" data-reveal data-reveal-duration="1000" data-reveal-delay="0">
            <div class="custom-expanded cms-container-style cms-group cms-radius cms-white cms-group-2">
              <div class="cms-container-layout cms-container-layout-2">
                <h2 class="cms-align-left cms-text cms-text-custom-color-3 cms-text-1"> {{ $s->text('t1') }}</h2>
                <p class="cms-text cms-text-2"> {{ $s->text('t2') }}</p>
                <div class="cms-form cms-form-1">
                  <form action="{{ route('contact.store') }}" method="POST" class="cms-clearfix cms-form-spacing-10 cms-form-vertical cms-inner-form" style="padding: 10px;">@csrf @include('sections.special.form-status')
                    <div class="cms-form-group cms-form-name">
                      <label for="name-c8d0" class="cms-label">{{ $s->text('t3') }}</label>
                      <input type="text" placeholder="Masukkan nama Anda" id="name-c8d0" name="name" class="cms-input cms-input-rectangle cms-radius cms-input-1" required="" value="{{ old('name') }}">
                    </div>
                    <div class="cms-form-email cms-form-group">
                      <label for="email-c8d0" class="cms-label">{{ $s->text('t4') }}</label>
                      <input type="email" placeholder="Masukkan alamat email yang valid" id="email-c8d0" name="email" class="cms-input cms-input-rectangle cms-radius cms-input-2" required="" value="{{ old('email') }}">
                    </div>
                    <div class="cms-form-group cms-form-message">
                      <label for="message-c8d0" class="cms-label">{{ $s->text('t5') }}</label>
                      <textarea placeholder="Tulis pesan Anda" rows="4" cols="50" id="message-c8d0" name="message" class="cms-input cms-input-rectangle cms-radius cms-input-3" required="">{{ old('message') }}</textarea>
                    </div>
                    <div class="cms-align-left cms-form-group cms-form-submit">
                      <button type="submit" class="cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-hover-custom-color-8 cms-radius cms-btn-1">{{ $s->text('t6') }}</button>
                    </div>
                    
                    
                    
                    
                  <div class="cms-hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div></form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>