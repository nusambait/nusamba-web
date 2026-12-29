@extends('layouts.app')
@section('content')
<section class="cms-align-center cms-clearfix cms-section-1" id="block-2">
      <div class="cms-clearfix cms-sheet cms-valign-middle-md cms-valign-middle-sm cms-valign-middle-xs cms-sheet-1">
        <div class="cms-container-style cms-expanded-width cms-post-details cms-post-details-1">
          <div class="cms-container-layout cms-valign-middle cms-container-layout-1">
            @if($post->imageUrl())<img alt="{{ $post->title }}" class="cms-blog-control cms-expanded-width cms-image cms-image-default cms-image-1" src="{{ $post->imageUrl() }}">
            @endif<h1 class="cms-blog-control cms-text cms-text-1">{{ $post->title }}</h1>
            <div class="cms-blog-control cms-metadata cms-metadata-1"><span class="cms-meta-date cms-meta-icon">{{ optional($post->published_at)->translatedFormat('d F Y') }}</span><span class="cms-meta-category cms-meta-icon">{{ $post->categories->pluck('name')->join(', ') }}</span>
            </div>
            <div class="cms-align-justify cms-blog-control cms-post-content cms-text cms-text-2 fr-view">{!! $post->safeBody() !!}</div>
          </div>
        </div>
      </div>
    </section>
@endsection
