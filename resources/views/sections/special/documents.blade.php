{!! $section->content['wrapper'] !!}
      <div class="cms-clearfix cms-sheet cms-valign-middle-xxl cms-sheet-1">
        <div class="cms-accordion cms-expanded-width cms-accordion-1" role="tablist">
          @foreach($groups as $group)
@php($g = $loop->index % 5)
<div class="cms-accordion-item">
  <a class="{{ $loop->first ? 'active ' : '' }}cms-accordion-link cms-button-style cms-custom-font cms-font-dm-sans cms-text-active-custom-color-8 cms-text-hover-custom-color-8 cms-accordion-link-{{ $g + 1 }}" id="link-doc-{{ $group->id }}" aria-controls="doc-{{ $group->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" role="tab"><span class="cms-accordion-link-text">{{ $group->title }}</span></a>
  <div class="{{ $loop->first ? 'cms-accordion-active ' : '' }}cms-accordion-pane cms-container-style cms-palette-5-light-3 cms-accordion-pane-{{ $g + 1 }}" id="doc-{{ $group->id }}" aria-labelledby="link-doc-{{ $group->id }}" role="tabpanel">
    <div class="cms-container-layout cms-container-layout-{{ $g * 11 + 1 }}">
      <div class="custom-expanded cms-list cms-list-{{ $g + 1 }}"><div class="cms-repeater cms-repeater-{{ $g + 1 }}">
      @forelse($group->documents as $doc)
        @php($d = $loop->index % 10)
        <div class="cms-container-style cms-list-item cms-repeater-item"><div class="cms-container-layout cms-similar-container cms-container-layout-{{ $g * 11 + 2 + $d }}">
          @if($doc->file_path)
            <a href="{{ $doc->url() }}" target="_blank" rel="noopener" class="cms-border-0 cms-btn cms-btn-round cms-button-style cms-custom-color-3 cms-custom-font cms-hover-custom-color-10 cms-hover-feature cms-radius cms-text-hover-white cms-btn-{{ $g * 10 + $d + 1 }}">Download</a>
          @else
            <span class="cms-doc-pending cms-btn cms-btn-round cms-radius cms-btn-{{ $g * 10 + $d + 1 }}">Segera tersedia</span>
          @endif
          <p class="cms-text cms-text-default cms-text-grey-70 cms-text-{{ $g * 10 + $d + 1 }}">{{ $doc->title }}</p>
          <div class="cms-border-1 cms-border-grey-15 cms-expanded-width cms-shape cms-shape-bottom cms-shape-left cms-shape-line cms-shape-right cms-shape-{{ $g * 10 + $d + 1 }}"></div>
        </div></div>
      @empty
        <p class="cms-doc-empty">Dokumen belum tersedia.</p>
      @endforelse
      </div></div>
    </div>
  </div>
</div>
@endforeach
</div></div></section>