<?php

namespace App\Http\Controllers;

use App\Models\Tipos;
use App\Models\Trilhas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class TrilhaAssociadoController extends Controller
{
    //
    public function index(Trilhas $trilha) {
        Gate::authorize('gerenciarAssociados', $trilha);

        $tipoAssociado = Tipos::where('nome', 'associado')->firstOrFail();

        $associados = $trilha->associados()
            ->select('users.id', 'users.name', 'users.email')
            ->where('users.tipos_id', $tipoAssociado->id)
            ->orderBy('users.name')
            ->get();

        $idsAssociados = $associados->pluck('id');

        $disponiveis = User::where('tipos_id', $tipoAssociado->id)
            ->whereNotIn('id', $idsAssociados)
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return view( 'trilhas.associados', compact('trilha', 'associados', 'disponiveis'));

    }

    public function store(Request $request, Trilhas $trilha)
    {
        Gate::authorize('gerenciarAssociados', $trilha);

        $dados = $request->validate([
            'associado_id' => 'required|integer|exists:users,id',
        ]);

        $associado = User::findOrFail($dados['associado_id']);

        if (! $associado->isAssociado()) {
            return redirect()
                ->route('trilhas.associados.index', $trilha->id)
                ->withErrors([
                    'associado_id' => 'Selecione um usuário do tipo Associado.',
                ]);
        }

        $trilha->associados()
            ->syncWithoutDetaching([$associado->id]);

        return redirect()
            ->route('trilhas.associados.index', $trilha->id)
            ->with('success', 'Associado adicionado à trilha!');
    }

    public function destroy(Trilhas $trilha, User $associado)
    {
        Gate::authorize('gerenciarAssociados', $trilha);

        if (! $associado->isAssociado()) {
            abort(404);
        }

        $participa = $trilha->associados()
            ->where('usuarios_id', $associado->id)
            ->exists();

        if (! $participa) {
            abort(404);
        }

        $trilha->associados()->detach($associado->id);

        return redirect()
            ->route('trilhas.associados.index', $trilha->id)
            ->with('success', 'Associado removido da trilha!');
    }

    

}
