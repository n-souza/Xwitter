<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Xwitter')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('build/.vite/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="app-shell">
        <header class="site-header">
            <div class="container header-inner">
                <a class="brand" href="{{ route('home') }}" aria-label="Página inicial do Xwitter">
                    <span class="brand-mark" aria-hidden="true">X</span>
                    <span class="brand-name">Xwitter</span>
                </a>

                <nav class="header-nav" aria-label="Navegação principal">
                    @if (auth()->check())
                        <span class="user-badge" title="{{ auth()->user()->email }}">{{ auth()->user()->email }}</span>
                        <a class="btn btn-ghost btn-sm" href="{{ route('painel') }}">Painel</a>
                        @can('viewAny', App\Models\User::class)
                            <a class="btn btn-ghost btn-sm" href="{{ route('admin') }}">Admin</a>
                        @endcan
                        <form method="POST" action="{{ route('logout') }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm">Sair</button>
                        </form>
                    @else
                        <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Entrar</a>
                    @endif
                </nav>
            </div>
        </header>

        <main class="container page-content">
            @yield('conteudo')
        </main>

        <footer class="site-footer">
            <div class="container">
                <small> Natália de Souza &copy; {{ date('Y') }} Xwitter</small>
            </div>
        </footer>
    </div>
</body>
</html>
