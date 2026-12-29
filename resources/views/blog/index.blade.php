@extends('layouts.app')
@section('content')
<section class="cms-clearfix cms-section-1" id="block-2"><div class="cms-clearfix cms-sheet cms-valign-middle cms-sheet-1"><h1 class="cms-page-title">{{ $page->title }}</h1>@if($posts->isEmpty())<p class="cms-doc-empty">Belum ada berita yang diterbitkan.</p>@else<div class="cms-blog cms-expanded-width cms-repeater cms-repeater-1">@foreach($posts as $post)<div class="cms-blog-post cms-container-style cms-repeater-item cms-white cms-repeater-item-{{ $loop->index % 3 + 1 }}">
            <div class="cms-container-layout cms-similar-container cms-valign-top cms-container-layout-{{ $loop->index % 3 + 1 }}">
              <h4 class="cms-blog-control cms-text cms-text-{{ $loop->index % 3 * 2 + 1 }}">
                <a class="cms-post-header-link" href="{{ $post->url() }}">{{ $post->title }}</a>
              </h4>
              <img alt="{{ $post->title }}" loading="lazy" class="cms-blog-control cms-expanded-width cms-image cms-image-default cms-image-{{ $loop->index % 3 + 1 }}" src="{{ $post->imageUrl() }}">
              <div class="cms-blog-control cms-post-content cms-text cms-text-{{ $loop->index % 3 * 2 + 2 }} fr-view">{{ $post->excerpt }}</div>
              <a href="{{ $post->url() }}" class="cms-blog-control cms-border-2 cms-border-palette-1-base cms-btn cms-btn-rectangle cms-button-style cms-none cms-btn-{{ $loop->index % 3 + 1 }}">Baca Selengkapnya</a>
            </div>
          </div>@endforeach</div><div class="cms-pagination">{{ $posts->links('components.pagination') }}</div>@endif</div></section>
@endsection
