@extends('main')
@section('titulo', 'Início - PetShop Amigo Fiel')
@section('conteudo')
    @php($tipo = auth()->user()->tipo)

    <div class="mb-4">
        <h1 class="h3 mb-0">Início</h1>
    </div>

    <div class="row g-3">
        @if ($tipo === 'cliente')
            <div class="col-md-6">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Meus Pets</h5>
                        <a href="{{ route('pet.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
        @endif

        @if ($tipo === 'funcionario')
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Usuários</h5>
                        <a href="{{ route('usuario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Funcionários</h5>
                        <a href="{{ route('funcionario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Veterinários</h5>
                        <a href="{{ route('veterinario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Produtos</h5>
                        <a href="{{ route('produto.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Pets</h5>
                        <a href="{{ route('pet.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
        @endif

        @if (in_array($tipo, ['veterinario', 'funcionario'], true))
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Atendimentos</h5>
                        <a href="{{ route('atendimento.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Prontuários</h5>
                        <a href="{{ route('prontuario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Vacinas</h5>
                        <a href="{{ route('vacina.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Histórico de Vacinas</h5>
                        <a href="{{ route('historico-vacinas.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
        @endif

        @if ($tipo === 'veterinario')
            <div class="col-md-4 col-lg-3">
                <div class="card module-card h-100">
                    <div class="card-body d-flex flex-column align-items-start justify-content-between gap-4 p-4">
                        <h5 class="card-title mb-0 fw-semibold">Pets</h5>
                        <a href="{{ route('pet.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@stop
