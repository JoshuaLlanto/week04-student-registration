@extends('layouts.app')

@section('title', 'Register Student')

@section('content')
    <div class="mb-4">
        <span class="badge text-bg-primary mb-2">Student Registration</span>
        <h1 class="fw-bold">Create a student profile</h1>
        <p class="text-secondary mb-0">
            Complete the form below. Fields marked with an asterisk are required.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm" role="alert">
            <h2 class="h6 fw-bold">Please correct the following errors:</h2>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card form-card">
        <div class="card-body p-4 p-lg-5">
            <form
                action="{{ route('students.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <section class="form-section">
                    <h2 class="section-title mb-3">Student identification</h2>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="student_id" class="form-label">
                                Student ID <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="student_id"
                                name="student_id"
                                value="{{ old('student_id') }}"
                                class="form-control @error('student_id') is-invalid @enderror"
                                placeholder="Example: 2026-00001"
                                maxlength="50"
                                required
                            >

                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="first_name" class="form-label">
                                First name <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                class="form-control @error('first_name') is-invalid @enderror"
                                maxlength="100"
                                required
                            >

                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="middle_name" class="form-label">
                                Middle name
                            </label>

                            <input
                                type="text"
                                id="middle_name"
                                name="middle_name"
                                value="{{ old('middle_name') }}"
                                class="form-control @error('middle_name') is-invalid @enderror"
                                maxlength="100"
                            >

                            @error('middle_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="last_name" class="form-label">
                                Last name <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                class="form-control @error('last_name') is-invalid @enderror"
                                maxlength="100"
                                required
                            >

                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h2 class="section-title mb-3">Contact information</h2>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Email address <span class="required">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="student@example.com"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="mobile_number" class="form-label">
                                Mobile number <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                id="mobile_number"
                                name="mobile_number"
                                value="{{ old('mobile_number') }}"
                                class="form-control @error('mobile_number') is-invalid @enderror"
                                placeholder="09123456789"
                                inputmode="numeric"
                                pattern="[0-9]{10,15}"
                                maxlength="15"
                                required
                            >

                            @error('mobile_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">
                                Complete address <span class="required">*</span>
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                class="form-control @error('address') is-invalid @enderror"
                                maxlength="1000"
                                required
                            >{{ old('address') }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h2 class="section-title mb-3">Academic and personal information</h2>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="date_of_birth" class="form-label">
                                Date of birth <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                id="date_of_birth"
                                name="date_of_birth"
                                value="{{ old('date_of_birth') }}"
                                max="{{ now()->subDay()->format('Y-m-d') }}"
                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                required
                            >

                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="gender" class="form-label">
                                Gender <span class="required">*</span>
                            </label>

                            <select
                                id="gender"
                                name="gender"
                                class="form-select @error('gender') is-invalid @enderror"
                                required
                            >
                                <option value="">Select gender</option>
                                <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                                <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                                <option value="Prefer not to say"
                                    @selected(old('gender') === 'Prefer not to say')>
                                    Prefer not to say
                                </option>
                            </select>

                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="program" class="form-label">
                                Program <span class="required">*</span>
                            </label>

                            <select
                                id="program"
                                name="program"
                                class="form-select @error('program') is-invalid @enderror"
                                required
                            >
                                <option value="">Select program</option>
                                <option value="BSIT" @selected(old('program') === 'BSIT')>
                                    BS Information Technology
                                </option>
                                <option value="BSCS" @selected(old('program') === 'BSCS')>
                                    BS Computer Science
                                </option>
                                <option value="BSIS" @selected(old('program') === 'BSIS')>
                                    BS Information Systems
                                </option>
                                <option value="BSEMC" @selected(old('program') === 'BSEMC')>
                                    BS Entertainment and Multimedia Computing
                                </option>
                            </select>

                            @error('program')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="year_level" class="form-label">
                                Year level <span class="required">*</span>
                            </label>

                            <select
                                id="year_level"
                                name="year_level"
                                class="form-select @error('year_level') is-invalid @enderror"
                                required
                            >
                                <option value="">Select year level</option>

                                @for ($year = 1; $year <= 4; $year++)
                                    <option value="{{ $year }}"
                                        @selected((string) old('year_level') === (string) $year)>
                                        Year {{ $year }}
                                    </option>
                                @endfor
                            </select>

                            @error('year_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="form-section">
                    <h2 class="section-title mb-3">Profile picture</h2>

                    <label for="profile_picture" class="form-label">
                        Upload image <span class="required">*</span>
                    </label>

                    <input
                        type="file"
                        id="profile_picture"
                        name="profile_picture"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        class="form-control @error('profile_picture') is-invalid @enderror"
                        required
                    >

                    <div class="form-text">
                        JPG, JPEG, or PNG only. Maximum file size: 2 MB.
                    </div>

                    @error('profile_picture')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <img
                        id="profilePreview"
                        class="img-thumbnail mt-3 d-none"
                        width="150"
                        height="150"
                        alt="Selected profile preview"
                        style="object-fit: cover;"
                    >
                </section>

                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary px-4">
                        Clear
                    </button>

                    <button type="submit" class="btn btn-primary btn-register px-5">
                        Register student
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const profileInput = document.getElementById('profile_picture');
    const profilePreview = document.getElementById('profilePreview');

    profileInput.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) {
            profilePreview.src = '';
            profilePreview.classList.add('d-none');
            return;
        }

        profilePreview.src = URL.createObjectURL(file);
        profilePreview.classList.remove('d-none');
    });
</script>
@endpush