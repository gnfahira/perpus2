<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | StrawLibrary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #ffe4ec, #ffd1dc);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: #fff;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
        }

        .register-card h1 {
            text-align: center;
            color: #e6396b;
            margin-bottom: 8px;
        }

        .register-card p {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            font-size: 14px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #ddd;
            margin-top: 6px;
            outline: none;
        }

        input:focus {
            border-color: #e6396b;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: #e6396b;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #d12f5e;
        }

        .extra {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .extra a {
            color: #e6396b;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <h1>Register</h1>
        <p>Buat akun baru di StrawLibrary</p>

        @if($errors->any())
            <div style="background: #fee; padding: 12px; border-radius: 8px; margin-bottom: 16px; color: #c33;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li style="font-size: 13px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div style="background: #efe; padding: 12px; border-radius: 8px; margin-bottom: 16px; color: #3a3;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn-register">
                Daftar
            </button>
        </form>

        <div class="extra">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>

</body>
</html>
