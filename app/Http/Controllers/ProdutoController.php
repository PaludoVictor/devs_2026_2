<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdutoController extends Controller
{
    public function index()
    {
        $dados = Produto::orderBy('descricao')->get();

        return view('produto.list', compact('dados'));
    }

    public function create()
    {
        return view('produto.form');
    }

    private function validateForm(Request $request, ?string $codigoAtual = null): array
    {
        return $request->validate([
            'codigo_barras' => ['required', 'string', 'max:50', Rule::unique('produto', 'codigo_barras')->ignore($codigoAtual, 'codigo_barras'), ...($codigoAtual !== null ? [Rule::in([$codigoAtual])] : [])],
            'descricao' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0|max:99999999.99',
            'qtd_atual' => 'required|integer|min:0|max:2147483647',
            'qtd_minima' => 'required|integer|min:0|max:2147483647',
            'imagem' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'codigo_barras.required' => 'O campo Código de Barras é obrigatório.',
            'codigo_barras.unique' => 'Este Código de Barras já está cadastrado.',
            'codigo_barras.in' => 'O código de barras não pode ser alterado na edição.',
            'descricao.required' => 'O campo Descrição é obrigatório.',
            'preco.required' => 'O campo Preço é obrigatório.',
            'preco.numeric' => 'O campo Preço deve ser um número válido.',
            'qtd_atual.required' => 'O campo Quantidade Atual é obrigatório.',
            'qtd_minima.required' => 'O campo Quantidade Mínima é obrigatório.',
            'imagem.image' => 'O arquivo deve ser uma imagem.',
            'imagem.mimes' => 'A imagem deve ser PNG, JPG ou JPEG.',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateForm($request);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('imagem/produto', 'public');
        }

        Produto::create($data);

        return redirect()->route('produto.index')->with('success', 'Produto cadastrado com sucesso!');
    }

    public function edit(string $id)
    {
        $data = Produto::findOrFail($id);

        return view('produto.form', compact('data'));
    }

    public function update(Request $request, string $id)
    {
        $produto = Produto::findOrFail($id);
        $data = $this->validateForm($request, $produto->codigo_barras);

        if ($request->hasFile('imagem')) {
            if ($produto->imagem && Storage::disk('public')->exists($produto->imagem)) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $data['imagem'] = $request->file('imagem')->store('imagem/produto', 'public');
        }

        $produto->update($data);

        return redirect()->route('produto.index')->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $produto = Produto::findOrFail($id);

        if ($produto->itensVenda()->exists()) {
            return redirect()->route('produto.index')->with('error', 'Não é possível excluir um produto com vendas vinculadas.');
        }

        if ($produto->imagem && Storage::disk('public')->exists($produto->imagem)) {
            Storage::disk('public')->delete($produto->imagem);
        }

        $produto->delete();

        return redirect()->route('produto.index')->with('success', 'Produto removido com sucesso!');
    }

    public function search(Request $request)
    {
        $allowed = ['codigo_barras', 'descricao'];
        $campo = in_array($request->tipo, $allowed, true) ? $request->tipo : 'descricao';

        if (! empty($request->valor)) {
            $dados = Produto::where($campo, 'like', "%{$request->valor}%")
                ->orderBy('descricao')
                ->get();
        } else {
            $dados = Produto::orderBy('descricao')->get();
        }

        return view('produto.list', compact('dados'));
    }
}
