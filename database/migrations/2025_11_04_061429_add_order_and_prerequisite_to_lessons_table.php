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
        Schema::table('lessons', function (Blueprint $table) {
            $table->integer('order')->default(0)->after('course_id');
            $table->foreignId('prerequisite_lesson_id')->nullable()->after('order')->constrained('lessons')->onDelete('set null');

            $table->index(['course_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropForeign(['prerequisite_lesson_id']);
            $table->dropIndex(['course_id', 'order']);
            $table->dropColumn(['order', 'prerequisite_lesson_id']);
        });
    }
};
