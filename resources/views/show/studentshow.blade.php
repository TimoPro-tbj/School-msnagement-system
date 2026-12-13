<x-layout>
<style>
.table-container {
    background: rgba(15, 15, 22, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 1.75rem;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    margin-top: 2rem;
}
.table-header {
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:1.5rem; padding-bottom:1rem;
    border-bottom:1px solid rgba(255,255,255,0.05);
}
.table-header h2 {
    text-align:center; font-size:1.3rem; font-weight:600; color:#fff; margin:0;
}
.table-subtitle {
    text-align:center; font-size:0.85rem; color:rgba(255,255,255,0.4); margin:0.25rem 0 0 0;
}
.table-badge-total {
    background:rgba(79,70,229,0.1); border:1px solid rgba(79,70,229,0.2);
    padding:0.5rem 1rem; border-radius:30px;
    color:rgba(255,255,255,0.8); font-size:0.85rem; font-weight:500;
}
.table-badge-total span { color:#4f46e5; font-weight:700; }
.table-responsive { overflow-x:auto; }
.custom-table { width:100%; border-collapse:collapse; text-align:left; }
.custom-table th {
    padding:1rem; font-size:0.8rem; text-transform:uppercase;
    letter-spacing:0.5px; color:rgba(255,255,255,0.4);
    font-weight:600; border-bottom:2px solid rgba(255,255,255,0.05);
}
.custom-table td {
    padding:1.1rem 1rem; color:rgba(255,255,255,0.85);
    font-size:0.95rem; border-bottom:1px solid rgba(255,255,255,0.03);
    vertical-align:middle;
}
.custom-table tbody tr { transition:background-color 0.2s ease; }
.custom-table tbody tr:hover { background-color:rgba(255,255,255,0.02); }
.student-profile-cell { display:flex; align-items:center; gap:0.75rem; }
.avatar-placeholder {
    width:32px; height:32px; border-radius:50%;
    background:linear-gradient(135deg,#4f46e5,#06b6d4); color:#fff;
    display:flex; justify-content:center; align-items:center;
    font-size:0.75rem; font-weight:600;
    box-shadow:0 4px 10px rgba(79,70,229,0.3);
}
.student-name { font-weight:500; color:#fff; }
.course-tag {
    display:inline-block; padding:0.25rem 0.75rem;
    background:rgba(6,182,212,0.1); border:1px solid rgba(6,182,212,0.2);
    color:#06b6d4; border-radius:8px; font-size:0.8rem; font-weight:500;
}
.date-text { color:rgba(255,255,255,0.5); font-size:0.85rem; }
.action-btn {
    display:inline-flex; align-items:center; gap:0.4rem;
    padding:0.4rem 0.8rem; border-radius:8px;
    font-size:0.85rem; font-weight:500; text-decoration:none;
    transition:all 0.2s ease;
}
.edit-btn {
    background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.08);
    color:rgba(255,255,255,0.7);
}
.edit-btn:hover {
    background:#fff; color:#0f0f16; border-color:#fff;
    transform:translateY(-1px);
}
.id-popup-trigger {
    background:rgba(79,70,229,0.18);
    border:1px solid rgba(99,102,241,0.4);
    color:#a5b4fc;
    border-radius:7px;
    padding:0.32rem 0.65rem;
    font-size:0.78rem;
    font-weight:600;
    cursor:pointer;
    transition:all 0.2s ease;
}
.id-popup-trigger:hover {
    background:rgba(79,70,229,0.35);
    color:#fff;
}
.text-right { text-align:right; }
.image { border-radius:19px; width:45px; height:45px; object-fit:cover; }
.btn-delete { background:transparent; border:none; color:#ef4444; cursor:pointer; }
.filter-bar {
    display:flex; gap:1rem; margin-bottom:1rem;
}
.filter-bar input, .filter-bar select {
    padding:0.6rem 1rem; border-radius:8px;
    border:1px solid rgba(255,255,255,0.2);
    background:rgba(255,255,255,0.05); color:#fff;
    font-size:0.9rem; outline:none; transition:all 0.2s ease;
}
.filter-bar input:focus, .filter-bar select:focus {
    border-color:#4f46e5; box-shadow:0 0 8px rgba(79,70,229,0.4);
}
.flash-success {
    background: rgba(16, 185, 129, 0.14);
    border: 1px solid rgba(16, 185, 129, 0.4);
    color: #34d399;
    padding: 0.75rem 1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-size: 0.88rem;
    font-weight: 600;
}

/* ID Details Pop-up Modal */
.student-id-modal-backdrop {
    display:none;
    position:fixed;
    inset:0;
    background:rgba(2, 6, 23, 0.72);
    backdrop-filter:blur(4px);
    z-index:2000;
    align-items:center;
    justify-content:center;
    padding:1rem;
}
.student-id-modal-backdrop.open {
    display:flex;
}
.student-id-modal-box {
    width:100%;
    max-width:400px;
    background:#141829;
    color:#f8fafc;
    border:1px solid rgba(255,255,255,0.14);
    border-radius:14px;
    padding:1.35rem 1.5rem;
    box-shadow:0 20px 45px rgba(0,0,0,0.45);
}
.student-id-modal-title {
    margin:0 0 0.25rem 0;
    font-size:1.1rem;
    font-weight:700;
}
.student-id-modal-sub {
    margin:0 0 1rem 0;
    font-size:0.82rem;
    color:#94a3b8;
}
.id-display-box {
    background:rgba(16, 185, 129, 0.12);
    border:1px solid rgba(16, 185, 129, 0.35);
    border-radius:10px;
    padding:0.85rem 1rem;
    text-align:center;
    margin-bottom:1rem;
}
.id-display-label {
    font-size:0.72rem;
    text-transform:uppercase;
    letter-spacing:0.06em;
    color:#6ee7b7;
    font-weight:700;
}
.id-display-code {
    font-family:monospace;
    font-size:1.25rem;
    font-weight:800;
    color:#ffffff;
    margin-top:0.25rem;
    word-break:break-all;
}
.id-meta-row {
    display:flex;
    justify-content:space-between;
    font-size:0.84rem;
    padding:0.35rem 0;
    border-bottom:1px solid rgba(255,255,255,0.06);
}
.id-modal-actions {
    display:flex;
    flex-wrap:wrap;
    gap:0.6rem;
    margin-top:1.1rem;
    justify-content:space-between;
}
.modal-back-btn {
    background:transparent;
    color:#f8fafc;
    border:1px solid rgba(255,255,255,0.2);
    border-radius:8px;
    padding:0.55rem 0.95rem;
    font-size:0.84rem;
    font-weight:700;
    cursor:pointer;
}
.modal-copy-btn {
    background:#1d70b8;
    color:#ffffff;
    border:none;
    border-radius:8px;
    padding:0.55rem 0.95rem;
    font-size:0.84rem;
    font-weight:700;
    cursor:pointer;
}
.modal-card-link {
    background:#0f766e;
    color:#ffffff;
    text-decoration:none;
    border-radius:8px;
    padding:0.55rem 0.95rem;
    font-size:0.84rem;
    font-weight:700;
}

/* Floating Flippable Printable ID Card Overlay */
.card-overlay-backdrop {
    display:none;
    position:fixed;
    inset:0;
    background:rgba(2, 6, 23, 0.78);
    backdrop-filter:blur(5px);
    z-index:2500;
    align-items:center;
    justify-content:center;
    padding:1rem;
}
.card-overlay-backdrop.open {
    display:flex;
}
.card-overlay-panel {
    background:#111827;
    color:#f8fafc;
    border:1px solid rgba(255,255,255,0.15);
    border-radius:16px;
    padding:1.35rem 1.5rem;
    width:100%;
    max-width:490px;
    box-shadow:0 24px 55px rgba(0,0,0,0.55);
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:1rem;
}
.card-overlay-top {
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:0.5rem;
}
.card-overlay-top h3 {
    margin:0;
    font-size:1.05rem;
    font-weight:700;
}
.overlay-actions {
    display:flex;
    flex-wrap:wrap;
    gap:0.6rem;
    justify-content:center;
    width:100%;
}
.ov-btn {
    border:none;
    border-radius:8px;
    padding:0.55rem 0.95rem;
    font-size:0.84rem;
    font-weight:700;
    cursor:pointer;
}
.ov-btn-flip {
    background:#1d70b8;
    color:#ffffff;
}
.ov-btn-print {
    background:#0f766e;
    color:#ffffff;
}
.ov-btn-close {
    background:transparent;
    color:#f8fafc;
    border:1px solid rgba(255,255,255,0.22);
}
.ov-scene {
    width:420px;
    max-width:100%;
    height:255px;
    perspective:1100px;
    cursor:pointer;
}
.ov-3d {
    width:100%;
    height:100%;
    position:relative;
    transform-style:preserve-3d;
    transition:transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
}
.ov-scene.is-flipped .ov-3d {
    transform:rotateY(180deg);
}
.ov-face {
    position:absolute;
    inset:0;
    backface-visibility:hidden;
    -webkit-backface-visibility:hidden;
    border-radius:14px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.16);
}
.ov-front {
    background:linear-gradient(135deg, #16233b 0%, #0b1324 100%);
    color:#ffffff;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    padding:0.95rem 1.15rem;
}
.ov-front-head {
    display:flex;
    align-items:center;
    gap:0.6rem;
    border-bottom:1px solid rgba(255,255,255,0.16);
    padding-bottom:0.55rem;
}
.ov-badge {
    width:36px;
    height:36px;
    border-radius:8px;
    object-fit:cover;
    background:#ffffff;
}
.ov-front-body {
    display:flex;
    align-items:center;
    gap:0.9rem;
    margin:0.45rem 0;
}
.ov-photo {
    width:76px;
    height:88px;
    border-radius:9px;
    object-fit:cover;
    border:2px solid rgba(255,255,255,0.4);
    background:#1e293b;
    flex-shrink:0;
}
.ov-photo-fallback {
    width:76px;
    height:88px;
    border-radius:9px;
    border:2px dashed rgba(255,255,255,0.35);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.4rem;
    font-weight:800;
    flex-shrink:0;
}
.ov-details {
    flex:1;
    min-width:0;
    font-size:0.78rem;
    line-height:1.45;
}
.ov-student-name {
    font-size:1rem;
    font-weight:800;
    margin-bottom:0.2rem;
}
.ov-front-foot {
    display:flex;
    justify-content:space-between;
    font-size:0.7rem;
    color:#cbd5e1;
    border-top:1px solid rgba(255,255,255,0.14);
    padding-top:0.4rem;
}
.ov-back {
    background:linear-gradient(160deg, #f8fafc 0%, #e2e8f0 100%);
    color:#0f172a;
    transform:rotateY(180deg);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    padding:0.95rem 1.15rem;
}
.ov-stripe {
    height:24px;
    background:#0f172a;
    margin:0 -1.15rem 0.55rem -1.15rem;
}
.ov-return-box {
    background:#fef3c7;
    border:1px solid #f59e0b;
    color:#78350f;
    border-radius:8px;
    padding:0.5rem 0.7rem;
    font-size:0.78rem;
    font-weight:700;
    text-align:center;
}
.ov-back-foot {
    display:flex;
    justify-content:space-between;
    font-size:0.7rem;
    color:#475569;
    border-top:1px solid #cbd5e1;
    padding-top:0.35rem;
}
@media print {
    body * {
        visibility:hidden !important;
    }
    #studentCardOverlay.open,
    #studentCardOverlay.open * {
        visibility:visible !important;
    }
    #studentCardOverlay.open {
        position:static !important;
        background:#ffffff !important;
        padding:0 !important;
    }
    .card-overlay-top,
    .overlay-actions {
        display:none !important;
    }
    .card-overlay-panel {
        box-shadow:none !important;
        border:none !important;
        background:#ffffff !important;
        padding:0 !important;
    }
    .ov-scene,
    .ov-3d {
        transform:none !important;
        perspective:none !important;
        height:auto !important;
        display:flex !important;
        flex-direction:column !important;
        gap:12px !important;
    }
    .ov-face,
    .ov-back {
        position:relative !important;
        transform:none !important;
        backface-visibility:visible !important;
        -webkit-backface-visibility:visible !important;
        width:85.6mm !important;
        height:54mm !important;
        border:1px solid #334155 !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }
}
</style>

@php
    $badgePath = $school?->badge_path;
    $hasBadge = $badgePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($badgePath);
    $badgeUrl = $hasBadge ? asset('storage/' . $badgePath) : asset('images/default-badge.png');
    $autoPopupCard = session('popup_student_card');
@endphp

<div class="table-container">
    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <div class="table-header">
        <div>
            <h2>Registered Students At {{ $school->schoolname ?? $school->school_name }}</h2>
            <p class="table-subtitle">Manage active student accounts and course allocations</p>
        </div>
        <div class="table-badge-total">
            Total: <span>{{ $student->count() }}</span>
        </div>
    </div>

    <div class="filter-bar">
        <input type="text" id="searchInput" placeholder="Search by name...">
        <select id="courseFilter">
            <option value="">Filter by course</option>
            @foreach($courses as $course)
                <option value="{{ $course->course_name }}">{{ $course->course_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Student Photo</th>
                    <th>Student Name</th>
                    <th>Assigned Course</th>
                    <th>Student ID</th>
                    <th>Registration Date</th>
                    <th class="text-right">Actions</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($student as $studentRow)
                @php
                    $cardNumber = $studentRow->idCard?->card_number
                        ?? $studentRow->id_number
                        ?? ('STU-' . str_pad((string) $studentRow->id, 4, '0', STR_PAD_LEFT));
                    $courseLabel = $studentRow->course?->course_name ?? 'Unassigned';
                    $photoUrl = $studentRow->image_path ? asset('storage/' . $studentRow->image_path) : '';
                    $cardUrl = \Illuminate\Support\Facades\Route::has('students.card')
                        ? route('students.card', $studentRow)
                        : '';
                @endphp
                <tr>
                    <td><img src="{{ asset('storage/' . $studentRow->image_path) }}" class="image" alt="{{ $studentRow->name }}"></td>
                    <td>
                        <div class="student-profile-cell">
                            <div class="avatar-placeholder">{{ strtoupper(substr($studentRow->name, 0, 2)) }}</div>
                            <span class="student-name">{{ $studentRow->name }}</span>
                        </div>
                    </td>
                    <td><span class="course-tag">{{ $courseLabel }}</span></td>
                    <td>
                        <button
                            type="button"
                            class="id-popup-trigger"
                            data-id="{{ $studentRow->id }}"
                            data-name="{{ e($studentRow->name) }}"
                            data-course="{{ e($courseLabel) }}"
                            data-term="{{ e($studentRow->term ?? $studentRow->admission_term ?? 'Current') }}"
                            data-photo="{{ e($photoUrl) }}"
                            data-card="{{ e($cardNumber) }}"
                            data-status="{{ e(strtoupper($studentRow->idCard?->status ?? 'ACTIVE')) }}"
                            data-issued="{{ e(optional($studentRow->idCard?->issued_at)->format('M d, Y') ?? '') }}"
                            data-card-url="{{ e($cardUrl) }}"
                            onclick="openStudentIdPopup(this)"
                        >
                            View ID
                        </button>
                    </td>
                    <td><span class="date-text">{{ $studentRow->created_at ?? 'No Date' }}</span></td>
                    <td class="text-right">
                        <a href="/{{ $studentRow->id }}/student/edit" class="action-btn edit-btn"><i class="fas fa-edit"></i> Edit</a>
                    </td>
                    <td class="action-buttons">
                        <form action="/{{ $studentRow->id }}/student/delete" method="POST" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" title="Delete">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="studentIdPopup" class="student-id-modal-backdrop" onclick="if (event.target === this) closeStudentIdPopup()">
    <div class="student-id-modal-box">
        <h3 class="student-id-modal-title">Student ID Details</h3>
        <p class="student-id-modal-sub">Library &amp; school identification reference</p>

        <div class="id-display-box">
            <div class="id-display-label">ID Card Number</div>
            <div id="popupIdNumber" class="id-display-code">-</div>
        </div>

        <div class="id-meta-row">
            <span>Student:</span>
            <strong id="popupStudentName">-</strong>
        </div>
        <div class="id-meta-row">
            <span>Course / Class:</span>
            <strong id="popupStudentCourse">-</strong>
        </div>

        <div class="id-modal-actions">
            <button type="button" id="popupBackBtn" class="modal-back-btn" onclick="closeStudentIdPopup()">Back</button>
            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                <button type="button" id="popupCopyBtn" class="modal-copy-btn">Copy ID</button>
                <button type="button" id="popupPreviewCardBtn" class="modal-card-link">Printable Card</button>
            </div>
        </div>
    </div>
</div>

<!-- Floating Flippable Printable ID Card Overlay -->
<div id="studentCardOverlay" class="card-overlay-backdrop" onclick="if (event.target === this) closeCardOverlay()">
    <div class="card-overlay-panel">
        <div class="card-overlay-top">
            <h3>Student ID Card</h3>
            <button type="button" class="ov-btn ov-btn-close" onclick="closeCardOverlay()">Back</button>
        </div>

        <div id="ovCardScene" class="ov-scene" tabindex="0" title="Click to flip Front / Back">
            <div class="ov-3d">
                <div class="ov-face ov-front">
                    <div class="ov-front-head">
                        <img src="{{ $badgeUrl }}" alt="Badge" class="ov-badge">
                        <div>
                            <div style="font-size:0.88rem; font-weight:800;">{{ $school?->school_name ?? $school?->schoolname ?? 'School' }}</div>
                            <div style="font-size:0.65rem; color:#93c5fd; text-transform:uppercase; font-weight:700;">Student Identity Card</div>
                        </div>
                    </div>

                    <div class="ov-front-body">
                        <img id="ovPhotoImg" src="" alt="Student" class="ov-photo" style="display:none;">
                        <div id="ovPhotoFallback" class="ov-photo-fallback">ST</div>

                        <div class="ov-details">
                            <div id="ovName" class="ov-student-name">-</div>
                            <div><strong>ID No:</strong> <span id="ovCardNumber">-</span></div>
                            <div><strong>Course / Class:</strong> <span id="ovCourse">-</span></div>
                            <div><strong>Term:</strong> <span id="ovTerm">-</span></div>
                        </div>
                    </div>

                    <div class="ov-front-foot">
                        <span id="ovStatus">ACTIVE</span>
                        <span id="ovIssued"></span>
                    </div>
                </div>

                <div class="ov-face ov-back">
                    <div>
                        <div class="ov-stripe"></div>
                        <div style="font-size:0.78rem; line-height:1.4; color:#1e293b;">
                            <strong>{{ $school?->school_name ?? $school?->schoolname ?? 'School' }}</strong><br>
                            @if(!empty($school?->address))
                                {{ $school->address }}<br>
                            @endif
                            @if(!empty($school?->phone))
                                Tel: {{ $school->phone }}
                            @endif
                            @if(!empty($school?->email))
                                &bull; {{ $school->email }}
                            @endif
                        </div>
                    </div>

                    <div class="ov-return-box">
                        Return to the above address if found.
                    </div>

                    <div class="ov-back-foot">
                        <span id="ovBackCard">-</span>
                        <span id="ovBackStudentId">-</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="overlay-actions">
            <button type="button" id="ovFlipBtn" class="ov-btn ov-btn-flip">Flip Card</button>
            <button type="button" id="ovPrintBtn" class="ov-btn ov-btn-print">Print ID Card</button>
            <button type="button" class="ov-btn ov-btn-close" onclick="closeCardOverlay()">Back to Page</button>
        </div>
    </div>
</div>

<script>
let currentPopupIdValue = '';
let currentSelectedStudentData = null;

function openCardOverlayFromData(data) {
    if (!data) return;

    const overlay = document.getElementById('studentCardOverlay');
    const scene = document.getElementById('ovCardScene');
    const photoImg = document.getElementById('ovPhotoImg');
    const photoFallback = document.getElementById('ovPhotoFallback');

    scene?.classList.remove('is-flipped');

    document.getElementById('ovName').textContent = data.name || '-';
    document.getElementById('ovCardNumber').textContent = data.card_number || '-';
    document.getElementById('ovCourse').textContent = data.course || 'General';
    document.getElementById('ovTerm').textContent = data.term || 'Current';
    document.getElementById('ovStatus').textContent = 'STATUS: ' + (data.status || 'ACTIVE');
    document.getElementById('ovIssued').textContent = data.issued_at ? ('ISSUED: ' + data.issued_at) : '';
    document.getElementById('ovBackCard').textContent = 'Card: ' + (data.card_number || '-');
    document.getElementById('ovBackStudentId').textContent = data.id ? ('Student #' + data.id) : '';

    const initial = (data.name || 'S').trim().charAt(0).toUpperCase() || 'S';
    if (photoFallback) photoFallback.textContent = initial;

    if (data.photo && photoImg && photoFallback) {
        photoImg.src = data.photo;
        photoImg.style.display = 'block';
        photoFallback.style.display = 'none';
    } else if (photoImg && photoFallback) {
        photoImg.removeAttribute('src');
        photoImg.style.display = 'none';
        photoFallback.style.display = 'flex';
    }

    overlay?.classList.add('open');
}

function closeCardOverlay() {
    document.getElementById('studentCardOverlay')?.classList.remove('open');
}

function openStudentIdPopup(btn) {
    const modal = document.getElementById('studentIdPopup');
    const idEl = document.getElementById('popupIdNumber');
    const nameEl = document.getElementById('popupStudentName');
    const courseEl = document.getElementById('popupStudentCourse');
    const copyBtn = document.getElementById('popupCopyBtn');

    if (!modal || !idEl || !nameEl || !courseEl) return;

    currentSelectedStudentData = {
        id: btn.dataset.id || '',
        name: btn.dataset.name || '',
        course: btn.dataset.course || '',
        term: btn.dataset.term || '',
        photo: btn.dataset.photo || '',
        card_number: btn.dataset.card || '',
        status: btn.dataset.status || 'ACTIVE',
        issued_at: btn.dataset.issued || ''
    };

    currentPopupIdValue = currentSelectedStudentData.card_number;
    idEl.textContent = currentPopupIdValue;
    nameEl.textContent = currentSelectedStudentData.name || '-';
    courseEl.textContent = currentSelectedStudentData.course || '-';

    if (copyBtn) {
        copyBtn.textContent = 'Copy ID';
    }

    modal.classList.add('open');
}

function closeStudentIdPopup() {
    document.getElementById('studentIdPopup')?.classList.remove('open');
}

document.addEventListener('DOMContentLoaded', () => {
    const copyBtn = document.getElementById('popupCopyBtn');
    const previewCardBtn = document.getElementById('popupPreviewCardBtn');
    const scene = document.getElementById('ovCardScene');
    const flipBtn = document.getElementById('ovFlipBtn');
    const printBtn = document.getElementById('ovPrintBtn');

    copyBtn?.addEventListener('click', () => {
        if (!currentPopupIdValue) return;
        if (navigator.clipboard) {
            navigator.clipboard.writeText(currentPopupIdValue).catch(() => {});
        }
        copyBtn.textContent = 'Copied!';
    });

    previewCardBtn?.addEventListener('click', () => {
        closeStudentIdPopup();
        openCardOverlayFromData(currentSelectedStudentData);
    });

    const toggleFlip = () => scene?.classList.toggle('is-flipped');
    flipBtn?.addEventListener('click', toggleFlip);
    scene?.addEventListener('click', toggleFlip);
    printBtn?.addEventListener('click', () => window.print());

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeStudentIdPopup();
            closeCardOverlay();
        }
    });

    @if($autoPopupCard)
        openCardOverlayFromData(@json($autoPopupCard));
    @endif
});

document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('.custom-table tbody tr').forEach(row => {
        let name = row.querySelector('.student-name').textContent.toLowerCase();
        row.style.display = name.includes(filter) ? '' : 'none';
    });
});
document.getElementById('courseFilter').addEventListener('change', function() {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('.custom-table tbody tr').forEach(row => {
        let course = row.querySelector('.course-tag').textContent.toLowerCase();
        row.style.display = filter === "" || course.includes(filter) ? '' : 'none';
    });
});
</script>
</x-layout>