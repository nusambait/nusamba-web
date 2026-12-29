<?php

namespace App\Models;

use App\Models\Concerns\TracksCmsChanges;
use Illuminate\Database\Eloquent\Model;

class SectionItem extends Model
{
    use TracksCmsChanges;

    protected $guarded = [];

    protected $casts = ['content' => 'array', 'is_active' => 'boolean'];
}
