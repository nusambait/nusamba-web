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
        Schema::table('whistleblowing_reports', function (Blueprint $table) {
            if (Schema::hasTable('whistleblowing_reports')) {
                return;
            }

            Schema::create('whistleblowing_reports', function (Blueprint $table) {
                $table->id();
                $table->string('reported_name');
                $table->string('work_unit')->nullable();
                $table->string('location')->nullable();
                $table->string('city')->nullable();
                $table->string('reporter_name')->nullable();
                $table->string('reporter_phone')->nullable();
                $table->string('reporter_email')->nullable();
                $table->string('contact_time')->nullable();
                $table->string('contact_method');
                $table->string('violation_type');
                $table->string('certainty');
                $table->text('occurred_when')->nullable();
                $table->text('occurred_where')->nullable();
                $table->text('involved_parties')->nullable();
                $table->text('potential_loss')->nullable();
                $table->string('will_recur')->nullable();
                $table->string('reported_to_superior');
                $table->string('other_witnesses')->nullable();
                $table->string('has_evidence');
                $table->text('additional_info')->nullable();
                $table->string('status')->default('baru');
                $table->timestamp('consent_at');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('whistleblowing_reports', function (Blueprint $table) {
            //
        });
    }
};
