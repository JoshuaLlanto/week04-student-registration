<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Registration System')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f7fb;
            color: #172033;
        }

        .app-navbar {
            background: linear-gradient(135deg, #123a70, #1769aa);
        }

        .page-container {
            max-width: 1050px;
        }

        .form-card {
            border: 0;
            border-radius: 20px;
            box-shadow: 0 16px 45px rgba(25, 55, 95, 0.12);
        }

        .form-section {
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e7edf5;
        }

        .form-section:last-child {
            border-bottom: 0;
        }

        .section-title {
            color: #14528a;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .required {
            color: #dc3545;
        }

        .form-control,
        .form-select {
            min-height: 46px;
            border-radius: 10px;
        }

        textarea.form-control {
            min-height: 110px;
        }

        .btn-register {
            min-height: 48px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #14528a, #1985c5);
        }
    </style>
</head>

<body>
    <nav class="app-navbar py-3">
        <div class="container page-container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a class="text-white text-decoration-none fw-bold fs-5"
               href="{{ route('students.create') }}">
                Student Registration System
            </a>

            <div class="d-flex gap-3">
                <a class="text-white text-decoration-none"
                   href="{{ route('students.create') }}">
                    Register
                </a>

                <a class="text-white text-decoration-none"
                   href="{{ route('students.index') }}">
                    Students
                </a>
            </div>
        </div>
    </nav>

    <main class="container page-container py-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-secondary py-4">
        <small>ITST 302 – Week 4 Student Registration System</small>
    </footer>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')
</body>
</html>