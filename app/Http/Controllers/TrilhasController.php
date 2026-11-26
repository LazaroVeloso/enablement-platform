<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Trilhas;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class TrilhasController extends Controller
{
    //
    public function index() {

        $user = Auth::user();
        //dd($user, $user->isGestor());
        if($user->isGestor()) {
            $trilhas = Trilhas::with('responsavel')->where('responsavel_id', $user->id)
            ->get();
        } else {
            $trilhas = $user->trilhasParticipantes()->with('responsavel')->get();
        }

        return view('trilhas.index', compact('trilhas'));
    }


    public function store(Request $request)
    {
        Gate::authorize('create', Trilhas::class);

        $trilhas = $request->validate([
            'titulo' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'ativo' => 'boolean',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date',

        ]);

        DB::transaction(function () use ($trilhas) {
            Trilhas::create([
                'titulo' => $trilhas['titulo'],
                'description' => $trilhas['description'],
                'ativo' => $trilhas['ativo'] ?? false,
                'responsavel_id' => Auth::id(), 
                'data_inicio' => $trilhas['data_inicio'],
                'data_fim' => $trilhas['data_fim'],
            ]);
        });

        return redirect()->route('trilhas.index')->with('success', 'Trilha atualizada!');
    }

    public function create() {

        Gate::authorize('create', Trilhas::class);
        return view('trilhas.create');
    }

    public function show(Trilhas $trilha) { 

        Gate::authorize('view', $trilha);
        return view('trilhas.show', compact('trilha'));
    }

    public function edit(Trilhas $trilha) {
        Gate::authorize('update', $trilha);
        return view('trilhas.edit', compact('trilha'));
    }

    //UPDATE
    public function update(Request $request, Trilhas $trilha) {
        
        Gate::authorize('update', $trilha);
        
        $dados = $request->validate([
            'titulo' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'ativo' => 'boolean',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date',
        ]);  //testar se funciona

        $trilha->update($dados);

        return redirect()->route('trilhas.index')->with('success', 'Trilha atualizada!');
    }

    // DELETE
    public function destroy(Trilhas $trilha) {
       
        Gate::authorize('delete', $trilha);
       
        DB::transaction(function () use ($trilha) {
            $trilha->associados()->detach(); 
            $trilha->delete();
        });

        return redirect()->route('trilhas.index')->with('success', 'Trilhas removida! ');
    }

}
