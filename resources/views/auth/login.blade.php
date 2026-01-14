<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .login-box {
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            display: block;
            margin: 14px auto 0;
            padding: 10px 22px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        @if ($errors->has('email'))
            <div style="color:red; font-size:0.9em">{{ $errors->first('email') }}</div>
        @endif

        <input type="password" name="password" placeholder="Password" required>
        @if ($errors->has('password'))
            <div style="color:red; font-size:0.9em">{{ $errors->first('password') }}</div>
        @endif

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
