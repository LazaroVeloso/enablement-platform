<?php

namespace App\Http\Controllers;

use App\Models\Trilhas;
use App\Models\Conteudos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    //

    public function index()
    {
        if( ! Auth::user()->isGestor()) {
            return view('home.index');
        }
        else {
            $trilhas = Trilhas::with('responsavel')->withCount(['possuiConteudos', 'associados'])->where('responsavel_id', Auth::id())->get();
        }

        $idsTrilhas = Trilhas::where('responsavel_id', Auth::id())->pluck('id');

        $totalTrilhas = $idsTrilhas->count();
        $totalConteudos = Conteudos::where('trilhas_id',  $idsTrilhas)->count();

        $totalAssociados = DB::table('usuarios_has_trilhas')->whereIn('trilhas_id', $idsTrilhas)->distinct()->count('usuarios_id');
        
        

        return view('home.index', compact('totalTrilhas', 'totalConteudos', 'totalAssociados', 'trilhas'));

    }


}
