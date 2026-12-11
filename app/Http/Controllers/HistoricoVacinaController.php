<?php

namespace App\Http\Controllers;

use App\Models\HistoricoVacina;
use App\Models\Pet;
use App\Models\Vacina;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class HistoricoVacinaController extends Controller
{
    public function index()
    {
        $dados = HistoricoVacina::with(['pet.cliente', 'vacina', 'veterinario.user'])
            ->orderByDesc('data_aplicacao')
            ->orderByDesc('id')
            ->get();

        return view('historico_vacinas.list', compact('dados'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'pet_id' => 'nullable|integer|exists:pet,id',
            'vacina_lote' => 'nullable|string|exists:vacina,lote',
        ]);

        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $vacinas = Vacina::orderBy('nome')->orderBy('lote')->get();
        $veterinarios = Veterinario::with('user')->get()->sortBy('nome');

        return view('historico_vacinas.form', compact('pets', 'vacinas', 'veterinarios'));
    }

    private function validateForm(Request $request): array
    {
        return $request->validate([
            'pet_id' => 'required|integer|exists:pet,id',
            'vacina_lote' => 'required|string|exists:vacina,lote',
            'veterinario_id' => 'required|integer|exists:veterinario,id',
            'data_aplicacao' => 'required|date_format:Y-m-d|before_or_equal:today',
            'proxima_dose' => 'nullable|date_format:Y-m-d|after:data_aplicacao',
        ], [
            'pet_id.required' => 'Selecione o pet que recebeu a vacina.',
            'pet_id.exists' => 'O pet selecionado não existe.',
            'vacina_lote.required' => 'Selecione a vacina e o lote aplicado.',
            'vacina_lote.exists' => 'O lote de vacina selecionado não existe.',
            'veterinario_id.required' => 'Selecione o veterinário responsável.',
            'veterinario_id.exists' => 'O veterinário selecionado não existe.',
            'data_aplicacao.required' => 'Informe a data de aplicação.',
            'data_aplicacao.date_format' => 'Informe uma data de aplicação válida.',
            'data_aplicacao.before_or_equal' => 'A aplicação não pode ter uma data futura.',
            'proxima_dose.date_format' => 'Informe uma data válida para a próxima dose.',
            'proxima_dose.after' => 'A próxima dose deve ser posterior à aplicação.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        HistoricoVacina::create($data);

        return redirect()->route('historico-vacinas.index')->with('success', 'Aplicação de vacina registrada com sucesso!');
    }

    public function edit(string $id)
    {
        $data = HistoricoVacina::findOrFail($id);
        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $vacinas = Vacina::orderBy('nome')->orderBy('lote')->get();
        $veterinarios = Veterinario::with('user')->get()->sortBy('nome');

        return view('historico_vacinas.form', compact('data', 'pets', 'vacinas', 'veterinarios'));
    }

    public function update(Request $request, string $id)
    {
        $historico = HistoricoVacina::findOrFail($id);
        $data = $this->validateForm($request);

        $historico->update($data);

        return redirect()->route('historico-vacinas.index')->with('success', 'Aplicação de vacina atualizada com sucesso!');
    }

    public function destroy(string $id)
    {
        $historico = HistoricoVacina::findOrFail($id);
        $historico->delete();

        return redirect()->route('historico-vacinas.index')->with('success', 'Aplicação de vacina removida com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'tipo' => 'nullable|in:pet,vacina,lote,veterinario',
            'valor' => 'nullable|string|max:255',
        ]);

        $query = HistoricoVacina::with(['pet.cliente', 'vacina', 'veterinario.user']);

        if ($request->filled('valor')) {
            $valor = $request->valor;

            if ($request->tipo === 'vacina') {
                $query->whereHas('vacina', fn ($q) => $q->where('nome', 'like', "%{$valor}%"));
            } elseif ($request->tipo === 'lote') {
                $query->where('vacina_lote', 'like', "%{$valor}%");
            } elseif ($request->tipo === 'veterinario') {
                $query->whereHas('veterinario.user', fn ($q) => $q->where('name', 'like', "%{$valor}%"));
            } else {
                $query->whereHas('pet', fn ($q) => $q->where('nome', 'like', "%{$valor}%"));
            }
        }

        $dados = $query->orderByDesc('data_aplicacao')->orderByDesc('id')->get();

        return view('historico_vacinas.list', compact('dados'));
    }
}
