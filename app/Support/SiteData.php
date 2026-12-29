<?php

namespace App\Support;

use App\Models\Media;
use App\Models\Setting;

class SiteData
{
    private array $values;

    public function __construct()
    {
        $this->values = Setting::allValues();
    }

    public function get(string $key, ?string $default = null): ?string
    {
        $value = $this->values[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    public function logo(): string
    {
        return Media::resolveUrl($this->get('logo_media_id')) ?? asset('assets/images/nusamba-x4000-1-small.png');
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->get('whatsapp'));

        return $digits ? 'https://wa.me/'.$digits : null;
    }
}
