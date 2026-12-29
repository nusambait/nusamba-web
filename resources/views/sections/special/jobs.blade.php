{!! $section->content['wrapper'] !!}@if($section->content['style_view'] ?? null)@include($section->content['style_view'])@endif
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <div class="cms-clearfix cms-custom-html cms-expanded-width cms-custom-html-1">
          
          
          
          
          <div class="job-section-container">
            <div class="job-grid">@forelse($jobs as $job)<div class="job-card">
                <div>
                  <div class="job-card-header"><span class="badge-pills">{{ $job->employment_type }}</span>
                    <div class="icon-circle">
                      @verbatim<svg width="22" height="22" viewBox="0 0 24 24" style="width:22px; height:22px;"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>@endverbatim
                    </div>
                  </div>
                  <h3 class="job-title">{{ $job->title }}</h3>
                  <div class="job-location">
                    @verbatim<svg width="16" height="16" viewBox="0 0 24 24" style="width:16px; height:16px;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>@endverbatim {{ $job->location }} 
                  </div>
                  <div class="job-meta-group">
                    <div class="job-meta-item">
                      @verbatim<svg width="16" height="16" viewBox="0 0 24 24" style="width:16px; height:16px;"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"></path></svg>@endverbatim {{ $job->employment_type }} 
                    </div>
                    <div class="job-meta-item">
                      @verbatim<svg width="16" height="16" viewBox="0 0 24 24" style="width:16px; height:16px;"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"></path></svg>@endverbatim {{ $job->quota }} Posisi 
                    </div>
                  </div>
                  <p class="job-desc">{{ $job->description }}</p>
                  <div class="qualification-title">Kualifikasi :</div>
                  <ul class="qualification-list">@foreach($job->qualifications ?? [] as $q)<li>{{ $q }}</li>@endforeach</ul>
                </div>
                <a href="#lamar" class="btn-detail" data-job-id="{{ $job->id }}">Lamar Posisi Ini</a>
              </div>@empty<p class="cms-doc-empty">Saat ini belum ada lowongan yang dibuka.</p>@endforelse</div>
          </div>
        </div>
      </div>
      
      
      
      
    </section>