
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile - Selera Rasa</title>

    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-guest/css/style.css') }}" rel="stylesheet">
</head>

<body>

    @include('layouts.partials.guest-navbar')

    <div class="container py-5">

        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold">My Profile</h1>
            <p class="text-muted">
                Welcome to Selera Rasa
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">

                <div class="card border-0 shadow rounded-4 p-4 p-md-5">

                    <div class="text-center">

                        @if($user->profile_picture)
                            <img src="{{ Storage::url($user->profile_picture) }}"
                                 alt="Profile Picture"
                                 class="rounded-circle shadow"
                                 style="width:170px;height:170px;object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width:170px;height:170px;">
                                <i class="fas fa-user fa-5x text-secondary"></i>
                            </div>
                        @endif

                        <h3 class="fw-bold mt-4">
                            {{ $user->name }}
                        </h3>

                        <p class="text-muted">
                            {{ $user->email }}
                        </p>

                        <span class="badge bg-primary px-3 py-2">
                            {{ ucfirst($user->role) }}
                        </span>

                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3">Personal Information</h5>

                    <div class="bg-light rounded-3 p-3 mb-3">
                        <small class="text-muted">Full Name</small>
                        <div class="fw-semibold">{{ $user->name }}</div>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <small class="text-muted">Email Address</small>
                        <div class="fw-semibold">{{ $user->email }}</div>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-primary w-100 py-2">
                        <i class="fas fa-edit me-2"></i>
                        Edit Profile
                    </a>

                    <a href="{{ url('/guest') }}"
                       class="btn btn-outline-secondary w-100 py-2 mt-3">
                        <i class="fas fa-arrow-left me-2"></i>
                        Back to Dashboard
                    </a>

                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.guest-footer')

    <script src="{{ asset('assets-guest/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
