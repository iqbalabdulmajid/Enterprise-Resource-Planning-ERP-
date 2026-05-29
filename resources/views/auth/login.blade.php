<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login ERP</title>
    <style>
        :root {
            color-scheme: light;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #e2e8f0 100%);
            color: #0f172a;
        }

        .card {
            width: min(420px, calc(100% - 32px));
            background: #ffffff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
        }

        p {
            margin-top: 0;
            color: #475569;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            margin-bottom: 14px;
            font-size: 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px 14px;
            border: 0;
            border-radius: 10px;
            background: #0f172a;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 14px;
        }

        .hint {
            margin-top: 14px;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>ERP Login</h1>
        <p>Masuk untuk mengakses modul bisnis.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">Login</button>
        </form>

        <div class="hint">
            Akun demo: admin@myerp.test, master@myerp.test, inventory@myerp.test, procurement@myerp.test,
            sales@myerp.test, finance@myerp.test (password: password)
        </div>
    </div>
</body>

</html>
