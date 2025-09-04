<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Programa;

class ProgramaController extends Controller
{
    // Listar todos os programas
    public function index(Request $request)
    {
        $query = Programa::query();
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->has('data_inicio')) {
            $query->where('data_inicio', '>=', $request->data_inicio);
        }
        if ($request->has('data_final')) {
            $query->where('data_final', '<=', $request->data_final);
        }
        $programas = $query->get();
        return response()->json($programas);
    }

    // Mostrar um programa
    public function show($id)
    {
        $programa = Programa::findOrFail($id);
        return response()->json($programa);
    }

    // Criar programa (admin)
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'required|date',
            'data_final' => 'required|date|after_or_equal:data_inicio',
            'estado' => 'required|boolean',
        ]);
        $programa = Programa::create($request->all());
        return response()->json($programa, 201);
    }

    // Atualizar programa (admin)
    public function update(Request $request, $id)
    {
        $programa = Programa::findOrFail($id);
        $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'sometimes|required|date',
            'data_final' => 'sometimes|required|date|after_or_equal:data_inicio',
            'estado' => 'sometimes|required|boolean',
        ]);
        $programa->update($request->all());
        return response()->json($programa);
    }

    // Excluir programa (admin)
    public function destroy($id)
    {
        $programa = Programa::findOrFail($id);
        $programa->delete();
        return response()->json(['message' => 'Programa excluído com sucesso.']);
    }
}
