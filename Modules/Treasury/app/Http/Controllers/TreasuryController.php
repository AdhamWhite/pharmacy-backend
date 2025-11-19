<?php

namespace Modules\Treasury\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Treasury\App\Models\Treasury;
use Illuminate\Http\Request;

class TreasuryController extends Controller
{
    public function index()
    {
        return response()->json(Treasury::all());
    }

    public function store(Request $request)
    {
        $treasury = Treasury::create($request->all());
        return response()->json($treasury, 201);
    }

    public function show($id)
    {
        return response()->json(Treasury::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $treasury = Treasury::findOrFail($id);
        $treasury->update($request->all());
        return response()->json($treasury);
    }

    public function destroy($id)
    {
        Treasury::destroy($id);
        return response()->json(null, 204);
    }
}
