<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use App\Support\RecentChange;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;

/** Who changed what last; a row opens the content when the user may edit it. */
class RecentActivity extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Perubahan terakhir';

    /** @var array<int, RecentChange> per request, so each row looks its content up once */
    private array $changes = [];

    public function table(Table $table): Table
    {
        return $table
            ->query(ActivityLog::query()->with('user')->latest('id')
                // Saving a section rewrites its cards one by one; the section itself is listed already.
                ->where('subject_type', '!=', 'SectionItem')
                ->when(Gate::denies('manage-users'), fn (Builder $q) => $q->where('subject_type', '!=', 'User'))
                // Authors follow their own work, not everyone's.
                ->unless(auth()->user()?->accessRole()?->managesContent(), fn (Builder $q) => $q->where('user_id', auth()->id())))
            ->paginated([10])
            ->stackedOnMobile()
            ->emptyStateHeading('Belum ada perubahan')
            ->recordUrl(fn (ActivityLog $record): ?string => $this->change($record)->url)
            ->columns([
                TextColumn::make('created_at')->label('Waktu')->since(),
                TextColumn::make('user.name')->label('Oleh')->placeholder('Sistem'),
                TextColumn::make('action')->label('Perubahan')
                    ->state(fn (ActivityLog $record): string => $this->change($record)->action.' '.mb_strtolower($this->change($record)->type)),
                TextColumn::make('subject_label')->label('Konten')->wrap()->weight('medium')
                    ->state(fn (ActivityLog $record): string => $this->change($record)->title),
            ]);
    }

    private function change(ActivityLog $log): RecentChange
    {
        return $this->changes[$log->id] ??= RecentChange::from($log);
    }
}
