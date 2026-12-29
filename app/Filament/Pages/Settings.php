<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\AdminOnly;
use App\Filament\Concerns\SectionForm;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class Settings extends Page
{
    use AdminOnly;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Pengaturan Situs';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::query()->pluck('value', 'key')->all());
    }

    public function form(Schema $schema): Schema
    {
        $url = fn (string $name, string $label) => TextInput::make($name)->label($label)->maxLength(500)->rule('regex:'.SectionForm::SAFE_URL)->validationMessages(['regex' => SectionForm::SAFE_URL_MESSAGE]);

        return $schema->statePath('data')->components([
            Section::make('Identitas')->columns(2)->schema([
                TextInput::make('site_name')->label('Nama situs')->required()->maxLength(120),
                SectionForm::image('logo_media_id', 'Logo', 'images/nusamba-x4000-1-small.png', 'Kosongkan untuk memakai logo bawaan.'),
            ]),
            Section::make('Kontak')->columns(2)->schema([
                Textarea::make('address')->label('Alamat')->rows(2)->maxLength(300),
                TextInput::make('phone')->label('Telepon')->maxLength(30),
                TextInput::make('email')->email()->maxLength(190),
                TextInput::make('whatsapp')->label('WhatsApp (kosong = sembunyikan)')->maxLength(20)->helperText('Format 628xxxxxxxxxx'),
                TextInput::make('whatsapp_label')->label('Label WhatsApp')->maxLength(40),
                $url('maps_url', 'URL peta/alamat'),
                $url('whistleblowing_url', 'URL Whistleblowing'),
            ]),
            Section::make('Kaki halaman dan mesin pencari')->schema([
                Textarea::make('legal_text')->label('Teks OJK/LPS')->rows(3)->maxLength(800),
                $url('lps_url', 'URL tingkat bunga LPS'),
                TextInput::make('copyright')->label('Hak cipta')->maxLength(160),
                Textarea::make('default_meta_description')->label('Ringkasan bawaan di hasil pencarian')->rows(2)->maxLength(170),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->id('settings')->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Simpan')->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        Setting::saveMany($this->form->getState());

        Notification::make()->success()->title('Pengaturan disimpan.')->send();
    }
}
