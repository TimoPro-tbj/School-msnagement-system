<x-layout>
    <style>
        .lib-page {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .lib-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            background: linear-gradient(135deg, #16233b 0%, #0b1324 100%);
            color: #ffffff;
            padding: 1.35rem 1.75rem;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(11, 19, 36, 0.18);
        }

        .lib-hero h1 {
            margin: 0 0 0.25rem 0;
            font-size: 1.4rem;
            font-weight: 700;
            color: #ffffff;
        }

        .lib-hero p {
            margin: 0;
            font-size: 0.88rem;
            color: #cbd5e1;
        }

        .hero-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .duty-pill {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(52, 211, 153, 0.45);
            color: #a7f3d0;
            padding: 0.5rem 0.85rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .btn-create-top {
            background: #10b981;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 0.58rem 1rem;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-create-top:hover {
            background: #059669;
        }

        .lib-kpis {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 0.9rem;
        }

        .lib-kpi {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 0.95rem 1.1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .lib-kpi-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .lib-kpi-num {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-top: 0.25rem;
        }

        .lib-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(300px, 1fr));
            gap: 1.15rem;
        }

        @media (max-width: 1024px) {
            .lib-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .lib-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.15rem 1.35rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .lib-card-title {
            margin: 0 0 0.2rem 0;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .lib-card-sub {
            margin: 0 0 1rem 0;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .lib-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .lib-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.84rem;
        }

        .lib-table th,
        .lib-table td {
            text-align: left;
            padding: 0.65rem 0.75rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            vertical-align: middle;
        }

        .lib-table th {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            font-weight: 700;
        }

        .pill {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .pill-green {
            background: rgba(16, 185, 129, 0.16);
            color: #10b981;
        }

        .pill-muted {
            background: rgba(148, 163, 184, 0.18);
            color: var(--text-muted);
        }

        .pill-blue {
            background: rgba(29, 112, 184, 0.16);
            color: #3b82f6;
        }

        .pill-red {
            background: rgba(239, 68, 68, 0.16);
            color: #ef4444;
        }

        .lib-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 0.8rem;
        }

        .lib-field {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .lib-field label {
            font-size: 0.74rem;
            font-weight: 700;
            color: var(--text-secondary);
        }

        .lib-field input,
        .lib-field select {
            background: var(--surface-muted, transparent);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.52rem 0.68rem;
            font-size: 0.84rem;
        }

        .days-check-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.35rem;
        }

        .day-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.78rem;
            padding: 0.25rem 0.55rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
        }

        .lib-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
            margin-top: 0.85rem;
        }

        .btn-primary {
            background: #1d70b8;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 0.56rem 0.95rem;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #155892;
        }

        .btn-outline {
            background: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.56rem 0.95rem;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-outline:hover {
            border-color: #1d70b8;
        }

        .btn-sm {
            background: transparent;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 0.3rem 0.55rem;
            font-size: 0.74rem;
            font-weight: 700;
            cursor: pointer;
        }

        .divider-box {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .verify-result {
            margin-top: 0.85rem;
            padding: 0.75rem 0.9rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            font-size: 0.82rem;
        }

        .flash {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 600;
        }

        .flash-ok {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #10b981;
        }

        .flash-err {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #ef4444;
        }

        .lib-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.68);
            z-index: 1500;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .lib-modal-backdrop.open {
            display: flex;
        }

        .lib-modal {
            background: var(--surface-card);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            width: 100%;
            max-width: 540px;
            padding: 1.3rem 1.45rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }

        .lib-modal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .lib-modal-head h3 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .modal-close-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 1.35rem;
            line-height: 1;
            cursor: pointer;
        }

        .col-list {
            margin: 0.6rem 0 0.85rem 0;
            padding-left: 1.15rem;
            font-size: 0.83rem;
        }

        .col-sample {
            background: var(--surface-muted, rgba(148, 163, 184, 0.12));
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.6rem 0.75rem;
            font-size: 0.76rem;
            overflow-x: auto;
            margin-bottom: 0.9rem;
        }
    </style>

    @php
        $dayLabel = $todayName ?? now()->format('l');
        $librarianRows = $librarians ?? collect();
        $bookRows = $books ?? collect();
        $borrowedRows = $borrowedBooks ?? collect();
        $cardRows = $idCards ?? collect();

        $onDutyToday = $librarianRows->filter(function ($lib) use ($dayLabel) {
            return $lib->dutyDays?->contains('day_of_week', $dayLabel);
        });

        $totalCopiesSum = $bookRows->sum(fn ($b) => (int) $b->total_copies);
        $borrowedCountSum = $bookRows->sum(fn ($b) => (int) $b->borrowed_count);
        $availableCountSum = max(0, $totalCopiesSum - $borrowedCountSum);
    @endphp

    <div class="lib-page">
        <div class="lib-hero">
            <div>
                <h1>School Library &amp; ID Borrowing Desk</h1>
                <p>{{ $school?->school_name ?? 'School' }} — Librarians, shifts, duty days, book copies, and Student ID lending</p>
            </div>
            <div class="hero-right">
                <div class="duty-pill">
                    {{ $dayLabel }} On Duty:
                    @if($onDutyToday->count() > 0)
                        {{ $onDutyToday->pluck('name')->implode(', ') }}
                    @else
                        None assigned for {{ $dayLabel }}
                    @endif
                </div>
                @if(($user->role ?? '') !== 'student')
                    <button type="button" class="btn-create-top" onclick="openCreateLibrarianModal()">+ Create Librarian</button>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="flash flash-ok">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="flash flash-err">{{ $errors->first() }}</div>
        @endif

        <div class="lib-kpis">
            <div class="lib-kpi">
                <div class="lib-kpi-label">Librarians</div>
                <div class="lib-kpi-num">{{ $librarianRows->count() }}</div>
            </div>
            <div class="lib-kpi">
                <div class="lib-kpi-label">On Duty ({{ $dayLabel }})</div>
                <div class="lib-kpi-num">{{ $onDutyToday->count() }}</div>
            </div>
            <div class="lib-kpi">
                <div class="lib-kpi-label">Total Book Copies</div>
                <div class="lib-kpi-num">{{ $totalCopiesSum }}</div>
            </div>
            <div class="lib-kpi">
                <div class="lib-kpi-label">Available Copies</div>
                <div class="lib-kpi-num">{{ $availableCountSum }}</div>
            </div>
            <div class="lib-kpi">
                <div class="lib-kpi-label">Borrowed by Students</div>
                <div class="lib-kpi-num">{{ $borrowedCountSum }}</div>
            </div>
        </div>

        <div class="lib-grid-2">
            <div class="lib-card">
                <h2 class="lib-card-title">Librarians, Shifts &amp; Days on Duty</h2>
                <p class="lib-card-sub">Assigned shifts and weekly duty days for {{ $dayLabel }}</p>

                <div class="lib-table-wrap">
                    <table class="lib-table">
                        <thead>
                            <tr>
                                <th>Staff ID</th>
                                <th>Librarian</th>
                                <th>Shift</th>
                                <th>Days on Duty</th>
                                <th>Today</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($librarianRows as $lib)
                                @php
                                    $daysList = $lib->dutyDays?->pluck('day_of_week')->all() ?? [];
                                    $isDutyToday = in_array($dayLabel, $daysList, true);
                                @endphp
                                <tr>
                                    <td>{{ $lib->staff_number ?? 'N/A' }}</td>
                                    <td><strong>{{ $lib->name }}</strong></td>
                                    <td>{{ $lib->shift ?? 'Standard' }}</td>
                                    <td>{{ count($daysList) ? implode(', ', $daysList) : 'Unassigned' }}</td>
                                    <td>
                                        @if($isDutyToday)
                                            <span class="pill pill-green">On Duty</span>
                                        @else
                                            <span class="pill pill-muted">Off Duty</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No librarians found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(($user->role ?? '') !== 'student')
                    <div class="divider-box">
                        <h3 class="lib-card-title" style="font-size: 0.9rem;">Assign Duty Day</h3>
                        <form method="POST" action="{{ route('library.duty-days.store') }}">
                            @csrf
                            <div class="lib-form-grid">
                                <div class="lib-field">
                                    <label for="duty_librarian_id">Librarian</label>
                                    <select id="duty_librarian_id" name="librarian_id" required>
                                        <option value="">-- Select --</option>
                                        @foreach($librarianRows as $lib)
                                            <option value="{{ $lib->id }}">{{ $lib->name }} ({{ $lib->staff_number ?? 'Staff' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="lib-field">
                                    <label for="day_of_week">Day of Week</label>
                                    <select id="day_of_week" name="day_of_week" required>
                                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                                            <option value="{{ $d }}" {{ $d === $dayLabel ? 'selected' : '' }}>{{ $d }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="lib-field">
                                    <label for="duty_shift">Shift</label>
                                    <input type="text" id="duty_shift" name="shift" placeholder="Morning / Afternoon">
                                </div>
                            </div>
                            <div class="lib-actions">
                                <button type="submit" class="btn-primary">Save Duty Day</button>
                                <button
                                    type="button"
                                    class="btn-outline"
                                    onclick="openBulkModal(
                                        'Bulk Upload — Librarian Duty Days',
                                        '{{ route('library.duty-days.bulk') }}',
                                        ['staff_number (or librarian_name)', 'day_of_week', 'shift'],
                                        'staff_number,day_of_week,shift\nLIB-001,Tuesday,Morning'
                                    )"
                                >Bulk Upload Duty Days</button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <div class="lib-card">
                <h2 class="lib-card-title">Student ID Sign-In &amp; Borrow Book</h2>
                <p class="lib-card-sub">Verify student ID card, identify class/course, and assign borrowing to librarian on duty</p>

                @if(($user->role ?? '') === 'student')
                    <form method="POST" action="{{ route('library.borrow') }}">
                        @csrf
                        <div class="lib-form-grid">
                            <div class="lib-field">
                                <label for="card_number">Student ID Card Number</label>
                                <input
                                    type="text"
                                    id="card_number"
                                    name="card_number"
                                    value="{{ old('card_number') }}"
                                    placeholder="e.g. CARD-001"
                                    required
                                >
                            </div>

                            <div class="lib-field">
                                <label for="book_id">Book</label>
                                <select id="book_id" name="book_id" required>
                                    <option value="">-- Choose available book --</option>
                                    @foreach($bookRows as $bk)
                                        @php
                                            $avail = max(0, (int) $bk->total_copies - (int) $bk->borrowed_count);
                                        @endphp
                                        <option value="{{ $bk->id }}" {{ old('book_id') == $bk->id ? 'selected' : '' }} {{ $avail < 1 ? 'disabled' : '' }}>
                                            {{ $bk->title }} ({{ $avail }} available)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lib-field">
                                <label for="librarian_id">Librarian on Duty ({{ $dayLabel }})</label>
                                <select id="librarian_id" name="librarian_id" required>
                                    @forelse($onDutyToday as $dutyLib)
                                        <option value="{{ $dutyLib->id }}" {{ old('librarian_id') == $dutyLib->id ? 'selected' : '' }}>
                                            {{ $dutyLib->name }} ({{ $dutyLib->shift ?? 'On Duty' }})
                                        </option>
                                    @empty
                                        <option value="">No librarian on duty today</option>
                                    @endforelse
                                </select>
                            </div>

                            <div class="lib-field">
                                <label for="due_date">Due Date</label>
                                <input
                                    type="date"
                                    id="due_date"
                                    name="due_date"
                                    value="{{ old('due_date', now()->addDays(14)->toDateString()) }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="lib-actions">
                            <button type="button" id="checkIdCardBtn" class="btn-outline">Verify ID Card &amp; Class</button>
                            <button type="submit" class="btn-primary">Borrow Book</button>
                        </div>

                        <div id="idCardCheckBox" class="verify-result" style="display: none;"></div>
                    </form>
                @else
                    <p class="lib-card-sub">
                        Only signed-in <strong>students</strong> can borrow books. Current role: <strong>{{ ucfirst($user->role ?? 'user') }}</strong>.
                    </p>
                    <div class="lib-form-grid">
                        <div class="lib-field">
                            <label for="card_number_preview">Test Student ID Card Number</label>
                            <input type="text" id="card_number_preview" placeholder="e.g. CARD-001">
                        </div>
                    </div>
                    <div class="lib-actions">
                        <button type="button" id="checkIdCardBtn" class="btn-outline">Verify ID Card &amp; Class</button>
                    </div>
                    <div id="idCardCheckBox" class="verify-result" style="display: none;"></div>
                @endif

                @if(($user->role ?? '') !== 'student')
                    <div class="divider-box">
                        <h3 class="lib-card-title" style="font-size: 0.9rem;">Assign Student ID Card</h3>
                        <form method="POST" action="{{ route('library.id-cards.store') }}">
                            @csrf
                            <div class="lib-form-grid">
                                <div class="lib-field">
                                    <label for="id_card_student_id">Student</label>
                                    <select id="id_card_student_id" name="student_id" required>
                                        <option value="">-- Select student --</option>
                                        @foreach(($students ?? collect()) as $st)
                                            <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->course?->name ?? $st->class_name ?? 'Course' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="lib-field">
                                    <label for="new_card_number">ID Card Number</label>
                                    <input type="text" id="new_card_number" name="card_number" placeholder="CARD-002" required>
                                </div>
                                <div class="lib-field">
                                    <label for="new_card_class">Class / Course Label</label>
                                    <input type="text" id="new_card_class" name="class_name" placeholder="Optional override">
                                </div>
                            </div>
                            <div class="lib-actions">
                                <button type="submit" class="btn-primary">Issue ID Card</button>
                                <button
                                    type="button"
                                    class="btn-outline"
                                    onclick="openBulkModal(
                                        'Bulk Upload — Student ID Cards',
                                        '{{ route('library.id-cards.bulk') }}',
                                        ['student_id', 'card_number', 'class_name', 'status'],
                                        'student_id,card_number,class_name,status\n1,CARD-010,Form 2A,active'
                                    )"
                                >Bulk Upload ID Cards</button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div class="lib-card">
            <h2 class="lib-card-title">Books, Available Copies &amp; Borrowed Books Count</h2>
            <p class="lib-card-sub">Catalogue stock summary for {{ $school?->school_name ?? 'this school' }}</p>

            <div class="lib-table-wrap">
                <table class="lib-table">
                    <thead>
                        <tr>
                            <th>Code / ISBN</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Total Copies</th>
                            <th>Borrowed</th>
                            <th>Available</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookRows as $bk)
                            @php
                                $tot = (int) $bk->total_copies;
                                $bor = (int) $bk->borrowed_count;
                                $avl = max(0, $tot - $bor);
                            @endphp
                            <tr>
                                <td>{{ $bk->code ?? $bk->isbn ?? 'N/A' }}</td>
                                <td><strong>{{ $bk->title }}</strong></td>
                                <td>{{ $bk->author ?? 'Unknown' }}</td>
                                <td>{{ $tot }}</td>
                                <td>{{ $bor }}</td>
                                <td>
                                    @if($avl > 0)
                                        <span class="pill pill-blue">{{ $avl }} Available</span>
                                    @else
                                        <span class="pill pill-red">0 Available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">No books in catalogue yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(($user->role ?? '') !== 'student')
                <div class="divider-box">
                    <h3 class="lib-card-title" style="font-size: 0.9rem;">Add Book</h3>
                    <form method="POST" action="{{ route('library.books.store') }}">
                        @csrf
                        <div class="lib-form-grid">
                            <div class="lib-field">
                                <label for="book_title">Book Title</label>
                                <input type="text" id="book_title" name="title" required>
                            </div>
                            <div class="lib-field">
                                <label for="book_author">Author</label>
                                <input type="text" id="book_author" name="author">
                            </div>
                            <div class="lib-field">
                                <label for="book_code">Code / ISBN</label>
                                <input type="text" id="book_code" name="code">
                            </div>
                            <div class="lib-field">
                                <label for="book_copies">Total Copies</label>
                                <input type="number" id="book_copies" name="total_copies" min="1" value="5" required>
                            </div>
                        </div>
                        <div class="lib-actions">
                            <button type="submit" class="btn-primary">Add Book</button>
                            <button
                                type="button"
                                class="btn-outline"
                                onclick="openBulkModal(
                                    'Bulk Upload — Books',
                                    '{{ route('library.books.bulk') }}',
                                    ['title', 'author', 'code', 'isbn', 'category', 'total_copies'],
                                    'title,author,code,isbn,category,total_copies\nBiology 101,J. Doe,BK-002,,Science,10'
                                )"
                            >Bulk Upload Books</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>

        <div class="lib-card">
            <h2 class="lib-card-title">Borrowed Books by Students</h2>
            <p class="lib-card-sub">Showing student ID card, student name, class/course, book, and librarian on duty</p>

            <div class="lib-table-wrap">
                <table class="lib-table">
                    <thead>
                        <tr>
                            <th>ID Card</th>
                            <th>Student</th>
                            <th>Class / Course</th>
                            <th>Book</th>
                            <th>Librarian on Duty</th>
                            <th>Due Date</th>
                            @if(($user->role ?? '') !== 'student')
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowedRows as $loan)
                            <tr>
                                <td>{{ $loan->student_id_card_number ?? $loan->idCard?->card_number ?? 'N/A' }}</td>
                                <td><strong>{{ $loan->student?->name ?? 'Student' }}</strong></td>
                                <td>{{ $loan->class_or_course_name ?? $loan->idCard?->course?->name ?? $loan->idCard?->class_name ?? 'N/A' }}</td>
                                <td>{{ $loan->book?->title ?? 'Book' }}</td>
                                <td>{{ $loan->librarian?->name ?? 'Unassigned' }}</td>
                                <td>{{ optional($loan->due_date)->format('M d, Y') ?? 'N/A' }}</td>
                                @if(($user->role ?? '') !== 'student')
                                    <td>
                                        <form method="POST" action="{{ route('library.return', $loan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-sm">Mark Returned</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ ($user->role ?? '') !== 'student' ? 7 : 6 }}">No active borrowed books.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="createLibrarianModal" class="lib-modal-backdrop" onclick="if(event.target===this) closeCreateLibrarianModal()">
        <div class="lib-modal">
            <div class="lib-modal-head">
                <h3>Create New Librarian</h3>
                <button type="button" class="modal-close-btn" onclick="closeCreateLibrarianModal()">&times;</button>
            </div>
            <form method="POST" action="{{ route('library.librarians.store') }}">
                @csrf
                <div class="lib-form-grid">
                    <div class="lib-field">
                        <label for="modal_staff_number">Staff ID</label>
                        <input type="text" id="modal_staff_number" name="staff_number" placeholder="LIB-002">
                    </div>
                    <div class="lib-field">
                        <label for="modal_lib_name">Full Name</label>
                        <input type="text" id="modal_lib_name" name="name" required>
                    </div>
                    <div class="lib-field">
                        <label for="modal_lib_email">Email</label>
                        <input type="email" id="modal_lib_email" name="email">
                    </div>
                    <div class="lib-field">
                        <label for="modal_lib_phone">Phone</label>
                        <input type="text" id="modal_lib_phone" name="phone">
                    </div>
                    <div class="lib-field">
                        <label for="modal_lib_shift">Shift</label>
                        <input type="text" id="modal_lib_shift" name="shift" placeholder="Morning / Afternoon / Full Day">
                    </div>
                </div>

                <div class="lib-field" style="margin-top: 0.75rem;">
                    <label>Days on Duty</label>
                    <div class="days-check-group">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                            <label class="day-chip">
                                <input type="checkbox" name="duty_days[]" value="{{ $d }}">
                                <span>{{ $d }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="lib-actions">
                    <button type="submit" class="btn-primary">Save Librarian</button>
                    <button type="button" class="btn-outline" onclick="closeCreateLibrarianModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div id="bulkColumnsModal" class="lib-modal-backdrop" onclick="if(event.target===this) closeBulkModal()">
        <div class="lib-modal">
            <div class="lib-modal-head">
                <h3 id="bulkModalTitle">Bulk Upload</h3>
                <button type="button" class="modal-close-btn" onclick="closeBulkModal()">&times;</button>
            </div>
            <p class="lib-card-sub" style="margin-bottom: 0.4rem;">
                Ensure your CSV or TXT file includes these columns in the header row before continuing:
            </p>
            <ul id="bulkColumnsList" class="col-list"></ul>
            <pre id="bulkSampleCsv" class="col-sample"></pre>

            <form id="bulkUploadForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="lib-field">
                    <label for="bulk_file_input">Select CSV / TXT File</label>
                    <input type="file" id="bulk_file_input" name="bulk_file" accept=".csv,.txt" required>
                </div>
                <div class="lib-actions">
                    <button type="submit" class="btn-primary">Continue &amp; Upload</button>
                    <button type="button" class="btn-outline" onclick="closeBulkModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    @php
        $cardLookup = $cardRows->map(function ($card) {
            return [
                'card_number' => (string) $card->card_number,
                'student_name' => (string) ($card->student?->name ?? 'Unknown Student'),
                'class_or_course' => (string) ($card->course?->name ?? $card->class_name ?? $card->student?->course?->name ?? 'Unassigned Class/Course'),
            ];
        })->values();
    @endphp

    <script>
        function openCreateLibrarianModal() {
            document.getElementById("createLibrarianModal")?.classList.add("open");
        }

        function closeCreateLibrarianModal() {
            document.getElementById("createLibrarianModal")?.classList.remove("open");
        }

        function openBulkModal(title, actionUrl, columns, sampleText) {
            const modal = document.getElementById("bulkColumnsModal");
            const titleEl = document.getElementById("bulkModalTitle");
            const listEl = document.getElementById("bulkColumnsList");
            const sampleEl = document.getElementById("bulkSampleCsv");
            const formEl = document.getElementById("bulkUploadForm");

            if (!modal || !titleEl || !listEl || !sampleEl || !formEl) return;

            titleEl.textContent = title;
            formEl.action = actionUrl;
            sampleEl.textContent = sampleText;
            listEl.innerHTML = columns.map((col) => "<li><code>" + col + "</code></li>").join("");

            modal.classList.add("open");
        }

        function closeBulkModal() {
            document.getElementById("bulkColumnsModal")?.classList.remove("open");
        }

        document.addEventListener("DOMContentLoaded", () => {
            const btn = document.getElementById("checkIdCardBtn");
            const input = document.getElementById("card_number") || document.getElementById("card_number_preview");
            const box = document.getElementById("idCardCheckBox");
            const cards = @json($cardLookup);

            if (!btn || !input || !box) return;

            btn.addEventListener("click", () => {
                const val = input.value.trim().toLowerCase();
                box.style.display = "block";

                if (!val) {
                    box.style.borderColor = "#f59e0b";
                    box.innerHTML = "Enter a Student ID card number to verify existence and class/course.";
                    return;
                }

                const found = cards.find((c) => c.card_number.trim().toLowerCase() === val);
                if (found) {
                    box.style.borderColor = "#10b981";
                    box.innerHTML =
                        "<strong>ID Card Exists:</strong> " + found.student_name +
                        " (" + found.card_number + ") — <strong>Class / Course:</strong> " + found.class_or_course;
                } else {
                    box.style.borderColor = "#ef4444";
                    box.innerHTML =
                        "<strong>ID Card Not Found:</strong> No active ID card matched <code>" + input.value.trim() + "</code>.";
                }
            });
        });
    </script>
</x-layout>