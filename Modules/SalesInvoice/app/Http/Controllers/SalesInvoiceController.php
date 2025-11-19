<?php

namespace Modules\SalesInvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SalesInvoice\app\Models\SalesInvoice;

class SalesInvoiceController extends Controller
{
    public function index()
    {
        return response()->json(SalesInvoice::all());
    }

    public function store(Request $request)
    {
        $invoice = SalesInvoice::create($request->all());
        return response()->json($invoice, 201);
    }

    public function show($id)
    {
        return response()->json(SalesInvoice::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $invoice = SalesInvoice::findOrFail($id);
        $invoice->update($request->all());
        return response()->json($invoice);
    }

    public function destroy($id)
    {
        SalesInvoice::destroy($id);
        return response()->json(null, 204);
    }
}
