<nav class="navbar navbar-expand-lg app-navbar bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">PetShop Amigo Fiel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            @auth
                @php($tipo = auth()->user()->tipo)
                <ul class="navbar-nav flex-wrap me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Início</a>
                    </li>

                    @if ($tipo === 'funcionario')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('usuario*') ? 'active' : '' }}" href="{{ route('usuario.index') }}">Usuários</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('funcionario*') ? 'active' : '' }}" href="{{ route('funcionario.index') }}">Funcionários</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('veterinario*') ? 'active' : '' }}" href="{{ route('veterinario.index') }}">Veterinários</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('produto*') ? 'active' : '' }}" href="{{ route('produto.index') }}">Produtos</a>
                        </li>
                    @endif

                    @if (in_array($tipo, ['veterinario', 'funcionario'], true))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('atendimento*') ? 'active' : '' }}" href="{{ route('atendimento.index') }}">Atendimentos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('prontuario*') ? 'active' : '' }}" href="{{ route('prontuario.index') }}">Prontuários</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('vacina*') ? 'active' : '' }}" href="{{ route('vacina.index') }}">Vacinas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('historico-vacinas*') ? 'active' : '' }}" href="{{ route('historico-vacinas.index') }}">Histórico de Vacinas</a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('pet*') ? 'active' : '' }}" href="{{ route('pet.index') }}">
                            {{ $tipo === 'cliente' ? 'Meus Pets' : 'Pets' }}
                        </a>
                    </li>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-3 navbar-account">
                    <span class="small">
                        {{ auth()->user()->name }}
                        <span class="badge text-bg-light border text-capitalize ms-1">{{ $tipo }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="post" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Sair</button>
                    </form>
                </div>
            @else
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('login') ? 'active' : '' }}" href="{{ route('login') }}">Entrar</a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>
