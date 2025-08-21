<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Laravel</title>
    {{-- Importa o Bootstrap primeiro --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    {{-- Em seguida, importa o seu CSS personalizado para sobrescrever as cores --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Navbar (Barra de navegação no topo) -->
    <header>
        <nav class="navbar bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand text-white" href="{{ route('posts.index') }}">Mini-Blog</a>
            </div>
        </nav>
    </header>

    <!-- Conteúdo principal (onde as views serão injetadas) -->
    <div class="container mt-4">
        @yield('content')
    </div>

    <!-- Footer (Rodapé da página) -->
    <footer class="footer mt-auto py-3 bg-dark">
        <div class="container d-lg-flex justify-content-between">
            <span class="text-light">Mini-Blog © 2025</span>
        </div>
    </footer>
</body>
</html>