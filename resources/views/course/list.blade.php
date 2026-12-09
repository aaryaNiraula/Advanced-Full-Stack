@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <h1>Courses</h1>
    @can('createCourse')
        <a href="{{ route('courses.create') }}">Create Course</a>
    @endcan
    <table border="1" cellpadding="10">
        <thead><tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    @can('updateCourse', $course)
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    @endcan
                    @can('deleteCourse', $course)
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No courses found.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
