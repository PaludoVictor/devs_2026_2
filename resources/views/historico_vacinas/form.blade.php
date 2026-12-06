@extends('main')
@section('titulo', isset($data) ? 'Editar Aplicação de Vacina' : 'Registrar Aplicação de Vacina')
@section('conteudo')
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">{{ isset($data) ? 'Editar Aplicação de Vacina' : 'Registrar Aplicação de Vacina' }}</h4>
        </div>
        <div class="card-body">
            @if ($pets->isEmpty() || $vacinas->isEmpty() || $veterinarios->isEmpty())
                <div class="alert alert-warning">Para registrar uma aplicação, é necessário ter pet, vacina e veterinário cadastrados.</div>
            @endif
            <form action="{{ isset($data) ? route('historico-vacinas.update', $data->id) : route('historico-vacinas.store') }}" method="post">
                @csrf
                @isset($data)
                    @method('PUT')
                @endisset

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="pet_id" class="form-label">Pet</label>
                        <select name="pet_id" id="pet_id" class="form-select" required>
                            <option value="">Selecione o pet...</option>
                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}" @selected(old('pet_id', $data->pet_id ?? request('pet_id')) == $pet->id)>
                                    {{ $pet->nome }} — Tutor: {{ $pet->cliente->name ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="vacina_lote" class="form-label">Vacina e lote</label>
                        <select name="vacina_lote" id="vacina_lote" class="form-select" required>
                            <option value="">Selecione a vacina...</option>
                            @foreach ($vacinas as $vacina)
                                <option value="{{ $vacina->lote }}" @selected((string) old('vacina_lote', $data->vacina_lote ?? request('vacina_lote')) === (string) $vacina->lote)>
                                    {{ $vacina->nome }} — Lote: {{ $vacina->lote }} ({{ $vacina->fabricante }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="veterinario_id" class="form-label">Veterinário responsável</label>
                        <select name="veterinario_id" id="veterinario_id" class="form-select" required>
                            <option value="">Selecione o veterinário...</option>
                            @foreach ($veterinarios as $veterinario)
                                <option value="{{ $veterinario->id }}" @selected(old('veterinario_id', $data->veterinario_id ?? auth()->user()->veterinario?->id) == $veterinario->id)>
                                    {{ $veterinario->nome }} ({{ $veterinario->crmv }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="data_aplicacao" class="form-label">Data de aplicação</label>
                        <input type="date" name="data_aplicacao" id="data_aplicacao" class="form-control" required
                            max="{{ now()->toDateString() }}"
                            value="{{ old('data_aplicacao', isset($data) ? $data->data_aplicacao->format('Y-m-d') : now()->toDateString()) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="proxima_dose" class="form-label">Próxima dose (opcional)</label>
                        <input type="date" name="proxima_dose" id="proxima_dose" class="form-control"
                            value="{{ old('proxima_dose', isset($data) ? $data->proxima_dose?->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success" @disabled($pets->isEmpty() || $vacinas->isEmpty() || $veterinarios->isEmpty())>Salvar</button>
                    <a href="{{ route('historico-vacinas.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
