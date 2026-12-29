{!! $section->content['wrapper'] !!}@if($section->content['style_view'] ?? null)@include($section->content['style_view'])@endif
      <div class="cms-clearfix cms-sheet cms-sheet-1">
        <div class="cms-clearfix cms-custom-html cms-expanded-width cms-custom-html-1">
          
          
          
          
          <div class="riplay-wrapper">
            <div class="riplay-grid">
              <div class="sidebar-box">
                <div class="sidebar-title">Kategori Produk</div>
                <div class="sidebar-menu">
                  @foreach($groups as $group)<a href="#" class="{{ $loop->first ? 'active ' : '' }}sidebar-item" data-riplay-target="riplay-{{ $group->id }}">
                    <div class="sidebar-item-left">
                      @verbatim<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1B75BC" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:18px; height:18px; min-width:18px; max-width:18px;"><path d="M6 9V2h12v7"></path><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>@endverbatim<span>{{ $group->title }}</span>
                    </div>
                    @verbatim<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#1B75BC" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:12px; height:12px; min-width:12px; max-width:12px;"><polyline points="9 18 15 12 9 6"></polyline></svg>@endverbatim
                  </a>@endforeach</div></div><div>@foreach($groups as $group)<div class="riplay-panel" id="riplay-{{ $group->id }}" @unless($loop->first) hidden @endunless><div class="content-title">{{ $group->title }}</div><div class="doc-list">@forelse($group->documents as $doc)<div class="doc-item">
                    <div class="doc-info">
                      <div class="pdf-box"><span>PDF</span>
                      </div>
                      <div class="doc-details">
                        <h4>{{ $doc->title }}</h4>
                        <p>{{ $doc->description }}</p><span>Terakhir diperbarui: {{ $doc->updated_at->translatedFormat('d F Y') }}</span>
                      </div>
                    </div>
                    @if($doc->file_path)<a href="{{ $doc->url() }}" target="_blank" rel="noopener" class="btn-download">
                      @verbatim<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1B75BC" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:16px; height:16px; min-width:16px; max-width:16px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>@endverbatim
                      <div class="btn-download-text"><span class="title">Unduh PDF</span><span class="size">{{ $doc->sizeLabel() }}</span>
                      </div>
                    </a>@else<span class="cms-doc-pending">Segera tersedia</span>@endif
                  </div>@empty<div class="doc-item"><p class="cms-doc-empty">Dokumen untuk kategori ini belum tersedia.</p></div>@endforelse</div></div>@endforeach</div></div><div class="info-note">
              @verbatim<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#1B75BC" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:22px; height:22px; min-width:22px; max-width:22px; flex-shrink:0; margin-top:2px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>@endverbatim
              <div class="info-content">
                <h5>Perhatian</h5>
                <p>Dokumen yang tersedia di RIPLAY merupakan dokumen resmi milik Nusamba. Pastikan Anda mengunduh dokumen yang sesuai dengan produk layanan yang Anda gunakan.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>