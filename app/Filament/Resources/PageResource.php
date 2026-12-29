<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\SectionForm;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use App\Support\PageBlocks;
use App\Support\PageCopier;
use App\Support\Preview;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'halaman';

    protected static ?string $pluralModelLabel = 'Halaman';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Halaman')->columns(2)->schema([
                TextInput::make('title')->label('Judul')->required()->maxLength(160),
                TextInput::make('slug')->label('Alamat')->required()->maxLength(190)->unique(ignoreRecord: true)
                    ->regex('/^(\/|[a-z0-9-]+(\/[a-z0-9-]+)*)$/')->rules([static::slugRule()])
                    ->disabled(fn (?Page $record) => in_array($record?->slug, ['/', 'berita', 'karir', 'kontak'], true))
                    ->dehydrated(fn (?Page $record) => ! in_array($record?->slug, ['/', 'berita', 'karir', 'kontak'], true)),
                Toggle::make('is_active')->label('Tampil di situs')->default(true)
                    ->helperText('Matikan untuk menyembunyikan halaman: alamatnya jadi 404 dan hilang dari sitemap dan menu. Pratinjau tetap bisa dibuka dari admin.'),
                // "Tampil di situs" (is_active) is the only switch the site reads. These three are
                // stored but read by nothing; hidden (values kept) so the form no longer shows a second, conflicting status.
                Select::make('publication_status')->label('Status publikasi')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Terbit',
                        'scheduled' => 'Terjadwal',
                    ])
                    ->default('draft')
                    ->native(false)
                    ->hidden(),
                DateTimePicker::make('scheduled_for')->label('Jadwal terbit')->hidden(),
                DateTimePicker::make('published_at')->label('Tanggal terbit')->hidden(),
                // Free text that nothing reads yet; hidden until pages can choose a template.
                TextInput::make('template_key')->label('Template')->maxLength(80)->helperText('Kosongkan untuk template default.')->hidden(),
            ]),
            Section::make('Mesin pencari dan media sosial')->columns(2)->schema([
                TextInput::make('meta_title')->label('Judul di hasil pencarian')->maxLength(70),
                SectionForm::image('og_image_id', 'Gambar saat dibagikan', null, 'Kosongkan untuk memakai logo situs.'),
                Textarea::make('meta_description')->label('Ringkasan di hasil pencarian')->maxLength(170)->rows(2)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('title')->columns([
            TextColumn::make('title')->label('Judul')->searchable()->sortable(),
            TextColumn::make('slug')->label('Alamat')->searchable()->formatStateUsing(fn (string $state) => $state === '/' ? '/' : "/$state"),
            TextColumn::make('sections_count')->counts('sections')->label('Blok'),
            TextColumn::make('draft')->label('Draf')->placeholder('—')->badge()->color('warning')
                ->state(fn (Page $record) => PageBlocks::hasDraft($record) ? 'Belum terbit' : null),
            IconColumn::make('is_active')->label('Tampil')->boolean(),
            TextColumn::make('updated_at')->label('Diperbarui')->since()->sortable(),
        ])->recordUrl(fn (Page $record) => static::canEdit($record) ? static::getUrl('isi', ['record' => $record]) : null)->recordActions([
            Action::make('isi')->authorize('update')->label('Ubah isi')->icon('heroicon-o-pencil-square')->url(fn (Page $record) => static::getUrl('isi', ['record' => $record])),
            Action::make('lihat')->authorize('view')->icon('heroicon-o-arrow-top-right-on-square')->url(fn (Page $r) => static::viewUrl($r))->openUrlInNewTab(),
            EditAction::make()->label('Pengaturan')->icon('heroicon-o-cog-6-tooth')->color('gray'),
            static::newPageAction(fromRecord: true),
        ]);
    }

    /**
     * Creates an empty page or a copy, starting hidden. App\Support\PageCopier decides which pages can be copied.
     */
    public static function newPageAction(bool $fromRecord = false): Action
    {
        return Action::make($fromRecord ? 'duplikat' : 'buat')
            ->authorize(fn () => static::canCreate())
            ->label($fromRecord ? 'Duplikat' : 'Buat halaman')
            ->icon($fromRecord ? 'heroicon-o-document-duplicate' : 'heroicon-o-plus')
            ->color($fromRecord ? 'gray' : 'primary')
            ->modalHeading($fromRecord ? 'Duplikat halaman' : 'Buat halaman')
            ->modalSubmitActionLabel('Buat')
            ->disabled(fn (?Page $record) => $record && ! PageCopier::canCopy($record))
            ->tooltip(fn (?Page $record) => $record && ! PageCopier::canCopy($record)
                ? 'Halaman ini memakai blok khusus (carousel, dokumen, lowongan) yang belum bisa disalin.' : null)
            ->fillForm(fn (?Page $record) => $record
                ? ['title' => 'Salinan '.$record->title, 'slug' => $record->slug.'-salinan']
                : [])
            ->schema([
                Select::make('source_id')->label('Isi awal')->placeholder('Halaman kosong')->native(false)
                    ->options(fn () => Page::query()->with('sections:id,page_id,view')->orderBy('title')->get()
                        ->filter(fn (Page $page) => PageCopier::canCopy($page))
                        ->mapWithKeys(fn (Page $page) => [$page->id => $page->title.' ('.$page->path().')']))
                    ->helperText('Pilih halaman yang isinya mau disalin, atau biarkan kosong lalu tambah blok sendiri. Halaman dengan carousel, dokumen, atau lowongan belum bisa disalin.')
                    ->hidden($fromRecord),
                TextInput::make('title')->label('Judul')->required()->maxLength(160),
                TextInput::make('slug')->label('Alamat')->prefix('/')->required()->maxLength(190)
                    ->regex('/^[a-z0-9-]+(\/[a-z0-9-]+)*$/')->unique(Page::class, 'slug')->rules([static::slugRule()])
                    ->helperText('Huruf kecil, angka, dan tanda minus. Pakai garis miring untuk sub-halaman, mis. layanan/kredit-baru.'),
            ])
            ->action(function (array $data, ?Page $record) use ($fromRecord) {
                $source = $fromRecord ? $record
                    : (filled($data['source_id'] ?? null) ? Page::query()->findOrFail($data['source_id']) : null);
                abort_if($source && ! PageCopier::canCopy($source), 422);

                $page = PageCopier::create($data['title'], $data['slug'], $source);

                Notification::make()->success()->title('Halaman dibuat, masih tersembunyi')
                    ->body('Isi halamannya, lalu nyalakan "Tampil di situs" di Pengaturan halaman. Tambahkan ke Menu bila perlu.')->send();

                return redirect(static::getUrl('isi', ['record' => $page]));
            });
    }

    /** Addresses the public page route cannot serve (App\Support\PageCopier::reservedSlug). */
    private static function slugRule(): \Closure
    {
        return fn (): \Closure => function (string $attribute, mixed $value, \Closure $fail) {
            if (is_string($value) && PageCopier::reservedSlug($value)) {
                $fail('Alamat ini dipakai sistem dan tidak bisa dipakai untuk halaman. Pilih alamat lain.');
            }
        };
    }

    /** Public URL when the page is shown; the admin-only preview when it is hidden. */
    public static function viewUrl(Page $page): string
    {
        return $page->is_active ? url($page->path()) : Preview::url($page);
    }

    /** "Pratinjau" with desktop/tablet/phone widths, using the admin preview of the saved page. */
    public static function previewAction(): Action
    {
        return Action::make('pratinjau')->label('Pratinjau')->icon('heroicon-o-eye')->color('gray')
            ->modalHeading(fn (Page $record) => 'Pratinjau: '.$record->title)
            ->modalWidth('7xl')
            ->modalContent(fn (Page $record) => view('filament.preview-frame', ['url' => Preview::url($record)]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
            'isi' => Pages\EditPageContent::route('/{record}/isi'),
        ];
    }
}
