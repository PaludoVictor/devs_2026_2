@extends('main')
@section('titulo', !empty($data->lote) ? 'Editar Vacina' : 'Nova Vacina')
@section('conteudo')
    @php
        $action = !empty($data->lote)
            ? route('vacina.update', $data->lote)
            : route('vacina.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->lote) ? 'Editar Vacina' : 'Nova Vacina' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post">
                @csrf
                @if (!empty($data->lote))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="lote" class="form-label">Lote</label>
                        <input type="text" name="lote" id="lote" class="form-control"
                            value="{{ old('lote', $data->lote ?? '') }}"
                            {{ !empty($data->lote) ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-4">
                        <label for="nome" class="form-label">Nome</label>
                        <input type="text" name="nome" id="nome" class="form-control"
                            value="{{ old('nome', $data->nome ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="fabricante" class="form-label">Fabricante</label>
                        <input type="text" name="fabricante" id="fabricante" class="form-control"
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
