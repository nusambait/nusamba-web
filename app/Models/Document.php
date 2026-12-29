<?php

namespace App\Models;

use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

class Document extends Model
{
    use TracksCmsChanges;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function url(): ?string
    {
        return $this->file_path ? Storage::disk('public')->url($this->file_path) : null;
    }

    public function sizeLabel(): string
    {
        return $this->file_path && Storage::disk('public')->exists($this->file_path)
            ? Number::fileSize(Storage::disk('public')->size($this->file_path), 2)
            : '';
    }
}
