<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $mapSelectors = function (mixed $value) use (&$mapSelectors): mixed {
            if (is_string($value)) {
                return preg_replace(
                    '/(?<![A-Za-z0-9_-])u-([A-Za-z0-9_-]+)/',
                    'cms-$1',
                    $value,
                ) ?? $value;
            }

            if (is_array($value)) {
                return array_map($mapSelectors, $value);
            }

            return $value;
        };

        foreach (DB::table('sections')->select(['id', 'schema', 'content'])->get() as $section) {
            DB::table('sections')->where('id', $section->id)->update([
                'schema' => json_encode($mapSelectors(json_decode((string) $section->schema, true) ?? [])),
                'content' => json_encode($mapSelectors(json_decode((string) $section->content, true) ?? [])),
            ]);
        }

        foreach (DB::table('section_items')->select(['id', 'content'])->get() as $item) {
            DB::table('section_items')->where('id', $item->id)->update([
                'content' => json_encode($mapSelectors(json_decode((string) $item->content, true) ?? [])),
            ]);
        }

        Schema::table('pages', function (Blueprint $table) {
            if (Schema::hasColumn('pages', 'css_file')) {
                $table->dropColumn('css_file');
            }

            if (Schema::hasColumn('pages', 'body_class')) {
                $table->dropColumn('body_class');
            }

            if (Schema::hasColumn('pages', 'head_links')) {
                $table->dropColumn('head_links');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('css_file')->nullable();
            $table->string('body_class')->nullable();
            $table->json('head_links')->nullable();
        });
    }
};
