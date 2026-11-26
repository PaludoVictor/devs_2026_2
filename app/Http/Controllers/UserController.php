<?php

namespace App\Http\Controllers;

use App\Charts\UsuarioPorTipoChart;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        $dados = User::orderBy('name')->get();

        return view('usuario.list', compact('dados'));
    }

    public function create()
    {
        return view('usuario.form');
    }

    private function validateForm(Request $request, ?int $id = null): array
    {
        $passwordRule = $id ? 'nullable|string|min:6' : 'required|string|min:6';

        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$id,
            'password' => $passwordRule,
            'cpf' => 'required|string|max:20|unique:users,cpf,'.$id,
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'tipo' => 'required|in:cliente,funcionario,veterinario',
        ], [
            'name.required' => 'O campo Nome é obrigatório.',
            'email.required' => 'O campo E-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'password.required' => 'O campo Senha é obrigatório.',
            'password.min' => 'A senha deve ter no mínimo 6 caracteres.',
            'cpf.required' => 'O campo CPF é obrigatório.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'tipo.required' => 'O campo Tipo é obrigatório.',
            'tipo.in' => 'O tipo selecionado é inválido.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        User::create($data);

        return redirect()->route('usuario.index')->with('success', 'Usuário salvo com sucesso!');
    }

    public function edit(string $id)
    {
        $data = User::findOrFail($id);

        return view('usuario.form', compact('data'));
    }

    public function update(Request $request, string $id)
    {
        $usuario = User::findOrFail($id);
        $data = $this->validateForm($request, (int) $id);

        if ($data['tipo'] !== $usuario->tipo && ($usuario->pets()->exists() || $usuario->ordensServico()->exists() || $usuario->funcionario()->exists() || $usuario->veterinario()->exists())) {
            throw ValidationException::withMessages(['tipo' => 'O perfil não pode ser alterado enquanto houver registros vinculados ao usuário.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $usuario->update($data);

        return redirect()->route('usuario.index')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $usuario = User::findOrFail($id);
        if ($usuario->id === auth()->id() || $usuario->pets()->exists() || $usuario->ordensServico()->exists() || $usuario->funcionario()->exists() || $usuario->veterinario()->exists()) {
            return redirect()->route('usuario.index')->with('error', 'Não é possível excluir sua própria conta ou um usuário com registros vinculados.');
        }
        $usuario->delete();

        return redirect()->route('usuario.index')->with('success', 'Usuário removido com sucesso!');
    }

    public function search(Request $request)
    {
        $allowed = ['name', 'email', 'cpf', 'telefone', 'tipo'];
        $tipo = in_array($request->tipo, $allowed, true) ? $request->tipo : 'name';

        if (! empty($request->valor)) {
            $dados = User::where($tipo, 'like', "%{$request->valor}%")
                ->orderBy('name')
                ->get();
        } else {
            $dados = User::orderBy('name')->get();
        }

        return view('usuario.list', compact('dados'));
    }

    public function report()
    {
        $dados = User::orderBy('name')->get();

        $data = [
            'titulo' => 'Relatório Listagem de Usuários',
            'date' => date('d/m/Y H:i'),
            'dados' => $dados,
        ];

        $pdf = Pdf::loadView('usuario.report', $data);

        return $pdf->download('relatorio_usuarios.pdf');
    }

    public function chart(UsuarioPorTipoChart $chart)
    {
        return view('usuario.chart', ['chart' => $chart->build()]);
    }
}
