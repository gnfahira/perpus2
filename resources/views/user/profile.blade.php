<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}
</style>
</head>

<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <h3 style="color:#ff4d6d;">👤 Edit Profil</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-4 shadow-sm">
        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name"
                       value="{{ $user->name }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ $user->email }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Password Baru (Opsional)</label>
                <input type="password" name="password"
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-danger">
                💾 Simpan Perubahan
            </button>
        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
