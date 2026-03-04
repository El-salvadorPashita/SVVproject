<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Food;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $orders = Order::select(
                'id',
                'name',
                'price',
                'quantity',
                'status',
                'paid',
                'outstanding',
                'created_by',
                'created_at',
                'updated_by'
            )
                ->where('created_by', Auth::user()->name);

            return DataTables::eloquent($orders)
                ->editColumn('created_at', function ($order) {
                    return Carbon::parse($order->created_at)->format('Y-m-d h:i:sa');
                })
                ->addColumn('action', function ($order) {
                    $url = route('order.edit', $order->id);
                    $userr  = User::find(Auth::id());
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

        return view('orders.myview');
    }

        public function indexx(Request $request)
    {
        if ($request->ajax()) {
            $orders = Order::select(
                'id',
                'name',
                'price',
                'quantity',
                'status',
                'paid',
                'outstanding',
                'created_by',
                'created_at',
                'updated_by'
            )
                ->whereDate('created_at', Carbon::today());

            return DataTables::eloquent($orders)
                ->editColumn('created_at', function ($order) {
                    return Carbon::parse($order->created_at)->format('Y-m-d h:i:sa');
                })
                ->addColumn('action', function ($order) {
                    $url = route('order.edit', $order->id);
                    $userr  = User::find(Auth::id());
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

        return view('orders.todayview');
    }

            public function indexxx()
    {
      //dd(bcrypt('vicky098!'));
      //dd(bcrypt('fenn890!'));
      dd(bcrypt('dk1234'));

        return view('orders.todayview');
    }
}
