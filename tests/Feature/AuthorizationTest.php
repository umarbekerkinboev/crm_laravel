<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_routes(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/admin/dashboard');

        $response->assertOk();
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_non_admin_only_sees_their_own_student(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $otherUser = User::factory()->create([
            'role' => 'user',
        ]);

        $ownStudent = Student::create([
            'user_id' => $user->id,
            'student_number' => 'STU-1001',
            'first_name' => 'Own',
            'last_name' => 'Student',
            'email' => 'own.student@example.com',
            'phone' => '123456789',
            'date_of_birth' => '2000-01-01',
            'enrollment_date' => '2025-09-01',
            'address' => '123 Main Street',
            'city' => 'Budapest',
            'guardian_name' => 'Guardian One',
            'guardian_phone' => '111111111',
            'is_active' => true,
            'notes' => 'Own student record',
        ]);

        Student::create([
            'user_id' => $otherUser->id,
            'student_number' => 'STU-1002',
            'first_name' => 'Other',
            'last_name' => 'Student',
            'email' => 'other.student@example.com',
            'phone' => '987654321',
            'date_of_birth' => '2001-02-02',
            'enrollment_date' => '2025-09-01',
            'address' => '456 Side Street',
            'city' => 'Budapest',
            'guardian_name' => 'Guardian Two',
            'guardian_phone' => '222222222',
            'is_active' => true,
            'notes' => 'Other student record',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/students');

        $response
            ->assertOk()
            ->assertSee($ownStudent->student_number)
            ->assertDontSee('STU-1002');
    }

    public function test_non_admin_cannot_view_another_users_student(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $otherUser = User::factory()->create([
            'role' => 'user',
        ]);

        $student = Student::create([
            'user_id' => $otherUser->id,
            'student_number' => 'STU-1003',
            'first_name' => 'Blocked',
            'last_name' => 'Student',
            'email' => 'blocked.student@example.com',
            'phone' => '555123123',
            'date_of_birth' => '2002-03-03',
            'enrollment_date' => '2025-09-01',
            'address' => '789 Blocked Road',
            'city' => 'Budapest',
            'guardian_name' => 'Guardian Three',
            'guardian_phone' => '333333333',
            'is_active' => true,
            'notes' => 'Restricted record',
        ]);

        $response = $this
            ->actingAs($user)
            ->get("/students/{$student->id}");

        $response->assertForbidden();
    }

    public function test_admin_can_view_all_students(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $userOne = User::factory()->create([
            'role' => 'user',
        ]);

        $userTwo = User::factory()->create([
            'role' => 'user',
        ]);

        $firstStudent = Student::create([
            'user_id' => $userOne->id,
            'student_number' => 'STU-1004',
            'first_name' => 'First',
            'last_name' => 'Student',
            'email' => 'first.student@example.com',
            'phone' => '444444444',
            'date_of_birth' => '2003-04-04',
            'enrollment_date' => '2025-09-01',
            'address' => '111 First Road',
            'city' => 'Budapest',
            'guardian_name' => 'Guardian Four',
            'guardian_phone' => '444555666',
            'is_active' => true,
            'notes' => 'First visible record',
        ]);

        $secondStudent = Student::create([
            'user_id' => $userTwo->id,
            'student_number' => 'STU-1005',
            'first_name' => 'Second',
            'last_name' => 'Student',
            'email' => 'second.student@example.com',
            'phone' => '777777777',
            'date_of_birth' => '2004-05-05',
            'enrollment_date' => '2025-09-01',
            'address' => '222 Second Road',
            'city' => 'Budapest',
            'guardian_name' => 'Guardian Five',
            'guardian_phone' => '777888999',
            'is_active' => true,
            'notes' => 'Second visible record',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/students');

        $response
            ->assertOk()
            ->assertSee($firstStudent->student_number)
            ->assertSee($secondStudent->student_number);
    }
}
