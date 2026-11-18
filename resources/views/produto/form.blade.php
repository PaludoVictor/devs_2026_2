@extends('main')
@section('titulo', !empty($data->codigo_barras) ? 'Editar Produto' : 'Novo Produto')
@section('conteudo')
    @php
        $action = !empty($data->codigo_barras)
            ? route('produto.update', $data->codigo_barras)
            : route('produto.store');
    @endphp

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">{{ !empty($data->codigo_barras) ? 'Editar Produto' : 'Novo Produto' }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ $action }}" method="post" enctype="multipart/form-data">
                @csrf
                @if (!empty($data->codigo_barras))
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="codigo_barras" class="form-label">Código de Barras</label>
                        <input type="text" name="codigo_barras" id="codigo_barras" class="form-control"
                            value="{{ old('codigo_barras', $data->codigo_barras ?? '') }}"
                            {{ !empty($data->codigo_barras) ? 'readonly' : '' }}>
                    </div>

                    <div class="col-md-8">
                        <label for="descricao" class="form-label">Descrição</label>
                        <input type="text" name="descricao" id="descricao" class="form-control"
                            value="{{ old('descricao', $data->descricao ?? '') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="preco" class="form-label">Preço (R$)</label>
                        <input type="number" step="0.01" min="0" name="preco" id="preco" class="form-control"
                            value="{{ old('preco', $data->preco ?? '') }}" placeholder="0.00">
                    </div>

                    <div class="col-md-4">
                        <label for="qtd_atual" class="form-label">Quantidade Atual</label>
                        <input type="number" min="0" name="qtd_atual" id="qtd_atual" class="form-control"
                            value="{{ old('qtd_atual', $data->qtd_atual ?? 0) }}">
                    </div>

                    <div class="col-md-4">
                        <label for="qtd_minima" class="form-label">Quantidade Mínima</label>
                        <input type="number" min="0" name="qtd_minima" id="qtd_minima" class="form-control"
                            value="{{ old('qtd_minima', $data->qtd_minima ?? 0) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="imagem" class="form-label">Imagem</label>
                        @if (!empty($data->imagem))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $data->imagem) }}" class="rounded object-fit-cover border"
                                    width="140" height="140" alt="Imagem do Produto">
                            </div>
                        @endif
                        <input type="file" name="imagem" id="imagem" class="form-control" accept="image/png,image/jpeg">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('produto.index') }}" class="btn btn-secondary">Voltar</a>
                </div>
            </form>
        </div>
    </div>
@stop
