@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Funcionário' : 'Novo Funcionário')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('funcionario.update', $data->id)
            : route('funcionario.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Funcionário' : 'Novo Funcionário' }}</h4>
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

                    <div class="col-md-3">
                        <label for="cargo" class="form-label">Cargo</label>
                        <input type="text" name="cargo" id="cargo" class="form-control"
                            value="{{ old('cargo', $data->cargo ?? '') }}" placeholder="Ex: Atendente, Banhista, Tosador">
                    </div>

                    <div class="col-md-2">
                        <label for="salario" class="form-label">Salário (R$)</label>
                        <input type="number" step="0.01" min="0" name="salario" id="salario" class="form-control"
                            value="{{ old('salario', $data->salario ?? '') }}" placeholder="0.00">
                    </div>

                    <div class="col-md-2">
                        <label for="data_admissao" class="form-label">Data de Admissão</label>
                        <input type="date" name="data_admissao" id="data_admissao" class="form-control"
                            value="{{ old('data_admissao', isset($data->data_admissao) ? $data->data_admissao->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('funcionario.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
