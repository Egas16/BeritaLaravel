<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @extends('layouts.login')
</head>
<body>

<div class="login-container d-flex justify-content-center align-items-center vh-100">
    <div class="login-card p-4 shadow rounded" style="max-width:400px; width:100%;">
        <h3 class="text-center mb-4">Login</h3>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-login w-100">Login</button> 
        </form>

        <div class="mt-3 text-center">
            <a href="{{ route('public.index') }}" class="btn btn-back w-100">← Kembali</a>
        </div>

    </div>
</div>

</body>
</html>
