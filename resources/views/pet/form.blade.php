@extends('main')
@section('titulo', !empty($data->id) ? 'Editar Pet' : 'Novo Pet')
@section('conteudo')
    @php
        $action = !empty($data->id)
            ? route('pet.update', $data->id)
            : route('pet.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->id) ? 'Editar Pet' : 'Novo Pet' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post" enctype="multipart/form-data">
                @csrf
                @if (!empty($data->id))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="cliente_id" class="form-label">Tutor (Cliente)</label>
                        @if (auth()->user()->tipo === 'cliente')
                            <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                        @else
                            <select name="cliente_id" id="cliente_id" class="form-select">
                                <option value="">Selecione um cliente...</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id }}"
                                        {{ old('cliente_id', $data->cliente_id ?? '') == $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->name }} ({{ $cliente->email }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="nome" class="form-label">Nome do Pet</label>
                        <input type="text" name="nome" id="nome" class="form-control"
                            value="{{ old('nome', $data->nome ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="especie" class="form-label">Espécie</label>
                        <input type="text" name="especie" id="especie" class="form-control"
                            value="{{ old('especie', $data->especie ?? '') }}" placeholder="Ex: Cão, Gato">
                    </div>

                    <div class="col-md-4">
                        <label for="raca" class="form-label">Raça</label>
                        <input type="text" name="raca" id="raca" class="form-control"
                            value="{{ old('raca', $data->raca ?? '') }}" placeholder="Ex: SRD, Labrador">
                    </div>

                    <div class="col-md-4">
                        <label for="peso" class="form-label">Peso (kg)</label>
                        <input type="number" step="0.01" min="0" name="peso" id="peso" class="form-control"
                            value="{{ old('peso', $data->peso ?? '') }}" placeholder="0.00">
                    </div>

                    <div class="col-md-6">
                        <label for="imagem" class="form-label">Imagem</label>
                        @if (!empty($data->imagem))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $data->imagem) }}" class="rounded object-fit-cover border"
                                    width="140" height="140" alt="Imagem do Pet">
                            </div>
                        @endif
                        <input type="file" name="imagem" id="imagem" class="form-control" accept="image/png,image/jpeg">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('pet.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
