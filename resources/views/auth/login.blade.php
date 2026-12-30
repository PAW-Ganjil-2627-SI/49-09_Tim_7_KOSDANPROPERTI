<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
      
        body {
            box-sizing: border-box;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .login-box {
            width: 100%;
            max-width: 400px; /* atur lebar kotak di sini */
        }
        .login-box h2 {
            box-sizing: border-box;
            width: 100%;
            text-align: center;
        }
        .login-box input,
        .login-box button {
            box-sizing: border-box;
            width: 100%;
            max-width: none;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p style="color:red">{{ $message }}</p>
            @enderror
            <br><br>

            <label>Password</label><br>
            <input type="password" name="password" required>
            <br><br>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>