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
        $dados = Atendimento::with(['pet.cliente', 'veterinario.user'])
            ->orderByDesc('data_atendimento')
            ->get();

        return view('atendimento.list', compact('dados'));
    }

    public function create()
    {
        $pets = Pet::with('cliente')->orderBy('nome')->get();
        $veterinarios = Veterinario::with('user')->get();

        return view('atendimento.form', compact('pets', 'veterinarios'));
    }

    private function validateForm(Request $request): array
    {
        return $request->validate([
            'pet_id' => 'required|exists:pet,id',
            'veterinario_id' => 'required|exists:veterinario,id',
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
        $data = $this->validateForm($request);

        Atendimento::findOrFail($id)->update($data);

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
        if (! empty($request->valor)) {
            $valor = $request->valor;

            if ($request->tipo === 'pet') {
                $dados = Atendimento::with(['pet.cliente', 'veterinario.user'])
                    ->whereHas('pet', fn ($q) => $q->where('nome', 'like', "%{$valor}%"))
                    ->orderByDesc('data_atendimento')
                    ->get();
            } elseif ($request->tipo === 'veterinario') {
                $dados = Atendimento::with(['pet.cliente', 'veterinario.user'])
                    ->whereHas('veterinario.user', fn ($q) => $q->where('name', 'like', "%{$valor}%"))
                    ->orderByDesc('data_atendimento')
                    ->get();
            } else {
                $dados = Atendimento::with(['pet.cliente', 'veterinario.user'])
                    ->where('data_atendimento', 'like', "%{$valor}%")
                    ->orderByDesc('data_atendimento')
                    ->get();
            }
        } else {
            $dados = Atendimento::with(['pet.cliente', 'veterinario.user'])
                ->orderByDesc('data_atendimento')
                ->get();
        }

        return view('atendimento.list', compact('dados'));
    }
}
