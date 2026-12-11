@extends('main')
@section('titulo', 'Histórico de Vacinas')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Histórico de Vacinas</h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('vacina.chart') }}" class="btn btn-outline-primary">Gráfico de aplicações</a>
            <a href="{{ route('historico-vacinas.create') }}" class="btn btn-success">Registrar aplicação</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('historico-vacinas.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="pet" {{ request('tipo') === 'pet' ? 'selected' : '' }}>Pet</option>
                            <option value="vacina" {{ request('tipo') === 'vacina' ? 'selected' : '' }}>Vacina</option>
                            <option value="lote" {{ request('tipo') === 'lote' ? 'selected' : '' }}>Lote</option>
                            <option value="veterinario" {{ request('tipo') === 'veterinario' ? 'selected' : '' }}>Veterinário</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control" maxlength="255">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('historico-vacinas.index') }}" class="btn btn-outline-secondary">Limpar</a>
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
                        <th scope="col">Pet</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Vacina</th>
                        <th scope="col">Lote</th>
                        <th scope="col">Aplicação</th>
                        <th scope="col">Próxima dose</th>
                        <th scope="col">Veterinário</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <td>{{ $item->pet->nome }}</td>
                            <td>{{ $item->pet->cliente->name ?? '-' }}</td>
                            <td>{{ $item->vacina->nome }}</td>
                            <td>{{ $item->vacina_lote }}</td>
                            <td>{{ $item->data_aplicacao->format('d/m/Y') }}</td>
                            <td>{{ $item->proxima_dose?->format('d/m/Y') ?? 'Não informada' }}</td>
                            <td>{{ $item->veterinario->nome }} ({{ $item->veterinario->crmv }})</td>
                            <td class="text-end">
                                <a href="{{ route('historico-vacinas.edit', $item->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('historico-vacinas.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja excluir esta aplicação de vacina?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Nenhuma aplicação de vacina encontrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
