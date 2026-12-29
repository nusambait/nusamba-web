<?php

namespace App\Support;

use App\Models\BlockDefinition;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;

/** Preview addresses: signed, short-lived, and open only to signed-in users who may edit the record (routes/web.php). */
final class Preview
{
    public const MINUTES = 60;

    /** @param array<string, mixed> $query extra signed parameters */
    public static function url(Model $record, array $query = []): string
    {
        $route = match (true) {
            $record instanceof Page => 'pages.preview',
            $record instanceof Post => 'posts.preview',
            $record instanceof BlockDefinition => 'blocks.preview',
        };

        // Relative signature: stays valid behind a proxy that changes the scheme or host.
        return url(URL::temporarySignedRoute($route, now()->addMinutes(self::MINUTES), [$record, ...$query], absolute: false));
    }
}
