<?php

namespace App\Charts;

use ArielMejiaDev\LarapexCharts\BarChart;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\DB;

class PetPorEspecieChart
{
    public function build(): BarChart
    {
        $totais = DB::table('pet')
            ->select('especie', DB::raw('count(*) as total'))
            ->groupBy('especie')
            ->orderBy('total', 'desc')
            ->get();

        $labels = [];
        $valores = [];

        foreach ($totais as $item) {
            $labels[] = $item->especie;
            $valores[] = (int) $item->total;
        }

        return (new LarapexChart)->barChart()
            ->setTitle('Pets por Espécie')
            ->setSubtitle('Quantidade cadastrada no sistema')
            ->addData($valores, 'Quantidade')
            ->setXAxis($labels);
    }
}
