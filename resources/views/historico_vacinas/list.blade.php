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
            <form action="{{ route('historico-vacinas.index') }}" method="get">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="pet_id" class="form-label">Pet</label>
                        <select name="pet_id" id="pet_id" class="form-select">
                            <option value="">Todos os pets</option>
                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}" @selected(request('pet_id') == $pet->id)>{{ $pet->nome }} — {{ $pet->cliente->name ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="vacina_lote" class="form-label">Vacina e lote</label>
                        <select name="vacina_lote" id="vacina_lote" class="form-select">
                            <option value="">Todas as vacinas</option>
                            @foreach ($vacinas as $vacina)
                                <option value="{{ $vacina->lote }}" @selected((string) request('vacina_lote') === (string) $vacina->lote)>{{ $vacina->nome }} — {{ $vacina->lote }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="veterinario_id" class="form-label">Veterinário</label>
                        <select name="veterinario_id" id="veterinario_id" class="form-select">
                            <option value="">Todos os veterinários</option>
                            @foreach ($veterinarios as $veterinario)
                                <option value="{{ $veterinario->id }}" @selected(request('veterinario_id') == $veterinario->id)>{{ $veterinario->nome }} ({{ $veterinario->crmv }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label for="valor" class="form-label">Buscar por pet, vacina, lote ou veterinário</label>
                        <input type="search" name="valor" id="valor" class="form-control" value="{{ request('valor') }}" maxlength="255" placeholder="Digite para pesquisar...">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Buscar</button>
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
                        <th scope="col">Pet / Tutor</th>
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
                            <td>
                                <a href="{{ route('pet.historico', $item->pet_id) }}">{{ $item->pet->nome }}</a>
                                <span class="d-block small text-muted">{{ $item->pet->cliente->name ?? '-' }}</span>
                            </td>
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
                        <tr><td colspan="7" class="text-center py-4 text-muted">Nenhuma aplicação de vacina encontrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
