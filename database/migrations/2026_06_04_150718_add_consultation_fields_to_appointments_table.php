<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('consultation_status')->default('pending')->after('status');
            $table->text('consultation_notes')->nullable()->after('consultation_status');
            $table->timestamp('consulted_at')->nullable()->after('consultation_notes');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['consultation_status', 'consultation_notes', 'consulted_at']);
        });
    }
};
