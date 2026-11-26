<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Veterinario;
use Illuminate\Http\Request;

class VeterinarioController extends Controller
{
    public function index()
    {
        $dados = Veterinario::with('user')->get();

        return view('veterinario.list', compact('dados'));
    }

    public function create()
    {
        $users = User::where('tipo', 'veterinario')->orderBy('name')->get();

        return view('veterinario.form', compact('users'));
    }

    private function validateForm(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'user_id' => 'required|exists:users,id,tipo,veterinario|unique:veterinario,user_id,'.$id,
            'crmv' => 'required|string|max:255|unique:veterinario,crmv,'.$id,
            'salario' => 'required|numeric|min:0|max:99999999.99',
            'especializacao' => 'required|string|max:255',
        ], [
            'user_id.required' => 'O campo Usuário é obrigatório.',
            'user_id.exists' => 'O usuário selecionado não existe.',
            'user_id.unique' => 'Este usuário já está cadastrado como veterinário.',
            'crmv.required' => 'O campo CRMV é obrigatório.',
            'crmv.unique' => 'Este CRMV já está cadastrado.',
            'salario.required' => 'O campo Salário é obrigatório.',
            'salario.numeric' => 'O campo Salário deve ser um número válido.',
            'salario.min' => 'O campo Salário não pode ser negativo.',
            'especializacao.required' => 'O campo Especialização é obrigatório.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        Veterinario::create($data);

        return redirect()->route('veterinario.index')->with('success', 'Veterinário salvo com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Veterinario::findOrFail($id);
        $users = User::where('tipo', 'veterinario')->orderBy('name')->get();

        return view('veterinario.form', compact('data', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $data = $this->validateForm($request, (int) $id);

        Veterinario::findOrFail($id)->update($data);

        return redirect()->route('veterinario.index')->with('success', 'Veterinário atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $veterinario = Veterinario::findOrFail($id);
        if ($veterinario->atendimentos()->exists() || $veterinario->historicoVacinas()->exists()) {
            return redirect()->route('veterinario.index')->with('error', 'Não é possível excluir um veterinário com atendimentos ou vacinações vinculados.');
        }
        $veterinario->delete();

        return redirect()->route('veterinario.index')->with('success', 'Veterinário removido com sucesso!');
    }

    public function search(Request $request)
    {
        if (! empty($request->valor)) {
            $valor = $request->valor;

            if ($request->tipo === 'nome') {
                $dados = Veterinario::with('user')
                    ->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$valor}%"))
                    ->get();
            } elseif ($request->tipo === 'especializacao') {
                $dados = Veterinario::with('user')
                    ->where('especializacao', 'like', "%{$valor}%")
                    ->get();
            } else {
                $dados = Veterinario::with('user')
                    ->where('crmv', 'like', "%{$valor}%")
                    ->get();
            }
        } else {
            $dados = Veterinario::with('user')->get();
        }

        return view('veterinario.list', compact('dados'));
    }
}
