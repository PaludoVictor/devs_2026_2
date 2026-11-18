<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">PetShop Vet</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('usuario*') ? 'active' : '' }}" href="{{ route('usuario.index') }}">Usuários</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('funcionario*') ? 'active' : '' }}" href="{{ route('funcionario.index') }}">Funcionários</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('veterinario*') ? 'active' : '' }}" href="{{ route('veterinario.index') }}">Veterinários</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
