<?php

namespace App\Models;

use App\Support\Cms;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [];

    public static function allValues(): array
    {
        return Cms::remember('settings', fn () => static::query()->pluck('value', 'key')->all());
    }

    public static function saveMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cms::bust();
    }
}
