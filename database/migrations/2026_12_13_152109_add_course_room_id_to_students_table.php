<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('students') && !Schema::hasColumn('students', 'course_room_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->unsignedBigInteger('course_room_id')->nullable()->after('course_id');
                $table->index('course_room_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students') && Schema::hasColumn('students', 'course_room_id')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropIndex(['course_room_id']);
                $table->dropColumn('course_room_id');
            });
        }
    }
};