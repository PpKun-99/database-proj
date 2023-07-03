<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class InventoryController extends Controller
{
    /**
     * Display a listing of the inventory.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $inventory = Inventory::all();
        return view('inventory.index', compact('inventory'));
    }

    /**
     * Show the form for creating a new inventory.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user_id = Auth::guard('staff')->user()->user_id;
        return view('inventory.create', compact('user_id'));
        // return view('inventory.create');
    }

    /**
     * Store a newly created inventory in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $inventory = new Inventory;
        $inventory->product_id = $request->input('product_id');
        $inventory->quantity = $request->input('quantity');
        $inventory->product_purchase_price = $request->input('product_purchase_price');
        $inventory->purchasing_date = $request->input('purchasing_date');
        $inventory->product_discount = $request->input('product_discount');
        $inventory->supplier_id = $request->input('supplier_id');
        $inventory->unit_id = $request->input('unit_id');
        $inventory->user_id = $request->input('user_id');

        // Set the user_id based on the currently authenticated staff
        $inventory->user_id = Auth::guard('staff')->user()->user_id;

        $inventory->save();

        return redirect()->route('inventory.index')->with('success', 'Inventory added successfully!');
    }

    /**
     * Display the specified inventory.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $inventory = Inventory::find($id);
        return view('inventory.show', compact('inventory'));
    }


    /**
     * Show the form for editing the specified inventory.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $inventory = Inventory::find($id);
        return view('inventory.edit', compact('inventory'));
    }

    /**
     * Update the specified inventory in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $inventory = Inventory::find($id);
        $inventory->product_id = $request->input('product_id');
        $inventory->quantity = $request->input('quantity');
        $inventory->product_purchase_price = $request->input('product_purchase_price');
        $inventory->purchasing_date = $request->input('purchasing_date');
        $inventory->product_discount = $request->input('product_discount');
        $inventory->supplier_id = $request->input('supplier_id');
        $inventory->unit_id = $request->input('unit_id');
        $inventory->user_id = $request->input('user_id');

        // Set the user_id based on the currently authenticated staff
        // $inventory->user_id = Auth::id();
        $inventory->save();

        return redirect()->route('inventory.index')->with('success', 'Inventory updated successfully!');
    }

    /**
     * Remove the specified inventory from the database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $inventory = Inventory::find($id);
        $inventory->delete();

        return redirect()->route('inventory.index')->with('success', 'Inventory deleted successfully!');
    }
}
