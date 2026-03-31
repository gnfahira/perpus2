<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>StrawLibrary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffd6e8, #ffffff);
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #e63946;
        }

        .profile-buttons {
            display: flex;
            gap: 10px;
        }

        .profile-buttons a {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            transition: 0.3s;
        }

        .login {
            color: #e63946;
            border: 1px solid #e63946;
        }

        .login:hover {
            background-color: #e63946;
            color: white;
        }

        .register {
            background-color: #e63946;
            color: white;
        }

        .register:hover {
            background-color: #c1121f;
        }

        /* Hero Section */
        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 48px;
            color: #e63946;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            color: #555;
            max-width: 600px;
            margin-bottom: 30px;
        }

        .hero button {
            padding: 14px 30px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            background-color: #ff4d6d;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .hero button:hover {
            background-color: #e63946;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 14px;
        }

        body {
        min-height: 100vh;
        background: linear-gradient(135deg, #ffd6e8, #ffffff);
        display: flex;
        flex-direction: column;
        }

        .hero {
        flex: 1;
        }

        .hero-box {
        background: rgba(255, 255, 255, 0.85);
        padding: 40px 30px;
        border-radius: 20px;
        max-width: 700px;
        box-shadow: 0 10px 30px rgba(230, 57, 70, 0.2);
        }

        @media (max-width: 600px) {
            .hero h1 {
                font-size: 36px;
            }

            .navbar {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <div class="logo">📚 StrawLibrary</div>
        <div class="profile-buttons">
            <a href="login" class="login">Login</a>
        </div>
    </div>

    <div class="hero">
    <div class="hero-box">
        <h1>Welcome to StrawLibrary</h1>
        <p>
            Perpustakaan Semanis Strawberry 🍓<br><br>
            Tempat baca online yang lucu, ringan, dan seru.<br>
            Temukan buku favoritmu, baca kapan saja, dan nikmati manisnya pengetahuan di StrawLibrary 📚<br><br>
            Yuk, mulai baca sekarang!
        </p>
    </div>
</div>


    <!-- Footer -->
    <footer>
        © 2026 StrawLibrary • Perpustakaan Digital
    </footer>

</body>
</html>
