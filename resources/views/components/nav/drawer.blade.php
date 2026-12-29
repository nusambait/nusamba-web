<div class="drawer" id="site-drawer" data-drawer hidden>
    <div class="drawer__overlay" data-drawer-close></div>
    <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="Menu navigasi" tabindex="-1" data-drawer-panel>
        <button type="button" class="drawer__close" aria-label="Tutup menu" data-drawer-close></button>
        <nav aria-label="Menu utama (seluler)">
            <ul class="drawer__list">
                @foreach($headerMenu as $item)
                    <li class="drawer__item">
                        @if($item->children->isNotEmpty())
                            <button type="button" class="drawer__link" aria-expanded="false" aria-controls="drawer-{{ $item->id }}"
                                    data-accordion-trigger @if($item->isActiveBranch()) data-nav-active @endif>{{ $item->label }}</button>
                            <ul class="drawer__sub" id="drawer-{{ $item->id }}" hidden>
                                @foreach($item->children as $child)
                                    <li><a class="drawer__sublink" href="{{ $child->href() }}" @if($child->isCurrent()) aria-current="page" data-nav-active @endif>{{ $child->label }}</a></li>
                                @endforeach
                            </ul>
                        @else
                            <a class="drawer__link" href="{{ $item->href() }}" @if($item->isCurrent()) aria-current="page" data-nav-active @endif>{{ $item->label }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</div>
