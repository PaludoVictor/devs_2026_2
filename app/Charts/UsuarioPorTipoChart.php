<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\LarapexChart;
use ArielMejiaDev\LarapexCharts\PieChart;
use Illuminate\Support\Facades\DB;

class UsuarioPorTipoChart
{
    public function build(): PieChart
    {
        $totais = DB::table('users')
            ->select('tipo', DB::raw('count(*) as total'))
            ->groupBy('tipo')
            ->orderBy('total', 'desc')
            ->get();

        $labels = [];
        $valores = [];

        foreach ($totais as $item) {
            $labels[] = ucfirst($item->tipo);
            $valores[] = (int) $item->total;
        }

        return (new LarapexChart)->pieChart()
            ->setTitle('Usuários por Tipo')
            ->setSubtitle('Distribuição cadastrada no sistema')
            ->addData($valores)
            ->setLabels($labels);
    }
}
