<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseRoomTimetableController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\GuardianDashboardController;
use App\Http\Controllers\LibrarianController;
use App\Http\Controllers\LoginAndOutController;
use App\Http\Controllers\PasswordChange;
use App\Http\Controllers\SchoolsRegisterController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentsShowController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeaherShowController;
use App\Http\Controllers\TermProgramController;
use App\Http\Controllers\UserControoler;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use Smalot\PdfParser\Parser;

Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/feature', fn () => view('feature'))->name('feature');
Route::get('/about', fn () => view('about'))->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/register', [SchoolsRegisterController::class, 'create']);
    Route::post('/register', [SchoolsRegisterController::class, 'store']);
    Route::get('/login', [LoginAndOutController::class, 'create'])->name('login');
    Route::post('/login', [LoginAndOutController::class, 'store']);
    Route::post('/login/teacher', [LoginAndOutController::class, 'teacherLogin'])->name('login.teacher');
    Route::post('/login/guardian', [LoginAndOutController::class, 'guardianLogin'])->name('login.guardian');
});

Route::get('/register-school', [SchoolsRegisterController::class, 'showSchoolForm'])->name('register-school');
Route::post('/register-school', [SchoolsRegisterController::class, 'storeSchool']);
Route::delete('/logout', [LoginAndOutController::class, 'destroy'])->name('logout');

Route::get('/test-pdf', function () {
    $parser = new Parser();
    $pdf = $parser->parseFile(storage_path('app/test.pdf'));

    return nl2br($pdf->getText());
});

Route::get('/teachers/pdf-test', function () {
    $students = [];
    for ($i = 1; $i <= 100; $i++) {
        $students[] = [
            'name' => "student $i",
            'course' => 'Course ' . rand(1, 10),
            'grade' => random_int(1, 100),
        ];
    }

    $pdf = Pdf::loadView('pdf.teachers', compact('students'));

    return $pdf->download('students_test.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/password/change', [PasswordChange::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/update', [PasswordChange::class, 'update'])->name('password.update');

    Route::get('/settings', [SettingsController::class, 'index'])->name('school.settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('school.settings.update');
    Route::put('/settings/update', [SettingsController::class, 'update'])->name('school.settings.update.legacy');

    Route::get('/guardian-dashboard', [GuardianDashboardController::class, 'index'])->name('guardian.dashboard');
    Route::post('/guardian-dashboard/concerns', [GuardianDashboardController::class, 'storeConcern'])->name('guardian.concerns.store');
});

Route::middleware(['auth', 'school.completed'])->group(function () {
    Route::get('/terms-programs', [TermProgramController::class, 'index'])->name('terms-programs.index');
    Route::post('/terms-programs/terms', [TermProgramController::class, 'storeTerm'])->name('terms-programs.terms.store');
    Route::patch('/terms-programs/terms/{term}/activate', [TermProgramController::class, 'activateTerm'])->name('terms-programs.terms.activate');
    Route::post('/terms-programs/programs', [TermProgramController::class, 'storeProgram'])->name('terms-programs.programs.store');
    Route::middleware('has.term')->group(function () {
        Route::get('/dashboard', [UserControoler::class, 'dashboard'])->name('dashboard');
        Route::get('/nav', [UserControoler::class, 'index']);
        Route::get('/graph', [GraphController::class, 'index'])->name('graphs.index');

        Route::get('/library', [LibrarianController::class, 'index'])->name('library.index');
        Route::post('/library/borrow', [LibrarianController::class, 'borrow'])->name('library.borrow');

        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

        Route::middleware('can:isAdmin')->group(function () {
            Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
            Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
            Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

            Route::get('/admin/dashboard', [AnnouncementController::class, 'adminDashboard'])->name('admin.dashboard');
            Route::post('/admin/promote', [AdminController::class, 'promote']);
            Route::get('/admin/actions', [AdminController::class, 'actionsIndex'])->name('admin.actions.index');
            Route::get('/admin/actions/export', [AdminController::class, 'exportActions']);

            Route::post('/teachers/create/teacher', [TeacherController::class, 'store']);
            Route::get('/teachers/show', [TeaherShowController::class, 'index'])->name('teachers.show');
            Route::get('/{teacher}/teacher/edit', [TeacherController::class, 'edit']);
            Route::patch('/{teacher}/teacher/update', [TeacherController::class, 'update']);
            Route::delete('/{teacher}/teacher/delete', [TeacherController::class, 'destroy']);

            Route::post('/students/create/student', [StudentController::class, 'store']);
            Route::get('/students/show', [StudentsShowController::class, 'index'])->name('students.show');
            Route::get('/students/{student}/card', [StudentController::class, 'card'])->name('students.card');
            Route::get('/{student}/student/edit', [StudentController::class, 'edit']);
            Route::patch('/{student}/student/update', [StudentController::class, 'update'])->name('students.update');
            Route::delete('/{student}/student/delete', [StudentController::class, 'destroy']);
            Route::get('/{student}/student/report-card', [StudentController::class, 'reportCard'])->name('students.report_card');
            Route::get('/{student}/student/report-card/preview', [StudentController::class, 'viewReportCard'])->name('students.report_card.preview');

            Route::post('/courses/create/course', [CourseController::class, 'store']);
            Route::get('/courses/show', [CourseController::class, 'index'])->name('courses.show');
            Route::get('/{course}/course/edit', [CourseController::class, 'edit']);
            Route::delete('/{course}/course/delete', [CourseController::class, 'destroy'])->name('courses.delete');             Route::patch('/{course}/course/update', [CourseController::class, 'update']);


            Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
            Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

            Route::get('/exam-results', [ExamResultController::class, 'index'])->name('exam_results.index');
            Route::post('/exam-results', [ExamResultController::class, 'store'])->name('exam_results.store');
            Route::post('/exam-results/import', [ExamResultController::class, 'import'])->name('exam_results.import');

            Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
            Route::post('/fees', [FeeController::class, 'store'])->name('fees.store');
            Route::patch('/fees/{fee}', [FeeController::class, 'update'])->name('fees.update');
            Route::get('/fees/{fee}/receipt', [FeeController::class, 'receipt'])->name('fees.receipt');


            Route::post('/library/librarians', [LibrarianController::class, 'storeLibrarian'])->name('library.librarians.store');
            Route::post('/library/librarians/bulk', [LibrarianController::class, 'bulkStoreLibrarians'])->name('library.librarians.bulk');
            Route::post('/library/duty-days', [LibrarianController::class, 'assignDutyDay'])->name('library.duty-days.store');
            Route::post('/library/duty-days/bulk', [LibrarianController::class, 'bulkAssignDutyDays'])->name('library.duty-days.bulk');
            Route::post('/library/books', [LibrarianController::class, 'storeBook'])->name('library.books.store');
            Route::post('/library/books/bulk', [LibrarianController::class, 'bulkStoreBooks'])->name('library.books.bulk');
            Route::post('/library/id-cards', [LibrarianController::class, 'storeIdCard'])->name('library.id-cards.store');
            Route::post('/library/id-cards/bulk', [LibrarianController::class, 'bulkStoreIdCards'])->name('library.id-cards.bulk');
            Route::patch('/library/borrowed/{borrowedBook}/return', [LibrarianController::class, 'returnBook'])->name('library.return');

            Route::get('/courses-rooms', [CourseRoomTimetableController::class, 'index'])->name('courses-rooms.index');
            Route::post('/courses-rooms/courses', [CourseRoomTimetableController::class, 'storeCourseWithRooms'])->name('courses-rooms.courses.store');
            Route::post('/courses-rooms/rooms', [CourseRoomTimetableController::class, 'storeRoom'])->name('courses-rooms.rooms.store');
            Route::patch('/courses-rooms/rooms/{room}/teacher', [CourseRoomTimetableController::class, 'assignClassTeacher'])->name('courses-rooms.rooms.teacher');
            Route::delete('/courses-rooms/rooms/{room}', [CourseRoomTimetableController::class, 'destroyRoom'])->name('courses-rooms.rooms.destroy');
            Route::get('/timetable', [CourseRoomTimetableController::class, 'timetableIndex'])->name('timetable.index');
            Route::post('/timetable', [CourseRoomTimetableController::class, 'storeTimetable'])->name('timetable.store');
            Route::delete('/timetable/{timetable}', [CourseRoomTimetableController::class, 'destroyTimetable'])->name('timetable.destroy');

            Route::get('/discipline', [DisciplineController::class, 'index'])->name('discipline.index');
            Route::post('/discipline', [DisciplineController::class, 'store'])->name('discipline.store');
            Route::patch('/discipline/{discipline}', [DisciplineController::class, 'update'])->name('discipline.update');
            Route::delete('/discipline/{discipline}', [DisciplineController::class, 'destroy'])->name('discipline.destroy');

            Route::get('/guardians/index', [GuardianController::class, 'index'])->name('guardians.index');
            Route::get('/guardians/create', [GuardianController::class, 'create'])->name('guardians.create');
            Route::post('/guardians', [GuardianController::class, 'store'])->name('guardians.store');
            Route::get('/guardians/{guardian}/edit', [GuardianController::class, 'edit'])->name('guardians.edit');
            Route::patch('/guardians/{guardian}', [GuardianController::class, 'update'])->name('guardians.update');
            Route::delete('/guardians/{guardian}', [GuardianController::class, 'destroy'])->name('guardians.destroy');
        });

        Route::middleware('can:isTeacher')->group(function () {
            Route::get('/teacher-dashboard', [TeacherController::class, 'view']);
        });
    });
});