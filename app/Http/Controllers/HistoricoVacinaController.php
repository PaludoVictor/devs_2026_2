<?php

namespace App\Http\Controllers;

use App\Models\HistoricoVacina;
use App\Models\Pet;
use App\Models\Vacina;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class HistoricoVacinaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'pet_id' => 'nullable|integer|exists:pet,id',
            'vacina_lote' => 'nullable|string|exists:vacina,lote',
            'veterinario_id' => 'nullable|integer|exists:veterinario,id',
            'valor' => 'nullable|string|max:255',
        ]);

        $query = HistoricoVacina::with(['pet.cliente', 'vacina', 'veterinario.user']);

        foreach (['pet_id', 'vacina_lote', 'veterinario_id'] as $campo) {
            if ($request->filled($campo)) {
                $query->where($campo, $filtros[$campo]);
            }
        }

        if ($request->filled('valor')) {
            $valor = $filtros['valor'];
            $query->where(function ($q) use ($valor) {
                $q->whereHas('pet', fn ($pet) => $pet->where('nome', 'like', "%{$valor}%"))
                    ->orWhereHas('vacina', fn ($vacina) => $vacina->where('nome', 'like', "%{$valor}%"))
                    ->orWhere('vacina_lote', 'like', "%{$valor}%")
                    ->orWhereHas('veterinario.user', fn ($user) => $user->where('name', 'like', "%{$valor}%"));
            });
        }

        $dados = $query->orderByDesc('data_aplicacao')->orderByDesc('id')->get();

        return view('historico_vacinas.list', array_merge($this->formOptions(), compact('dados')));
    }

    private function formOptions(): array
    {
        return [
            'pets' => Pet::with('cliente')->orderBy('nome')->get(),
            'vacinas' => Vacina::orderBy('nome')->orderBy('lote')->get(),
            'veterinarios' => Veterinario::with('user')->get()->sortBy('nome'),
        ];
    }

    public function create(Request $request)
    {
        $request->validate([
            'pet_id' => 'nullable|integer|exists:pet,id',
            'vacina_lote' => 'nullable|string|exists:vacina,lote',
        ]);

        return view('historico_vacinas.form', $this->formOptions());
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
        HistoricoVacina::create($this->validateForm($request));

        return redirect()->route('historico-vacinas.index')->with('success', 'Aplicação de vacina registrada com sucesso!');
    }

    public function edit(string $id)
    {
        $data = HistoricoVacina::findOrFail($id);

        return view('historico_vacinas.form', array_merge($this->formOptions(), compact('data')));
    }

    public function update(Request $request, string $id)
    {
        $historico = HistoricoVacina::findOrFail($id);
        $historico->update($this->validateForm($request));

        return redirect()->route('historico-vacinas.index')->with('success', 'Aplicação de vacina atualizada com sucesso!');
    }

    public function destroy(string $id)
    {
        HistoricoVacina::findOrFail($id)->delete();

        return redirect()->route('historico-vacinas.index')->with('success', 'Aplicação de vacina removida com sucesso!');
    }
}
