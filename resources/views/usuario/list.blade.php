@extends('main')
@section('titulo', 'Usuários')
@section('conteudo')
    <div class="crud-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Usuários</h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('usuario.chart') }}" class="btn btn-info text-white">Gráfico por Tipo</a>
            <a href="{{ route('usuario.report') }}" class="btn btn-dark">Relatório PDF</a>
            <a href="{{ route('usuario.create') }}" class="btn btn-success">Novo Usuário</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('usuario.search') }}" method="post">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label for="tipo" class="form-label">Buscar por</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="name" {{ request('tipo') === 'name' ? 'selected' : '' }}>Nome</option>
                            <option value="email" {{ request('tipo') === 'email' ? 'selected' : '' }}>E-mail</option>
                            <option value="cpf" {{ request('tipo') === 'cpf' ? 'selected' : '' }}>CPF</option>
                            <option value="telefone" {{ request('tipo') === 'telefone' ? 'selected' : '' }}>Telefone</option>
                            <option value="tipo" {{ request('tipo') === 'tipo' ? 'selected' : '' }}>Tipo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor</label>
                        <input type="text" name="valor" id="valor" value="{{ request('valor') }}"
                            placeholder="Pesquisar..." class="form-control">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                        <a href="{{ route('usuario.index') }}" class="btn btn-outline-secondary">Limpar</a>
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
                        <th scope="col">Nome</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">CPF</th>
                        <th scope="col">Telefone</th>
                        <th scope="col">Tipo</th>
                        <th scope="col" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $item)
                        <tr>
                            <th scope="row">{{ $item->id }}</th>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->cpf ?? '-' }}</td>
                            <td>{{ $item->telefone ?? '-' }}</td>
                            <td>
                                <span class="badge bg-secondary text-capitalize">{{ $item->tipo }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning" href="{{ route('usuario.edit', $item->id) }}">Editar</a>
                                <form action="{{ route('usuario.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja excluir este usuário?')">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Nenhum usuário encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
