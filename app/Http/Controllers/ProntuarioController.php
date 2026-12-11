<?php

namespace App\Http\Controllers;

use App\Models\Atendimento;
use App\Models\Prontuario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProntuarioController extends Controller
{
    public function index()
    {
        $dados = Prontuario::with(['atendimento.pet.cliente', 'atendimento.veterinario.user'])->orderByDesc('id')->get();
        $atendimentos = Atendimento::with('pet')->has('prontuario')->orderByDesc('data_atendimento')->get();

        return view('prontuario.list', compact('dados', 'atendimentos'));
    }

    public function create(Request $request)
    {
        $request->validate(['atendimento_id' => 'nullable|integer|exists:atendimento,id']);
        $atendimentos = Atendimento::with(['pet', 'veterinario.user'])
            ->doesntHave('prontuario')
            ->orderByDesc('data_atendimento')
            ->get();

        return view('prontuario.form', compact('atendimentos'));
    }

    private function validateForm(Request $request, ?Prontuario $prontuario = null): array
    {
        return $request->validate([
            'atendimento_id' => ['required', 'integer', 'exists:atendimento,id', Rule::unique('prontuario', 'atendimento_id')->ignore($prontuario)],
            'sintomas' => 'required|string|max:10000',
            'diagnostico' => 'required|string|max:10000',
            'prescricao' => 'required|string|max:10000',
            'imagem' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'atendimento_id.required' => 'O campo Atendimento é obrigatório.',
            'atendimento_id.exists' => 'O atendimento selecionado não existe.',
            'atendimento_id.unique' => 'Este atendimento já possui um prontuário.',
            'sintomas.required' => 'O campo Sintomas é obrigatório.',
            'diagnostico.required' => 'O campo Diagnóstico é obrigatório.',
            'prescricao.required' => 'O campo Prescrição é obrigatório.',
            'imagem.image' => 'O anexo deve ser uma imagem.',
            'imagem.mimes' => 'A imagem deve ser PNG, JPG ou JPEG.',
            'imagem.max' => 'A imagem deve ter no máximo 2 MB.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('imagem/prontuario', 'public');
        }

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
        $prontuario = Prontuario::findOrFail($id);
        $data = $this->validateForm($request, $prontuario);
        $imagemAnterior = $prontuario->imagem;

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('imagem/prontuario', 'public');
        } else {
            unset($data['imagem']);
        }

        $prontuario->update($data);

        if ($request->hasFile('imagem') && $imagemAnterior) {
            Storage::disk('public')->delete($imagemAnterior);
        }

        return redirect()->route('prontuario.index')->with('success', 'Prontuário atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $prontuario = Prontuario::findOrFail($id);
        $imagem = $prontuario->imagem;
        $prontuario->delete();

        if ($imagem) {
            Storage::disk('public')->delete($imagem);
        }

        return redirect()->route('prontuario.index')->with('success', 'Prontuário removido com sucesso!');
    }

    public function search(Request $request)
    {
        $request->validate([
            'atendimento_id' => 'nullable|integer|exists:atendimento,id',
            'tipo' => 'nullable|in:pet,sintomas,diagnostico,prescricao',
            'valor' => 'nullable|string|max:255',
        ]);

        $query = Prontuario::with(['atendimento.pet.cliente', 'atendimento.veterinario.user'])->orderByDesc('id');

        if ($request->filled('atendimento_id')) {
            $query->where('atendimento_id', $request->atendimento_id);
        }

        if ($request->filled('valor')) {
            $valor = $request->valor;
            $campo = $request->input('tipo') ?: 'pet';

            if ($campo === 'pet') {
                $query->whereHas('atendimento.pet', fn ($q) => $q->where('nome', 'like', "%{$valor}%"));
            } else {
                $query->where($campo, 'like', "%{$valor}%");
            }
        }

        $dados = $query->get();
        $atendimentos = Atendimento::with('pet')->has('prontuario')->orderByDesc('data_atendimento')->get();

        return view('prontuario.list', compact('dados', 'atendimentos'));
    }

    public function report(Request $request)
    {
        $request->validate([
            'atendimento_id' => 'nullable|integer|exists:atendimento,id',
            'tipo' => 'nullable|in:pet,sintomas,diagnostico,prescricao',
            'valor' => 'nullable|string|max:255',
        ]);

        $query = Prontuario::with(['atendimento.pet.cliente', 'atendimento.veterinario.user'])->orderByDesc('id');

        if ($request->filled('atendimento_id')) {
            $query->where('atendimento_id', $request->atendimento_id);
        }

        if ($request->filled('valor')) {
            $valor = $request->valor;
            $campo = $request->input('tipo') ?: 'pet';

            if ($campo === 'pet') {
                $query->whereHas('atendimento.pet', fn ($q) => $q->where('nome', 'like', "%{$valor}%"));
            } else {
                $query->where($campo, 'like', "%{$valor}%");
            }
        }

        return Pdf::loadView('prontuario.report', [
            'dados' => $query->get(),
            'date' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape')->download('relatorio_prontuarios.pdf');
    }
}
