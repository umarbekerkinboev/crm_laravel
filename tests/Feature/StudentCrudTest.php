<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_student_with_a_document(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $linkedUser = User::factory()->create([
            'role' => 'user',
        ]);
        [$groupOne, $groupTwo] = $this->createGroups();

        $response = $this
            ->actingAs($admin)
            ->post(route('students.store'), $this->studentPayload([
                'user_id' => $linkedUser->id,
                'group_ids' => [$groupOne->id, $groupTwo->id],
                'document' => UploadedFile::fake()->create('student-card.pdf', 120, 'application/pdf'),
            ]));

        $student = Student::with('groups')->first();

        $response->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => $linkedUser->id,
            'contact_preference' => 'email',
        ]);
        $this->assertEqualsCanonicalizing([$groupOne->id, $groupTwo->id], $student->groups->pluck('id')->all());
        $this->assertDatabaseHas('student_group', [
            'student_id' => $student->id,
            'group_id' => $groupOne->id,
            'joined_on' => '2025-09-01',
        ]);

        $this->assertNotNull($student->document_path);
        Storage::disk('public')->assertExists($student->document_path);
    }

    public function test_regular_user_can_only_create_their_own_student_record(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('students.store'), $this->studentPayload([
                'user_id' => 999999,
            ]));

        $student = Student::first();

        $response->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_regular_user_can_create_multiple_students_for_themselves(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this
            ->actingAs($user)
            ->post(route('students.store'), $this->studentPayload());

        $this
            ->actingAs($user)
            ->post(route('students.store'), $this->studentPayload([
                'student_number' => 'STU-2002',
                'email' => 'anna.second@example.com',
            ]));

        $this->assertDatabaseCount('students', 2);
        $this->assertSame(2, Student::query()->where('user_id', $user->id)->count());
    }

    public function test_student_update_replaces_the_uploaded_document(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'user',
        ]);
        [$groupOne, $groupTwo, $groupThree] = $this->createGroups(3);

        $student = Student::create(array_merge(
            $this->studentPayload([
                'user_id' => $user->id,
            ]),
            [
                'document_path' => UploadedFile::fake()->create('old.pdf', 50, 'application/pdf')->store('student-documents', 'public'),
            ],
        ));
        $student->groups()->attach([
            $groupOne->id => ['joined_on' => '2025-09-01'],
            $groupTwo->id => ['joined_on' => '2025-09-01'],
        ]);

        $oldPath = $student->document_path;

        $response = $this
            ->actingAs($user)
            ->put(route('students.update', $student), $this->studentPayload([
                'student_number' => 'STU-3001',
                'email' => 'updated.student@example.com',
                'group_ids' => [$groupOne->id, $groupThree->id],
                'document' => UploadedFile::fake()->create('new.pdf', 120, 'application/pdf'),
            ]));

        $student->refresh()->load('groups');

        $response->assertRedirect(route('students.show', $student));

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($student->document_path);

        $this->assertSame('STU-3001', $student->student_number);
        $this->assertSame('updated.student@example.com', $student->email);
        $this->assertEqualsCanonicalizing([$groupOne->id, $groupThree->id], $student->groups->pluck('id')->all());
        $this->assertDatabaseMissing('student_group', [
            'student_id' => $student->id,
            'group_id' => $groupTwo->id,
        ]);
    }

    public function test_student_show_displays_assigned_groups(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);
        [$groupOne, $groupTwo] = $this->createGroups();

        $student = Student::create($this->studentPayload([
            'user_id' => $user->id,
        ]));

        $student->groups()->attach([
            $groupOne->id => ['joined_on' => '2025-09-01'],
            $groupTwo->id => ['joined_on' => '2025-09-01'],
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('students.show', $student));

        $response
            ->assertOk()
            ->assertSee($groupOne->name)
            ->assertSee($groupTwo->name);
    }

    public function test_student_creation_validates_required_fields(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this
            ->actingAs($user)
            ->from(route('students.create'))
            ->post(route('students.store'), []);

        $response
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors([
                'student_number',
                'first_name',
                'last_name',
                'email',
                'date_of_birth',
                'enrollment_date',
                'address',
                'city',
                'contact_preference',
            ]);
    }

    /**
     * Build a valid student payload.
     *
     * @return array<string, mixed>
     */
    private function studentPayload(array $overrides = []): array
    {
        return array_merge([
            'student_number' => 'STU-2001',
            'first_name' => 'Anna',
            'last_name' => 'Kovacs',
            'email' => 'anna.kovacs@example.com',
            'phone' => '123456789',
            'date_of_birth' => '2000-01-01',
            'enrollment_date' => '2025-09-01',
            'address' => '1 Example Street',
            'city' => 'Budapest',
            'guardian_name' => 'Eva Kovacs',
            'guardian_phone' => '987654321',
            'contact_preference' => 'email',
            'is_active' => '1',
            'notes' => 'Test student',
        ], $overrides);
    }

    /**
     * Create groups for assignment tests.
     *
     * @return array<int, Group>
     */
    private function createGroups(int $count = 2): array
    {
        $course = Course::create([
            'name' => 'English Basics '.$count,
            'code' => 'CRS-'.$count.'-'.fake()->unique()->numberBetween(100, 999),
            'description' => 'Course for testing group assignment.',
            'duration_weeks' => 12,
            'price' => 120000,
            'is_active' => true,
        ]);

        $groups = [];

        for ($index = 1; $index <= $count; $index++) {
            $groups[] = Group::create([
                'course_id' => $course->id,
                'name' => 'Group '.$index,
                'code' => 'GRP-'.fake()->unique()->numberBetween(1000, 9999),
                'capacity' => 20,
                'start_date' => '2025-09-01',
                'end_date' => '2025-12-01',
                'is_active' => true,
            ]);
        }

        return $groups;
    }
}
