<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Support\CssScoper;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Writes public/css/core.css from resources/legacy/core.full.css without rules for classes the site never uses.
 * Class names built from a number in a view ("cms-text-{{ $n }}") keep every class with that prefix plus digits.
 */
class PurgeCoreCss extends Command
{
    protected $signature = 'cms:purge-core-css {--dry-run : Only report what would be written}';

    protected $description = 'Write core.css without the theme rules no page can use';

    public const SOURCE = 'resources/legacy/core.full.css';

    public function handle(Kernel $kernel): int
    {
        $source = base_path(self::SOURCE);

        if (! is_file($source)) {
            $this->error(self::SOURCE.' not found.');

            return self::FAILURE;
        }

        [$words, $prefixes] = $this->usedWords($kernel);
        $used = fn (string $class) => isset($words[$class]) || $this->hasPrefix($class, $prefixes);
        $stats = ['kept' => 0, 'dropped' => 0];

        // A @charset in the middle of a file is ignored by browsers; the parser would glue it to the next rule.
        $css = str_replace('@charset "UTF-8";', '', File::get($source));

        $out = CssScoper::write(CssScoper::parse($css), function (string $part) use ($used, &$stats) {
            foreach (CssScoper::classesOf($part) as $class) {
                if (! $used($class)) {
                    $stats['dropped']++;

                    return null;
                }
            }

            $stats['kept']++;

            return $part;
        });

        $target = public_path('css/core.css');
        $this->line(sprintf('%d selectors kept, %d dropped; %s -> %s bytes.', $stats['kept'], $stats['dropped'], number_format(filesize($source)), number_format(strlen($out))));

        if (! $this->option('dry-run')) {
            File::put($target, $out);
            $this->info('Written '.$target);
        }

        return self::SUCCESS;
    }

    /** @return array{0: array<string, true>, 1: list<string>} */
    private function usedWords(Kernel $kernel): array
    {
        $texts = [];

        foreach (['resources/views', 'resources/js', 'app'] as $dir) {
            foreach (File::allFiles(base_path($dir)) as $file) {
                $texts[] = $file->getContents();
            }
        }

        foreach (Schema::getTableListing() as $table) {
            foreach (DB::table($table)->get() as $row) {
                $texts[] = implode(' ', array_filter((array) $row, 'is_string'));
            }
        }

        foreach (Page::query()->where('is_active', true)->orderBy('id')->get() as $page) {
            $response = $kernel->handle(Request::create($page->path()));
            $texts[] = (string) $response->getContent();
        }

        $words = [];
        $prefixes = [];

        foreach ($texts as $text) {
            preg_match_all('/[A-Za-z0-9_-]+/', $text, $m);

            foreach ($m[0] as $word) {
                $words[$word] = true;

                if (str_ends_with($word, '-') && strlen($word) > 3) {
                    $prefixes[$word] = true;
                }
            }
        }

        return [$words, array_keys($prefixes)];
    }

    private function hasPrefix(string $class, array $prefixes): bool
    {
        foreach ($prefixes as $prefix) {
            if (str_starts_with($class, $prefix) && ctype_digit(substr($class, strlen($prefix)))) {
                return true;
            }
        }

        return false;
    }
}
