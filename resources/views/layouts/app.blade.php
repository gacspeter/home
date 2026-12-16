<!doctype html>
<html lang="hu">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title') · Műhely</title>
        <style>
            * { box-sizing: border-box; }
            body { margin: 0; background: #f7f8f6; color: #0f172a; font: 16px system-ui, sans-serif; }
            .shell { max-width: 1152px; margin: auto; padding: 0 24px; }
            header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px 0; }
            .brand { display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 700; }
            .brand-icon { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 12px; background: #065f46; color: white; font-size: 18px; }
            main { padding: 48px 0; }
            h1, h2, h3, p { margin-top: 0; }
            h1 { font-size: clamp(32px, 5vw, 56px); letter-spacing: -.03em; line-height: 1.1; }
            p { color: #64748b; line-height: 1.7; }
            a { color: #047857; }
            button, .button { border: 1px solid #e2e8f0; border-radius: 9px; background: white; color: #475569; cursor: pointer; font: inherit; font-size: 14px; font-weight: 600; padding: 10px 15px; text-decoration: none; }
            button:hover, .button:hover { background: #f8fafc; }
            .primary { width: 100%; border-color: #065f46; background: #065f46; color: white; padding: 13px 18px; }
            .primary:hover { background: #047857; color: white; }
            input { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px 14px; font: inherit; }
            input:focus { outline: 3px solid #d1fae5; border-color: #047857; }
            label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; }
            .error { margin: 7px 0 0; color: #b91c1c; font-size: 13px; }
            .muted { color: #64748b; }
            @media (max-width: 600px) { main { padding: 32px 0; } }
        </style>
    </head>
    <body>
        <div class="shell">
            <header>
                <a class="brand" href="/" style="color: inherit; text-decoration: none">
                    <span class="brand-icon" aria-hidden="true">M</span><span>Műhely</span>
                </a>
                @auth
                    <form method="post" action="/logout">
                        @csrf
                        <button type="submit">Kijelentkezés</button>
                    </form>
                @endauth
            </header>
            @yield('content')
            <footer class="muted" style="padding: 20px 0; font-size: 12px">Műhely · a saját digitális tered</footer>
        </div>
    </body>
</html>
