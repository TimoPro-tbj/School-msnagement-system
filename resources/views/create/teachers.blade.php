<style>
  .teacher-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(255, 255, 255, 0.58);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    padding: 1.5rem;
    overflow-y: auto;
    box-sizing: border-box;
  }

  #teacher-popup:target,
  .teacher-modal-backdrop.is-open {
    display: flex;
  }

  .teacher-modal-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    width: 100%;
    max-width: 740px;
    padding: 2rem 2.25rem;
    position: relative;
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.14);
    color: #0f172a;
    box-sizing: border-box;
    max-height: 90vh;
    overflow-y: auto;
  }

  .teacher-modal-close {
    position: absolute;
    top: 1.25rem;
    right: 1.25rem;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #475569;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    font-weight: 700;
  }

  .teacher-modal-close:hover {
    background: #e2e8f0;
    color: #0f172a;
  }

  .teacher-grid-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem 1.25rem;
  }

  .teacher-grid-form h2,
  .teacher-grid-form h3,
  .teacher-span-2,
  .teacher-submit-btn,
  .teacher-errors {
    grid-column: 1 / -1;
  }

  .teacher-grid-form h2 {
    margin: 0 0 0.5rem 0;
    font-size: 1.35rem;
    font-weight: 700;
    color: #0f172a;
    padding-right: 2.25rem;
  }

  .teacher-grid-form h3 {
    margin: 0.5rem 0 0 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 0.35rem;
  }

  .teacher-field {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    min-width: 0;
  }

  .teacher-field label {
    font-size: 0.82rem;
    font-weight: 600;
    color: #334155;
  }

  .teacher-field input,
  .teacher-field select {
    width: 100%;
    padding: 0.65rem 0.85rem;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.92rem;
    color: #0f172a;
    background: #ffffff;
    box-sizing: border-box;
  }

  .teacher-field input:focus,
  .teacher-field select:focus {
    outline: none;
    border-color: #6d3fd8;
    box-shadow: 0 0 0 3px rgba(109, 63, 216, 0.15);
  }

  .teacher-bulk-btn {
    width: 100%;
    padding: 0.65rem 0.9rem;
    border: 1px dashed #94a3b8;
    border-radius: 10px;
    background: #f8fafc;
    color: #0f172a;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
  }

  .teacher-bulk-btn:hover {
    border-color: #6d3fd8;
    color: #6d3fd8;
    background: #f5f3ff;
  }

  .teacher-submit-btn {
    padding: 0.85rem 1.25rem;
    border: none;
    border-radius: 12px;
    background: #6d3fd8;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 0.5rem;
  }

  .teacher-submit-btn:hover {
    background: #572ec0;
  }

  .teacher-errors p {
    margin: 0.25rem 0;
    color: #dc2626;
    font-size: 0.85rem;
    font-weight: 500;
  }

  @media (max-width: 640px) {
    .teacher-grid-form {
      grid-template-columns: 1fr;
    }
  }
</style>

<div id="teacher-popup" class="teacher-modal-backdrop">
  <div class="teacher-modal-card">
    <a href="#" class="teacher-modal-close">&times;</a>

    <form id="teacher-create-form" action="/teachers/create/teacher" method="POST" class="teacher-grid-form" enctype="multipart/form-data">
      @csrf
      <h2>Enter Teacher Details</h2>

      <div class="teacher-field">
        <label for="teacher-name">Teacher Name</label>
        <input type="text" id="teacher-name" name="teacher_name" value="{{ old('teacher_name') }}" />
      </div>

      <div class="teacher-field">
        <label for="teacher-email">Teacher Email</label>
        <input type="email" id="teacher-email" name="email" value="{{ old('email') }}" />
      </div>

      <div class="teacher-field">
        <label for="teacher-course-room-id">Assign Course Room</label>
        <select id="teacher-course-room-id" name="course_room_id" required>
          <option value="">-- Select Course Room --</option>
          @foreach ($courseRooms as $room)
            <option value="{{ $room->id }}" data-course-id="{{ $room->course_id }}" {{ (string) old('course_room_id') === (string) $room->id ? 'selected' : '' }}>
              {{ $room->room_name }} ({{ $room->course?->course_name }})
            </option>
          @endforeach
        </select>
        <input type="hidden" name="course_id" id="teacher-course-id" value="{{ old('course_id') }}">
      </div>

      <div class="teacher-field">
        <label for="teacher-image">Teacher Photo</label>
        <input type="file" id="teacher-image" name="image_path" accept="image/*">
      </div>

      <h3>Bulk Upload Teachers</h3>

      <div class="teacher-field teacher-span-2">
        <label for="teacher-bulk-file">Upload File (CSV, Excel, PDF)</label>
        <button type="button" id="teacher-upload-trigger" class="teacher-bulk-btn">Choose Teacher File</button>
        <input type="file" id="teacher-bulk-file" name="bulk_file" accept=".csv,.xlsx,.xls,.pdf" style="display:none;">
        <span id="teacher-bulk-filename" style="font-size:0.8rem; color:#475569;"></span>
      </div>

      @if ($errors->any())
        <div class="teacher-errors">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <button type="submit" id="teacher-submit-btn" class="teacher-submit-btn">Submit Teacher</button>
    </form>
  </div>
</div>

<div id="teacher-upload-popup"
     style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.65); backdrop-filter:blur(8px);
            align-items:center; justify-content:center; z-index:10000; padding:1rem;">
  <div style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px; padding:22px; width:360px; max-width:95%; text-align:center; box-shadow:0 20px 40px rgba(15,23,42,0.16);">
    <h3 style="margin:0 0 8px 0;">Teacher Bulk Upload Columns</h3>
    <p style="margin:0 0 10px 0; font-size:0.88rem; color:#475569;">Include these columns in your CSV, Excel, or PDF file:</p>
    <ul style="text-align:left; margin:0 0 14px 0; padding-left:20px; font-size:0.88rem;">
      <li><strong>name</strong> (or <strong>teacher_name</strong>)</li>
      <li><strong>email</strong></li>
      <li><strong>course</strong> — Course name or ID</li>
      <li><strong>room</strong> — Room name (optional)</li>
    </ul>
    <div style="display:flex; gap:10px;">
      <button type="button" id="teacher-upload-cancel" style="flex:1; padding:8px 12px; border:none; border-radius:8px; background:#dc2626; color:#ffffff; font-weight:600; cursor:pointer;">Cancel</button>
      <button type="button" id="teacher-upload-continue" style="flex:1; padding:8px 12px; border:none; border-radius:8px; background:#16a34a; color:#ffffff; font-weight:600; cursor:pointer;">Continue</button>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const teacherForm = document.getElementById('teacher-create-form');
    const teacherNameInput = document.getElementById('teacher-name');
    const teacherRoomSelect = document.getElementById('teacher-course-room-id');
    const teacherCourseHidden = document.getElementById('teacher-course-id');
    const teacherSubmitBtn = document.getElementById('teacher-submit-btn');
    const teacherTriggerBtn = document.getElementById('teacher-upload-trigger');
    const teacherUploadModal = document.getElementById('teacher-upload-popup');
    const teacherCancelBtn = document.getElementById('teacher-upload-cancel');
    const teacherContinueBtn = document.getElementById('teacher-upload-continue');
    const teacherFileInput = document.getElementById('teacher-bulk-file');
    const teacherFileName = document.getElementById('teacher-bulk-filename');

    const syncTeacherCourseId = () => {
      if (!teacherRoomSelect || !teacherCourseHidden) return;
      const chosen = teacherRoomSelect.options[teacherRoomSelect.selectedIndex];
      teacherCourseHidden.value = chosen?.dataset.courseId || '';
    };

    teacherRoomSelect?.addEventListener('change', syncTeacherCourseId);
    syncTeacherCourseId();

    teacherTriggerBtn?.addEventListener('click', () => {
      if (teacherUploadModal) teacherUploadModal.style.display = 'flex';
    });

    teacherCancelBtn?.addEventListener('click', () => {
      if (teacherUploadModal) teacherUploadModal.style.display = 'none';
    });

    teacherContinueBtn?.addEventListener('click', () => {
      if (teacherUploadModal) teacherUploadModal.style.display = 'none';
      teacherFileInput?.click();
    });

    teacherFileInput?.addEventListener('change', () => {
      if (!teacherFileName) return;
      teacherFileName.textContent = teacherFileInput.files[0]
        ? `Selected bulk file: ${teacherFileInput.files[0].name}`
        : '';
    });

    teacherForm?.addEventListener('submit', (e) => {
      const hasTeacherName = Boolean(teacherNameInput?.value.trim());
      const hasBulkFile = Boolean(teacherFileInput?.files && teacherFileInput.files.length > 0);

      if (!hasTeacherName && !hasBulkFile) {
        e.preventDefault();
        alert('Enter a teacher name or select a bulk upload file first.');
        return;
      }

      if (hasBulkFile && teacherRoomSelect) {
        teacherRoomSelect.required = false;
      }

      if (teacherSubmitBtn) {
        if (teacherSubmitBtn.dataset.submitted === 'true') {
          e.preventDefault();
          return;
        }
        teacherSubmitBtn.dataset.submitted = 'true';
        teacherSubmitBtn.disabled = true;
        teacherSubmitBtn.style.opacity = '0.7';
        teacherSubmitBtn.textContent = 'Submitting Teacher...';
      }
    });
  });
</script>