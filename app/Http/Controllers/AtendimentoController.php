<?php

namespace App\Http\Controllers;

use App\Models\Atendimento;
use App\Models\Pet;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class AtendimentoController extends Controller
{
    public function index()
    {
        $dados = Atendimento::with(['pet.cliente', 'veterinario.user', 'prontuario'])->orderByDesc('data_atendimento')->get();
        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $veterinarios = Veterinario::with('user')->get()->sortBy('nome');

        return view('atendimento.list', compact('dados', 'pets', 'veterinarios'));
    }

    public function create(Request $request)
    {
        $request->validate(['pet_id' => 'nullable|integer|exists:pet,id']);
        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $veterinarios = Veterinario::with('user')->get();

        return view('atendimento.form', compact('pets', 'veterinarios'));
    }

    private function validateForm(Request $request): array
    {
        return $request->validate([
            'pet_id' => 'required|integer|exists:pet,id',
            'veterinario_id' => 'required|integer|exists:veterinario,id',
            'data_atendimento' => 'required|date',
        ], [
            'pet_id.required' => 'O campo Pet é obrigatório.',
            'pet_id.exists' => 'O pet selecionado não existe.',
            'veterinario_id.required' => 'O campo Veterinário é obrigatório.',
            'veterinario_id.exists' => 'O veterinário selecionado não existe.',
            'data_atendimento.required' => 'O campo Data do Atendimento é obrigatório.',
            'data_atendimento.date' => 'Informe uma data válida.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        Atendimento::create($data);

        return redirect()->route('atendimento.index')->with('success', 'Atendimento cadastrado com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Atendimento::findOrFail($id);
        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $veterinarios = Veterinario::with('user')->get();

        return view('atendimento.form', compact('data', 'pets', 'veterinarios'));
    }

    public function update(Request $request, string $id)
    {
        $atendimento = Atendimento::findOrFail($id);
        $data = $this->validateForm($request);

        $atendimento->update($data);

        return redirect()->route('atendimento.index')->with('success', 'Atendimento atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $atendimento = Atendimento::findOrFail($id);
        if ($atendimento->prontuario()->exists()) {
            return redirect()->route('atendimento.index')->with('error', 'Não é possível excluir um atendimento com prontuário vinculado.');
        }
        $atendimento->delete();

        return redirect()->route('atendimento.index')->with('success', 'Atendimento removido com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'pet_id' => 'nullable|integer|exists:pet,id',
            'veterinario_id' => 'nullable|integer|exists:veterinario,id',
            'tipo' => 'nullable|in:pet,veterinario,data',
            'valor' => 'nullable|string|max:255',
        ]);
        $query = Atendimento::with(['pet.cliente', 'veterinario.user', 'prontuario']);

        foreach (['pet_id', 'veterinario_id'] as $campo) {
            if ($request->filled($campo)) {
                $query->where($campo, $request->input($campo));
            }
        }

        if ($request->filled('valor')) {
            $valor = $request->valor;

            if ($request->tipo === 'veterinario') {
                $query->whereHas('veterinario.user', fn ($q) => $q->where('name', 'like', "%{$valor}%"));
            } elseif ($request->tipo === 'data') {
                $query->where('data_atendimento', 'like', "%{$valor}%");
            } else {
                $query->whereHas('pet', fn ($q) => $q->where('nome', 'like', "%{$valor}%"));
            }
        }

        $dados = $query->orderByDesc('data_atendimento')->get();
        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $veterinarios = Veterinario::with('user')->get()->sortBy('nome');

        return view('atendimento.list', compact('dados', 'pets', 'veterinarios'));
    }
}
