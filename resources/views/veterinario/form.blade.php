@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Veterinário' : 'Novo Veterinário')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('veterinario.update', $data->id)
            : route('veterinario.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Veterinário' : 'Novo Veterinário' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="user_id" class="form-label">Usuário</label>
                        <select name="user_id" id="user_id" class="form-select">
                            <option value="">Selecione um usuário...</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('user_id', $data->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="crmv" class="form-label">CRMV</label>
                        <input type="text" name="crmv" id="crmv" class="form-control"
                            value="{{ old('crmv', $data->crmv ?? '') }}" placeholder="Ex: CRMV-SC 12345">
                    </div>

                    <div class="col-md-2">
                        <label for="salario" class="form-label">Salário (R$)</label>
                        <input type="number" step="0.01" min="0" name="salario" id="salario" class="form-control"
                            value="{{ old('salario', $data->salario ?? '') }}" placeholder="0.00">
                    </div>

                    <div class="col-md-3">
                        <label for="especializacao" class="form-label">Especialização</label>
                        <input type="text" name="especializacao" id="especializacao" class="form-control"
                            value="{{ old('especializacao', $data->especializacao ?? '') }}" placeholder="Ex: Clínica Geral">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('veterinario.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
