<x-filament-widgets::widget>
    <x-filament::section heading="Aksi cepat">
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem">
            @foreach ($this->getActions() as $action)
                <x-filament::button
                    tag="a"
                    :href="$action['url']"
                    :icon="$action['icon']"
                    :color="$action['color']"
                    :target="$action['newTab'] ? '_blank' : null"
                >
                    {{ $action['label'] }}
                </x-filament::button>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
