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
        Schema::table('block_definitions', function (Blueprint $table) {
            $table->longText('sandbox_html')->nullable();
            $table->longText('sandbox_css')->nullable();
            $table->longText('sandbox_js')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('block_definitions', function (Blueprint $table) {
            $table->dropColumn([
                'sandbox_html',
                'sandbox_css',
                'sandbox_js',
            ]);
        });
    }
};
