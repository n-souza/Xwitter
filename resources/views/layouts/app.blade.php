<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Xwitter')</title>
</head>
<body>
    <header>
        <h1>Xwitter</h1>
        @if (session('usuario'))
            <span>Logado como {{ session('usuario') }}</span>
        @endif
    </header>

    <main>
        @yield('conteudo')
    </main>
</body>
</html>