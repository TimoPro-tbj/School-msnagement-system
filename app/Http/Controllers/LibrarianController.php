<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowedBook;
use App\Models\Librarian;
use App\Models\LibrarianDutyDay;
use App\Models\Student;
use App\Models\StudentIdCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LibrarianController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return redirect()->route('login');
        }

        $todayName = now()->format('l');

        $librarians = Librarian::with('dutyDays')
            ->where('school_id', $school->id)
            ->orderBy('name')
            ->get();

        $dutyDaysToday = LibrarianDutyDay::with('librarian')
            ->where('school_id', $school->id)
            ->where('day_of_week', $todayName)
            ->get();

        $onDutyLibrarianIds = $dutyDaysToday->pluck('librarian_id')->filter()->unique()->values();

        $books = Book::where('school_id', $school->id)
            ->orderBy('title')
            ->get();

        $borrowedBooks = BorrowedBook::with(['student.course', 'book', 'librarian', 'idCard.course'])
            ->where('school_id', $school->id)
            ->whereNull('returned_at')
            ->latest()
            ->get();

        $idCards = StudentIdCard::with(['student.course', 'course'])
            ->where('school_id', $school->id)
            ->where('status', 'active')
            ->get();

        $students = Student::with('course')
            ->where('school_id', $school->id)
            ->orderBy('name')
            ->get();

        return view('others.library', compact(
            'user',
            'school',
            'todayName',
            'librarians',
            'dutyDaysToday',
            'onDutyLibrarianIds',
            'books',
            'borrowedBooks',
            'idCards',
            'students'
        ));
    }

    public function storeLibrarian(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return back()->withErrors(['error' => 'No school associated with this account.']);
        }

        if (($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Students cannot create librarians.']);
        }

        $validated = $request->validate([
            'staff_number' => 'nullable|string|max:100',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'shift' => 'nullable|string|max:100',
            'duty_days' => 'nullable|array',
            'duty_days.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
        ]);

        $librarian = Librarian::create([
            'school_id' => $school->id,
            'staff_number' => $validated['staff_number'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'shift' => $validated['shift'] ?? 'Full Day',
            'status' => 'active',
        ]);

        foreach (($validated['duty_days'] ?? []) as $day) {
            LibrarianDutyDay::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'librarian_id' => $librarian->id,
                    'day_of_week' => $day,
                ],
                [
                    'shift' => $validated['shift'] ?? 'Full Day',
                ]
            );
        }

        return back()->with('success', "Librarian {$librarian->name} created successfully.");
    }

    public function bulkStoreLibrarians(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $request->validate([
            'bulk_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $rows = $this->parseCsvFile($request->file('bulk_file')->getRealPath());
        $created = 0;

        foreach ($rows as $row) {
            if (empty($row['name'])) {
                continue;
            }

            $shift = $row['shift'] ?? 'Full Day';
            $librarian = Librarian::create([
                'school_id' => $school->id,
                'staff_number' => $row['staff_number'] ?? null,
                'name' => $row['name'],
                'email' => $row['email'] ?? null,
                'phone' => $row['phone'] ?? null,
                'shift' => $shift,
                'status' => $row['status'] ?? 'active',
            ]);

            if (!empty($row['duty_days'])) {
                foreach (explode('|', $row['duty_days']) as $day) {
                    $day = trim($day);
                    if ($day !== '') {
                        LibrarianDutyDay::updateOrCreate([
                            'school_id' => $school->id,
                            'librarian_id' => $librarian->id,
                            'day_of_week' => $day,
                        ], ['shift' => $shift]);
                    }
                }
            }
            $created++;
        }

        return back()->with('success', "Bulk uploaded {$created} librarian(s).");
    }

    public function assignDutyDay(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'librarian_id' => 'required|integer|exists:librarians,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'shift' => 'nullable|string|max:100',
        ]);

        $librarian = Librarian::where('school_id', $school->id)
            ->where('id', $validated['librarian_id'])
            ->firstOrFail();

        LibrarianDutyDay::updateOrCreate(
            [
                'school_id' => $school->id,
                'librarian_id' => $librarian->id,
                'day_of_week' => $validated['day_of_week'],
            ],
            [
                'shift' => $validated['shift'] ?? ($librarian->shift ?? 'Full Day'),
            ]
        );

        return back()->with('success', "Duty day ({$validated['day_of_week']}) saved for {$librarian->name}.");
    }

    public function bulkAssignDutyDays(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $request->validate([
            'bulk_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $rows = $this->parseCsvFile($request->file('bulk_file')->getRealPath());
        $saved = 0;

        foreach ($rows as $row) {
            $librarian = Librarian::where('school_id', $school->id)
                ->when(!empty($row['staff_number']), fn ($q) => $q->where('staff_number', $row['staff_number']))
                ->when(empty($row['staff_number']) && !empty($row['librarian_name']), fn ($q) => $q->where('name', $row['librarian_name']))
                ->first();

            if (!$librarian || empty($row['day_of_week'])) {
                continue;
            }

            LibrarianDutyDay::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'librarian_id' => $librarian->id,
                    'day_of_week' => trim($row['day_of_week']),
                ],
                [
                    'shift' => $row['shift'] ?? ($librarian->shift ?? 'Full Day'),
                ]
            );
            $saved++;
        }

        return back()->with('success', "Bulk uploaded {$saved} duty day assignment(s).");
    }

    public function storeBook(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'isbn' => 'nullable|string|max:100',
            'code' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'total_copies' => 'required|integer|min:1',
        ]);

        Book::create([
            'school_id' => $school->id,
            'isbn' => $validated['isbn'] ?? null,
            'code' => $validated['code'] ?? null,
            'title' => $validated['title'],
            'author' => $validated['author'] ?? null,
            'category' => $validated['category'] ?? null,
            'total_copies' => $validated['total_copies'],
            'borrowed_count' => 0,
        ]);

        return back()->with('success', 'Book added to library catalogue.');
    }

    public function bulkStoreBooks(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $request->validate([
            'bulk_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $rows = $this->parseCsvFile($request->file('bulk_file')->getRealPath());
        $created = 0;

        foreach ($rows as $row) {
            if (empty($row['title'])) {
                continue;
            }

            Book::create([
                'school_id' => $school->id,
                'isbn' => $row['isbn'] ?? null,
                'code' => $row['code'] ?? null,
                'title' => $row['title'],
                'author' => $row['author'] ?? null,
                'category' => $row['category'] ?? null,
                'total_copies' => max(1, (int) ($row['total_copies'] ?? 1)),
                'borrowed_count' => 0,
            ]);
            $created++;
        }

        return back()->with('success', "Bulk uploaded {$created} book(s).");
    }

    public function storeIdCard(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $validated = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'card_number' => 'required|string|max:100',
            'class_name' => 'nullable|string|max:100',
        ]);

        $student = Student::with('course')
            ->where('school_id', $school->id)
            ->where('id', $validated['student_id'])
            ->firstOrFail();

        StudentIdCard::updateOrCreate(
            [
                'school_id' => $school->id,
                'card_number' => trim($validated['card_number']),
            ],
            [
                'student_id' => $student->id,
                'course_id' => $student->course_id ?? null,
                'class_name' => $validated['class_name'] ?? ($student->course?->name ?? $student->class_name ?? 'General'),
                'status' => 'active',
                'issued_at' => now()->toDateString(),
            ]
        );

        return back()->with('success', "ID Card {$validated['card_number']} linked to {$student->name}.");
    }

    public function bulkStoreIdCards(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || ($user->role ?? '') === 'student') {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $request->validate([
            'bulk_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $rows = $this->parseCsvFile($request->file('bulk_file')->getRealPath());
        $saved = 0;

        foreach ($rows as $row) {
            if (empty($row['card_number']) || empty($row['student_id'])) {
                continue;
            }

            $student = Student::with('course')
                ->where('school_id', $school->id)
                ->where('id', (int) $row['student_id'])
                ->first();

            if (!$student) {
                continue;
            }

            StudentIdCard::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'card_number' => trim($row['card_number']),
                ],
                [
                    'student_id' => $student->id,
                    'course_id' => $student->course_id ?? null,
                    'class_name' => $row['class_name'] ?? ($student->course?->name ?? $student->class_name ?? 'General'),
                    'status' => $row['status'] ?? 'active',
                    'issued_at' => now()->toDateString(),
                ]
            );
            $saved++;
        }

        return back()->with('success', "Bulk uploaded {$saved} student ID card(s).");
    }

    public function borrow(Request $request)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school) {
            return back()->withErrors(['error' => 'No school associated with this account.']);
        }

        if (($user->role ?? '') !== 'student') {
            return back()->withErrors([
                'error' => 'Only logged-in students can borrow books.',
            ]);
        }

        $validated = $request->validate([
            'card_number' => 'required|string|max:100',
            'book_id' => 'required|integer|exists:books,id',
            'librarian_id' => 'required|integer|exists:librarians,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $idCard = StudentIdCard::with(['student.course', 'course'])
            ->where('school_id', $school->id)
            ->where('card_number', trim($validated['card_number']))
            ->where('status', 'active')
            ->first();

        if (!$idCard || !$idCard->student) {
            return back()
                ->withInput()
                ->withErrors(['card_number' => 'Student ID card does not exist or is inactive in this school.']);
        }

        if (!empty($user->student_id) && (int) $user->student_id !== (int) $idCard->student_id) {
            return back()
                ->withInput()
                ->withErrors(['card_number' => 'You can only borrow using your own Student ID card.']);
        }

        $todayName = now()->format('l');

        $duty = LibrarianDutyDay::with('librarian')
            ->where('school_id', $school->id)
            ->where('librarian_id', $validated['librarian_id'])
            ->where('day_of_week', $todayName)
            ->first();

        if (!$duty || !$duty->librarian) {
            return back()
                ->withInput()
                ->withErrors(['librarian_id' => "Selected librarian is not on duty today ({$todayName})."]);
        }

        $classOrCourseName = $idCard->course?->name
            ?? $idCard->class_name
            ?? $idCard->student?->course?->name
            ?? $idCard->student?->class_name
            ?? 'Unassigned Class/Course';

        try {
            DB::transaction(function () use ($school, $idCard, $duty, $validated, $classOrCourseName) {
                $book = Book::where('school_id', $school->id)
                    ->where('id', $validated['book_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $available = max(0, (int) $book->total_copies - (int) $book->borrowed_count);
                if ($available < 1) {
                    throw new \RuntimeException('No available copies left for this book.');
                }

                BorrowedBook::create([
                    'school_id' => $school->id,
                    'student_id' => $idCard->student_id,
                    'student_id_card_id' => $idCard->id,
                    'book_id' => $book->id,
                    'librarian_id' => $duty->librarian_id,
                    'student_id_card_number' => $idCard->card_number,
                    'class_or_course_name' => $classOrCourseName,
                    'borrowed_at' => now(),
                    'due_date' => $validated['due_date'],
                    'status' => 'borrowed',
                ]);

                $book->increment('borrowed_count');
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        return back()->with(
            'success',
            "Book borrowed on ID {$idCard->card_number} ({$idCard->student->name} • {$classOrCourseName}) assigned to {$duty->librarian->name}."
        );
    }

    public function returnBook(BorrowedBook $borrowedBook)
    {
        $user = Auth::user();
        $school = $user?->school;

        if (!$school || $borrowedBook->school_id !== $school->id || ($user->role ?? '') === 'student') {
            abort(403);
        }

        if ($borrowedBook->returned_at) {
            return back()->with('success', 'Book already returned.');
        }

        DB::transaction(function () use ($borrowedBook) {
            $borrowedBook->update([
                'returned_at' => now(),
                'status' => 'returned',
            ]);

            $book = Book::lockForUpdate()->find($borrowedBook->book_id);
            if ($book && $book->borrowed_count > 0) {
                $book->decrement('borrowed_count');
            }
        });

        return back()->with('success', 'Book returned.');
    }

    private function parseCsvFile(string $path): array
    {
        $handle = fopen($path, 'r');
        if (!$handle) {
            return [];
        }

        $headers = null;
        $rows = [];

        while (($data = fgetcsv($handle)) !== false) {
            if ($headers === null) {
                $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $data);
                continue;
            }
            if (count(array_filter($data, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $row = [];
            foreach ($headers as $idx => $key) {
                $row[$key] = isset($data[$idx]) ? trim((string) $data[$idx]) : null;
            }
            $rows[] = $row;
        }

        fclose($handle);
        return $rows;
    }
}