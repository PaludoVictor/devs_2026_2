@extends('main')
@section('titulo', 'Histórico do Pet - ' . $pet->nome)
@section('conteudo')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h3 class="mb-0">Histórico do Pet: {{ $pet->nome }}</h3>
        <div class="d-flex flex-wrap gap-2">
            @if (in_array(auth()->user()->tipo, ['veterinario', 'funcionario'], true))
                <a href="{{ route('atendimento.create', ['pet_id' => $pet->id]) }}" class="btn btn-outline-primary">Novo atendimento</a>
                <a href="{{ route('historico-vacinas.create', ['pet_id' => $pet->id]) }}" class="btn btn-success">Registrar vacina</a>
            @endif
        <a href="{{ route('pet.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-4">
            @if (!empty($pet->imagem))
                <img src="{{ asset('storage/' . $pet->imagem) }}" class="rounded object-fit-cover border"
                    width="90" height="90" alt="{{ $pet->nome }}">
            @endif
            <div>
                <h5 class="mb-1">{{ $pet->nome }} ({{ $pet->especie }} - {{ $pet->raca }})</h5>
                <p class="mb-0 text-muted">
                    Tutor: <strong>{{ $pet->cliente->name ?? '-' }}</strong> |
                    Peso: <strong>{{ $pet->peso ? number_format($pet->peso, 2, ',', '.') . ' kg' : '-' }}</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Atendimentos Clínicos e Prontuários</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Veterinário</th>
                        <th>Sintomas</th>
                        <th>Diagnóstico</th>
                        <th>Prescrição</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pet->atendimentos as $atendimento)
                        <tr>
                            <td>{{ $atendimento->data_atendimento?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>{{ $atendimento->veterinario->user->name ?? '-' }}</td>
                            <td>{{ $atendimento->prontuario->sintomas ?? 'Sem prontuário' }}</td>
                            <td>{{ $atendimento->prontuario->diagnostico ?? '-' }}</td>
                            <td>{{ $atendimento->prontuario->prescricao ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">Nenhum atendimento registrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Histórico de Vacinação</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>Vacina</th>
                        <th>Lote</th>
                        <th>Aplicação</th>
                        <th>Próxima Dose</th>
                        <th>Veterinário</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pet->historicoVacinas as $vac)
                        <tr>
                            <td>{{ $vac->vacina->nome ?? '-' }}</td>
                            <td>{{ $vac->vacina_lote }}</td>
                            <td>{{ $vac->data_aplicacao?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $vac->proxima_dose?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $vac->veterinario->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">Nenhuma vacina registrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop
