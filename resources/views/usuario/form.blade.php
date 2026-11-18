@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Usuário' : 'Novo Usuário')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('usuario.update', $data->id)
            : route('usuario.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Usuário' : 'Novo Usuário' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $data->name ?? '') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $data->email ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="cpf" class="form-label">CPF</label>
                        <input type="text" name="cpf" id="cpf" class="form-control"
                            value="{{ old('cpf', $data->cpf ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" name="telefone" id="telefone" class="form-control"
                            value="{{ old('telefone', $data->telefone ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="cliente" {{ old('tipo', $data->tipo ?? '') === 'cliente' ? 'selected' : '' }}>Cliente</option>
                            <option value="funcionario" {{ old('tipo', $data->tipo ?? '') === 'funcionario' ? 'selected' : '' }}>Funcionário</option>
                            <option value="veterinario" {{ old('tipo', $data->tipo ?? '') === 'veterinario' ? 'selected' : '' }}>Veterinário</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label for="endereco" class="form-label">Endereço</label>
                        <input type="text" name="endereco" id="endereco" class="form-control"
                            value="{{ old('endereco', $data->endereco ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="password" class="form-label">
                            Senha {{ !empty($data->id) ? '(deixe em branco para manter)' : '' }}
                        </label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('usuario.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
