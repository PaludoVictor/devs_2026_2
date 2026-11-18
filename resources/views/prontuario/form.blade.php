@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Prontuário' : 'Novo Prontuário')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('prontuario.update', $data->id)
            : route('prontuario.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Prontuário' : 'Novo Prontuário' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="atendimento_id" class="form-label">Atendimento (1:1)</label>
                        <select name="atendimento_id" id="atendimento_id" class="form-select">
                            <option value="">Selecione um atendimento...</option>
                            @foreach ($atendimentos as $atendimento)
                                <option value="{{ $atendimento->id }}"
                                    {{ old('atendimento_id', $data->atendimento_id ?? '') == $atendimento->id ? 'selected' : '' }}>
                                    #{{ $atendimento->id }} - {{ $atendimento->pet->nome ?? '-' }} |
                                    Vet: {{ $atendimento->veterinario->user->name ?? '-' }} |
                                    {{ $atendimento->data_atendimento?->format('d/m/Y H:i') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label for="sintomas" class="form-label">Sintomas</label>
                        <textarea name="sintomas" id="sintomas" rows="2" class="form-control">{{ old('sintomas', $data->sintomas ?? '') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="diagnostico" class="form-label">Diagnóstico</label>
                        <textarea name="diagnostico" id="diagnostico" rows="2" class="form-control">{{ old('diagnostico', $data->diagnostico ?? '') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="prescricao" class="form-label">Prescrição</label>
                        <textarea name="prescricao" id="prescricao" rows="2" class="form-control">{{ old('prescricao', $data->prescricao ?? '') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('prontuario.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
