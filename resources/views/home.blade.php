@extends('main')
@section('titulo', 'Início - PetShop Amigo Fiel')
@section('conteudo')
    @php($tipo = auth()->user()->tipo)

    <div class="p-4 mb-4 bg-white rounded-3 shadow-sm">
        <h2 class="fw-bold">Sistema PetShop Amigo Fiel</h2>
        <p class="text-muted mb-0">
            Bem-vindo(a), <strong>{{ auth()->user()->name }}</strong>
            (<span class="text-capitalize">{{ $tipo }}</span>).
            Selecione um dos módulos disponíveis para o seu perfil.
        </p>
    </div>

    <div class="row g-3">
        @if ($tipo === 'cliente')
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Meus Pets e Histórico</h5>
                        <p class="card-text text-muted flex-grow-1">
                            Gerencie seus pets cadastrados e consulte o histórico de atendimentos, prontuários e vacinação.
                        </p>
                        <a href="{{ route('pet.index') }}" class="btn btn-primary">Acessar Meus Pets</a>
                    </div>
                </div>
            </div>
        @endif

        @if ($tipo === 'funcionario')
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Usuários</h5>
                        <p class="card-text text-muted flex-grow-1">Clientes, funcionários e veterinários, com relatório PDF e gráfico.</p>
                        <a href="{{ route('usuario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Funcionários</h5>
                        <p class="card-text text-muted flex-grow-1">Cargos, salários e data de admissão vinculados aos usuários.</p>
                        <a href="{{ route('funcionario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Veterinários</h5>
                        <p class="card-text text-muted flex-grow-1">CRMV, salários e especializações vinculados aos usuários.</p>
                        <a href="{{ route('veterinario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Produtos</h5>
                        <p class="card-text text-muted flex-grow-1">Controle de estoque com aviso de reposição e upload de foto.</p>
                        <a href="{{ route('produto.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Pets</h5>
                        <p class="card-text text-muted flex-grow-1">Cadastro geral de pets, relatório PDF e gráfico por espécie.</p>
                        <a href="{{ route('pet.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
        @endif

        @if ($tipo === 'veterinario')
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Atendimentos</h5>
                        <p class="card-text text-muted flex-grow-1">Realizar atendimentos clínicos vinculados a pets e veterinários.</p>
                        <a href="{{ route('atendimento.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Prontuários</h5>
                        <p class="card-text text-muted flex-grow-1">Preencher sintomas, diagnósticos e prescrições (1:1 com atendimento).</p>
                        <a href="{{ route('prontuario.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Vacinas</h5>
                        <p class="card-text text-muted flex-grow-1">Controle de lotes, nomes e fabricantes de vacinas.</p>
                        <a href="{{ route('vacina.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Pets</h5>
                        <p class="card-text text-muted flex-grow-1">Consultar pets e seus históricos clínicos e vacinais.</p>
                        <a href="{{ route('pet.index') }}" class="btn btn-primary">Acessar</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@stop
