@extends('main')
@section('titulo', 'Vacinas')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Vacinas</h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('vacina.chart') }}" class="btn btn-outline-primary">Gráfico de aplicações</a>
            <a href="{{ route('vacina.create') }}" class="btn btn-success">Nova Vacina</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('vacina.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="nome" {{ request('tipo') === 'nome' ? 'selected' : '' }}>Nome</option>
                            <option value="lote" {{ request('tipo') === 'lote' ? 'selected' : '' }}>Lote</option>
                            <option value="fabricante" {{ request('tipo') === 'fabricante' ? 'selected' : '' }}>Fabricante</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('vacina.index') }}" class="btn btn-outline-secondary">Limpar</a>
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
                        <th scope="col">Lote</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Fabricante</th>
                        <th scope="col">Aplicações</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->lote }}</th>
                            <td>{{ $item->nome }}</td>
                            <td>{{ $item->fabricante }}</td>
                            <td><a href="{{ route('historico-vacinas.index', ['vacina_lote' => $item->lote]) }}">{{ $item->historico_vacinas_count }}</a></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning" href="{{ route('vacina.edit', $item->lote) }}">Editar</a>
                                <form action="{{ route('vacina.destroy', $item->lote) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir esta vacina?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhuma vacina encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
