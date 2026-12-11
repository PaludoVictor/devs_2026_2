<?php

namespace App\Http\Controllers;

use App\Charts\AplicacoesPorVacinaChart;
use App\Models\Vacina;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VacinaController extends Controller
{
    public function index()
    {
        $dados = Vacina::withCount('historicoVacinas')->orderBy('nome')->get();

        return view('vacina.list', compact('dados'));
    }

    public function create()
    {
        return view('vacina.form');
    }

    private function validateForm(Request $request, ?string $loteAtual = null): array
    {
        return $request->validate([
            'lote' => ['required', 'string', 'max:50', Rule::unique('vacina', 'lote')->ignore($loteAtual, 'lote'), ...($loteAtual !== null ? [Rule::in([$loteAtual])] : [])],
            'nome' => 'required|string|max:100',
            'fabricante' => 'required|string|max:100',
        ], [
            'lote.required' => 'O campo Lote é obrigatório.',
            'lote.unique' => 'Este Lote já está cadastrado.',
            'lote.in' => 'O lote não pode ser alterado na edição.',
            'nome.required' => 'O campo Nome é obrigatório.',
            'fabricante.required' => 'O campo Fabricante é obrigatório.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        Vacina::create($data);

        return redirect()->route('vacina.index')->with('success', 'Vacina cadastrada com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Vacina::findOrFail($id);

        return view('vacina.form', compact('data'));
    }

    public function update(Request $request, string $id)
    {
        $vacina = Vacina::findOrFail($id);
        $data = $this->validateForm($request, $vacina->lote);

        $vacina->update($data);

        return redirect()->route('vacina.index')->with('success', 'Vacina atualizada com sucesso!');
    }

    public function destroy(string $id)
    {
        $vacina = Vacina::findOrFail($id);
        if ($vacina->historicoVacinas()->exists()) {
            return redirect()->route('vacina.index')->with('error', 'Não é possível excluir uma vacina com aplicações vinculadas.');
        }
        $vacina->delete();

        return redirect()->route('vacina.index')->with('success', 'Vacina removida com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate(['valor' => 'nullable|string|max:255', 'tipo' => 'nullable|in:lote,nome,fabricante']);
        $allowed = ['lote', 'nome', 'fabricante'];
        $campo = in_array($request->tipo, $allowed, true) ? $request->tipo : 'nome';

        if ($request->filled('valor')) {
            $dados = Vacina::withCount('historicoVacinas')->where($campo, 'like', "%{$request->valor}%")
                ->orderBy('nome')
                ->get();
        } else {
            $dados = Vacina::withCount('historicoVacinas')->orderBy('nome')->get();
        }

        return view('vacina.list', compact('dados'));
    }

    public function chart(AplicacoesPorVacinaChart $chart)
    {
        return view('vacina.chart', ['chart' => $chart->build()]);
    }
}
