<?php

namespace Modules\Purchase\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PurchaseController extends Controller
{
    //retorna la vista blade de compras
    public function index()
    {

        $purchases = [
            ['id' => 1, 'item' => 'Pizza', 'quantity' => 2, 'price' => 20.00],
            ['id' => 2, 'item' => 'Burger', 'quantity' => 1, 'price' => 10.00],
            ['id' => 3, 'item' => 'Soda', 'quantity' => 3, 'price' => 5.00],
        ];

        return response()->json($purchases);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('purchase::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('purchase::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('purchase::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
