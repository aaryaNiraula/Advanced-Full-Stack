<form action="{{ isset($student)
    ? route('students.update', $student->id)
    : route('students.store') }}"
    method="POST">

    @csrf

    @if(isset($student))
        @method('PUT')
    @endif

    <label>Student Name:</label>
    <input type="text"
           name="name"
           value="{{ old('name', $student->name ?? '') }}">

    @error('name')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <label>Email:</label>
    <input type="email"
           name="email"
           value="{{ old('email', $student->email ?? '') }}">

    @error('email')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <label>Course:</label>
    <input type="text"
           name="course"
           value="{{ old('course', $student->course ?? '') }}">

    @error('course')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <br><br>

    <button type="submit">
        {{ isset($student) ? 'Update Student' : 'Save Student' }}
    </button>

    <a href="{{ route('students.index') }}">Back</a>

</form>