<?php

namespace Modules\PurchaseInvoice\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\PurchaseInvoice\app\Models\PurchaseInvoice;

class PurchaseInvoiceController extends Controller
{
    public function index()
    {
        return response()->json(PurchaseInvoice::all());
    }

    public function store(Request $request)
    {
        $invoice = PurchaseInvoice::create($request->all());
        return response()->json($invoice, 201);
    }

    public function show($id)
    {
        return response()->json(PurchaseInvoice::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $invoice = PurchaseInvoice::findOrFail($id);
        $invoice->update($request->all());
        return response()->json($invoice);
    }

    public function destroy($id)
    {
        PurchaseInvoice::destroy($id);
        return response()->json(null, 204);
    }
}
