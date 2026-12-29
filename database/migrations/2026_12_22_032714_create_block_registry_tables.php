<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('block_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category')->default('legacy');
            $table->string('thumbnail')->nullable();
            $table->boolean('is_custom')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('block_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('block_definition_id')->constrained()->cascadeOnDelete();
            $table->string('version');
            $table->json('schema_json')->nullable();
            $table->json('defaults_json')->nullable();
            $table->string('view')->nullable();
            $table->longText('template_html')->nullable();
            $table->longText('template_css')->nullable();
            $table->longText('template_js')->nullable();
            $table->string('status')->default('draft');
            $table->boolean('is_current')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['block_definition_id', 'version']);
            $table->index(['block_definition_id', 'is_current']);
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->foreignId('block_definition_id')->nullable()->constrained('block_definitions')->nullOnDelete();
            $table->foreignId('block_version_id')->nullable()->constrained('block_versions')->nullOnDelete();
            $table->string('block_key')->nullable();
            $table->string('schema_version')->nullable();
            $table->json('layout_settings')->nullable();
            $table->index('block_key');
        });

        DB::table('sections')
            ->select(['id', 'view', 'label', 'schema', 'content'])
            ->orderBy('id')
            ->get()
            ->groupBy('view')
            ->each(function ($sections, string|int|null $view) {
                if (! is_string($view) || $view === '') {
                    return;
                }

                $first = $sections->first();
                $definitionId = DB::table('block_definitions')->insertGetId([
                    'key' => $view,
                    'name' => $first->label ?: $view,
                    'description' => null,
                    'category' => 'legacy',
                    'thumbnail' => null,
                    'is_custom' => false,
                    'is_active' => true,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $schema = $first->schema ? json_decode((string) $first->schema, true) : [];
                $defaults = $first->content ? json_decode((string) $first->content, true) : [];
                $versionId = DB::table('block_versions')->insertGetId([
                    'block_definition_id' => $definitionId,
                    'version' => '1.0.0',
                    'schema_json' => json_encode(is_array($schema) ? $schema : []),
                    'defaults_json' => json_encode(is_array($defaults) ? $defaults : []),
                    'view' => $view,
                    'template_html' => null,
                    'template_css' => null,
                    'template_js' => null,
                    'status' => 'published',
                    'is_current' => true,
                    'published_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('sections')->where('view', $view)->update([
                    'block_definition_id' => $definitionId,
                    'block_version_id' => $versionId,
                    'block_key' => $view,
                    'schema_version' => '1.0.0',
                ]);
            });
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign(['block_definition_id']);
            $table->dropForeign(['block_version_id']);
            $table->dropIndex(['block_key']);
            $table->dropColumn([
                'block_definition_id',
                'block_version_id',
                'block_key',
                'schema_version',
                'layout_settings',
            ]);
        });

        Schema::dropIfExists('block_versions');
        Schema::dropIfExists('block_definitions');
    }
};
