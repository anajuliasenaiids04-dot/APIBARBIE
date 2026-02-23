<?php

namespace App\Http\Controllers;

use App\Models\Barbie;
use Illuminate\Http\Request;

class BarbieController extends Controller
{
    /**
     * LISTAR TODAS AS BARBIES (Método: GET)
     * Rota: http://127.0.0.1:8000/api/barbies
     */
    public function index()
    {
        $barbies = Barbie::all();
        return response()->json($barbies, 200);
    }

    /**
     * CRIAR UMA NOVA BARBIE (Método: POST)
     * Rota: http://127.0.0.1:8000/api/barbies
     */
    public function store(Request $request)
    {
        // Validação básica para não salvar boneca sem nome
        $request->validate([
            'nome' => 'required',
            'profissao' => 'required',
            'preco' => 'required|numeric'
        ]);

        $barbie = Barbie::create($request->all());
        return response()->json($barbie, 201); // 201 significa "Criado com sucesso"
    }

    /**
     * VISUALIZAR UMA BARBIE ESPECÍFICA (Método: GET com ID)
     * Rota: http://127.0.0.1:8000/api/barbies/{id}
     */
    public function show($id)
    {
        $barbie = Barbie::find($id);

        if ($barbie) {
            return response()->json($barbie, 200);
        }

        return response()->json(['message' => 'Barbie não encontrada no closet!'], 404);
    }

    /**
     * EDITAR UMA BARBIE (Método: PUT)
     * Rota: http://127.0.0.1:8000/api/barbies/{id}
     */
    public function update(Request $request, $id)
    {
        $barbie = Barbie::find($id);

        if ($barbie) {
            $barbie->update($request->all());
            return response()->json($barbie, 200);
        }

        return response()->json(['message' => 'Não deu para editar, Barbie não existe!'], 404);
    }

    /**
     * EXCLUIR UMA BARBIE (Método: DELETE)
     * Rota: http://127.0.0.1:8000/api/barbies/{id}
     */
    public function destroy($id)
    {
        $barbie = Barbie::find($id);

        if ($barbie) {
            $barbie->delete();
            return response()->json(['message' => 'Barbie removida da coleção!'], 200);
        }

        return response()->json(['message' => 'Barbie não encontrada!'], 404);
    }
}