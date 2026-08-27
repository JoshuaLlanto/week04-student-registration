<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_can_be_viewed(): void
    {
        $response = $this->get(route('students.create'));

        $response
            ->assertOk()
            ->assertSee('Create a student profile');
    }

    public function test_required_fields_are_validated(): void
    {
        $response = $this
            ->from(route('students.create'))
            ->post(route('students.store'), []);

        $response
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors([
                'student_id',
                'first_name',
                'last_name',
                'email',
                'mobile_number',
                'date_of_birth',
                'gender',
                'program',
                'year_level',
                'address',
                'profile_picture',
            ]);
    }

    public function test_student_can_be_registered_with_a_profile_picture(): void
    {
        Storage::fake('public');

        $response = $this->post(
            route('students.store'),
            $this->validStudentData()
        );

        $student = Student::sole();

        $response
            ->assertRedirect(route('students.show', $student))
            ->assertSessionHas(
                'success',
                'Student registered successfully!'
            );

        $this->assertDatabaseHas('students', [
            'student_id' => '2026-00001',
            'email' => 'joshua.llanto@example.com',
            'program' => 'BSIT',
            'year_level' => 3,
        ]);

        Storage::disk('public')
            ->assertExists($student->profile_picture);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('2026-00001')
            ->assertSee('Joshua')
            ->assertSee('Llanto');
    }

    public function test_student_id_and_email_must_be_unique(): void
    {
        Student::create($this->databaseStudentData());

        $response = $this
            ->from(route('students.create'))
            ->post(
                route('students.store'),
                $this->validStudentData()
            );

        $response
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors([
                'student_id',
                'email',
            ]);
    }

    private function validStudentData(array $overrides = []): array
    {
        return array_merge(
            $this->databaseStudentData(),
            [
                'profile_picture' => $this->fakeProfilePicture(),
            ],
            $overrides
        );
    }

    private function databaseStudentData(array $overrides = []): array
    {
        return array_merge([
            'student_id' => '2026-00001',
            'first_name' => 'Joshua',
            'middle_name' => null,
            'last_name' => 'Llanto',
            'email' => 'joshua.llanto@example.com',
            'mobile_number' => '09123456789',
            'date_of_birth' => '2004-01-15',
            'gender' => 'Male',
            'program' => 'BSIT',
            'year_level' => 3,
            'address' => 'Cavite, Philippines',
            'profile_picture' => 'student-profiles/existing.png',
        ], $overrides);
    }

    private function fakeProfilePicture(): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwC'
            . 'AAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()
            ->createWithContent('student.png', $png);
    }
}