<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sleepy Panda')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #0a0a1a;
            --secondary-dark: #12122a;
            --card-dark: #1a1a3e;
            --accent-teal: #0fb9b1;
            --accent-teal-hover: #0da59e;
            --text-primary: #ffffff;
            --text-secondary: #a0a0c0;
            --border-color: #2a2a5a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-dark);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Auth Pages Background */
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
            padding: 20px;
        }

        .auth-card {
            background-color: var(--secondary-dark);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid var(--border-color);
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-logo img {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
        }

        .auth-logo h1 {
            font-size: 28px;
            font-weight: 600;
            color: var(--text-primary);
            font-style: italic;
        }

        .auth-subtitle {
            text-align: center;
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-label {
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-control {
            background-color: var(--card-dark);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 12px 15px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: var(--card-dark);
            border-color: var(--accent-teal);
            box-shadow: 0 0 0 3px rgba(15, 185, 177, 0.1);
            color: var(--text-primary);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        .btn-primary {
            background-color: var(--accent-teal);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 500;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary:hover:not(:disabled) {
            background-color: var(--accent-teal-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(15, 185, 177, 0.3);
        }

        .btn-primary:disabled {
            background-color: #2a5a5a;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .auth-link {
            text-align: center;
            margin-top: 20px;
        }

        .auth-link a {
            color: var(--accent-teal);
            text-decoration: none;
            font-size: 14px;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
        }

        .alert-success {
            background-color: rgba(15, 185, 177, 0.1);
            border: 1px solid rgba(15, 185, 177, 0.3);
            color: var(--accent-teal);
        }

        .input-group {
            position: relative;
        }

        .input-group .form-control {
            padding-right: 45px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            z-index: 10;
        }

        .password-toggle:hover {
            color: var(--accent-teal);
        }

        .form-check-input {
            background-color: var(--card-dark);
            border-color: var(--border-color);
        }

        .form-check-input:checked {
            background-color: var(--accent-teal);
            border-color: var(--accent-teal);
        }

        .form-check-label {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: var(--border-color);
        }

        .divider span {
            padding: 0 15px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        /* Logo placeholder styles */
        .logo-placeholder {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--accent-teal), #087d78);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 40px;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @yield('content')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>
