@extends('main')
@section('titulo', 'Prontuários')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Prontuários</h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('prontuario.report', request()->only(['tipo', 'valor', 'atendimento_id'])) }}" class="btn btn-outline-primary">Relatório PDF</a>
            <a href="{{ route('prontuario.create') }}" class="btn btn-success">Novo Prontuário</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('prontuario.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="pet" {{ request('tipo') === 'pet' ? 'selected' : '' }}>Pet</option>
                            <option value="sintomas" {{ request('tipo') === 'sintomas' ? 'selected' : '' }}>Sintomas</option>
                            <option value="diagnostico" {{ request('tipo') === 'diagnostico' ? 'selected' : '' }}>Diagnóstico</option>
                            <option value="prescricao" {{ request('tipo') === 'prescricao' ? 'selected' : '' }}>Prescrição</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('prontuario.index') }}" class="btn btn-outline-secondary">Limpar</a>
                    </div>
                    <div class="col-md-6">
                        <label for="atendimento_id" class="form-label">Filtrar por atendimento</label>
                        <select name="atendimento_id" id="atendimento_id" class="form-select">
                            <option value="">Todos os atendimentos</option>
                            @foreach ($atendimentos as $atendimento)
                                <option value="{{ $atendimento->id }}" {{ request('atendimento_id') == $atendimento->id ? 'selected' : '' }}>
                                    {{ $atendimento->pet->nome ?? '-' }} — {{ $atendimento->data_atendimento->format('d/m/Y H:i') }}
                                </option>
                            @endforeach
                        </select>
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
                        <th scope="col">Imagem</th>
                        <th scope="col">Pet</th>
                        <th scope="col">Tutor</th>
                        <th scope="col">Atendimento</th>
                        <th scope="col">Veterinário</th>
                        <th scope="col">Sintomas</th>
                        <th scope="col">Diagnóstico</th>
                        <th scope="col">Prescrição</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->id }}</th>
                            <td>
                                @if ($item->imagem)
                                    <img src="{{ asset('storage/' . $item->imagem) }}" alt="Imagem do prontuário de {{ $item->atendimento->pet->nome }}" width="64" height="64" class="rounded object-fit-cover border">
                                @else
                                    <span class="text-muted">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $item->atendimento->pet->nome ?? '-' }}</td>
                            <td>{{ $item->atendimento->pet->cliente->name ?? '-' }}</td>
                            <td>#{{ $item->atendimento_id }} — {{ $item->atendimento->data_atendimento->format('d/m/Y H:i') }}</td>
                            <td>{{ $item->atendimento->veterinario->user->name ?? '-' }}</td>
                            <td>{{ $item->sintomas }}</td>
                            <td>{{ $item->diagnostico }}</td>
                            <td>{{ $item->prescricao }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning" href="{{ route('prontuario.edit', $item->id) }}">Editar</a>
                                <form action="{{ route('prontuario.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir este prontuário?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">Nenhum prontuário encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
