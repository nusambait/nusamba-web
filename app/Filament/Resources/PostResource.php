<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\SectionForm;
use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use App\Support\Preview;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'berita';

    protected static ?string $pluralModelLabel = 'Berita';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Isi')->schema([
                TextInput::make('title')->label('Judul')->required()->maxLength(190)->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, ?Post $record) => $record ? null : $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->label('Alamat')->prefix('/berita/')->required()->alphaDash()->maxLength(190)->unique(ignoreRecord: true),
                Textarea::make('excerpt')->label('Ringkasan')->rows(2)->maxLength(500),
                RichEditor::make('body')->label('Isi berita')
                    ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'undo', 'redo'])
                    ->dehydrateStateUsing(fn (?string $state) => $state === null ? null : clean($state)),
            ]),
            Section::make('Terbit')->columns(2)->schema([
                Select::make('status')->options(['draft' => 'Draft', 'published' => 'Terbit'])->default('draft')->required()->native(false)
                    ->disabled(fn () => ! static::canPublish())
                    ->helperText(fn () => static::canPublish() ? null : 'Berita Anda tersimpan sebagai draft. Editor atau admin yang menerbitkannya.'),
                DateTimePicker::make('published_at')->label('Tanggal terbit')->visible(fn () => static::canPublish())->helperText('Kosong saat terbit = sekarang. Tanggal mendatang = terjadwal.'),
                Select::make('categories')->label('Kategori')->relationship('categories', 'name')->multiple()->preload(),
                SectionForm::image('featured_image', 'Gambar utama')->storePath(),
            ]),
            Section::make('Mesin pencari dan media sosial')->columns(2)->schema([
                TextInput::make('meta_title')->label('Judul di hasil pencarian')->maxLength(70),
                Textarea::make('meta_description')->label('Ringkasan di hasil pencarian')->rows(2)->maxLength(170),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('updated_at', 'desc')->columns([
            TextColumn::make('title')->label('Judul')->searchable()->limit(60),
            // "published" with a future date is scheduled; show it as such (display only).
            TextColumn::make('status')->badge()
                ->getStateUsing(fn (Post $r) => $r->status === 'published' && $r->published_at?->isFuture() ? 'scheduled' : $r->status)
                ->color(fn (string $state) => match ($state) {
                    'published' => 'success', 'scheduled' => 'warning', default => 'gray'
                })
                ->formatStateUsing(fn (string $state) => match ($state) {
                    'published' => 'Terbit', 'scheduled' => 'Terjadwal', default => 'Draft'
                }),
            TextColumn::make('categories.name')->label('Kategori')->badge()->placeholder('—'),
            TextColumn::make('published_at')->label('Tanggal terbit')->dateTime('d M Y H:i')->sortable()->placeholder('—'),
        ])->filters([
            SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Terbit', 'scheduled' => 'Terjadwal'])
                ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                    'draft' => $query->where('status', 'draft'),
                    'published' => $query->published(),
                    'scheduled' => $query->where('status', 'published')->where('published_at', '>', now()),
                    default => $query,
                }),
        ])->recordActions([
            static::viewAction(),
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    /** The live post, or a preview for those who may still edit it. */
    public static function viewAction(): Action
    {
        return Action::make('pratinjau')->icon('heroicon-o-eye')->color('gray')
            ->label(fn (Post $record) => $record->isPublic() ? 'Lihat' : 'Pratinjau')
            ->visible(fn (Post $record) => $record->isPublic() || static::canEdit($record))
            ->url(fn (Post $record) => $record->isPublic() ? $record->url() : Preview::url($record))->openUrlInNewTab();
    }

    public static function canPublish(): bool
    {
        return Gate::allows('publish', Post::class);
    }

    /** What is stored for someone who may not publish: always a draft, whatever the form sent. */
    public static function keepDraft(array $data): array
    {
        return static::canPublish() ? $data : ['status' => 'draft'] + Arr::except($data, 'published_at');
    }

    /** Authors list and open only their own posts (App\Policies\PostPolicy). */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->unless(auth()->user()?->accessRole()?->managesContent(), fn (Builder $query) => $query->where('author_id', auth()->id()));
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListPosts::route('/'), 'create' => Pages\CreatePost::route('/create'), 'edit' => Pages\EditPost::route('/{record}/edit')];
    }
}
