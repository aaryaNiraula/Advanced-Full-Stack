@php $student = $student ?? null; @endphp

<div class="form-field"><label for="name">Name</label>
<input type="text" id="name" name="name" value="{{ old('name', $student->name ?? '') }}" required></div>
<div class="form-field"><label for="email">Email</label>
<input type="email" id="email" name="email" value="{{ old('email', $student->email ?? '') }}" required></div>
<div class="form-field"><label for="date_of_birth">Date of Birth</label>
<input type="date" id="date_of_birth" name="date_of_birth"
    value="{{ old('date_of_birth', isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}"
    max="{{ now()->toDateString() }}" required>
<small>Age is calculated from this date.</small></div>
<div class="form-field"><label for="age_preview">Age</label>
<input type="text" id="age_preview" value="Select a date of birth" readonly></div>
<div class="form-field"><label for="course_id">Course</label>
<select id="course_id" name="course_id">
    <option value="">No course</option>
    @foreach($courses as $course)
        <option value="{{ $course->id }}"
            {{ (string) old('course_id', $student->course_id ?? '') === (string) $course->id ? 'selected' : '' }}>
            {{ $course->name }}
        </option>
    @endforeach
</select></div><br>
<p class="course-action"><a class="button-secondary" href="{{ route('courses.create') }}">+ Add a course</a></p>
@if($courses->isEmpty())
    <p class="hint">There are no active courses to select yet. Add one above, then return here to assign it.</p>
@endif

<script>
    const birthDateInput = document.getElementById('date_of_birth');
    const agePreview = document.getElementById('age_preview');

    function updateAgePreview() {
        if (!birthDateInput.value) {
            agePreview.value = 'Select a date of birth';
            return;
        }

        const birthDate = new Date(`${birthDateInput.value}T00:00:00`);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const birthdayPending = today.getMonth() < birthDate.getMonth()
            || (today.getMonth() === birthDate.getMonth() && today.getDate() < birthDate.getDate());

        if (birthdayPending) age--;
        agePreview.value = `${age} years`;
    }

    birthDateInput.addEventListener('input', updateAgePreview);
    updateAgePreview();
</script>
