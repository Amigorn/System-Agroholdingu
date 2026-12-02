<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brak uprawnień (403)</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
        }
        .card {
            max-width: 440px;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .code {
            font-size: 0.875rem;
            font-weight: 700;
            color: #dc2626;
            margin-bottom: 0.5rem;
        }
        h1 {
            font-size: 1.5rem;
            margin: 0 0 0.75rem;
        }
        p {
            color: #475569;
            margin: 0 0 1.5rem;
            line-height: 1.5;
        }
        a.btn {
            display: inline-block;
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="code">Błąd 403</div>
        <h1>Nie masz uprawnień</h1>
        <p>Twoja rola w systemie nie pozwala na wyświetlenie lub modyfikację tego zasobu.</p>
        <a class="btn" href="{{ url('/admin') }}">Wróć do panelu</a>
    </div>
</body>
</html>