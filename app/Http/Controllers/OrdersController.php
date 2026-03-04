<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Food;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {


        // Export: CSV
        if ($request->has('export') && $request->export === 'csv') {
            $filename = 'orders_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function () {
                $handle = fopen('php://output', 'w');
                // CSV headers
                fputcsv($handle, ['ID', 'Name', 'Price', 'Quantity', 'Status', 'Paid', 'PayType','Outstanding', 'Created By', 'Created At', 'Updated By']);

                Order::select('id', 'name', 'price', 'quantity', 'status', 'paid', 'paytype' ,'outstanding', 'created_by', 'created_at', 'updated_by')
                    ->chunk(200, function ($orders) use ($handle) {
                        foreach ($orders as $order) {
                            fputcsv($handle, [
                                $order->id,
                                $order->name,
                                $order->price,
                                $order->quantity,
                                $order->status,
                                $order->paid,
                                $order->paytype,
                                $order->outstanding,
                                $order->created_by,
                                Carbon::parse($order->created_at)->format('Y-m-d h:i:sa'),
                                $order->updated_by
                            ]);
                        }
                    });

                fclose($handle);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Export: PDF
        if ($request->has('export') && $request->export === 'pdf') {
            $orders = Order::select('id', 'name', 'price', 'quantity', 'status', 'paid', 'paytype','outstanding', 'created_by', 'created_at', 'updated_by')
                ->orderBy('created_at', 'desc')
                ->get();

            $pdf = Pdf::loadView('orders.viewPdf', ['orders' => $orders]);

            return $pdf->download('orders_' . now()->format('Ymd_His') . '.pdf');
        }

        if ($request->ajax()) {
            $orders = Order::select('id', 'name', 'price', 'quantity', 'status', 'paid', 'paytype', 'outstanding', 'created_by', 'created_at', 'updated_by')->distinct();
            return DataTables::eloquent($orders)
                ->addIndexColumn()
                ->addColumn('created_at', function ($order) {
                    return Carbon::parse($order->created_at)->format('Y-m-d Y-m-d h:i:sa');
                })
                ->addColumn('action', function ($order) {
                    $url = route('order.edit', $order->id);
                    $userr  =User::find(Auth::id());
                   
                    if (
                        $order->status === 'Pending' ||
                        ($order->status === 'Confirmed' && $order->outstanding > 0 && $userr->hasAnyRole(['admin', 'agent']))
                    ) {
                        return '<button data-url="' . $url . '" class="btn btn-success btn-sm edit-order">Edit</button>';
                    } else {
                        return '<button class="btn btn-secondary btn-sm" disabled>Edit</button>';
                    }
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('orders.view');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $foodAll = Food::select('name', 'price')->whereDate('end_date', '>', Carbon::now())->distinct()->get();
        return view('orders.form', compact('foodAll'));
    }

        public function createC()
    {
        $foodAll = Food::select('name', 'price')->whereDate('end_date', '>', Carbon::now())->distinct()->get();
        $userAll = User::select('name', 'balance')->distinct()->get();
        return view('orders.formClient', compact(['foodAll','userAll']));
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $food = DB::table('foods')->select('price', 'name')->where('name', '=', $request->get('name'))->first();
        $order = new Order();
        $order->name = $request->get('name');
        $order->price = $food->price;
        $order->quantity = $request->get('Quantity');
        $order->status = 'Pending';
        $order->outstanding  = ($food->price * $request->get('Quantity'));
        $order->created_by = Auth::user()->name;
        DB::table('users')->where('id', '=', Auth::id())->update(['Balance' => (Auth::user()->balance + ($food->price * $request->get('Quantity')))]);
        $saved = $order->save();

        if (!$saved) {
            return view('orders.myview')->with('errors', 'failed to add place order, please try again');
        } else {
            return redirect()->route('order.view')->with('messages', 'order placed');
        }
    }


        public function storeC(Request $request)
    {
        $food = DB::table('foods')->select('price', 'name')->where('name', '=', $request->get('name'))->first();
        $order = new Order();
        $order->name = $request->get('name');
        $order->price = $food->price;
        $order->quantity = $request->get('Quantity');
        $order->status = 'Pending';
        $order->outstanding  = ($food->price * $request->get('Quantity'));
        $order->created_by = $request->cname;
        $userAll = User::select('balance')->where('name', '=', $request->cname)->first();
        DB::table('users')->where('name', '=', $request->cname)->update(['Balance' => ($userAll->balance + ($food->price * $request->get('Quantity')))]);
        $saved = $order->save();

        if (!$saved) {
            return view('orders.view')->with('error', 'failed to add place order, please try again');
        } else {
            return redirect()->route('order')->with('success', 'order placed');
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
        $order = Order::findOrFail($id);
        return view('orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // dd($request);
        // Validate input
        $request->validate([
            'status' => 'required|string|in:Confirmed,Cancelled'
        ]);

        try {
            $order = Order::findOrFail($request->id);
            if ($request->paid === null){
             $requestpaid = 0.00;
            }else{
                $requestpaid = $request->paid;
            }

            if ($requestpaid > $order->outstanding) {
                return redirect()->back()->with('error', 'Paid amount cannot exceed outstanding balance.');
            }
            // dd($request->status);
            if ($request->status === 'Confirmed') {
                $order->status = $request->status;
                $order->paid = $requestpaid;
                $order->outstanding = $order->outstanding - $requestpaid;

                $s_user = DB::table('users')->select('id')->where('name', '=', $request->owner)->first();


                $user = User::findOrFail($s_user->id);
                $user->balance = $user->balance - $requestpaid;
                $order->updated_by =  Auth::user()->name;
                $order->updated_at = Carbon::now();
                //dd($user->balance - $request->paid);
                if ($user->balance < 0) {
                    return redirect()->back()->with('error', 'Paid amount cannot exceed outstanding balance.');
                }
                $order->save();
                $user->save();
            } else {
                $order->status = $request->status;


                $s_user = DB::table('users')->select('id')->where('name', '=', $request->owner)->first();
                $user = User::findOrFail($s_user->id);
                $user->balance = $user->balance - $requestpaid;
                $order->updated_by = Auth::user()->name;
                $order->updated_at = Carbon::now();
                if ($user->balance < 0) {
                    return redirect()->back()->with('error', 'Paid amount cannot exceed outstanding balance.');
                }
                dd($user->balance);
                $order->save();
                $user->save();
            }
            return redirect()->route('order.view')->with('success', 'Order #:' . $request->id . ' for ' . $request->owner . ' updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }


    public function view()
    {
        return view('orders.myview');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
