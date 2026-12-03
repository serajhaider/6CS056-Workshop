<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_isolated_for_regular_user_and_all_for_admin(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Laravel Advanced',
            'user_id' => $other->id,
        ]);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonFragment(['name' => 'Laravel Fundamentals'])
            ->assertJsonMissing(['name' => 'Laravel Advanced']);

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2, 'courses');
    }

    public function test_student_index_has_no_records_and_data_endpoint_searches_and_paginates(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('Shared student');

        for ($number = 1; $number <= 12; $number++) {
            Student::factory()->create([
                'name' => $number === 12 ? 'John Unique' : 'Student '.$number,
                'email' => 'student'.$number.'@example.com',
            ]);
        }

        $this->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $this->getJson(route('students.data', ['search' => 'John', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'John Unique'])
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);

        $this->getJson(route('students.data', ['page' => 999]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonCount(2, 'students');
    }

    public function test_search_and_data_routes_require_authentication(): void
    {
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->get(route('students.data'))->assertRedirect(route('login'));
    }
}
