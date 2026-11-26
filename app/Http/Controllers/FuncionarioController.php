<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\User;
use Illuminate\Http\Request;

class FuncionarioController extends Controller
{
    public function index()
    {
        $dados = Funcionario::with('user')->get();

        return view('funcionario.list', compact('dados'));
    }

    public function create()
    {
        $users = User::where('tipo', 'funcionario')->orderBy('name')->get();

        return view('funcionario.form', compact('users'));
    }

    private function validateForm(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'user_id' => 'required|exists:users,id,tipo,funcionario|unique:funcionario,user_id,'.$id,
            'cargo' => 'required|string|max:255',
            'salario' => 'required|numeric|min:0|max:99999999.99',
            'data_admissao' => 'required|date',
        ], [
            'user_id.required' => 'O campo Usuário é obrigatório.',
            'user_id.exists' => 'O usuário selecionado não existe.',
            'user_id.unique' => 'Este usuário já está cadastrado como funcionário.',
            'cargo.required' => 'O campo Cargo é obrigatório.',
            'salario.required' => 'O campo Salário é obrigatório.',
            'salario.numeric' => 'O campo Salário deve ser um número válido.',
            'salario.min' => 'O campo Salário não pode ser negativo.',
            'data_admissao.required' => 'O campo Data de Admissão é obrigatório.',
            'data_admissao.date' => 'Informe uma Data de Admissão válida.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        Funcionario::create($data);

        return redirect()->route('funcionario.index')->with('success', 'Funcionário salvo com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Funcionario::findOrFail($id);
        $users = User::where('tipo', 'funcionario')->orderBy('name')->get();

        return view('funcionario.form', compact('data', 'users'));
    }

    public function update(Request $request, string $id)
    {
        $data = $this->validateForm($request, (int) $id);

        Funcionario::findOrFail($id)->update($data);

        return redirect()->route('funcionario.index')->with('success', 'Funcionário atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $funcionario = Funcionario::findOrFail($id);
        if ($funcionario->itensServico()->exists()) {
            return redirect()->route('funcionario.index')->with('error', 'Não é possível excluir um funcionário com serviços vinculados.');
        }
        $funcionario->delete();

        return redirect()->route('funcionario.index')->with('success', 'Funcionário removido com sucesso!');
    }

    public function search(Request $request)
    {
        if (! empty($request->valor)) {
            $valor = $request->valor;

            if ($request->tipo === 'nome') {
                $dados = Funcionario::with('user')
                    ->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$valor}%"))
                    ->get();
            } elseif ($request->tipo === 'data_admissao') {
                $dados = Funcionario::with('user')
                    ->where('data_admissao', 'like', "%{$valor}%")
                    ->get();
            } else {
                $dados = Funcionario::with('user')
                    ->where('cargo', 'like', "%{$valor}%")
                    ->get();
            }
        } else {
            $dados = Funcionario::with('user')->get();
        }

        return view('funcionario.list', compact('dados'));
    }
}
