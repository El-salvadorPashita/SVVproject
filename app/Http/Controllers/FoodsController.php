<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class FoodsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $foods = Food::select('name', 'price', 'end_date', 'created_at')->whereDate('end_date', '>', Carbon::now())->distinct();
            return DataTables::eloquent($foods)
                ->addIndexColumn()
                ->addColumn('created_at', function ($food) {
                    return Carbon::parse($food->created_at)->format('Y-m-d');
                })
                ->addColumn('action', function ($food) {
                    return '
            <button data-id="' . $food->name . '"  class="btn btn-success btn-sm edit-food">Edit</button>
            <button data-id="' . $food->name . '" class="btn btn-danger btn-sm delete-food">Delete</button>
            ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('foods.view');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('foods.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $food = new Food();
        $food->name = $request->get('name');
        $food->price = $request->get('price');
        $food->end_date = $request->get('eDate');
        $saved = $food->save();

        if (!$saved) {
            return view('foods.view')->with('errors', 'failed to add food item, please try again');
        } else {
            return view('foods.view')->with('messages', 'food item added');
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
   public function update(Request $request)
{
    try {
        $food = Food::where('name', $request->name)->firstOrFail();

        $food->end_date = $request->end_date;
        $food ->price = $request->price;
        $food ->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Food updated successfully!',
        ]);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Food not found!',
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unable to update food - ' . $e->getMessage(),
        ], 500);
    }
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy($name)
{
    try {
        $food = Food::where('name', $name)->firstOrFail();
        $food->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Food deleted successfully!',
        ]);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => 'failed',
            'message' => 'Food not found!',
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'An error occurred while deleting the food.',
        ], 500);
    }
}

}
