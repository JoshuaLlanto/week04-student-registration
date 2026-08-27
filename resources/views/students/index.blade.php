@extends('layouts.app')

@section('title', 'Registered Students')

@section('content')
    @php
        $programNames = [
            'BSIT' => 'BS Information Technology',
            'BSCS' => 'BS Computer Science',
            'BSIS' => 'BS Information Systems',
            'BSEMC' => 'BS Entertainment and Multimedia Computing',
        ];
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge text-bg-primary mb-2">Student Directory</span>
            <h1 class="fw-bold mb-1">Registered students</h1>
            <p class="text-secondary mb-0">
                View all successfully registered student profiles.
            </p>
        </div>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            Register new student
        </a>
    </div>

    <div class="card form-card overflow-hidden">
        @if ($students->isEmpty())
            <div class="card-body p-5 text-center">
                <div class="display-6 mb-3">👥</div>
                <h2 class="h4 fw-bold">No students registered</h2>
                <p class="text-secondary">
                    The student directory is currently empty.
                </p>

                <a href="{{ route('students.create') }}"
                   class="btn btn-primary">
                    Register the first student
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Student</th>
                            <th class="py-3">Student ID</th>
                            <th class="py-3">Program</th>
                            <th class="py-3">Year</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Registered</th>
                            <th class="px-4 py-3 text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($students as $student)
                            @php
                                $fullName = collect([
                                    $student->first_name,
                                    $student->middle_name,
                                    $student->last_name,
                                ])->filter()->implode(' ');
                            @endphp

                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img
                                            src="{{ asset('storage/' . $student->profile_picture) }}"
                                            alt="Profile picture of {{ $fullName }}"
                                            width="48"
                                            height="48"
                                            class="rounded-circle border"
                                            style="object-fit: cover;"
                                            loading="lazy"
                                        >

                                        <span class="fw-semibold">
                                            {{ $fullName }}
                                        </span>
                                    </div>
                                </td>

                                <td>{{ $student->student_id }}</td>

                                <td>
                                    {{ $programNames[$student->program] ?? $student->program }}
                                </td>

                                <td>Year {{ $student->year_level }}</td>

                                <td class="text-break">{{ $student->email }}</td>

                                <td>
                                    {{ $student->created_at->format('M j, Y') }}
                                </td>

                                <td class="px-4 text-end">
                                    <a
                                        href="{{ route('students.show', $student) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        View profile
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($students->hasPages())
                <div class="card-footer bg-white px-4 py-3">
                    {{ $students->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection