<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_data_endpoints_require_authentication(): void
    {
        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_course_search_filters_matches_by_name_and_ownership(): void
    {
        [$owner, $other] = User::factory()->count(2)->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $attributes = ['duration' => 4, 'fee' => 150, 'difficulty' => 'Medium', 'is_active' => true];
        $course = $owner->courses()->create(['name' => 'Laravel Basics', ...$attributes]);
        $otherCourse = $other->courses()->create(['name' => 'Laravel Advanced', ...$attributes]);
        $owner->courses()->create(['name' => 'Database Design', ...$attributes]);

        $this->actingAs($owner);
        $this->getJson(route('courses.search', ['search' => 'laravel']))
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.id', $course->id);
        $this->getJson(route('courses.search', ['search' => 'missing']))
            ->assertJsonCount(0, 'courses')
            ->assertJsonPath('rows', fn (string $rows) => str_contains($rows, 'No courses found.'));
        $this->getJson(route('courses.search'))->assertJsonCount(2, 'courses');

        $this->actingAs($admin);
        $this->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2, 'courses')
            ->assertJsonPath('courses.0.id', $otherCourse->id)
            ->assertJsonPath('courses.1.id', $course->id);
    }

    public function test_student_dashboard_loads_records_separately_and_paginates_filtered_results(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (range(1, 11) as $number) {
            Student::create([
                'name' => sprintf('Student %02d', $number),
                'email' => "student{$number}@example.com",
                'phone' => '1234567890',
                'address' => 'Test address',
                'date_of_birth' => '2000-01-01',
            ]);
        }

        $this->get(route('students.index'))->assertOk()->assertDontSee('Student 01');

        $this->getJson(route('students.data'))->assertOk()
            ->assertJsonCount(10, 'students')->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)->assertJsonPath('students.0.name', 'Student 01');

        $this->getJson(route('students.data', ['page' => 2]))->assertOk()
            ->assertJsonCount(1, 'students')->assertJsonPath('current_page', 2)
            ->assertJsonPath('students.0.name', 'Student 11');

        $this->getJson(route('students.data', ['search' => 'student11@', 'page' => 2]))->assertOk()
            ->assertJsonCount(1, 'students')->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)->assertJsonPath('students.0.name', 'Student 11');

        $this->getJson(route('students.data', ['search' => 'missing']))->assertOk()
            ->assertJsonCount(0, 'students')->assertJsonPath('last_page', 1);
        $this->getJson(route('students.data', ['page' => 0]))->assertUnprocessable();
    }
}
