<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('media_folders')) {
            Schema::create('media_folders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')->nullable()->constrained('media_folders')->nullOnDelete();
                $table->string('name');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        Schema::table('media', function (Blueprint $table) {
            if (! Schema::hasColumn('media', 'media_folder_id')) {
                $table->foreignId('media_folder_id')->nullable()->constrained('media_folders')->nullOnDelete();
            }
            if (! Schema::hasColumn('media', 'title')) {
                $table->string('title')->nullable();
            }
            if (! Schema::hasColumn('media', 'caption')) {
                $table->text('caption')->nullable();
            }
            if (! Schema::hasColumn('media', 'description')) {
                $table->text('description')->nullable();
            }
        });

        if (! Schema::hasTable('media_variants')) {
            Schema::create('media_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('media_id')->constrained()->cascadeOnDelete();
                $table->string('variant_key');
                $table->string('path');
                $table->string('mime')->nullable();
                $table->unsignedInteger('width')->nullable();
                $table->unsignedInteger('height')->nullable();
                $table->unsignedBigInteger('size')->default(0);
                $table->timestamps();
                $table->unique(['media_id', 'variant_key']);
            });
        }

        if (! Schema::hasTable('media_usages')) {
            Schema::create('media_usages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('media_id')->constrained()->cascadeOnDelete();
                $table->nullableMorphs('usable');
                $table->string('field')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_usages');
        Schema::dropIfExists('media_variants');

        Schema::table('media', function (Blueprint $table) {
            $table->dropConstrainedForeignId('media_folder_id');
            $table->dropColumn([
                'title',
                'caption',
                'description',
            ]);
        });

        Schema::dropIfExists('media_folders');
    }
};
