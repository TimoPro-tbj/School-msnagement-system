<x-layout>
<style>
.table-container {
    background: rgba(15, 15, 22, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.06);
    border-radius: 20px;
    padding: 1.75rem;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
    margin-top: 2rem;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

.table-header h2 {
    font-size: 1.3rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
}

.table-subtitle {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.45);
    margin: 0.25rem 0 0 0;
}

.table-badge-total {
    background: rgba(79, 70, 229, 0.14);
    border: 1px solid rgba(79, 70, 229, 0.28);
    padding: 0.5rem 1rem;
    border-radius: 30px;
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.85rem;
    font-weight: 600;
}

.table-badge-total span {
    color: #818cf8;
    font-weight: 700;
}

.table-responsive {
    overflow-x: auto;
}

.custom-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.custom-table th {
    padding: 1rem;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: rgba(255, 255, 255, 0.45);
    font-weight: 600;
    border-bottom: 2px solid rgba(255, 255, 255, 0.06);
}

.custom-table td {
    padding: 1.05rem 1rem;
    color: rgba(255, 255, 255, 0.88);
    font-size: 0.92rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.04);
    vertical-align: middle;
}

.custom-table tbody tr:hover {
    background-color: rgba(255, 255, 255, 0.025);
}

.teacher-profile-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.avatar-placeholder {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4f46e5, #06b6d4);
    color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 0.76rem;
    font-weight: 700;
}

.teacher-name {
    font-weight: 600;
    color: #ffffff;
}

.staff-id-chip {
    display: inline-block;
    padding: 0.25rem 0.6rem;
    border-radius: 7px;
    font-family: monospace;
    font-size: 0.8rem;
    font-weight: 700;
    color: #34d399;
    background: rgba(16, 185, 129, 0.12);
    border: 1px solid rgba(16, 185, 129, 0.28);
}

.course-tag {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: rgba(6, 182, 212, 0.12);
    border: 1px solid rgba(6, 182, 212, 0.24);
    color: #22d3ee;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
}

.date-text {
    color: rgba(255, 255, 255, 0.55);
    font-size: 0.84rem;
}

.view-card-btn {
    background: rgba(59, 130, 246, 0.18);
    border: 1px solid rgba(96, 165, 250, 0.4);
    color: #93c5fd;
    border-radius: 8px;
    padding: 0.38rem 0.72rem;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.view-card-btn:hover {
    background: #2563eb;
    color: #ffffff;
    border-color: #2563eb;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.38rem 0.72rem;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.85);
}

.action-btn:hover {
    background: #ffffff;
    color: #0f172a;
}

.text-right {
    text-align: right;
}

.image {
    border-radius: 12px;
    width: 44px;
    height: 44px;
    object-fit: cover;
}

.btn-delete {
    background: transparent;
    border: none;
    color: #f87171;
    cursor: pointer;
    font-size: 0.9rem;
    padding: 0.25rem 0.4rem;
}

.filter-bar {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.filter-bar input,
.filter-bar select {
    padding: 0.6rem 1rem;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    background: rgba(255, 255, 255, 0.05);
    color: #fff;
    font-size: 0.9rem;
    outline: none;
}

/* Staff ID Card Pop-Up Overlay */
.staff-card-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(2, 6, 23, 0.78);
    backdrop-filter: blur(5px);
    z-index: 2600;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

.staff-card-backdrop.open {
    display: flex;
}

.staff-card-modal {
    width: 100%;
    max-width: 495px;
    background: #111827;
    color: #f8fafc;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 16px;
    padding: 1.35rem 1.5rem;
    box-shadow: 0 24px 55px rgba(0, 0, 0, 0.55);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.staff-modal-head {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.staff-modal-head h3 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
}

.staff-scene {
    width: 420px;
    max-width: 100%;
    height: 255px;
    perspective: 1100px;
    cursor: pointer;
}

.staff-3d {
    width: 100%;
    height: 100%;
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
}

.staff-scene.is-flipped .staff-3d {
    transform: rotateY(180deg);
}

.staff-face {
    position: absolute;
    inset: 0;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.16);
}

.staff-front {
    background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
    color: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 0.95rem 1.15rem;
}

.staff-front-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.6rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.16);
    padding-bottom: 0.55rem;
}

.staff-badge {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    object-fit: cover;
    background: #ffffff;
}

.staff-front-body {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    margin: 0.45rem 0;
}

.staff-photo {
    width: 76px;
    height: 88px;
    border-radius: 9px;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.42);
    background: #1e293b;
    flex-shrink: 0;
}

.staff-photo-fallback {
    width: 76px;
    height: 88px;
    border-radius: 9px;
    border: 2px dashed rgba(255, 255, 255, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    font-weight: 800;
    flex-shrink: 0;
}

.staff-details {
    flex: 1;
    min-width: 0;
    font-size: 0.79rem;
    line-height: 1.48;
}

.staff-card-name {
    font-size: 1rem;
    font-weight: 800;
    margin-bottom: 0.2rem;
}

.staff-front-foot {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: #cbd5e1;
    border-top: 1px solid rgba(255, 255, 255, 0.14);
    padding-top: 0.4rem;
}

.staff-back {
    background: linear-gradient(160deg, #f8fafc 0%, #e2e8f0 100%);
    color: #0f172a;
    transform: rotateY(180deg);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 0.95rem 1.15rem;
}

.staff-stripe {
    height: 24px;
    background: #0f172a;
    margin: 0 -1.15rem 0.55rem -1.15rem;
}

.staff-return-notice {
    background: #fef3c7;
    border: 1px solid #f59e0b;
    color: #78350f;
    border-radius: 8px;
    padding: 0.5rem 0.7rem;
    font-size: 0.78rem;
    font-weight: 700;
    text-align: center;
}

.staff-back-foot {
    display: flex;
    justify-content: space-between;
    font-size: 0.7rem;
    color: #475569;
    border-top: 1px solid #cbd5e1;
    padding-top: 0.35rem;
}

.staff-modal-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.6rem;
    justify-content: center;
    width: 100%;
}

.stf-btn {
    border: none;
    border-radius: 8px;
    padding: 0.55rem 0.95rem;
    font-size: 0.84rem;
    font-weight: 700;
    cursor: pointer;
}

.stf-btn-flip {
    background: #1d70b8;
    color: #ffffff;
}

.stf-btn-print {
    background: #0f766e;
    color: #ffffff;
}

.stf-btn-close {
    background: transparent;
    color: #f8fafc;
    border: 1px solid rgba(255, 255, 255, 0.22);
}

@media print {
    body * {
        visibility: hidden !important;
    }
    #staffIdCardOverlay.open,
    #staffIdCardOverlay.open * {
        visibility: visible !important;
    }
    #staffIdCardOverlay.open {
        position: static !important;
        background: #ffffff !important;
        padding: 0 !important;
    }
    .staff-modal-head,
    .staff-modal-actions {
        display: none !important;
    }
    .staff-card-modal {
        box-shadow: none !important;
        border: none !important;
        background: #ffffff !important;
        padding: 0 !important;
    }
    .staff-scene,
    .staff-3d {
        transform: none !important;
        perspective: none !important;
        height: auto !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
    }
    .staff-face,
    .staff-back {
        position: relative !important;
        transform: none !important;
        backface-visibility: visible !important;
        -webkit-backface-visibility: visible !important;
        width: 85.6mm !important;
        height: 54mm !important;
        border: 1px solid #334155 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>

@php
    $badgePath = $school?->badge_path;
    $hasBadge = $badgePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($badgePath);
    $badgeUrl = $hasBadge ? asset('storage/' . $badgePath) : asset('images/default-badge.png');
    $schoolCodeDisplay = $school?->school_code ?? $school?->code ?? ('SCH-' . $school?->id);
@endphp

<div class="table-container">
    <div class="table-header">
        <div>
            <h2>Registered Teachers At {{ $school->schoolname ?? $school->school_name }}</h2>
            <p class="table-subtitle">Manage active teacher accounts, staff IDs, and course allocations</p>
        </div>
        <div class="table-badge-total">
            Total: <span>{{ $teacher->count() }}</span>
        </div>
    </div>

    <div class="filter-bar">
        <input type="text" id="searchInput" placeholder="Search by name or staff ID...">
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
                    <th>Teacher</th>
                    <th>Staff ID</th>
                    <th>Assigned Course</th>
                    <th>Registered</th>
                    <th class="text-right">ID Card &amp; Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teacher as $t)
                @php
                    $staffIdValue = $t->staff_id ?? ('STF-' . $t->school_id . '-' . str_pad((string) $t->id, 4, '0', STR_PAD_LEFT));
                    $photoUrl = $t->image_path ? asset('storage/' . $t->image_path) : '';
                    $courseLabel = $t->course?->course_name ?? (is_string($t->course) ? $t->course : 'Unassigned');
                @endphp
                <tr>
                    <td>
                        <div class="teacher-profile-cell">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" class="image" alt="Photo of {{ $t->teacher_name }}">
                            @else
                                <div class="avatar-placeholder">
                                    {{ strtoupper(substr($t->teacher_name, 0, 2)) }}
                                </div>
                            @endif
                            <span class="teacher-name">{{ $t->teacher_name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="staff-id-chip">{{ $staffIdValue }}</span>
                    </td>
                    <td>
                        <span class="course-tag">{{ $courseLabel }}</span>
                    </td>
                    <td>
                        <span class="date-text">{{ $t->created_at ? $t->created_at->format('M d, Y') : 'No Date' }}</span>
                    </td>
                    <td class="text-right">
                        <button
                            type="button"
                            class="view-card-btn"
                            data-id="{{ $t->id }}"
                            data-name="{{ e($t->teacher_name) }}"
                            data-staff-id="{{ e($staffIdValue) }}"
                            data-school-code="{{ e($schoolCodeDisplay) }}"
                            data-course="{{ e($courseLabel) }}"
                            data-email="{{ e($t->user?->email ?? '') }}"
                            data-photo="{{ e($photoUrl) }}"
                            data-joined="{{ e($t->created_at ? $t->created_at->format('M d, Y') : now()->format('M d, Y')) }}"
                            onclick="openStaffCardPopup(this)"
                        >
                            View ID Card
                        </button>

                        <a href="/{{ $t->id }}/teacher/edit" class="action-btn">
                            Edit
                        </a>

                        <form action="/{{ $t->id }}/teacher/delete" method="POST" onsubmit="return confirm('Are you sure?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" title="Delete">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="staffIdCardOverlay" class="staff-card-backdrop" onclick="if (event.target === this) closeStaffCardPopup()">
    <div class="staff-card-modal">
        <div class="staff-modal-head">
            <h3>Teacher Staff ID Card</h3>
            <button type="button" class="stf-btn stf-btn-close" onclick="closeStaffCardPopup()">Back</button>
        </div>

        <div id="staffCardScene" class="staff-scene" tabindex="0" title="Click to flip Front / Back">
            <div class="staff-3d">
                <div class="staff-face staff-front">
                    <div class="staff-front-top">
                        <div style="display:flex; align-items:center; gap:0.6rem;">
                            <img src="{{ $badgeUrl }}" alt="School Badge" class="staff-badge">
                            <div>
                                <div style="font-size:0.88rem; font-weight:800;">{{ $school?->school_name ?? $school?->schoolname ?? 'School' }}</div>
                                <div style="font-size:0.64rem; color:#93c5fd; text-transform:uppercase; font-weight:700;">Official Teaching Staff ID</div>
                            </div>
                        </div>
                        <span style="font-size:0.7rem; font-family:monospace; color:#6ee7b7; font-weight:700;" id="stfSchoolCodeTag"></span>
                    </div>

                    <div class="staff-front-body">
                        <img id="stfPhotoImg" src="" alt="Teacher" class="staff-photo" style="display:none;">
                        <div id="stfPhotoFallback" class="staff-photo-fallback">TF</div>

                        <div class="staff-details">
                            <div id="stfName" class="staff-card-name">-</div>
                            <div><strong>Staff ID:</strong> <span id="stfIdCode" style="font-family:monospace; color:#6ee7b7; font-weight:700;">-</span></div>
                            <div><strong>Course:</strong> <span id="stfCourse">-</span></div>
                            <div id="stfEmailRow"><strong>Email:</strong> <span id="stfEmail">-</span></div>
                        </div>
                    </div>

                    <div class="staff-front-foot">
                        <span>ROLE: TEACHING STAFF</span>
                        <span id="stfJoined"></span>
                    </div>
                </div>

                <div class="staff-face staff-back">
                    <div>
                        <div class="staff-stripe"></div>
                        <div style="font-size:0.78rem; line-height:1.42; color:#1e293b;">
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

                    <div class="staff-return-notice">
                        Return to the above address if found.
                    </div>

                    <div class="staff-back-foot">
                        <span id="stfBackId">-</span>
                        <span id="stfBackCode">-</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="staff-modal-actions">
            <button type="button" id="stfFlipBtn" class="stf-btn stf-btn-flip">Flip Card</button>
            <button type="button" id="stfPrintBtn" class="stf-btn stf-btn-print">Print ID Card</button>
            <button type="button" class="stf-btn stf-btn-close" onclick="closeStaffCardPopup()">Back to Table</button>
        </div>
    </div>
</div>

<script>
function openStaffCardPopup(btn) {
    const overlay = document.getElementById('staffIdCardOverlay');
    const scene = document.getElementById('staffCardScene');
    const photoImg = document.getElementById('stfPhotoImg');
    const photoFallback = document.getElementById('stfPhotoFallback');
    const emailRow = document.getElementById('stfEmailRow');

    scene?.classList.remove('is-flipped');

    const name = btn.dataset.name || '-';
    const staffId = btn.dataset.staffId || '-';
    const schoolCode = btn.dataset.schoolCode || '';
    const course = btn.dataset.course || 'Unassigned';
    const email = btn.dataset.email || '';
    const photo = btn.dataset.photo || '';
    const joined = btn.dataset.joined || '';

    document.getElementById('stfName').textContent = name;
    document.getElementById('stfIdCode').textContent = staffId;
    document.getElementById('stfCourse').textContent = course;
    document.getElementById('stfJoined').textContent = joined ? ('SINCE: ' + joined) : '';
    document.getElementById('stfSchoolCodeTag').textContent = schoolCode ? ('CODE: ' + schoolCode) : '';
    document.getElementById('stfBackId').textContent = 'Staff ID: ' + staffId;
    document.getElementById('stfBackCode').textContent = schoolCode ? ('School Code: ' + schoolCode) : '';

    if (email) {
        document.getElementById('stfEmail').textContent = email;
        if (emailRow) emailRow.style.display = 'block';
    } else if (emailRow) {
        emailRow.style.display = 'none';
    }

    const initial = name.trim().charAt(0).toUpperCase() || 'T';
    if (photoFallback) photoFallback.textContent = initial;

    if (photo && photoImg && photoFallback) {
        photoImg.src = photo;
        photoImg.style.display = 'block';
        photoFallback.style.display = 'none';
    } else if (photoImg && photoFallback) {
        photoImg.removeAttribute('src');
        photoImg.style.display = 'none';
        photoFallback.style.display = 'flex';
    }

    overlay?.classList.add('open');
}

function closeStaffCardPopup() {
    document.getElementById('staffIdCardOverlay')?.classList.remove('open');
}

document.addEventListener('DOMContentLoaded', () => {
    const scene = document.getElementById('staffCardScene');
    const flipBtn = document.getElementById('stfFlipBtn');
    const printBtn = document.getElementById('stfPrintBtn');

    const toggleFlip = () => scene?.classList.toggle('is-flipped');

    flipBtn?.addEventListener('click', toggleFlip);
    scene?.addEventListener('click', toggleFlip);
    printBtn?.addEventListener('click', () => window.print());

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeStaffCardPopup();
    });

    const searchInput = document.getElementById('searchInput');
    const courseFilter = document.getElementById('courseFilter');
    const rows = document.querySelectorAll('.custom-table tbody tr');

    function filterTable() {
        const nameFilter = (searchInput?.value || '').toLowerCase();
        const courseFilterValue = (courseFilter?.value || '').toLowerCase();

        rows.forEach(row => {
            const name = (row.querySelector('.teacher-name')?.textContent || '').toLowerCase();
            const staffId = (row.querySelector('.staff-id-chip')?.textContent || '').toLowerCase();
            const course = (row.querySelector('.course-tag')?.textContent || '').toLowerCase();

            const matchesName = name.includes(nameFilter) || staffId.includes(nameFilter);
            const matchesCourse = courseFilterValue === '' || course.includes(courseFilterValue);

            row.style.display = (matchesName && matchesCourse) ? '' : 'none';
        });
    }

    searchInput?.addEventListener('keyup', filterTable);
    courseFilter?.addEventListener('change', filterTable);
});
</script>
</x-layout>