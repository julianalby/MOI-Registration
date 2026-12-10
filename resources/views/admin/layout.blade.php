<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            color-scheme: light;
            scrollbar-color: #cbd5e1 transparent;
            zoom: 0.9;
        }

        body {
            margin: 0;
            background: #f8fafc;
            color: #1e293b;
            font: 14px Inter, system-ui, sans-serif;
        }

        main {
            max-width: 1100px;
            margin: auto;
            padding: 40px 16px;
        }

        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-top: 4px solid #2563eb;
            border-radius: 14px;
            padding: 24px;
        }

        .login {
            max-width: 380px;
            margin: 60px auto;
        }

        .bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 16px 0 8px;
        }

        input {
            width: 100%;
            height: 44px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 0 14px;
            font: inherit;
        }

        button, .button {
            background: #2563eb;
            color: #fff;
            border: 0;
            border-radius: 9px;
            padding: 11px 18px;
            font: 600 14px system-ui, sans-serif;
            cursor: pointer;
            text-decoration: none;
        }

        .login button {
            width: 100%;
            margin-top: 20px;
        }

        .error {
            color: #b91c1c;
        }

        .scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            vertical-align: top;
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        summary {
            color: #2563eb;
            cursor: pointer;
        }

        details div {
            margin-top: 8px;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <main>@yield('content')</main>
</body>
</html>
