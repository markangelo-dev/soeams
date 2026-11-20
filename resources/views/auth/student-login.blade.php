
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Student Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    @include('partials.theme')

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 90%;
            max-width: 430px;
            padding: 35px;
            border-radius: 18px;
            background: rgba(10, 25, 55, 0.75);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 225, 255, 0.35);
            box-shadow: 0 0 30px rgba(0, 225, 255, 0.12);
        }

        .login-card h2 {
            color: #00e5ff !important;
            letter-spacing: 2px;
        }

        .login-card h5 {
            color: #ffffff;
        }

        .login-card .form-label {
            color: #dceeff;
        }

        .login-card .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(0, 225, 255, 0.25);
            color: #ffffff;
            padding: 11px;
        }

        .login-card .form-control::placeholder {
            color: #aabbd0;
        }

        .login-card .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #00e5ff;
            color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 225, 255, 0.2);
        }

        .btn-login {
            background: #00bcd4;
            color: #06152d;
            width: 100%;
            padding: 11px;
            font-weight: bold;
            border: 1px solid #00e5ff;
            border-radius: 8px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #00e5ff;
            color: #06152d;
            box-shadow: 0 0 15px rgba(0, 225, 255, 0.35);
        }

        .login-card p {
            color: #c5d5e8;
        }

        .login-card a {
            color: #00e5ff;
            text-decoration: none;
        }

        .login-card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">

        <h2 class="text-center fw-bold">SOEAMS</h2>

        <h5 class="text-center mb-4">Student Login</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('student.login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-login">
                Login
            </button>
        </form>

        <p class="text-center mt-3 mb-1">
            Don't have an account?
            <a href="{{ route('student.register') }}">Register here</a>
        </p>

        <p class="text-center mb-0">
            <a href="{{ route('welcome') }}">Back to Home</a>
        </p>

    </div>

</body>
</html>

