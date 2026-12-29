<?php

namespace App\Filament\Resources\BlockDefinitions\Schemas;

use App\Models\BlockDefinition;
use App\Models\BlockVersion;
use App\Support\CustomBlockDrafts;
use App\Support\CustomBlockSanitizer;
use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BlockDefinitionForm
{
    public const FIELD_TYPES = ['text' => 'Teks', 'long' => 'Teks panjang', 'rich' => 'Teks berformat', 'image' => 'Gambar', 'link' => 'Tautan'];

    public static function configure(Schema $schema): Schema
    {
        $custom = fn (?BlockDefinition $record) => $record === null || $record->is_custom;
        $mono = ['style' => 'font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; line-height: 1.5', 'spellcheck' => 'false'];

        return $schema
            ->components([
                Section::make('Data blok')->columns(2)->columnSpanFull()->schema([
                    TextInput::make('key')->label('Kunci blok')->disabled()->hiddenOn('create'),
                    TextInput::make('name')->label('Nama')->required()->maxLength(120),
                    TextInput::make('category')->label('Kategori')->required()->maxLength(80)->default(CustomBlockDrafts::CATEGORY),
                    TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull()
                        ->helperText('Tampil untuk editor saat memilih blok.'),
                    // Only admins switch blocks on or off. A disabled field is not saved.
                    Toggle::make('is_active')->label('Tersedia di pustaka')->inline(false)->hiddenOn('create')
                        ->disabled(fn () => ! auth()->user()?->isAdmin()),
                ]),

                // Developer blocks. Saving writes a draft; an admin publishes it (header action).
                // There is no JavaScript field: developer blocks never run scripts.
                Section::make('Kode blok')
                    ->description('Yang disimpan adalah draf. Halaman baru berubah setelah admin menerbitkannya.')
                    ->visible($custom)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('status')->label('Status')->hiddenOn('create')
                            ->state(fn (?BlockDefinition $record) => $record ? static::status($record) : null),
                        TextEntry::make('removed')->label('Dibuang saat tampil')->hiddenOn('create')->color('warning')->badge()
                            ->state(fn (?BlockDefinition $record) => $record ? (app(CustomBlockDrafts::class)->working($record)?->security_metadata['removed'] ?? []) : [])
                            ->visible(fn ($state) => filled($state)),
                        Textarea::make('draft_html')->label('HTML')->rows(16)->required()->extraInputAttributes($mono)
                            ->helperText('Tandai bagian yang diisi editor dengan [[kunci]]; gambar: [[i1]] dan [[i1.alt]]. Tanpa script, formulir, iframe, svg atau atribut style.')
                            ->rules([fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                $drafts = app(CustomBlockDrafts::class);
                                $fields = $drafts->payload(['draft_fields' => $get('draft_fields') ?? []])['schema_json']['fields'];
                                foreach ([...app(CustomBlockSanitizer::class)->htmlErrors((string) $value), ...$drafts->placeholderErrors((string) $value, $fields)] as $error) {
                                    $fail($error);
                                }
                            }]),
                        Textarea::make('draft_css')->label('CSS')->rows(12)->extraInputAttributes($mono)
                            ->helperText('Setiap selector otomatis dikunci di dalam blok; "&" berarti blok itu sendiri. Hanya @media; url() hanya ke /storage/… atau /assets/…; tanpa position: fixed.')
                            ->rules([fn (): Closure => function (string $attribute, $value, Closure $fail) {
                                foreach (app(CustomBlockSanitizer::class)->cssErrors((string) $value) as $error) {
                                    $fail($error);
                                }
                            }]),
                        Repeater::make('draft_fields')->label('Isian untuk editor')
                            ->addActionLabel('Tambah isian')->maxItems(20)->defaultItems(0)->columns(['default' => 1, 'md' => 2, 'xl' => 4])->reorderable()
                            ->itemLabel(fn (array $state) => filled($state['key'] ?? null) ? '[['.$state['key'].']]' : null)
                            ->schema([
                                TextInput::make('key')->label('Kunci')->required()->maxLength(31)->regex('/^[a-z][a-z0-9_]*$/')
                                    ->helperText('Gambar: i1, i2, …'),
                                TextInput::make('label')->label('Label')->required()->maxLength(80),
                                Select::make('type')->label('Jenis')->options(self::FIELD_TYPES)->default('text')->required()->native(false)->live(),
                                TextInput::make('default')->label('Isi bawaan')->maxLength(500)
                                    ->visible(fn (Get $get) => in_array($get('type'), ['text', 'long', 'link'], true)),
                            ])
                            ->rules([fn (): Closure => function (string $attribute, $value, Closure $fail) {
                                $fields = app(CustomBlockDrafts::class)->payload(['draft_fields' => $value ?? []])['schema_json']['fields'];
                                foreach (app(CustomBlockSanitizer::class)->fieldErrors($fields) as $error) {
                                    $fail($error);
                                }
                            }]),
                    ]),

                Section::make('Riwayat dan pemakaian')->visible(fn (?BlockDefinition $record) => $record?->is_custom ?? false)->columns(2)->columnSpanFull()->schema([
                    TextEntry::make('versions_list')->label('Versi')->listWithLineBreaks()->placeholder('Belum ada')
                        ->state(fn (BlockDefinition $record) => $record->versions()->reorder()->latest('id')->with('creator')->get()
                            ->map(fn (BlockVersion $v) => 'Versi '.$v->version.' · '.static::versionStatus($v).' · '
                                .($v->published_at ?? $v->updated_at)?->timezone(config('app.timezone'))->locale('id')->translatedFormat('j M Y H:i')
                                .($v->creator ? ' · '.$v->creator->name : ''))->all()),
                    TextEntry::make('used_in')->label('Dipakai di')->listWithLineBreaks()->placeholder('Belum dipakai di halaman mana pun')
                        ->state(fn (BlockDefinition $record) => app(CustomBlockDrafts::class)->usedIn($record)),
                ]),
            ]);
    }

    public static function status(BlockDefinition $block): string
    {
        $current = $block->currentVersion;
        $draft = app(CustomBlockDrafts::class)->draft($block);

        return match (true) {
            $current && $draft => "Versi {$current->version} terbit; draf versi {$draft->version} menunggu diterbitkan admin.",
            (bool) $current => "Versi {$current->version} terbit. Tidak ada draf.",
            (bool) $draft => "Belum pernah terbit; draf versi {$draft->version} menunggu diterbitkan admin.",
            default => 'Belum ada kode.',
        };
    }

    private static function versionStatus(BlockVersion $version): string
    {
        return match (true) {
            $version->status === 'draft' => 'draf',
            $version->is_current => 'terbit (dipakai)',
            default => 'terbit sebelumnya',
        };
    }
}
