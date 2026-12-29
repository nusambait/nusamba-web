<?php

namespace App\Filament\Concerns;

use App\Filament\Forms\MediaPicker;
use App\Support\CustomBlockDrafts;
use App\Support\FieldLabels;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Illuminate\Support\Arr;

/** Builds admin form fields from the slot schema stored with each section. */
class SectionForm
{
    /** An address on this site ("/kontak", "#bagian") or https://. Not "//host" or "/\host", which leave the site. */
    public const SAFE_URL = '/^(\/(?![\/\\\\])|#|https:\/\/)/i';

    public const SAFE_URL_MESSAGE = 'Isi dengan alamat di situs ini (mis. /kontak) atau alamat yang diawali https://.';

    /**
     * The form of one block (a row of App\Support\PageBlocks): name, texts and images, then its lists.
     *
     * @return list<Component>
     */
    public static function components(array $row): array
    {
        $components = [
            TextInput::make('label')->label('Nama blok')->required()->maxLength(120)->helperText('Hanya terlihat di admin.'),
        ];

        if (str_starts_with($row['view'], 'sections.special.')) {
            return [...$components, Text::make('Isi blok ini dikelola dari menu Publikasi atau Lowongan.')];
        }

        // Developer blocks have names chosen by their developer; names from the design export are made readable.
        $named = fn (array $fields, array $content = []) => $row['view'] === CustomBlockDrafts::VIEW ? $fields : FieldLabels::fields($fields, $content);
        $fields = array_map(fn ($f) => static::field($f, 'content.'), $named($row['schema']['fields'] ?? [], $row['content']));

        if ($fields) {
            $components[] = Section::make('Konten')->compact()->schema($fields);
        }

        foreach ($row['schema']['repeaters'] ?? [] as $group => $repeater) {
            $fields = $named($repeater['fields']);
            $title = collect($fields)->first(fn ($f) => $f['type'] === 'text')['key'] ?? null;

            $components[] = Section::make($repeater['label'])->compact()->schema([
                Repeater::make("groups.$group")->hiddenLabel()->reorderable()->collapsible()
                    ->addActionLabel('Tambah item')
                    ->itemLabel(fn (array $state) => filled($state[$title] ?? null) ? str(strip_tags((string) $state[$title]))->squish()->limit(40)->toString() : null)
                    // General blocks set how many items make sense; older schemas set none.
                    ->minItems($repeater['min'] ?? null)->maxItems($repeater['max'] ?? null)
                    ->schema([
                        Hidden::make('template'),
                        Toggle::make('is_active')->label('Tampilkan')->default(true),
                        ...array_map(fn ($f) => static::field($f), $fields),
                    ]),
            ]);
        }

        return $components;
    }

    /** What the form shows for a row. @return array<string, mixed> */
    public static function state(array $row): array
    {
        return [
            'label' => FieldLabels::section($row['view'], $row['label']),
            'content' => $row['content'],
            'groups' => collect($row['items'])->groupBy('group')
                ->map(fn ($items) => $items->map(fn (array $i) => $i['content'] + ['template' => $i['template'], 'is_active' => $i['is_active']])->all())->all(),
        ];
    }

    /** The row with the checked form values in it. Values the form does not manage are kept. */
    public static function apply(array $row, array $state): array
    {
        // A readable name shown for "Bagian 3" is not a change of the name.
        if ($state['label'] !== FieldLabels::section($row['view'], $row['label'])) {
            $row['label'] = $state['label'];
        }

        $row['content'] = array_merge($row['content'], $state['content'] ?? []);

        foreach ($row['schema']['repeaters'] ?? [] as $group => $repeater) {
            if (! array_key_exists($group, $state['groups'] ?? [])) {
                continue;
            }

            $row['items'] = array_values(array_filter($row['items'], fn (array $item) => $item['group'] !== $group));

            foreach (array_values($state['groups'][$group] ?? []) as $i => $item) {
                $row['items'][] = [
                    'group' => $group,
                    // New items reuse the original card styles in rotation.
                    'template' => is_numeric($item['template'] ?? null) ? (int) $item['template'] : $i % max(1, $repeater['templates'] ?? 1),
                    'content' => Arr::except($item, ['template', 'is_active']),
                    'is_active' => $item['is_active'] ?? true,
                ];
            }
        }

        return $row;
    }

    public static function field(array $field, string $prefix = '')
    {
        $name = $prefix.$field['key'];

        return match ($field['type']) {
            'image', 'bg' => static::image(
                $name,
                $field['label'],
                $field['default'] ?? null,
                isset($field['default']) ? 'Kosongkan untuk memakai gambar bawaan.' : null,
            ),
            'video' => MediaPicker::make($name)->label($field['label'])->video()->fallbackAsset($field['default'] ?? null)
                ->helperText(isset($field['default']) ? 'Kosongkan untuk memakai video bawaan.' : null),
            'link' => TextInput::make($name)->label($field['label'])->maxLength(500)
                ->rule('regex:'.self::SAFE_URL)->validationMessages(['regex' => self::SAFE_URL_MESSAGE])->helperText('Contoh: /layanan/kredit atau https://… (# = belum ada tujuan)'),
            // General blocks (App\Support\GeneralBlocks): a fixed list of choices, and formatted text.
            'choice' => Select::make($name)->label($field['label'])->options($field['options'])->default($field['default'] ?? null)
                ->required()->native(false)->selectablePlaceholder(false),
            'rich' => RichEditor::make($name)->label($field['label'])->columnSpanFull()
                ->toolbarButtons(['bold', 'italic', 'underline', 'link', 'h3', 'bulletList', 'orderedList', 'undo', 'redo'])
                ->dehydrateStateUsing(fn (?string $state) => static::cleanRich($state)),
            default => (($field['long'] ?? false)
                ? Textarea::make($name)->label($field['label'])->rows(3)->maxLength(5000)
                : TextInput::make($name)->label($field['label'])->maxLength(500))
                ->helperText($field['help'] ?? null),
        };
    }

    /** Formatted text keeps only paragraphs, headings, emphasis, links and lists (purifier profile "block"). */
    public static function cleanRich(?string $html): string
    {
        return $html === null ? '' : (string) clean($html, 'block');
    }

    /** Image from the media library ("Pilih dari pustaka"); empty fields preview the fallback the page uses. */
    public static function image(string $name, string $label, ?string $fallbackAsset = null, ?string $hint = null): MediaPicker
    {
        return MediaPicker::make($name)->label($label)->fallbackAsset($fallbackAsset)->helperText($hint);
    }
}
