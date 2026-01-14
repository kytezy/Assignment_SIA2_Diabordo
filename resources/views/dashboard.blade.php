<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background: #f8fafc; }
        .container { max-width: 800px; margin: 60px auto; background: white; padding: 20px; border-radius:8px; box-shadow:0 0 10px #ddd; }
        form button { background:#e3342f; color:white; border:none; padding:8px 12px; border-radius:4px; cursor:pointer; }
    </style>
</head>
<body>

<div class="container">
    <h1>Dashboard</h1>
    <p>Welcome, {{ Auth::user() ? Auth::user()->name : 'User' }}!</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>

</body>
</html>
