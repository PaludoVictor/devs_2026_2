@extends('main')
@section('titulo', 'Pets')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">{{ auth()->user()->tipo === 'cliente' ? 'Meus Pets' : 'Pets' }}</h3>
        <div class="d-flex flex-wrap gap-2">
            @if (auth()->user()->tipo === 'funcionario')
                <a href="{{ route('pet.chart') }}" class="btn btn-info text-white">Gráfico por Espécie</a>
                <a href="{{ route('pet.report') }}" class="btn btn-dark">Relatório PDF</a>
            @endif
            <a href="{{ route('pet.create') }}" class="btn btn-success">Novo Pet</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('pet.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="nome" {{ request('tipo') === 'nome' ? 'selected' : '' }}>Nome</option>
                            <option value="especie" {{ request('tipo') === 'especie' ? 'selected' : '' }}>Espécie</option>
                            <option value="raca" {{ request('tipo') === 'raca' ? 'selected' : '' }}>Raça</option>
                            @if (auth()->user()->tipo !== 'cliente')
                                <option value="cliente" {{ request('tipo') === 'cliente' ? 'selected' : '' }}>Tutor (Cliente)</option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('pet.index') }}" class="btn btn-outline-secondary">Limpar</a>
                    </div>
                    @if (auth()->user()->tipo !== 'cliente')
                        <div class="col-md-6">
                            <label for="cliente_id" class="form-label">Filtrar por tutor</label>
                            <select name="cliente_id" id="cliente_id" class="form-select">
                                <option value="">Todos os tutores</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>{{ $cliente->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Imagem</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Espécie</th>
                        <th scope="col">Raça</th>
                        <th scope="col">Peso</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->id }}</th>
                            <td>
                                @if (!empty($item->imagem))
                                    <img src="{{ asset('storage/' . $item->imagem) }}" class="rounded object-fit-cover"
                                        width="60" height="60" alt="{{ $item->nome }}">
                                @else
                                    <span class="badge bg-secondary">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $item->nome }}</td>
                            <td>{{ $item->cliente->name ?? '-' }}</td>
                            <td>{{ $item->especie }}</td>
                            <td>{{ $item->raca }}</td>
                            <td>{{ $item->peso ? number_format($item->peso, 2, ',', '.') . ' kg' : '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-info text-white" href="{{ route('pet.historico', $item->id) }}">Histórico</a>
                                <a class="btn btn-sm btn-warning" href="{{ route('pet.edit', $item->id) }}">Editar</a>
                                <form action="{{ route('pet.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir este pet?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Nenhum pet encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
