@php
    $wbsSelect = function (string $name, array $options, string $placeholder, bool $required = false): string {
        $html = '<select class="wbs-select" id="wbs-'.$name.'" name="'.$name.'"'.($required ? ' required' : '').'>';
        $html .= '<option value="" disabled'.(old($name) ? '' : ' selected').'>'.e($placeholder).'</option>';
        foreach ($options as $value => $label) {
            $value = is_int($value) ? $label : $value;
            $html .= '<option value="'.e($value).'"'.(old($name) === $value ? ' selected' : '').'>'.e($label).'</option>';
        }

        return $html.'</select>';
    };
    $yesNo = ['Ya', 'Tidak'];
    $yesNoUnknown = ['Ya', 'Tidak', 'Tidak Tahu'];
@endphp
<section class="cms-clearfix cms-section-4" id="block-9">
@include('sections.whistleblowing.block-9-styles')
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <div class="cms-clearfix cms-custom-html cms-expanded-width cms-custom-html-1">
          <div class="wbs-wrapper">
            <div class="wbs-main-header">
              <h2>@verbatim<svg aria-hidden="true" class="wbs-icon-lg" width="20" height="20" viewBox="0 0 512 512"><path d="M256 0c4.6 0 9.2 1 13.4 2.9L457.7 82.8c22 9.3 38.4 31 38.3 57.2c-.5 99.2-41.3 280.7-213.6 363.2c-16.7 8-36.1 8-52.8 0C57.3 420.7 16.5 239.2 16 140c-.1-26.2 16.3-47.9 38.3-57.2L242.7 2.9C246.8 1 251.4 0 256 0zm0 66.8V444.8C394 378 431.1 230.1 432 141.4L256 66.8l0 0z"></path></svg>@endverbatim {{ $s->text('t1') }}</h2>
              <p>{{ $s->text('t2') }}</p>
            </div>
            <form action="{{ route('whistleblowing.store') }}" method="POST">@csrf @include('sections.special.form-status')
              <div class="wbs-grid-container">
                <div class="wbs-left-col">
                  <div class="wbs-card">
                    <div class="wbs-card-header">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 512 512"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"></path></svg>@endverbatim {{ $s->text('t3') }}</div>
                    <div class="wbs-card-body">
                      @foreach(['t4', 't5', 't6'] as $key)@if($s->text($key) !== '')<p>{{ $s->text($key) }}</p>@endif @endforeach
                    </div>
                  </div>
                  <div class="wbs-card">
                    <div class="wbs-card-header">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 448 512"><path d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"></path></svg>@endverbatim {{ $s->text('t7') }}</div>
                    <div class="wbs-card-body">
                      <div class="wbs-jaminan-box">
                        <ul>@foreach(['t8', 't9', 't10'] as $key)@if($s->text($key) !== '')<li>{{ $s->text($key) }}</li>@endif @endforeach</ul>
                      </div>
                    </div>
                  </div>
                  <div class="wbs-card">
                    <div class="wbs-card-header">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 384 512"><path d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14.3-32-32V0H64zM256 0V128H384L256 0zM80 64h64c8.8 0 16 7.2 16 16s-7.2 16-16 16H80c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 64h64c8.8 0 16 7.2 16 16s-7.2 16-16 16H80c-8.8 0-16-7.2-16-16s7.2-16 16-16zm16 96H288c17.7 0 32 14.3 32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V256c0-17.7 14.3-32 32-32zm0 32v64H288V256H96z"></path></svg>@endverbatim {{ $s->text('t11') }}</div>
                    <div class="wbs-card-body">
                      <div class="wbs-ketentuan-box">
                        <input type="checkbox" id="wbs-consent" name="consent" value="1" required @checked(old('consent'))>
                        <label for="wbs-consent">{{ $s->text('t12') }} <span class="wbs-required">*</span></label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="wbs-right-col">
                  <div class="wbs-card">
                    <div class="wbs-card-header">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 640 512"><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H322.8c-3.1-8.8-3.7-18.4-1.4-27.8l15-60.1c2.8-11.3 8.6-21.5 16.8-29.7l40.3-40.3c-32.1-31-75.7-50.1-123.9-50.1H178.3zm435.5-68.3c-15.6-15.6-40.9-15.6-56.6 0l-29.4 29.4 71 71 29.4-29.4c15.6-15.6 15.6-40.9 0-56.6l-14.4-14.4zM375.9 417c-4.1 4.1-7 9.2-8.4 14.9l-15 60.1c-1.4 5.5 .2 11.2 4.2 15.2s9.7 5.6 15.2 4.2l60.1-15c5.6-1.4 10.8-4.3 14.9-8.4L576.1 358.7l-71-71L375.9 417z"></path></svg>@endverbatim Data Pelaporan</div>
                    <div class="wbs-card-body">
                      <div class="wbs-form-group">
                        <label for="wbs-reported_name">1. Nama Yang Dilaporkan Melakukan Dugaan / Pelanggaran (Fraud) <span class="wbs-required">*</span></label>
                        <input type="text" class="wbs-input" id="wbs-reported_name" name="reported_name" placeholder="Masukkan nama pihak yang dilaporkan" required maxlength="190" value="{{ old('reported_name') }}">
                      </div>
                      <div class="wbs-row-3">
                        <div class="wbs-form-group">
                          <label for="wbs-work_unit">2. Unit Kerja / Bagian</label>
                          <input type="text" class="wbs-input" id="wbs-work_unit" name="work_unit" placeholder="Masukkan unit kerja / bagian" maxlength="190" value="{{ old('work_unit') }}">
                        </div>
                        <div class="wbs-form-group">
                          <label for="wbs-location">3. Lokasi</label>
                          <input type="text" class="wbs-input" id="wbs-location" name="location" placeholder="Masukkan lokasi kejadian" maxlength="190" value="{{ old('location') }}">
                        </div>
                        <div class="wbs-form-group">
                          <label for="wbs-reporter_name">5. Nama Pelapor</label>
                          <input type="text" class="wbs-input" id="wbs-reporter_name" name="reporter_name" placeholder="Kosongkan jika ingin anonim" maxlength="120" value="{{ old('reporter_name') }}">
                        </div>
                      </div>
                      <div class="wbs-row-3">
                        <div class="wbs-form-group">
                          <label for="wbs-city">4. Kota</label>
                          <input type="text" class="wbs-input" id="wbs-city" name="city" placeholder="Masukkan kota" maxlength="120" value="{{ old('city') }}">
                        </div>
                        <div class="wbs-form-group">
                          <label for="wbs-reporter_phone">6. No Telepon</label>
                          <input type="tel" class="wbs-input" id="wbs-reporter_phone" name="reporter_phone" placeholder="Masukkan nomor telepon" maxlength="40" value="{{ old('reporter_phone') }}">
                        </div>
                        <div class="wbs-form-group">
                          <label for="wbs-reporter_email">7. Alamat E-mail</label>
                          <input type="email" class="wbs-input" id="wbs-reporter_email" name="reporter_email" placeholder="Masukkan alamat e-mail" maxlength="190" value="{{ old('reporter_email') }}">
                        </div>
                      </div>
                      <div class="wbs-row-2">
                        <div class="wbs-form-group">
                          <label for="wbs-contact_time">8. Waktu yang Tepat untuk Berkomunikasi Saudara</label>
                          <input type="text" class="wbs-input" id="wbs-contact_time" name="contact_time" placeholder="Contoh: Senin - Jumat pukul 08.00 - 15.00" maxlength="190" value="{{ old('contact_time') }}">
                        </div>
                        <div class="wbs-form-group">
                          <label for="wbs-contact_method">9. Cara yang Paling Tepat Berkomunikasi Saudara <span class="wbs-required">*</span></label>
                          {!! $wbsSelect('contact_method', ['Telepon' => 'Telepon', 'WhatsApp' => 'WhatsApp', 'Email' => 'Email', 'Tidak Perlu Dihubungi' => 'Tidak Perlu Dihubungi (Anonim)'], 'Pilih Cara Komunikasi', true) !!}
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="wbs-card">
                    <div class="wbs-card-header">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 512 512"><path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"></path></svg>@endverbatim Laporan Pelanggaran / Dugaan Fraud</div>
                    <div class="wbs-card-body">
                      <div class="wbs-form-group" style="margin-bottom: 0;">
                        <label for="wbs-violation_type">10. Pelanggaran Yang Saudara Laporkan <span class="wbs-required">*</span></label>
                        {!! $wbsSelect('violation_type', \App\Models\WhistleblowingReport::VIOLATION_TYPES, 'Pilih jenis pelanggaran', true) !!}
                      </div>
                    </div>
                  </div>
                  <div class="wbs-card">
                    <div class="wbs-card-header">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 512 512"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"></path></svg>@endverbatim Detail Pelanggaran / Dugaan Fraud</div>
                    <div class="wbs-card-body">
                      <div class="wbs-row-2">
                        <div>
                          <div class="wbs-form-group">
                            <label for="wbs-certainty">11. Apakah Saudara memiliki kecurigaan yang serius atau kepastian terhadap pelanggaran/dugaan fraud yang Saudara laporkan? <span class="wbs-required">*</span></label>
                            {!! $wbsSelect('certainty', \App\Models\WhistleblowingReport::CERTAINTY_LEVELS, 'Pilih', true) !!}
                          </div>
                          <div class="wbs-form-group">
                            <label for="wbs-occurred_when">12. Kapan pelanggaran/dugaan fraud tersebut terjadi?</label>
                            <input type="text" class="wbs-input" id="wbs-occurred_when" name="occurred_when" placeholder="Contoh: Januari 2026 atau 19 Januari 2026 pukul 10.00" maxlength="190" value="{{ old('occurred_when') }}">
                          </div>
                          <div class="wbs-form-group">
                            <label for="wbs-occurred_where">13. Dimana pelanggaran/dugaan fraud tersebut terjadi?</label>
                            <textarea class="wbs-textarea" id="wbs-occurred_where" name="occurred_where" placeholder="Jelaskan tempat terjadinya pelanggaran" maxlength="5000">{{ old('occurred_where') }}</textarea>
                          </div>
                          <div class="wbs-form-group">
                            <label for="wbs-involved_parties">14. Menurut Saudara, siapa saja yang terlibat?</label>
                            <textarea class="wbs-textarea" id="wbs-involved_parties" name="involved_parties" placeholder="Sebutkan pihak-pihak yang menurut Saudara terlibat" maxlength="5000">{{ old('involved_parties') }}</textarea>
                          </div>
                          <div class="wbs-form-group" style="margin-bottom: 0;">
                            <label for="wbs-potential_loss">15. Menurut Saudara, kerusakan/potensial kerugian (keuangan atau yang lainnya) terhadap BPR</label>
                            <textarea class="wbs-textarea" id="wbs-potential_loss" name="potential_loss" placeholder="Jelaskan kerusakan atau potensi kerugian yang ditimbulkan" maxlength="5000">{{ old('potential_loss') }}</textarea>
                          </div>
                        </div>
                        <div>
                          <div class="wbs-form-group">
                            <label for="wbs-will_recur">16. Apakah hal tersebut akan berulang kembali?</label>
                            {!! $wbsSelect('will_recur', $yesNoUnknown, 'Pilih') !!}
                          </div>
                          <div class="wbs-form-group">
                            <label for="wbs-reported_to_superior">17. Apakah Saudara melaporkan hal tersebut kepada atasan langsung Saudara? <span class="wbs-required">*</span></label>
                            {!! $wbsSelect('reported_to_superior', $yesNo, 'Pilih', true) !!}
                          </div>
                          <div class="wbs-form-group">
                            <label for="wbs-other_witnesses">18. Apakah Saudara mengetahui ada rekan kerja/orang lain yang mengetahui hal ini tapi tidak terlibat?</label>
                            {!! $wbsSelect('other_witnesses', $yesNoUnknown, 'Pilih') !!}
                          </div>
                          <div class="wbs-form-group">
                            <label for="wbs-has_evidence">19. Apakah Saudara memiliki bukti fisik yang dapat diserahkan? <span class="wbs-required">*</span></label>
                            {!! $wbsSelect('has_evidence', $yesNo, 'Pilih', true) !!}
                          </div>
                          <div class="wbs-form-group" style="margin-bottom: 0;">
                            <label for="wbs-additional_info">20. Informasi Tambahan</label>
                            <textarea class="wbs-textarea" style="min-height: 145px;" id="wbs-additional_info" name="additional_info" placeholder="Masukkan informasi tambahan jika ada" maxlength="5000">{{ old('additional_info') }}</textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="wbs-actions">
                    <button type="reset" class="wbs-btn wbs-btn-reset">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 512 512"><path d="M48.5 224H40c-13.3 0-24-10.7-24-24V72c0-9.7 5.8-18.5 14.8-22.2s19.3-1.7 26.2 5.2L98.6 96.6c87.6-86.5 228.7-86.2 315.8 1c87.5 87.5 87.5 229.3 0 316.8s-229.3 87.5-316.8 0c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0c62.5 62.5 163.8 62.5 226.3 0s62.5-163.8 0-226.3c-62.2-62.2-162.7-62.5-225.3-1L185 183c6.9 6.9 8.9 17.2 5.2 26.2s-12.5 14.8-22.2 14.8H48.5z"></path></svg>@endverbatim Reset</button>
                    <button type="submit" class="wbs-btn wbs-btn-submit">@verbatim<svg aria-hidden="true" class="wbs-icon" width="16" height="16" viewBox="0 0 512 512"><path d="M498.1 5.6c10.1 7 15.4 19.1 13.5 31.2l-64 416c-1.5 9.7-7.4 18.2-16 23s-18.9 5.4-28 1.6L284 427.7l-68.5 74.1c-8.9 9.7-22.9 12.9-35.2 8.1S160 493.2 160 480V396.4c0-4 1.5-7.8 4.2-10.7L331.8 202.8c5.8-6.3 5.6-16-.4-22s-15.7-6.4-22-.7L106 360.8 17.7 316.6C7.1 311.3 .3 300.7 0 288.9s5.9-22.8 16.1-28.7l448-256c10.7-6.1 23.9-5.5 34 1.4z"></path></svg>@endverbatim Kirim Laporan</button>
                  </div>
                </div>
              </div>
              <div class="cms-hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            </form>
          </div>
        </div>
      </div>
    </section>
