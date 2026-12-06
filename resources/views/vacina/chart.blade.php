@extends('main')
@section('titulo', 'Gráfico de Aplicações de Vacinas')
@section('conteudo')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h3 class="mb-0">Aplicações por vacina</h3>
        <a href="{{ route('historico-vacinas.index') }}" class="btn btn-secondary">Voltar ao histórico</a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            @if (empty($chart->labels()))
                <p class="mb-0 text-muted">Registre uma aplicação de vacina para visualizar o gráfico.</p>
            @else
                {!! $chart->container() !!}
            @endif
        </div>
    </div>
    @if (!empty($chart->labels()))
        <script src="{{ $chart->cdn() }}"></script>
        {{ $chart->script() }}
    @endif
@stop
