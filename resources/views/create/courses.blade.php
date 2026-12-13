<style>
  .course-modal-backdrop {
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

  #course-popup:target,
  .course-modal-backdrop.is-open {
    display: flex;
  }

  .course-modal-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    width: 100%;
    max-width: 720px;
    padding: 2rem 2.25rem;
    position: relative;
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.14);
    color: #0f172a;
    box-sizing: border-box;
    max-height: 90vh;
    overflow-y: auto;
  }

  .course-modal-close {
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

  .course-modal-close:hover {
    background: #e2e8f0;
    color: #0f172a;
  }

  .course-grid-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem 1.25rem;
  }

  .course-grid-form h2,
  .course-grid-form h3,
  .course-span-2,
  .course-submit-btn,
  .course-errors {
    grid-column: 1 / -1;
  }

  .course-grid-form h2 {
    margin: 0 0 0.5rem 0;
    font-size: 1.35rem;
    font-weight: 700;
    color: #0f172a;
    padding-right: 2.25rem;
  }

  .course-grid-form h3 {
    margin: 0.5rem 0 0 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 0.35rem;
  }

  .course-field {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    min-width: 0;
  }

  .course-field label {
    font-size: 0.82rem;
    font-weight: 600;
    color: #334155;
  }

  .course-field input[type="text"] {
    width: 100%;
    padding: 0.65rem 0.85rem;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.92rem;
    color: #0f172a;
    background: #ffffff;
    box-sizing: border-box;
  }

  .course-field input[type="text"]:focus {
    outline: none;
    border-color: #1d70b8;
    box-shadow: 0 0 0 3px rgba(29, 112, 184, 0.15);
  }

  .course-preview-hint {
    font-size: 0.78rem;
    color: #475569;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.55rem 0.75rem;
    margin-top: 0.25rem;
  }

  .course-bulk-btn {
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

  .course-bulk-btn:hover {
    border-color: #1d70b8;
    color: #1d70b8;
    background: #eff6ff;
  }

  .course-submit-btn {
    padding: 0.85rem 1.25rem;
    border: none;
    border-radius: 12px;
    background: #1d70b8;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 0.5rem;
  }

  .course-submit-btn:hover {
    background: #155791;
  }

  .course-errors p {
    margin: 0.25rem 0;
    color: #dc2626;
    font-size: 0.85rem;
    font-weight: 500;
  }

  @media (max-width: 640px) {
    .course-grid-form {
      grid-template-columns: 1fr;
    }
  }
</style>

<div id="course-popup" class="course-modal-backdrop">
  <div class="course-modal-card">
    <a href="#" class="course-modal-close">&times;</a>

    <form id="course-create-form" action="/courses/create/course" method="POST" class="course-grid-form" enctype="multipart/form-data">
      @csrf
      <h2>Enter Course Details</h2>

      <div class="course-field">
        <label for="course-name">Course Name</label>
        <input type="text" id="course-name" name="course_name" value="{{ old('course_name') }}" placeholder="e.g. Computer Science" required />
      </div>

      <div class="course-field">
        <label>Auto-Generated Rooms</label>
        <div id="course-rooms-preview" class="course-preview-hint">
          Will create: <strong>Course A</strong> &amp; <strong>Course B</strong>
        </div>
      </div>

      <h3>Bulk Upload Courses</h3>

      <div class="course-field course-span-2">
        <label for="course-bulk-file">Upload File (CSV, Excel, PDF, TXT)</label>
        <button type="button" id="course-upload-trigger" class="course-bulk-btn">Choose Course File</button>
        <input type="file" id="course-bulk-file" name="bulk_file" accept=".csv,.xlsx,.xls,.pdf,.txt" style="display:none;">
        <span id="course-selected-file" style="font-size:0.8rem; color:#475569;"></span>
      </div>

      @if ($errors->any())
        <div class="course-errors">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <button type="submit" id="course-submit-btn" class="course-submit-btn">Submit Course</button>
    </form>
  </div>
</div>

<div id="course-upload-popup"
     style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.65); backdrop-filter:blur(8px);
            align-items:center; justify-content:center; z-index:10000; padding:1rem;">
  <div style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px; padding:22px; width:360px; max-width:95%; text-align:center; box-shadow:0 20px 40px rgba(15,23,42,0.16);">
    <h3 style="margin:0 0 8px 0;">Course Bulk Upload Columns</h3>
    <p style="margin:0 0 10px 0; font-size:0.88rem; color:#475569;">Ensure your file uses this column (or first column):</p>
    <ul style="text-align:left; margin:0 0 14px 0; padding-left:20px; font-size:0.88rem;">
      <li><strong>course_name</strong> — Course title (column 1)</li>
    </ul>
    <div style="display:flex; gap:10px;">
      <button type="button" id="course-upload-cancel" style="flex:1; padding:8px 12px; border:none; border-radius:8px; background:#dc2626; color:#ffffff; font-weight:600; cursor:pointer;">Cancel</button>
      <button type="button" id="course-upload-continue" style="flex:1; padding:8px 12px; border:none; border-radius:8px; background:#16a34a; color:#ffffff; font-weight:600; cursor:pointer;">Continue</button>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const courseNameInput = document.getElementById('course-name');
    const courseRoomsPreview = document.getElementById('course-rooms-preview');
    const courseForm = document.getElementById('course-create-form');
    const courseSubmitBtn = document.getElementById('course-submit-btn');
    const courseTriggerBtn = document.getElementById('course-upload-trigger');
    const courseUploadModal = document.getElementById('course-upload-popup');
    const courseCancelBtn = document.getElementById('course-upload-cancel');
    const courseContinueBtn = document.getElementById('course-upload-continue');
    const courseFileInput = document.getElementById('course-bulk-file');
    const courseFileLabel = document.getElementById('course-selected-file');

    const syncCourseRequiredState = () => {
      const hasBulkFile = Boolean(courseFileInput?.files && courseFileInput.files.length > 0);
      if (courseNameInput) {
        courseNameInput.required = !hasBulkFile;
      }
      if (courseFileLabel) {
        courseFileLabel.textContent = hasBulkFile
          ? `Selected bulk file: ${courseFileInput.files[0].name}`
          : '';
      }
    };

    const updateCourseRoomPreview = () => {
      if (!courseNameInput || !courseRoomsPreview) return;
      const base = courseNameInput.value.trim();
      if (!base) {
        courseRoomsPreview.innerHTML = 'Will create: <strong>Course A</strong> &amp; <strong>Course B</strong>';
        return;
      }
      courseRoomsPreview.innerHTML = `Will create: <strong>${base} A</strong> &amp; <strong>${base} B</strong>`;
    };

    courseNameInput?.addEventListener('input', updateCourseRoomPreview);
    updateCourseRoomPreview();

    courseTriggerBtn?.addEventListener('click', () => {
      if (courseUploadModal) courseUploadModal.style.display = 'flex';
    });

    courseCancelBtn?.addEventListener('click', () => {
      if (courseUploadModal) courseUploadModal.style.display = 'none';
    });

    courseContinueBtn?.addEventListener('click', () => {
      if (courseUploadModal) courseUploadModal.style.display = 'none';
      courseFileInput?.click();
    });

    courseFileInput?.addEventListener('change', syncCourseRequiredState);
    syncCourseRequiredState();

    courseForm?.addEventListener('submit', (e) => {
      syncCourseRequiredState();
      const hasName = Boolean(courseNameInput?.value.trim());
      const hasBulkFile = Boolean(courseFileInput?.files && courseFileInput.files.length > 0);

      if (!hasName && !hasBulkFile) {
        e.preventDefault();
        alert('Please enter a course name or select a bulk upload file.');
        return;
      }

      if (courseSubmitBtn) {
        if (courseSubmitBtn.dataset.submitted === 'true') {
          e.preventDefault();
          return;
        }
        courseSubmitBtn.dataset.submitted = 'true';
        courseSubmitBtn.disabled = true;
        courseSubmitBtn.style.opacity = '0.7';
        courseSubmitBtn.textContent = 'Submitting Course...';
      }
    });
  });
</script>