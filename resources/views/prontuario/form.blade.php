@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Prontuário' : 'Novo Prontuário')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('prontuario.update', $data->id)
            : route('prontuario.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Prontuário' : 'Novo Prontuário' }}</h4>
        </div>
        <div class="card-body">
            @if ($atendimentos->isEmpty())
                <div class="alert alert-warning">
                    Não há atendimentos sem prontuário.
                    <a href="{{ route('atendimento.create') }}" class="alert-link">Cadastre um atendimento</a> para continuar.
                </div>
            @endif
            <form action="{{ $action }}" method="post" enctype="multipart/form-data">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="atendimento_id" class="form-label">Atendimento</label>
                        <select name="atendimento_id" id="atendimento_id" class="form-select" required>
                            <option value="">Selecione um atendimento...</option>
                            @foreach ($atendimentos as $atendimento)
                                <option value="{{ $atendimento->id }}"
                                    {{ old('atendimento_id', $data->atendimento_id ?? request('atendimento_id')) == $atendimento->id ? 'selected' : '' }}>
                                    #{{ $atendimento->id }} - {{ $atendimento->pet->nome ?? '-' }} |
                                    Vet: {{ $atendimento->veterinario->user->name ?? '-' }} |
                                    {{ $atendimento->data_atendimento?->format('d/m/Y H:i') }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Cada atendimento pode ter um único prontuário.</div>
                    </div>

                    <div class="col-md-12">
                        <label for="sintomas" class="form-label">Sintomas</label>
                        <textarea name="sintomas" id="sintomas" rows="3" class="form-control" required maxlength="10000">{{ old('sintomas', $data->sintomas ?? '') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="diagnostico" class="form-label">Diagnóstico</label>
                        <textarea name="diagnostico" id="diagnostico" rows="3" class="form-control" required maxlength="10000">{{ old('diagnostico', $data->diagnostico ?? '') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label for="prescricao" class="form-label">Prescrição</label>
                        <textarea name="prescricao" id="prescricao" rows="3" class="form-control" required maxlength="10000">{{ old('prescricao', $data->prescricao ?? '') }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label for="imagem" class="form-label">Imagem do prontuário (opcional)</label>
                        <input type="file" name="imagem" id="imagem" class="form-control" accept="image/png,image/jpeg" aria-describedby="imagem-ajuda">
                        <div class="form-text" id="imagem-ajuda">Foto de exame ou registro clínico, em PNG ou JPEG, até 2 MB. Envie outra imagem para substituir a atual.</div>
                        @if (!empty($data->imagem))
                            <img src="{{ asset('storage/' . $data->imagem) }}" alt="Imagem atual do prontuário" class="img-thumbnail mt-3" style="max-width: 240px; max-height: 180px;">
                        @endif
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success" @disabled($atendimentos->isEmpty())>Salvar</button>
                    <a href="{{ route('prontuario.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
