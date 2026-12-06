@extends('main')
@section('titulo', isset($data) ? 'Editar Vacina' : 'Nova Vacina')
@section('conteudo')
    @php
        $action = isset($data)
            ? route('vacina.update', $data->lote)
            : route('vacina.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h4 class="mb-0">{{ isset($data) ? 'Editar Vacina' : 'Nova Vacina' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (isset($data))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="lote" class="form-label">Lote</label>
                        <input type="text" name="lote" id="lote" class="form-control" required maxlength="50"
                            value="{{ old('lote', $data->lote ?? '') }}"
                            {{ isset($data) ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-4">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" name="nome" id="nome" class="form-control" required maxlength="100"
                            value="{{ old('nome', $data->nome ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="fabricante" class="form-label">Fabricante</label>
                        <input type="text" name="fabricante" id="fabricante" class="form-control" required maxlength="100"
                            value="{{ old('fabricante', $data->fabricante ?? '') }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('vacina.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
