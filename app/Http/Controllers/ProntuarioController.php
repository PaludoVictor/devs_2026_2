<?php

namespace App\Http\Controllers;

use App\Models\Atendimento;
use App\Models\Prontuario;
use Illuminate\Http\Request;

class ProntuarioController extends Controller
{
    public function index()
    {
        $dados = Prontuario::with(['atendimento.pet', 'atendimento.veterinario.user'])
            ->orderByDesc('id')
            ->get();
        $atendimentos = Atendimento::with('pet')->has('prontuario')->orderByDesc('data_atendimento')->get();

        return view('prontuario.list', compact('dados', 'atendimentos'));
    }

    public function create()
    {
        $atendimentos = Atendimento::with(['pet', 'veterinario.user'])
            ->doesntHave('prontuario')
            ->orderByDesc('data_atendimento')
            ->get();

        return view('prontuario.form', compact('atendimentos'));
    }

    private function validateForm(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'atendimento_id' => 'required|exists:atendimento,id|unique:prontuario,atendimento_id,'.$id,
            'sintomas' => 'required|string',
            'diagnostico' => 'required|string',
            'prescricao' => 'required|string',
        ], [
            'atendimento_id.required' => 'O campo Atendimento é obrigatório.',
            'atendimento_id.exists' => 'O atendimento selecionado não existe.',
            'atendimento_id.unique' => 'Este atendimento já possui um prontuário.',
            'sintomas.required' => 'O campo Sintomas é obrigatório.',
            'diagnostico.required' => 'O campo Diagnóstico é obrigatório.',
            'prescricao.required' => 'O campo Prescrição é obrigatório.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        Prontuario::create($data);

        return redirect()->route('prontuario.index')->with('success', 'Prontuário salvo com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Prontuario::findOrFail($id);
        $atendimentos = Atendimento::with(['pet', 'veterinario.user'])
            ->where(function ($q) use ($data) {
                $q->doesntHave('prontuario')
                    ->orWhere('id', $data->atendimento_id);
            })
            ->orderByDesc('data_atendimento')
            ->get();

        return view('prontuario.form', compact('data', 'atendimentos'));
    }

    public function update(Request $request, string $id)
    {
        $data = $this->validateForm($request, (int) $id);

        Prontuario::findOrFail($id)->update($data);

        return redirect()->route('prontuario.index')->with('success', 'Prontuário atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        Prontuario::destroy($id);

        return redirect()->route('prontuario.index')->with('success', 'Prontuário removido com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate(['atendimento_id' => 'nullable|exists:atendimento,id']);
        if (! empty($request->valor)) {
            $valor = $request->valor;

            if ($request->tipo === 'pet') {
                $dados = Prontuario::with(['atendimento.pet', 'atendimento.veterinario.user'])
                    ->whereHas('atendimento.pet', fn ($q) => $q->where('nome', 'like', "%{$valor}%"))
                    ->orderByDesc('id')
                    ->get();
            } else {
                $allowed = ['sintomas', 'diagnostico', 'prescricao'];
                $campo = in_array($request->tipo, $allowed, true) ? $request->tipo : 'diagnostico';
                $dados = Prontuario::with(['atendimento.pet', 'atendimento.veterinario.user'])
                    ->where($campo, 'like', "%{$valor}%")
                    ->orderByDesc('id')
                    ->get();
            }
        } else {
            $dados = Prontuario::with(['atendimento.pet', 'atendimento.veterinario.user'])
                ->orderByDesc('id')
                ->get();
        }

        if ($request->filled('atendimento_id')) {
            $dados = $dados->where('atendimento_id', $request->atendimento_id);
        }
        $atendimentos = Atendimento::with('pet')->has('prontuario')->orderByDesc('data_atendimento')->get();

        return view('prontuario.list', compact('dados', 'atendimentos'));
    }
}
