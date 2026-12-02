
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CampusCare')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 30px 20px;
        }

        .auth-card {
            background: white;
            max-width: 450px;
            margin: 50px auto;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
        }

        .subtitle {
            color: #64748b;
            margin: 12px 0 25px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input:not([type="checkbox"]) {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        .btn {
            width: 100%;
            border: none;
            padding: 14px;
            background: #2563eb;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .auth-link {
            text-align: center;
            margin-top: 22px;
        }

        .auth-link a {
            color: #2563eb;
            text-decoration: none;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
        }
    </style>
</head>

<body>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
