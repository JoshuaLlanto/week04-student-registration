@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
    @php
        $programNames = [
            'BSIT' => 'BS Information Technology',
            'BSCS' => 'BS Computer Science',
            'BSIS' => 'BS Information Systems',
            'BSEMC' => 'BS Entertainment and Multimedia Computing',
        ];

        $fullName = collect([
            $student->first_name,
            $student->middle_name,
            $student->last_name,
        ])->filter()->implode(' ');
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge text-bg-success mb-2">Registered Student</span>
            <h1 class="fw-bold mb-1">Student profile</h1>
            <p class="text-secondary mb-0">
                Registration information and uploaded profile picture.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('students.index') }}"
               class="btn btn-outline-primary">
                View all students
            </a>

            <a href="{{ route('students.create') }}"
               class="btn btn-primary">
                Register another student
            </a>
        </div>
    </div>

    <div class="card form-card overflow-hidden">
        <div class="card-body p-4 p-lg-5">
            <div class="row g-5">
                <div class="col-lg-4 text-center">
                    <img
                        src="{{ asset('storage/' . $student->profile_picture) }}"
                        alt="Profile picture of {{ $fullName }}"
                        class="img-fluid rounded-circle border border-light shadow"
                        width="220"
                        height="220"
                        style="aspect-ratio: 1; object-fit: cover; border-width: 4px !important;"
                    >

                    <h2 class="h4 fw-bold mt-4 mb-1">{{ $fullName }}</h2>
                    <p class="text-primary fw-semibold mb-1">
                        {{ $student->student_id }}
                    </p>
                    <p class="text-secondary mb-0">
                        {{ $programNames[$student->program] ?? $student->program }}
                    </p>
                </div>

                <div class="col-lg-8">
                    <section class="form-section">
                        <h2 class="section-title mb-3">Personal information</h2>

                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="text-secondary small">First name</div>
                                <div class="fw-semibold">{{ $student->first_name }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Middle name</div>
                                <div class="fw-semibold">
                                    {{ $student->middle_name ?: 'Not provided' }}
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Last name</div>
                                <div class="fw-semibold">{{ $student->last_name }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Gender</div>
                                <div class="fw-semibold">{{ $student->gender }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Date of birth</div>
                                <div class="fw-semibold">
                                    {{ $student->date_of_birth->format('F j, Y') }}
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Year level</div>
                                <div class="fw-semibold">
                                    Year {{ $student->year_level }}
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="form-section">
                        <h2 class="section-title mb-3">Contact information</h2>

                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="text-secondary small">Email address</div>
                                <div class="fw-semibold text-break">
                                    {{ $student->email }}
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Mobile number</div>
                                <div class="fw-semibold">
                                    {{ $student->mobile_number }}
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-secondary small">Complete address</div>
                                <div class="fw-semibold">
                                    {{ $student->address }}
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="small text-secondary">
                        Registered on {{ $student->created_at->format('F j, Y \a\t g:i A') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection