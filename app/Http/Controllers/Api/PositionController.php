<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Position;

class PositionController extends Controller
{
     // GET /api/positions
    public function index()
    {
        return response()->json(Position::all());
    }

    // POST /api/positions
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:positions,name',
        ]);

        $position = Position::create($request->all());

        return response()->json($position, 201);
    }

    // GET /api/positions/{id}
    public function show($id)
    {
        $position = Position::findOrFail($id);
        return response()->json($position);
    }

    // PUT /api/positions/{id}
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|unique:positions,name,' . $id,
        ]);

        $position = Position::findOrFail($id);
        $position->update($request->all());

        return response()->json($position);
    }

    // DELETE /api/positions/{id}
    public function destroy($id)
    {
        $position = Position::findOrFail($id);
        $position->delete();

        return response()->json(null, 204);
    }
}
