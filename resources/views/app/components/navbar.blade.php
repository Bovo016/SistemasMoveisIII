<nav class="navbar navbar-expand-lg navbar-dark navbar-neo fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand navbar-brand-neo d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <i class="fas fa-cube"></i> NeoShop
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navNeo" aria-controls="navNeo" aria-expanded="false" aria-label="Abrir navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navNeo">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Categorias -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle px-3" href="#" id="dropCategorias" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-tags me-1"></i> Categorias
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('categories.index') }}"><i class="fas fa-list me-2"></i> Listar</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.create') }}"><i class="fas fa-plus me-2"></i> Cadastrar</a></li>
                    </ul>
                </li>

                <!-- Produtos -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle px-3" href="#" id="dropProdutos" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-box me-1"></i> Produtos
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('products.index') }}"><i class="fas fa-grid-2 me-2"></i> Listar</a></li>
                        <li><a class="dropdown-item" href="{{ route('products.create') }}"><i class="fas fa-plus me-2"></i> Cadastrar</a></li>
                    </ul>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm"><i class="fas fa-right-to-bracket me-1"></i> Entrar</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm"><i class="fas fa-user-plus me-1"></i> Registrar</a>
            </div>
        </div>
    </div>
</nav>
