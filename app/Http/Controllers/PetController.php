<?php

namespace App\Http\Controllers;

use App\Charts\PetPorEspecieChart;
use App\Models\Pet;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    private function isCliente(): bool
    {
        return Auth::user()->tipo === 'cliente';
    }

    private function authorizePet(Pet $pet): void
    {
        if ($this->isCliente() && $pet->cliente_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado a este pet.');
        }
    }

    public function index()
    {
        $query = Pet::with('cliente')->orderBy('nome');

        if ($this->isCliente()) {
            $query->where('cliente_id', Auth::id());
        }

        $dados = $query->get();
        $clientes = $this->isCliente() ? collect() : User::where('tipo', 'cliente')->orderBy('name')->get();

        return view('pet.list', compact('dados', 'clientes'));
    }

    public function create()
    {
        $clientes = $this->isCliente()
            ? collect([Auth::user()])
            : User::where('tipo', 'cliente')->orderBy('name')->get();

        return view('pet.form', compact('clientes'));
    }

    private function validateForm(Request $request): array
    {
        $rules = [
            'nome' => 'required|string|max:255',
            'especie' => 'required|string|max:100',
            'raca' => 'required|string|max:100',
            'peso' => 'nullable|numeric|min:0|max:999999.99',
            'imagem' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ];

        if (! $this->isCliente()) {
            $rules['cliente_id'] = 'required|exists:users,id,tipo,cliente';
        }

        $data = $request->validate($rules, [
            'cliente_id.required' => 'O campo Tutor (Cliente) é obrigatório.',
            'cliente_id.exists' => 'O cliente selecionado não existe.',
            'nome.required' => 'O campo Nome é obrigatório.',
            'especie.required' => 'O campo Espécie é obrigatório.',
            'raca.required' => 'O campo Raça é obrigatório.',
            'peso.numeric' => 'O campo Peso deve ser um número válido.',
            'peso.min' => 'O peso não pode ser negativo.',
            'imagem.image' => 'O arquivo deve ser uma imagem.',
            'imagem.mimes' => 'A imagem deve ser PNG, JPG ou JPEG.',
        ]);

        if ($this->isCliente()) {
            $data['cliente_id'] = Auth::id();
        }

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('imagem/pet', 'public');
        }

        Pet::create($data);

        return redirect()->route('pet.index')->with('success', 'Pet cadastrado com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Pet::findOrFail($id);
        $this->authorizePet($data);

        $clientes = $this->isCliente()
            ? collect([Auth::user()])
            : User::where('tipo', 'cliente')->orderBy('name')->get();

        return view('pet.form', compact('data', 'clientes'));
    }

    public function update(Request $request, string $id)
    {
        $pet = Pet::findOrFail($id);
        $this->authorizePet($pet);

        $data = $this->validateForm($request);

        if ($request->hasFile('imagem')) {
            if ($pet->imagem && Storage::disk('public')->exists($pet->imagem)) {
                Storage::disk('public')->delete($pet->imagem);
            }
            $data['imagem'] = $request->file('imagem')->store('imagem/pet', 'public');
        }

        $pet->update($data);

        return redirect()->route('pet.index')->with('success', 'Pet atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $pet = Pet::findOrFail($id);
        $this->authorizePet($pet);

        if ($pet->atendimentos()->exists() || $pet->historicoVacinas()->exists() || $pet->itensServico()->exists()) {
            return redirect()->route('pet.index')->with('error', 'Não é possível excluir um pet com histórico clínico, vacinal ou serviços vinculados.');
        }

        if ($pet->imagem && Storage::disk('public')->exists($pet->imagem)) {
            Storage::disk('public')->delete($pet->imagem);
        }

        $pet->delete();

        return redirect()->route('pet.index')->with('success', 'Pet removido com sucesso!');
    }

    public function historico(string $id)
    {
        $pet = Pet::with([
            'cliente',
            'atendimentos' => fn ($q) => $q->orderByDesc('data_atendimento'),
            'atendimentos.veterinario.user',
            'atendimentos.prontuario',
            'historicoVacinas' => fn ($q) => $q->orderByDesc('data_aplicacao'),
            'historicoVacinas.vacina',
            'historicoVacinas.veterinario.user',
        ])->findOrFail($id);

        $this->authorizePet($pet);

        return view('pet.historico', compact('pet'));
    }

    public function search(Request $request)
    {
        $request->validate(['cliente_id' => 'nullable|exists:users,id,tipo,cliente']);
        $query = Pet::with('cliente')->orderBy('nome');

        if ($this->isCliente()) {
            $query->where('cliente_id', Auth::id());
        } elseif ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if (! empty($request->valor)) {
            $valor = $request->valor;

            if ($request->tipo === 'cliente' && ! $this->isCliente()) {
                $query->whereHas('cliente', fn ($q) => $q->where('name', 'like', "%{$valor}%"));
            } else {
                $allowed = ['nome', 'especie', 'raca'];
                $campo = in_array($request->tipo, $allowed, true) ? $request->tipo : 'nome';
                $query->where($campo, 'like', "%{$valor}%");
            }
        }

        $dados = $query->get();
        $clientes = $this->isCliente() ? collect() : User::where('tipo', 'cliente')->orderBy('name')->get();

        return view('pet.list', compact('dados', 'clientes'));
    }

    public function report()
    {
        $dados = Pet::with('cliente')->orderBy('nome')->get();

        $pdf = Pdf::loadView('pet.report', [
            'titulo' => 'Relatório Listagem de Pets',
            'date' => date('d/m/Y H:i'),
            'dados' => $dados,
        ]);

        return $pdf->download('relatorio_pets.pdf');
    }

    public function chart(PetPorEspecieChart $chart)
    {
        return view('pet.chart', ['chart' => $chart->build()]);
    }
}
