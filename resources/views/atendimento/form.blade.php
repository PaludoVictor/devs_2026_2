@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Atendimento' : 'Novo Atendimento')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('atendimento.update', $data->id)
            : route('atendimento.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Atendimento' : 'Novo Atendimento' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="pet_id" class="form-label">Pet</label>
                        <select name="pet_id" id="pet_id" class="form-select" required>
                            <option value="">Selecione um pet...</option>
                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}"
                                    {{ old('pet_id', $data->pet_id ?? request('pet_id')) == $pet->id ? 'selected' : '' }}>
                                    {{ $pet->nome }} ({{ $pet->cliente->name ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="veterinario_id" class="form-label">Veterinário</label>
                        <select name="veterinario_id" id="veterinario_id" class="form-select" required>
                            <option value="">Selecione um veterinário...</option>
                            @foreach ($veterinarios as $vet)
                                <option value="{{ $vet->id }}"
                                    {{ old('veterinario_id', $data->veterinario_id ?? auth()->user()->veterinario?->id) == $vet->id ? 'selected' : '' }}>
                                    {{ $vet->user->name ?? '-' }} ({{ $vet->crmv }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="data_atendimento" class="form-label">Data e Hora</label>
                        <input type="datetime-local" name="data_atendimento" id="data_atendimento" class="form-control" required
                            value="{{ old('data_atendimento', isset($data->data_atendimento) ? $data->data_atendimento->format('Y-m-d\TH:i') : '') }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('atendimento.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
