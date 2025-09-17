<?php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - UMKM SMART</title>
    <style>
        body {
            background-color: #f7c694;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 700px;
            margin: 40px auto;
            background-color: #a06a09;
            padding: 50px 0 50px 0;
            border-radius: 5px;
            box-shadow: 2px 2px 5px #888888;
        }
        .login-box {
            width: 400px;
            margin: 0 auto;
            text-align: center;
        }
        h1 {
            color: #222;
            font-size: 2em;
            margin-bottom: 10px;
            font-weight: bold;
        }
        h2 {
            color: #fff;
            font-size: 1.3em;
            margin-bottom: 25px;
            font-weight: bold;
        }
        label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            color: #fff;
            font-style: italic;
            font-weight: bold;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: none;
            border-radius: 3px;
            background-color: #f7c694;
            font-size: 1em;
        }
        .forgot-btn {
            float: right;
            margin-bottom: 18px;
            background: #fff;
            color: #222;
            border: none;
            padding: 7px 18px;
            border-radius: 3px;
            font-weight: bold;
            cursor: pointer;
        }
        .login-btn {
            width: 100%;
            background: #f7c694;
            color: #222;
            border: none;
            padding: 10px;
            border-radius: 3px;
            font-size: 1em;
            font-weight: bold;
            margin-bottom: 15px;
            cursor: pointer;
        }
        .register-btn {
            width: 100%;
            background: #fff;
            color: #222;
            border: none;
            padding: 10px;
            border-radius: 3px;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
        }
        .register-btn span {
            color: #000;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>UMKM SMART</h1>
            <h2>Login</h2>
            <form action="proses_login.php" method="post">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="button" class="forgot-btn" onclick="window.location.href='lupa_password.php'">Lupa Password?</button>
                <br><br>
                <button type="submit" class="login-btn">Login</button>
                <button type="button" class="register-btn" onclick="window.location.href='register.php'">
                    <span>Belum Punya Akun? Daftar</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>