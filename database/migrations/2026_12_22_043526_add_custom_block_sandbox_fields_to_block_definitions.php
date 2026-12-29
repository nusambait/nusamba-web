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
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sandbox_mode')->default('iframe');
            $table->boolean('allows_custom_js')->default(false);
            $table->timestamp('approved_at')->nullable();
        });

        Schema::table('block_versions', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('approval_status')->default('draft');
            $table->json('security_metadata')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('block_definitions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('owner_id');
            $table->dropColumn([
                'sandbox_mode',
                'allows_custom_js',
                'approved_at',
            ]);
        });

        Schema::table('block_versions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn([
                'approval_status',
                'security_metadata',
            ]);
        });
    }
};
