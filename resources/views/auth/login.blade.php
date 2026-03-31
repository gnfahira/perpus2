<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | StrawLibrary</title>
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

        .login-card {
            background: #fff;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
        }

        .login-card h1 {
            text-align: center;
            color: #e6396b;
            margin-bottom: 10px;
        }

        .login-card p {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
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

        .btn-login {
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

        .btn-login:hover {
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

    <div class="login-card">
        <h1>Login</h1>
        <p>Masuk ke akun StrawLibrary kamu</p>

        <form method="POST" action="{{route('login')}}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="********" required>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

        <div class="extra">
            Belum punya akun?
            <a href="register">Daftar</a>
        </div>
    </div>

</body>
</html>
