<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('answer_type', 20)->default('single')->after('choices');
            $table->json('correct_answer_indices')->nullable()->after('correct_answer_index');
            $table->string('correct_answer_text', 500)->nullable()->after('correct_answer_indices');
        });

        Schema::table('participant_answers', function (Blueprint $table) {
            $table->json('selected_answer_indices')->nullable()->after('selected_answer_index');
            $table->string('selected_answer_text', 500)->nullable()->after('selected_answer_indices');
        });

        $questionIds = DB::table('questions')
            ->select('id', 'correct_answer_index')
            ->get();

        foreach ($questionIds as $question) {
            DB::table('questions')
                ->where('id', $question->id)
                ->update([
                    'correct_answer_indices' => json_encode([(int) $question->correct_answer_index]),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('participant_answers', function (Blueprint $table) {
            $table->dropColumn(['selected_answer_indices', 'selected_answer_text']);
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['answer_type', 'correct_answer_indices', 'correct_answer_text']);
        });
    }
};
