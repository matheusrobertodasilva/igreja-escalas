<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Obreiro;

class MainController extends Controller
{
    public function index()
    {
        return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
    }

    public function dashboard(Request $request)
    {
        return Inertia::render('Dashboard');
    }

    public function obreiros(Request $request)
    {
        $obreiros = Obreiro::all();
        return Inertia::render('Obreiros', [
            'obreiros' => $obreiros
        ]);
    }

    public function createObreiro(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required',
            'cargo_eclesiastico' => 'required',
        ]);

        $obreiro = new Obreiro();
        $obreiro->nome = $request->nome;
        $obreiro->data_nascimento = $request->data_nascimento;
        $obreiro->cargo_eclesiastico = $request->cargo_eclesiastico;
        $obreiro->save();

        // $obreiro->create([
        //     'nome' => $request->nome,
        //     'data_nascimento' => $request->data_nascimento,
        //     'cargo_eclesiastico' => $request->cargo_eclesiastico,
        // ]);

        return redirect()->route('obreiros')->with('success', 'Obreiro criado com sucesso!');
    }

    public function editObreiro(Request $request, $id){
        $obreiro = Obreiro::findOrFail($id);
        return Inertia::render('editObreiro', [
            'obreiro' => $obreiro
        ]);
    }

    public function deleteObreiro(Request $request, $id)
    {
        $obreiro = Obreiro::findOrFail($id);
        $obreiro->delete();

        return redirect()->route('obreiros')->with('success', 'Obreiro deletado com sucesso!');
    }

    public function escalas(Request $request)
    {
        return Inertia::render('Escalas');
    }
}
