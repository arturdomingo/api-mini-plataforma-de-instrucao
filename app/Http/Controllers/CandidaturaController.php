<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Candidatura;
use App\Models\Programa;

class CandidaturaController extends Controller
{
    // Mostrar uma candidatura (admin)
    public function show($id)
    {
        $candidatura = Candidatura::with('user', 'programa')->findOrFail($id);
        return response()->json($candidatura);
    }

    // Atualizar candidatura (admin)
    public function update(Request $request, $id)
    {
        $candidatura = Candidatura::findOrFail($id);
        $request->validate([
            'programa_id' => 'sometimes|required|exists:programas,id',
            'user_id' => 'sometimes|required|exists:users,id',
            'data_candidatura' => 'sometimes|required|date',
        ]);
        $candidatura->update($request->all());
        return response()->json($candidatura);
    }

    // Excluir candidatura (admin)
    public function destroy($id)
    {
        $candidatura = Candidatura::findOrFail($id);
        $candidatura->delete();
        return response()->json(['message' => 'Candidatura excluída com sucesso.']);
    }

    // Listar candidaturas do usuário autenticado
    public function index()
    {
        $user = Auth::user();
        $candidaturas = Candidatura::with('programa')->where('user_id', $user->id)->get();
        return response()->json($candidaturas);
    }

    // Submeter candidatura
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->idade < 18) {
            return response()->json(['error' => 'Idade mínima para candidatura é 18 anos.'], 403);
        }

        $request->validate([
            'programa_id' => 'required|exists:programas,id',
        ]);

        $programa = Programa::find($request->programa_id);
        $hoje = now()->toDateString();
        if (!($programa->estado && $programa->data_inicio <= $hoje && $hoje <= $programa->data_final)) {
            return response()->json(['error' => 'Programa não está aceitando candidaturas.'], 403);
        }

        // Verifica se já existe candidatura do usuário para o programa
        if (Candidatura::where('user_id', $user->id)->where('programa_id', $programa->id)->exists()) {
            return response()->json(['error' => 'Você já se candidatou a este programa.'], 409);
        }

        $candidatura = Candidatura::create([
            'user_id' => $user->id,
            'programa_id' => $programa->id,
            'data_candidatura' => $hoje,
        ]);

        return response()->json(['message' => 'Candidatura submetida com sucesso!', 'candidatura' => $candidatura], 201);
    }
}
