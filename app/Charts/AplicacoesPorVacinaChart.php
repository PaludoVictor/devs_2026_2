<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\DonutChart;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class AplicacoesPorVacinaChart
{
    public function build(): DonutChart
    {
        $totais = DB::table('historico_vacinas')
            ->join('vacina', 'vacina.lote', '=', 'historico_vacinas.vacina_lote')
            ->select('vacina.nome', DB::raw('count(*) as total'))
            ->groupBy('vacina.nome')
            ->orderByDesc('total')
            ->orderBy('vacina.nome')
            ->get();

        return (new LarapexChart)->donutChart()
            ->setTitle('Aplicações por vacina')
            ->setSubtitle('Quantidade de doses registradas, somando os lotes de cada vacina')
            ->addData($totais->pluck('total')->map(fn ($total) => (int) $total)->all())
            ->setLabels($totais->pluck('nome')->all());
    }
}
