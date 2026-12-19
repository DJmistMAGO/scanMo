<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_rooms', function (Blueprint $table) {
            $table->boolean('auto_advance')->default(false);
            $table->boolean('show_results')->default(false);
            $table->timestamp('question_started_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_rooms', function (Blueprint $table) {
            $table->dropColumn(['auto_advance', 'show_results', 'question_started_at']);
        });
    }
};
