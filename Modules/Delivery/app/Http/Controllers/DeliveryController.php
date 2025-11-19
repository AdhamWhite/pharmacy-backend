<?php

namespace Modules\Delivery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Delivery\app\Models\Delivery;

class DeliveryController extends Controller
{
    public function index()
    {
        return response()->json(Delivery::all());
    }

    public function store(Request $request)
    {
        $delivery = Delivery::create($request->all());
        return response()->json($delivery, 201);
    }

    public function show($id)
    {
        return response()->json(Delivery::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);
        $delivery->update($request->all());
        return response()->json($delivery);
    }

    public function destroy($id)
    {
        Delivery::destroy($id);
        return response()->json(null, 204);
    }
}
