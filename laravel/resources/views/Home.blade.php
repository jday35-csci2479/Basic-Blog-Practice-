<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="{{ asset('css/Home.css') }}">
</head>
<body>
    @auth
    <p>Thank you for logging in!</p>
    <form action="/logout" method="POST">
        @csrf
        <button>Logout</button>
    @else
<div class="form">
        <h2>Register</h2>
        <form action="/register" method="POST">
            @csrf
            <input name="name" placeholder="name">
            <input name="email" placeholder="email">
            <input name="password" placeholder="password">
            <button>Register</button>

            @if ($errors->any())
    <div class="errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        </form>
    </div>

    <div class="form">
        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input name="login_name" placeholder="name">
            <input name="login_password" placeholder="password">
            <button>Login</button>

            @if ($errors->any())
    <div class="errors">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        </form>
    </div>

</body>
    @endauth

</html>