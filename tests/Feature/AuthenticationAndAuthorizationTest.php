<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_non_admin_and_authenticates_the_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => true,
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'is_admin' => false,
        ]);
    }

    public function test_users_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('students.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_users_can_only_access_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ownedCourse = $owner->courses()->create($this->courseAttributes('Owned Course'));
        $anotherCourse = $anotherUser->courses()->create($this->courseAttributes('Another Course'));

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owned Course')
            ->assertDontSee('Another Course');

        $this->get(route('courses.show', $anotherCourse))->assertForbidden();
        $this->put(route('courses.update', $anotherCourse), $this->courseAttributes('Updated Course'))
            ->assertForbidden();
        $this->delete(route('courses.destroy', $anotherCourse))->assertForbidden();
        $this->get(route('courses.show', $ownedCourse))->assertOk();
    }

    public function test_administrators_can_access_all_courses_and_students(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $course = $owner->courses()->create($this->courseAttributes('Other User Course'));
        $student = Student::create([
            'name' => 'Shared Student',
            'email' => 'shared@example.com',
            'date_of_birth' => '2000-01-01',
        ]);

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Other User Course');
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('students.show', $student))->assertOk();
        $this->get(route('students.index'))->assertSee('Shared Student');
    }

    public function test_student_records_are_shared_between_authenticated_users(): void
    {
        $student = Student::create([
            'name' => 'Shared Student',
            'email' => 'shared@example.com',
            'date_of_birth' => '2000-01-01',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Shared Student');

        $this->get(route('students.show', $student))->assertOk();
    }

    /**
     * @return array{name: string, description: string, duration: int, fee: float, difficulty: string, is_active: bool}
     */
    private function courseAttributes(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 12,
            'fee' => 100.00,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }
}
