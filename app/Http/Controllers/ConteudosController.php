<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use App\Models\Conteudos;
use App\Models\Trilhas;


class ConteudosController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Conteudos::class);

        $conteudos = Conteudos::with('trilha')
            ->whereHas('trilha', fn($q) => $q->where('responsavel_id', Auth::id()))
            ->get();

        return view('conteudos.index', compact('conteudos'));
    }

    public function create()
    {
        Gate::authorize('create', Conteudos::class);

        $trilhas = Trilhas::where('responsavel_id', Auth::id())->get();
        return view('conteudos.create', compact('trilhas'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Conteudos::class);

        $dados = $request->validate([
            'link'       => 'required|string|max:255',
            'nome'       => 'required|string|max:255',
            'sequencia'  => 'required|integer',
            'descricao'  => 'nullable|string|max:255',
            'formato'    => 'required|string|max:255',
            'trilhas_id' => 'required|integer|exists:trilhas,id',
        ]);

        // Confirma no servidor que a trilha pertence ao gestor logado
        $trilha = Trilhas::findOrFail($dados['trilhas_id']);
        if ($trilha->responsavel_id !== Auth::id()) {
            abort(404);
        }

        DB::transaction(fn() => Conteudos::create($dados));

        return redirect()->route('conteudos.index')->with('success', 'Conteúdo criado!');
    }

    public function show(Conteudos $conteudo)
    {
        
        Gate::authorize('view', $conteudo);

        $trilha_id = $conteudo->trilhas_id;
        return view('conteudos.show', compact('conteudo', 'trilha_id'));
    }

    public function edit(Conteudos $conteudo)
    {
        Gate::authorize('update', $conteudo);

        $trilhas = Trilhas::where('responsavel_id', Auth::id())->get();
        return view('conteudos.edit', compact('conteudo', 'trilhas'));
    }

    public function update(Request $request, Conteudos $conteudo)
    {
        Gate::authorize('update', $conteudo);

        $dados = $request->validate([
            'nome'       => 'required|string|max:255',
            'link'       => 'required|string|max:255',
            'sequencia'  => 'required|integer',
            'descricao'  => 'nullable|string',
            'formato'    => 'required|string|max:255',
            'trilhas_id' => 'required|integer|exists:trilhas,id',
        ]);

        // Confirma que a trilha de destino também é do gestor
        $trilha = Trilhas::findOrFail($dados['trilhas_id']);
        if ($trilha->responsavel_id !== Auth::id()) {
            abort(404);
        }

        $conteudo->update($dados);

        return redirect()->route('conteudos.index')->with('success', 'Conteúdo atualizado!');
    }

    public function destroy(Conteudos $conteudo)
    {
        Gate::authorize('delete', $conteudo);
        $conteudo->delete();

        return redirect()->route('conteudos.index')->with('success', 'Conteúdo removido!');
    }
}
