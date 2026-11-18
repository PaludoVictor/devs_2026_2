@extends('main')
@section('titulo', 'Gráfico de Usuários por Tipo')
@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Gráfico de Usuários por Tipo</h3>
        <a href="{{ route('usuario.index') }}" class="btn btn-secondary">Voltar</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            {!! $chart->container() !!}
        </div>
    </div>

    <script src="{{ $chart->cdn() }}"></script>
    {{ $chart->script() }}
@stop
