@extends('main')
@section('titulo', 'Atendimentos')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Atendimentos</h3>
        <a href="{{ route('atendimento.create') }}" class="btn btn-success">Novo Atendimento</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('atendimento.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label for="pet_id" class="form-label">Filtrar por pet</label>
                        <select name="pet_id" id="pet_id" class="form-select">
                            <option value="">Todos os pets</option>
                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}" @selected(request('pet_id') == $pet->id)>{{ $pet->nome }} — {{ $pet->cliente->name ?? '-' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="veterinario_id" class="form-label">Filtrar por veterinário</label>
                        <select name="veterinario_id" id="veterinario_id" class="form-select">
                            <option value="">Todos os veterinários</option>
                            @foreach ($veterinarios as $veterinario)
                                <option value="{{ $veterinario->id }}" @selected(request('veterinario_id') == $veterinario->id)>{{ $veterinario->nome }} ({{ $veterinario->crmv }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="pet" {{ request('tipo') === 'pet' ? 'selected' : '' }}>Pet</option>
                            <option value="veterinario" {{ request('tipo') === 'veterinario' ? 'selected' : '' }}>Veterinário</option>
                            <option value="data" {{ request('tipo') === 'data' ? 'selected' : '' }}>Data (AAAA-MM-DD)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('atendimento.index') }}" class="btn btn-outline-secondary">Limpar</a>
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
                        <th scope="col">#</th>
                        <th scope="col">Pet</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Veterinário</th>
                        <th scope="col">Data e Hora</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->id }}</th>
                            <td><a href="{{ route('pet.historico', $item->pet_id) }}">{{ $item->pet->nome ?? '-' }}</a></td>
                            <td>{{ $item->pet->cliente->name ?? '-' }}</td>
                            <td>{{ $item->veterinario->user->name ?? '-' }} ({{ $item->veterinario->crmv ?? '-' }})</td>
                            <td>{{ $item->data_atendimento?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-end">
                                @if ($item->prontuario)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('prontuario.edit', $item->prontuario->id) }}">Prontuário</a>
                                @else
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('prontuario.create', ['atendimento_id' => $item->id]) }}">Criar prontuário</a>
                                @endif
                                <a class="btn btn-sm btn-warning" href="{{ route('atendimento.edit', $item->id) }}">Editar</a>
                                <form action="{{ route('atendimento.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir este atendimento?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Nenhum atendimento encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
