<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    // LISTAR
    public function index()
    {
        return response()->json(Agent::all());
    }

    // MOSTRAR POR ID
    public function show($id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return response()->json(['message' => 'Agent não encontrado'], 404);
        }

        return response()->json($agent);
    }

    // CRIAR
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'origin' => 'required',
            'hability' => 'required',
            'difficulty' => 'required|integer'
        ]);

        $agent = Agent::create($request->all());

        return response()->json($agent, 201);
    }

    // PUT (Atualização completa)
    public function update(Request $request, $id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return response()->json(['message' => 'Agent não encontrado'], 404);
        }

        $agent->update($request->all());

        return response()->json($agent);
    }

    // PATCH (Atualização parcial)
    public function patch(Request $request, $id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return response()->json(['message' => 'Agent não encontrado'], 404);
        }

        $request->validate([
            'name' => 'sometimes|string',
            'role' => 'sometimes|string',
            'origin' => 'sometimes|string',
            'hability' => 'sometimes|string',
            'difficulty' => 'sometimes|integer'
        ]);

        $agent->update($request->only([
            'name',
            'role',
            'origin',
            'hability',
            'difficulty'
        ]));

        return response()->json($agent);
    }

    // DELETE
    public function destroy($id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return response()->json(['message' => 'Agent não encontrado'], 404);
        }

        $agent->delete();

        return response()->json(['message' => 'Agent removido com sucesso']);
    }
}