<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    @vite('resources/sass/app.scss')
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-primary">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand mb-0 h1">
                <i class="bi-hexagon-fill me-2"></i> Data Master
            </a>

            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <hr class="d-lg-none text-white-50">

                <ul class="navbar-nav flex-row flex-wrap">
                    <li class="nav-item col-6 col-md-auto">
                        <a href="{{ route('home') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item col-6 col-md-auto">
                        <a href="{{ route('employees.index') }}" class="nav-link">Employee List</a>
                    </li>
                </ul>

                <hr class="d-lg-none text-white-50">

                <a href="{{ route('profile') }}" class="btn btn-outline-light my-2 ms-md-auto">
                    <i class="bi-person-circle me-1"></i> My Profile
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h4>Detail Employee</h4>
        <hr>

        <div class="row">
            <div class="col-md-6">

                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <h5>{{ $employee->firstname }}</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <h5>{{ $employee->lastname }}</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <h5>{{ $employee->email }}</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <h5>{{ $employee->age }}</h5>
                </div>

                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <h5>{{ $employee->position_name }}</h5>
                </div>

                <hr>

                <a href="{{ route('employees.index') }}" class="btn btn-primary">
                    Back
                </a>

            </div>
        </div>
    </div>

    @vite('resources/js/app.js')
</body>
</html>
