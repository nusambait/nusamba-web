<?php

namespace App\Support;

use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

/** "Urungkan" and "Ulangi" of the visual editor, per user and page, kept for a day. */
final class EditorHistory
{
    private const STEPS = 30;

    /** Typing in one block within this many seconds counts as one step. */
    private const SAME_STEP_SECONDS = 8;

    /** Remembers the blocks as they were before a change. */
    public static function remember(Page $page, User $user, array $before, string $step): void
    {
        $history = self::load($page, $user);
        $last = $history['last'];
        $continues = str_starts_with($step, 'edit:') && $last
            && $last['step'] === $step && $last['at'] >= now()->timestamp - self::SAME_STEP_SECONDS;

        if (! $continues) {
            $history['undo'] = array_slice([...$history['undo'], $before], -self::STEPS);
        }

        self::save($page, $user, ['undo' => $history['undo'], 'redo' => [], 'last' => ['step' => $step, 'at' => now()->timestamp]]);
    }

    /**
     * Takes one step back ("undo") or forward ("redo").
     *
     * @return list<array<string, mixed>>|null the blocks to show, null when there is no such step
     */
    public static function travel(Page $page, User $user, array $current, string $direction): ?array
    {
        $history = self::load($page, $user);

        if ($history[$direction] === []) {
            return null;
        }

        $blocks = array_pop($history[$direction]);
        $history[$direction === 'undo' ? 'redo' : 'undo'][] = $current;
        self::save($page, $user, ['last' => null] + $history);

        return $blocks;
    }

    /** @return array{undo: bool, redo: bool} */
    public static function available(Page $page, User $user): array
    {
        $history = self::load($page, $user);

        return ['undo' => $history['undo'] !== [], 'redo' => $history['redo'] !== []];
    }

    public static function forget(Page $page, User $user): void
    {
        Cache::forget(self::key($page, $user));
    }

    /** @return array{undo: list<array>, redo: list<array>, last: ?array{step: string, at: int}} */
    private static function load(Page $page, User $user): array
    {
        return Cache::get(self::key($page, $user)) ?? ['undo' => [], 'redo' => [], 'last' => null];
    }

    private static function save(Page $page, User $user, array $history): void
    {
        Cache::put(self::key($page, $user), $history, now()->addDay());
    }

    private static function key(Page $page, User $user): string
    {
        return "page-editor.{$page->id}.{$user->id}";
    }
}
