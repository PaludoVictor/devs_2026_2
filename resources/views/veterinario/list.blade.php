@extends('main')
@section('titulo', 'Veterinários')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Veterinários</h3>
        <a href="{{ route('veterinario.create') }}" class="btn btn-success">Novo Veterinário</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('veterinario.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="nome" {{ request('tipo') === 'nome' ? 'selected' : '' }}>Nome</option>
                            <option value="crmv" {{ request('tipo') === 'crmv' ? 'selected' : '' }}>CRMV</option>
                            <option value="especializacao" {{ request('tipo') === 'especializacao' ? 'selected' : '' }}>Especialização</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('veterinario.index') }}" class="btn btn-outline-secondary">Limpar</a>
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
                        <th scope="col">FK</th>
                        <th scope="col">Nome</th>
                        <th scope="col">CRMV</th>
                        <th scope="col">Salário</th>
                        <th scope="col">Especialização</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->user_id }}</th>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->crmv }}</td>
                            <td>R$ {{ number_format($item->salario, 2, ',', '.') }}</td>
                            <td>{{ $item->especializacao }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning" href="{{ route('veterinario.edit', $item->id) }}">Editar</a>
                                <form action="{{ route('veterinario.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir este veterinário?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Nenhum veterinário encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
