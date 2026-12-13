<x-layout>
    <style>
        .form-container {
            max-width: 800px; margin: 3rem auto; padding: 2.5rem;
            background: #fff; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .form-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .form-header h2 { font-size: 1.75rem; color: #1f2937; margin: 0; }
        .btn-preview {
            background: #2563eb; color: white; padding: 0.6rem 1.2rem;
            border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem;
        }
        .form-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 3rem; }
        .avatar-section { display: flex; flex-direction: column; align-items: center; }
        #photo-preview {
            width: 150px; height: 150px; border-radius: 50%;
            object-fit: cover; border: 4px solid #f3f4f6; margin-bottom: 1.5rem;
        }
        .custom-upload {
            padding: 0.6rem 1.2rem; background: #2563eb; color: white;
            border-radius: 6px; cursor: pointer; font-size: 0.875rem; font-weight: 500;
        }
        .form-group { display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem; }
        input[type="text"], select {
            padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; background: #fff;
        }
        input.readonly-field {
            background: #f8fafc; color: #64748b; cursor: not-allowed;
        }
        .btn-save {
            background: #16a34a; color: white; padding: 0.75rem 2rem;
            border: none; border-radius: 6px; cursor: pointer; font-weight: 600;
        }
    </style>

    <div class="form-container">
        <div class="form-header">
            <h2>Edit Student: {{ $student->name }}</h2>
            <a href="{{ route('students.report_card.preview', $student->id) }}" class="btn-preview">👁️ View Report Card</a>
        </div>

        <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="form-grid">
                <div class="avatar-section">
                    <img src="{{ $student->image_path ? asset('storage/' . $student->image_path) : asset('images/default-avatar.png') }}" id="photo-preview">
                    <label class="custom-upload">Change Photo
                        <input type="file" name="image_path" class="hidden" hidden onchange="previewImage(event)">
                    </label>
                </div>

                <div class="input-section">
                    <div class="form-group">
                        <label>Student Name</label>
                        <input type="text" name="name" value="{{ old('name', $student->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Admission Details (Locked)</label>
                        <input type="text" class="readonly-field" value="{{ $student->created_at->format('M d, Y') }} — {{ $student->admission_term ?? 'N/A' }}" disabled>
                    </div>

                    <div class="form-group">
                        <label>Current Academic Term</label>
                        <select name="term" required>
                            <option value="">Select Term</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->name }} {{ $term->year }}" {{ old('term', $student->term) == ($term->name . ' ' . $term->year) ? 'selected' : '' }}>
                                    {{ $term->name }} ({{ $term->year }}) @if($term->is_active) - Active @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Assigned Course</label>
                        <select name="course_id" required>
                            <option value="">Select Course</option>
                            @foreach(\App\Models\Courses::where('school_id', $student->school_id)->get() as $course)
                                <option value="{{ $course->id }}" {{ old('course_id', $student->course_id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = (e) => document.getElementById('photo-preview').src = e.target.result;
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</x-layout>