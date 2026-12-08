
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile - Selera Rasa</title>

    <link href="{{ asset('assets-guest/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-guest/css/style.css') }}" rel="stylesheet">
</head>

<body>

    @include('layouts.partials.guest-navbar')

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold">Edit Profile</h1>
            <p class="text-muted">
                Kelola foto profil akun Selera Rasa kamu
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">

                <div class="card border-0 shadow p-4 p-md-5 rounded-4">

                    <div class="text-center mb-4">
                        @if($user->profile_picture)
                            <img src="{{ Storage::url($user->profile_picture) }}"
                                 class="rounded-circle shadow"
                                 style="width:150px;height:150px;object-fit:cover;"
                                 alt="Profile Picture">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                 style="width:150px;height:150px;">
                                <i class="fas fa-user fa-4x text-secondary"></i>
                            </div>
                        @endif

                        <h4 class="fw-bold mt-3">{{ $user->name }}</h4>
                        <p class="text-muted">{{ $user->email }}</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Choose Profile Picture
                            </label>

                            <input type="file"
                                   name="profile_picture"
                                   class="form-control"
                                   accept="image/*"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 py-2">
                            <i class="fas fa-save me-2"></i>
                            Update Profile
                        </button>
                    </form>

                    @if($user->profile_picture)
                        <form action="{{ route('profile.destroy') }}"
                              method="POST"
                              class="mt-3"
                              onsubmit="return confirm('Yakin ingin menghapus foto profil?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-outline-danger w-100 py-2">
                                Delete Profile Picture
                            </button>
                        </form>
                    @endif

                    <div class="text-center mt-4">
                        <a href="{{ route('profile.show') }}"
                           class="text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to Profile
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.guest-footer')

    <script src="{{ asset('assets-guest/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
