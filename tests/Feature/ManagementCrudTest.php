<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagementCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_crud_flow_works(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'Mathematics',
            'code' => 'MATH-101',
            'description' => 'Introductory course',
            'duration_weeks' => 14,
            'price' => 250.50,
            'is_active' => '1',
        ]);

        $course = Course::first();

        $createResponse->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'code' => 'MATH-101']);

        $updateResponse = $this->actingAs($user)->put(route('courses.update', $course), [
            'name' => 'Advanced Mathematics',
            'code' => 'MATH-101',
            'description' => 'Updated course',
            'duration_weeks' => 16,
            'price' => 300,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'name' => 'Advanced Mathematics']);

        $deleteResponse = $this->actingAs($user)->delete(route('courses.destroy', $course));

        $deleteResponse->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_groups_crud_flow_works(): void
    {
        $user = User::factory()->create();
        $course = $this->createCourse();

        $createResponse = $this->actingAs($user)->post(route('groups.store'), [
            'course_id' => $course->id,
            'name' => 'Morning Group',
            'code' => 'GRP-100',
            'capacity' => 18,
            'start_date' => '2025-09-01',
            'end_date' => '2025-12-01',
            'is_active' => '1',
        ]);

        $group = Group::first();

        $createResponse->assertRedirect(route('groups.show', $group));
        $this->assertDatabaseHas('groups', ['id' => $group->id, 'code' => 'GRP-100']);

        $updateResponse = $this->actingAs($user)->put(route('groups.update', $group), [
            'course_id' => $course->id,
            'name' => 'Evening Group',
            'code' => 'GRP-100',
            'capacity' => 22,
            'start_date' => '2025-09-15',
            'end_date' => '2025-12-15',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('groups.show', $group));
        $this->assertDatabaseHas('groups', ['id' => $group->id, 'name' => 'Evening Group']);

        $deleteResponse = $this->actingAs($user)->delete(route('groups.destroy', $group));

        $deleteResponse->assertRedirect(route('groups.index'));
        $this->assertDatabaseMissing('groups', ['id' => $group->id]);
    }

    public function test_payments_crud_flow_works(): void
    {
        $user = User::factory()->create();
        $course = $this->createCourse();
        $student = $this->createStudent($user);

        $createResponse = $this->actingAs($user)->post(route('payments.store'), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 125.75,
            'due_date' => '2025-10-01',
            'paid_at' => null,
            'status' => 'pending',
            'reference' => 'INV-001',
        ]);

        $payment = \App\Models\Payment::first();

        $createResponse->assertRedirect(route('payments.show', $payment));
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'reference' => 'INV-001']);

        $updateResponse = $this->actingAs($user)->put(route('payments.update', $payment), [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'amount' => 125.75,
            'due_date' => '2025-10-01',
            'paid_at' => '2025-10-02',
            'status' => 'paid',
            'reference' => 'INV-002',
        ]);

        $updateResponse->assertRedirect(route('payments.show', $payment));
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid', 'reference' => 'INV-002']);

        $deleteResponse = $this->actingAs($user)->delete(route('payments.destroy', $payment));

        $deleteResponse->assertRedirect(route('payments.index'));
        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }

    public function test_timetable_entries_crud_flow_works(): void
    {
        $user = User::factory()->create();
        $course = $this->createCourse();
        $group = Group::create([
            'course_id' => $course->id,
            'name' => 'Weekend Group',
            'code' => 'GRP-200',
            'capacity' => 20,
            'start_date' => '2025-09-01',
            'end_date' => '2025-12-01',
            'is_active' => true,
        ]);

        $createResponse = $this->actingAs($user)->post(route('timetable_entries.store'), [
            'course_id' => $course->id,
            'group_id' => $group->id,
            'day_of_week' => 'saturday',
            'entry_date' => '2025-09-06',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'room' => 'A101',
            'is_online' => '1',
        ]);

        $entry = \App\Models\TimetableEntry::first();

        $createResponse->assertRedirect(route('timetable_entries.show', $entry));
        $this->assertDatabaseHas('timetable_entries', ['id' => $entry->id, 'day_of_week' => 'saturday']);

        $updateResponse = $this->actingAs($user)->put(route('timetable_entries.update', $entry), [
            'course_id' => $course->id,
            'group_id' => $group->id,
            'day_of_week' => 'sunday',
            'entry_date' => '2025-09-07',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'room' => 'B202',
            'is_online' => '0',
        ]);

        $updateResponse->assertRedirect(route('timetable_entries.show', $entry));
        $this->assertDatabaseHas('timetable_entries', ['id' => $entry->id, 'day_of_week' => 'sunday', 'room' => 'B202']);

        $deleteResponse = $this->actingAs($user)->delete(route('timetable_entries.destroy', $entry));

        $deleteResponse->assertRedirect(route('timetable_entries.index'));
        $this->assertDatabaseMissing('timetable_entries', ['id' => $entry->id]);
    }

    private function createCourse(): Course
    {
        return Course::create([
            'name' => 'Science',
            'code' => 'SCI-100',
            'description' => 'Base course',
            'duration_weeks' => 10,
            'price' => 100,
            'is_active' => true,
        ]);
    }

    private function createStudent(User $user): Student
    {
        return Student::create([
            'user_id' => $user->id,
            'student_number' => 'STD-100',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'student@example.com',
            'phone' => '123456789',
            'date_of_birth' => '2000-01-01',
            'enrollment_date' => '2025-09-01',
            'address' => '1 Demo Street',
            'city' => 'Budapest',
            'guardian_name' => 'Guardian',
            'guardian_phone' => '987654321',
            'contact_preference' => 'email',
            'is_active' => true,
            'notes' => 'Test record',
        ]);
    }
}
