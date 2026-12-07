<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

$listStudents = function (): View {
    return view('students.index', [
        'students' => Student::latest()->get(),
    ]);
};

Route::get('/', $listStudents);
Route::get('/students', $listStudents)->name('students.index');

Route::get('/students/create', function (): View {
    return view('students.create');
})->name('students.create');

Route::post('/students', function (Request $request): RedirectResponse {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students', 'email'),
        ],
        'phone' => ['required', 'string', 'max:20'],
        'address' => ['nullable', 'string', 'max:500'],
        'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
    ]);

    $student = Student::create($validated);

    return redirect()
        ->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");
})->name('students.store');

Route::get('/students/{student}', function (Student $student): View {
    return view('students.show', compact('student'));
})->name('students.show');

Route::get('/students/{student}/edit', function (Student $student): View {
    return view('students.edit', compact('student'));
})->name('students.edit');

Route::match(['put', 'patch'], '/students/{student}', function (Request $request, Student $student): RedirectResponse {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students', 'email')->ignore($student),
        ],
        'phone' => ['required', 'string', 'max:20'],
        'address' => ['nullable', 'string', 'max:500'],
        'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
    ]);

    $student->update($validated);

    return redirect()
        ->route('students.show', $student)
        ->with('success', 'Student updated successfully!');
})->name('students.update');

Route::delete('/students/{student}', function (Student $student): RedirectResponse {
    $student->delete();

    return redirect()
        ->route('students.index')
        ->with('success', 'Student deleted successfully!');
})->name('students.destroy');

Route::get('/courses', function (): View {
    return view('courses.index', [
        'courses' => Course::latest()->get(),
    ]);
})->name('courses.index');

Route::get('/courses/create', function (): View {
    return view('courses.create');
})->name('courses.create');

Route::post('/courses', function (Request $request): RedirectResponse {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string', 'max:2000'],
        'duration' => ['required', 'integer', 'min:1', 'max:520'],
        'fee' => ['required', 'numeric', 'min:0'],
        'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
        'is_active' => ['nullable', 'boolean'],
    ]);

    $validated['is_active'] = $request->boolean('is_active');

    $course = Course::create($validated);

    return redirect()
        ->route('courses.index')
        ->with('success', "Course {$course->name} created successfully!");
})->name('courses.store');

Route::get('/courses/{course}', function (Course $course): View {
    return view('courses.show', compact('course'));
})->name('courses.show');

Route::get('/courses/{course}/edit', function (Course $course): View {
    return view('courses.edit', compact('course'));
})->name('courses.edit');

Route::match(['put', 'patch'], '/courses/{course}', function (Request $request, Course $course): RedirectResponse {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string', 'max:2000'],
        'duration' => ['required', 'integer', 'min:1', 'max:520'],
        'fee' => ['required', 'numeric', 'min:0'],
        'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
        'is_active' => ['nullable', 'boolean'],
    ]);

    $validated['is_active'] = $request->boolean('is_active');

    $course->update($validated);

    return redirect()
        ->route('courses.show', $course)
        ->with('success', 'Course updated successfully!');
})->name('courses.update');

Route::delete('/courses/{course}', function (Course $course): RedirectResponse {
    $course->delete();

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course deleted successfully!');
})->name('courses.destroy');
