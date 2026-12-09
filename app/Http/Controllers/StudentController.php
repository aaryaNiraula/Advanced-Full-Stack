<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        Gate::authorize('viewAnyStudent');

        return view('student.list', ['students' => Student::with('course')->get()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        Gate::authorize('createStudent');
        $user = $request->user();
        $courses = Course::where('is_active', true)
            ->when(! $user->is_admin, fn ($query) => $query->where('user_id', $user->id))
            ->get();

        return view('student.create', ['courses' => $courses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Gate::authorize('createStudent');
        $student = Student::create($request->validated());

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student): View
    {
        Gate::authorize('viewStudent', $student);

        return view('student.detail', ['student' => $student->load('course')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Student $student): View
    {
        Gate::authorize('updateStudent', $student);
        $user = $request->user();
        $courses = Course::where('is_active', true)
            ->when(! $user->is_admin, fn ($query) => $query->where('user_id', $user->id))
            ->get();

        return view('student.edit', [
            'student' => $student,
            'courses' => $courses,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        Gate::authorize('updateStudent', $student);
        $student->update($request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        Gate::authorize('deleteStudent', $student);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
