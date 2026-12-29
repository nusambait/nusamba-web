<nav class="site-nav" aria-label="Menu utama" data-menu>
    <ul class="site-nav__list">
        @foreach($headerMenu as $item)
            <li class="site-nav__item" data-menu-item>
                @if($item->children->isNotEmpty())
                    <button type="button" class="site-nav__link" aria-expanded="false" aria-controls="menu-{{ $item->id }}"
                            data-menu-trigger @if($item->isActiveBranch()) data-nav-active @endif>{{ $item->label }}</button>
                    <div class="site-nav__popup" id="menu-{{ $item->id }}">
                        <ul class="site-nav__sublist">
                            @foreach($item->children as $child)
                                <li><a class="site-nav__sublink" href="{{ $child->href() }}" @if($child->isCurrent()) aria-current="page" data-nav-active @endif>{{ $child->label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <a class="site-nav__link" href="{{ $item->href() }}" @if($item->isCurrent()) aria-current="page" data-nav-active @endif>{{ $item->label }}</a>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
