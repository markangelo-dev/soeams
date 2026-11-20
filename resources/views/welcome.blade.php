
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SOEAMS | Welcome</title>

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

        .welcome-card {
            background: rgba(10, 25, 55, 0.75);
            width: 90%;
            max-width: 650px;
            padding: 45px;
            border-radius: 20px;
            text-align: center;
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 225, 255, 0.35);
            box-shadow: 0 0 35px rgba(0, 225, 255, 0.12);
        }

        .welcome-card h1 {
            color: #00e5ff;
            letter-spacing: 3px;
            text-shadow: 0 0 15px rgba(0, 225, 255, 0.3);
        }

        .welcome-card h4 {
            color: #ffffff;
            line-height: 1.5;
        }

        .welcome-card p {
            color: #c5d5e8;
        }

        .option-btn {
            display: block;
            padding: 15px;
            margin-top: 18px;
            border-radius: 10px;
            color: #06152d;
            text-decoration: none;
            font-weight: bold;
            transition: 0.25s;
        }

        .student-btn {
            background: #00bcd4;
            border: 1px solid #00e5ff;
        }

        .admin-btn {
            background: rgba(0, 225, 255, 0.08);
            border: 1px solid #00e5ff;
            color: #00e5ff;
        }

        .option-btn:hover {
            background: #00e5ff;
            color: #06152d;
            transform: translateY(-3px);
            box-shadow: 0 0 18px rgba(0, 225, 255, 0.3);
        }

        @media (max-width: 576px) {
            .welcome-card {
                padding: 30px 22px;
            }

            .welcome-card h4 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

    <div class="welcome-card">

        <h1 class="fw-bold">SOEAMS</h1>

        <h4 class="mt-3">
            Student Organization Event and Attendance Management System
        </h4>

        <p class="mt-3">
            Welcome! Please select your account type to continue.
        </p>

        <a href="{{ route('student.login') }}"
           class="option-btn student-btn">
            Student Login / Register
        </a>

        <a href="{{ route('admin.login') }}"
           class="option-btn admin-btn">
            Admin Login
        </a>

        <p class="mt-4 mb-0">
            © 2026 SOEAMS
        </p>

    </div>

</body>
</html>

