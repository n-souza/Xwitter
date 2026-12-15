<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema em manutenção</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <main class="container" style="min-height: 100vh; display: grid; place-items: center;">
        <div class="card" style="text-align: center; max-width: 520px; padding: 3rem 2rem;">
            <div class="brand-mark" style="margin: 0 auto 1rem; width: 52px; height: 52px; font-size: 1.4rem;">X</div>
            <h1>Em manutenção</h1>
            <p class="muted" style="margin: 0;">Estamos fazendo alguns ajustes. Voltamos em breve.</p>
        </div>
    </main>
</body>
</html>