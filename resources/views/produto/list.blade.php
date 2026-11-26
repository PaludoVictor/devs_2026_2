@extends('main')
@section('titulo', 'Produtos')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Produtos</h3>
        <a href="{{ route('produto.create') }}" class="btn btn-success">Novo Produto</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('produto.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="descricao" {{ request('tipo') === 'descricao' ? 'selected' : '' }}>Descrição</option>
                            <option value="codigo_barras" {{ request('tipo') === 'codigo_barras' ? 'selected' : '' }}>Código de Barras</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('produto.index') }}" class="btn btn-outline-secondary">Limpar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Imagem</th>
                        <th scope="col">Descrição</th>
                        <th scope="col">Preço</th>
                        <th scope="col">Qtd. Atual</th>
                        <th scope="col">Qtd. Mínima</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->codigo_barras }}</th>
                            <td>
                                @if (!empty($item->imagem))
                                    <img src="{{ asset('storage/' . $item->imagem) }}" class="rounded object-fit-cover"
                                        width="60" height="60" alt="{{ $item->descricao }}">
                                @else
                                    <span class="badge bg-secondary">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $item->descricao }}</td>
                            <td>R$ {{ number_format($item->preco, 2, ',', '.') }}</td>
                            <td>
                                {{ $item->qtd_atual }}
                                @if ($item->qtd_atual <= $item->qtd_minima)
                                    <span class="badge bg-danger ms-1">Reposição</span>
                                @endif
                            </td>
                            <td>{{ $item->qtd_minima }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning" href="{{ route('produto.edit', $item->codigo_barras) }}">Editar</a>
                                <form action="{{ route('produto.destroy', $item->codigo_barras) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir este produto?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Nenhum produto encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
