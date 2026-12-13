<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('schools')) {
            Schema::table('schools', function (Blueprint $table) {
                if (!Schema::hasColumn('schools', 'badge_path')) {
                    $table->string('badge_path')->nullable();
                }
                if (!Schema::hasColumn('schools', 'email')) {
                    $table->string('email')->nullable();
                }
                if (!Schema::hasColumn('schools', 'phone')) {
                    $table->string('phone')->nullable();
                }
                if (!Schema::hasColumn('schools', 'address')) {
                    $table->text('address')->nullable();
                }
                if (!Schema::hasColumn('schools', 'motto')) {
                    $table->text('motto')->nullable();
                }
                if (!Schema::hasColumn('schools', 'vision')) {
                    $table->text('vision')->nullable();
                }
                if (!Schema::hasColumn('schools', 'anthem')) {
                    $table->text('anthem')->nullable();
                }
            });
        }

        if (!Schema::hasTable('programs')) {
            Schema::create('programs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->string('program_name');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('academic_terms')) {
            Schema::create('academic_terms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->string('name');
                $table->string('year')->nullable();
                $table->date('starts_at')->nullable();
                $table->date('ends_at')->nullable();
                $table->boolean('is_active')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('course_rooms')) {
            Schema::create('course_rooms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('course_id')->nullable()->index();
                $table->string('room_name');
                $table->string('stream_code')->nullable();
                $table->unsignedBigInteger('class_teacher_id')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('student_id_cards')) {
            Schema::create('student_id_cards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('course_id')->nullable()->index();
                $table->string('card_number');
                $table->string('class_name')->nullable();
                $table->string('status')->default('active');
                $table->date('issued_at')->nullable();
                $table->date('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('books')) {
            Schema::create('books', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->string('isbn')->nullable();
                $table->string('code')->nullable();
                $table->string('title');
                $table->string('author')->nullable();
                $table->string('category')->nullable();
                $table->integer('total_copies')->default(1);
                $table->integer('borrowed_count')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('librarians')) {
            Schema::create('librarians', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('staff_number')->nullable();
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('shift')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('librarian_duty_days')) {
            Schema::create('librarian_duty_days', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('librarian_id')->index();
                $table->string('day_of_week');
                $table->string('shift')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('borrowed_books')) {
            Schema::create('borrowed_books', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('student_id')->nullable()->index();
                $table->unsignedBigInteger('student_id_card_id')->nullable()->index();
                $table->unsignedBigInteger('book_id')->index();
                $table->unsignedBigInteger('librarian_id')->nullable()->index();
                $table->string('student_id_card_number')->nullable();
                $table->string('class_or_course_name')->nullable();
                $table->dateTime('borrowed_at')->nullable();
                $table->date('due_date')->nullable();
                $table->dateTime('returned_at')->nullable();
                $table->string('status')->default('borrowed');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('disciplines')) {
            Schema::create('disciplines', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('reported_by')->nullable()->index();
                $table->string('incident_type');
                $table->text('description');
                $table->string('action_taken')->nullable();
                $table->string('status')->default('open');
                $table->date('incident_date')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('guardian_concerns')) {
            Schema::create('guardian_concerns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_id')->index();
                $table->unsignedBigInteger('guardian_id')->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->unsignedBigInteger('course_id')->nullable()->index();
                $table->string('subject');
                $table->text('message');
                $table->string('status', 50)->default('open');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_concerns');
        Schema::dropIfExists('disciplines');
        Schema::dropIfExists('borrowed_books');
        Schema::dropIfExists('librarian_duty_days');
        Schema::dropIfExists('librarians');
        Schema::dropIfExists('books');
        Schema::dropIfExists('student_id_cards');
        Schema::dropIfExists('course_rooms');
        Schema::dropIfExists('academic_terms');
        Schema::dropIfExists('programs');
    }
};