@extends('main')
@section('titulo', 'Início - PetShop Vet')
@section('conteudo')
    <div class="p-4 mb-4 bg-white rounded-3 shadow-sm">
        <h2 class="fw-bold">Sistema de Gestão PetShop & Clínica Veterinária</h2>
        <p class="text-muted mb-0">Selecione um dos módulos abaixo para gerenciar os cadastros.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Usuários</h5>
                    <p class="card-text text-muted flex-grow-1">Gerencie clientes, funcionários e veterinários cadastrados no sistema.</p>
                    <a href="{{ route('usuario.index') }}" class="btn btn-primary">Acessar Usuários</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Funcionários</h5>
                    <p class="card-text text-muted flex-grow-1">Gerencie os funcionários vinculados aos usuários, cargos e status.</p>
                    <a href="{{ route('funcionario.index') }}" class="btn btn-primary">Acessar Funcionários</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Veterinários</h5>
                    <p class="card-text text-muted flex-grow-1">Gerencie os veterinários vinculados aos usuários e seus registros CRMV.</p>
                    <a href="{{ route('veterinario.index') }}" class="btn btn-primary">Acessar Veterinários</a>
                </div>
            </div>
        </div>
    </div>
@stop
