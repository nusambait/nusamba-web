<?php

namespace App\Filament\Widgets;

use App\Support\LaunchChecklist;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;

/** Go-live checks: admins only, read-only. */
class LaunchChecklistWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Daftar cek sebelum peluncuran';

    public static function canView(): bool
    {
        return Gate::allows('manage-system');
    }

    public function table(Table $table): Table
    {
        return $table
            // What still needs work comes first.
            ->records(fn (): array => collect(LaunchChecklist::items())->sortBy('ok')->all())
            ->description('Yang belum beres ada di atas. Klik baris atau nama kontennya untuk membukanya.')
            ->paginated(false)
            ->stackedOnMobile()
            ->recordUrl(fn (array $record): ?string => $record['url'])
            ->columns([
                IconColumn::make('ok')->label('Status')->boolean(),
                TextColumn::make('label')->label('Cek')->weight('medium'),
                TextColumn::make('detail')->label('Keterangan')->wrap()
                    ->formatStateUsing(fn (string $state, array $record): HtmlString => static::detail($state, $record['links'])),
            ]);
    }

    /** @param list<array{label: string, url: string}> $links */
    private static function detail(string $text, array $links): HtmlString
    {
        $links = array_map(fn (array $link): string => '<a href="'.e($link['url']).'" class="nsb-link">'.e($link['label']).'</a>', $links);

        return new HtmlString(e($text).($links === [] ? '' : ' '.implode(', ', $links)));
    }
}
