<style>
  .student-modal-backdrop {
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

  #student-popup:target,
  .student-modal-backdrop.is-open {
    display: flex;
  }

  .student-modal-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    width: 100%;
    max-width: 760px;
    padding: 2rem 2.25rem;
    position: relative;
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.14);
    color: #0f172a;
    box-sizing: border-box;
    max-height: 90vh;
    overflow-y: auto;
  }

  .student-modal-close {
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

  .student-modal-close:hover {
    background: #e2e8f0;
    color: #0f172a;
  }

  .student-grid-form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem 1.25rem;
  }

  .student-grid-form h2,
  .student-grid-form h3,
  .student-span-2,
  .student-submit-btn,
  .student-errors {
    grid-column: 1 / -1;
  }

  .student-grid-form h2 {
    margin: 0 0 0.5rem 0;
    font-size: 1.35rem;
    font-weight: 700;
    color: #0f172a;
    padding-right: 2.25rem;
  }

  .student-grid-form h3 {
    margin: 0.5rem 0 0 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 0.35rem;
  }

  .student-field {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    min-width: 0;
  }

  .student-field label {
    font-size: 0.82rem;
    font-weight: 600;
    color: #334155;
  }

  .student-field input,
  .student-field select {
    width: 100%;
    padding: 0.65rem 0.85rem;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.92rem;
    color: #0f172a;
    background: #ffffff;
    box-sizing: border-box;
  }

  .student-field input:focus,
  .student-field select:focus {
    outline: none;
    border-color: #109b63;
    box-shadow: 0 0 0 3px rgba(16, 155, 99, 0.15);
  }

  .student-bulk-btn {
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

  .student-bulk-btn:hover {
    border-color: #109b63;
    color: #109b63;
    background: #ecfdf5;
  }

  .student-submit-btn {
    padding: 0.85rem 1.25rem;
    border: none;
    border-radius: 12px;
    background: #109b63;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 0.5rem;
  }

  .student-submit-btn:hover {
    background: #0c7c4e;
  }

  .student-errors p {
    margin: 0.25rem 0;
    color: #dc2626;
    font-size: 0.85rem;
    font-weight: 500;
  }

  @media (max-width: 640px) {
    .student-grid-form {
      grid-template-columns: 1fr;
    }
  }
</style>

<div id="student-popup" class="student-modal-backdrop">
  <div class="student-modal-card">
    <a href="#" class="student-modal-close">&times;</a>

    <form id="student-create-form" action="/students/create/student" method="POST" class="student-grid-form" enctype="multipart/form-data">
      @csrf
      <h2>Enter Student Details</h2>

      <div class="student-field">
        <label for="student-name">Student Name</label>
        <input type="text" id="student-name" name="name" value="{{ old('name') }}" data-single-required="true" required />
      </div>

      <div class="student-field">
        <label for="student-course-id">Student Course</label>
        <select id="student-course-id" name="course_id" data-single-required="true" required>
          <option value="">-- Available courses --</option>
          @foreach ($courses as $course)
            <option value="{{ $course->id }}" {{ (string) old('course_id') === (string) $course->id ? 'selected' : '' }}>
              {{ $course->course_name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="student-field">
        <label for="student-course-room-id">Assign Room</label>
        <select id="student-course-room-id" name="course_room_id" data-single-required="true" required>
          <option value="">-- Select Room --</option>
          @foreach ($courseRooms as $room)
            <option
              value="{{ $room->id }}"
              data-course-id="{{ $room->course_id }}"
              {{ (string) old('course_room_id') === (string) $room->id ? 'selected' : '' }}
            >
              {{ $room->room_name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="student-field">
        <label for="student-image">Student Photo</label>
        <input type="file" id="student-image" name="image_path" accept="image/*">
      </div>

      <h3>Guardian Information</h3>

      <div class="student-field">
        <label for="guardian-name">Guardian Name</label>
        <input type="text" id="guardian-name" name="guardian_name" value="{{ old('guardian_name') }}" data-single-required="true" required />
      </div>

      <div class="student-field">
        <label for="guardian-phone">Guardian Phone</label>
        <input type="text" id="guardian-phone" name="guardian_phone" value="{{ old('guardian_phone') }}" data-single-required="true" required />
      </div>

      <div class="student-field student-span-2">
        <label for="guardian-email">Guardian Email (Optional)</label>
        <input type="email" id="guardian-email" name="guardian_email" value="{{ old('guardian_email') }}" />
      </div>

      <h3>Bulk Upload Students</h3>

      <div class="student-field student-span-2">
        <label for="student-bulk-file">Upload File (CSV, Excel, PDF, TXT)</label>
        <button type="button" id="student-upload-trigger" class="student-bulk-btn">Choose Student File</button>
        <input type="file" id="student-bulk-file" name="bulk_file" accept=".csv,.xlsx,.xls,.pdf,.txt" style="display:none;">
        <span id="student-selected-file" style="font-size:0.8rem; color:#475569;"></span>
      </div>

      @if ($errors->any())
        <div class="student-errors">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <button type="submit" id="student-submit-btn" class="student-submit-btn">Submit Student</button>
    </form>
  </div>
</div>

<div id="student-upload-popup"
     style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.65); backdrop-filter:blur(8px);
            align-items:center; justify-content:center; z-index:10000; padding:1rem;">
  <div style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px; padding:22px; width:360px; max-width:95%; text-align:center; box-shadow:0 20px 40px rgba(15,23,42,0.16);">
    <h3 style="margin:0 0 8px 0;">Student Bulk Upload Columns</h3>
    <p style="margin:0 0 10px 0; font-size:0.88rem; color:#475569;">Use these columns in your CSV, Excel, PDF, or TXT file:</p>
    <ul style="text-align:left; margin:0 0 14px 0; padding-left:20px; font-size:0.88rem;">
      <li><strong>name</strong> — Student full name (column 1)</li>
      <li><strong>course</strong> — Course name (column 2)</li>
      <li><strong>room</strong> — Room name, e.g. <em>Course A</em> (column 3, optional)</li>
    </ul>
    <div style="display:flex; gap:10px;">
      <button type="button" id="student-upload-cancel" style="flex:1; padding:8px 12px; border:none; border-radius:8px; background:#dc2626; color:#ffffff; font-weight:600; cursor:pointer;">Cancel</button>
      <button type="button" id="student-upload-continue" style="flex:1; padding:8px 12px; border:none; border-radius:8px; background:#16a34a; color:#ffffff; font-weight:600; cursor:pointer;">Continue</button>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const studentCourseSelect = document.getElementById('student-course-id');
    const studentRoomSelect = document.getElementById('student-course-room-id');
    const studentForm = document.getElementById('student-create-form');
    const studentSubmitBtn = document.getElementById('student-submit-btn');
    const studentTriggerBtn = document.getElementById('student-upload-trigger');
    const studentUploadModal = document.getElementById('student-upload-popup');
    const studentCancelBtn = document.getElementById('student-upload-cancel');
    const studentContinueBtn = document.getElementById('student-upload-continue');
    const studentFileInput = document.getElementById('student-bulk-file');
    const studentFileLabel = document.getElementById('student-selected-file');
    const singleRequiredFields = studentForm ? Array.from(studentForm.querySelectorAll('[data-single-required="true"]')) : [];

    const hasBulkFileSelected = () => Boolean(studentFileInput?.files && studentFileInput.files.length > 0);

    const syncStudentRequiredState = () => {
      const bulkActive = hasBulkFileSelected();
      singleRequiredFields.forEach((field) => {
        field.required = !bulkActive;
      });
    };

    const syncStudentRoomsByCourse = () => {
      if (!studentCourseSelect || !studentRoomSelect) return;
      const selectedCourseId = studentCourseSelect.value;
      let firstMatchValue = '';

      Array.from(studentRoomSelect.options).forEach((option) => {
        if (option.value === '') {
          option.hidden = false;
          option.disabled = false;
          return;
        }
        const matches = selectedCourseId !== '' && option.dataset.courseId === selectedCourseId;
        option.hidden = !matches;
        option.disabled = !matches;
        if (matches && !firstMatchValue) {
          firstMatchValue = option.value;
        }
      });

      const currentOption = studentRoomSelect.selectedOptions[0];
      if (!currentOption || currentOption.disabled || currentOption.value === '') {
        studentRoomSelect.value = firstMatchValue || '';
      }
    };

    studentCourseSelect?.addEventListener('change', syncStudentRoomsByCourse);
    syncStudentRoomsByCourse();
    syncStudentRequiredState();

    studentTriggerBtn?.addEventListener('click', () => {
      if (studentUploadModal) studentUploadModal.style.display = 'flex';
    });

    studentCancelBtn?.addEventListener('click', () => {
      if (studentUploadModal) studentUploadModal.style.display = 'none';
    });

    studentContinueBtn?.addEventListener('click', () => {
      if (studentUploadModal) studentUploadModal.style.display = 'none';
      studentFileInput?.click();
    });

    studentFileInput?.addEventListener('change', () => {
      const hasFile = hasBulkFileSelected();
      if (studentFileLabel) {
        studentFileLabel.textContent = hasFile
          ? `Selected bulk file: ${studentFileInput.files[0].name}`
          : '';
      }
      syncStudentRequiredState();
    });

    studentForm?.addEventListener('submit', (e) => {
      syncStudentRequiredState();

      if (studentSubmitBtn) {
        if (studentSubmitBtn.dataset.submitted === 'true') {
          e.preventDefault();
          return;
        }
        studentSubmitBtn.dataset.submitted = 'true';
        studentSubmitBtn.disabled = true;
        studentSubmitBtn.style.opacity = '0.7';
        studentSubmitBtn.textContent = 'Submitting Student...';
      }
    });
  });
</script>