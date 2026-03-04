<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Food;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $foodAll = Food::select('name', 'price')->whereDate('end_date', '>', Carbon::now() )->distinct()->get();
        return view('orders.form', compact('foodAll'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $food = DB::table('foods')->select('price','name')->where('name', '=', $request->get('name'))->first();
        $order = new Order();
        $order->name = $request->get('name');
        $order->price = $food->price;
        $order->quantity = $request->get('Quantity');
        $order->status= 'Pending';
        $order->outstanding  = ($food->price * $request->get('Quantity'));
        $order->created_by = Auth::user()->name;
        DB::table('users')->where('id', Auth::id())->update(['Balance' => ( Auth::user()->balance + ($food->price * $request->get('Quantity')))]);
        $saved = $order->save();

        if (!$saved) {
            return view('orders.view')->with('errors', 'failed to add place order, please try again');
        } else {
            return view('orders.view')->with('messages', 'order placed');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
