<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;


class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

          if ($request->has('export') && $request->export === 'csv') {
        $filename = 'users_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            // Add headers
            fputcsv($handle, ['ID', 'Name', 'Email', 'Balance', 'Created At']);

            User::select('id', 'name', 'email', 'balance', 'created_at')->chunk(200, function ($users) use ($handle) {
                foreach ($users as $user) {
                    fputcsv($handle, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->balance,
                        Carbon::parse($user->created_at)->format('Y-m-d h:i:sa')
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Handle PDF export
    if ($request->has('export') && $request->export === 'pdf') {
        $users = User::select('id', 'name', 'email', 'balance', 'created_at')->get();

        $pdf = Pdf::loadView('users.viewPdf', ['users' => $users]);

        return $pdf->download('users_' . now()->format('Ymd_His') . '.pdf');
    }
        if ($request->ajax()) {
            $users = User::select(
                'id',
                'name',
                'email',
                'balance',
                'created_at'
            );

            return DataTables::eloquent($users)
                ->editColumn('created_at', function ($order) {
                    return Carbon::parse($order->created_at)->format('Y-m-d h:i:sa');
                })
                ->make(true);
        }

        return view('users.view');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $userAll = User::select('name', 'balance')->where('balance', '>', 0.00)->distinct()->get();
        return view('users.edit', compact('userAll'));
    }
   public function showC()
    {
        $userAll = User::select('name', 'balance')->where('balance', '>', 0.00)->distinct()->get();
        return view('users.cash', compact('userAll'));
    }


    public function shows()
    {
        return view('users.editAll');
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
            // Validate request input
            $request->validate([
                'cname' => 'required', // Add more rules if needed
            ]);

            // Start transaction (optional but recommended when doing multiple updates)
            DB::beginTransaction();

            // Reset user balance if greater than 0
            DB::table('users')
                ->where('name', $request->cname)
                ->where('balance', '>', 0.00)
                ->update(['balance' => 0.00]);

            // Update matching orders to "PayRun-Month-Year"
            DB::table('orders')
                ->whereNotLike('status','PayRunHR%')
                ->whereNotLike('status','PayRunCash%')
                ->where('created_by', $request->cname)
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->where('outstanding', '>', 0.00)
                ->update([
                    'status' => 'PayRunHR-' . Carbon::now()->format('m-Y'),
                    'updated_by' =>Auth::user()->name
                ]);

            DB::commit();

            return redirect()->route('clients')
                ->with('success', $request->cname . ' Pay Run Successful!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optional: log the error
            Log::error('Pay Run failed for ' . $request->cname . ': ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Pay Run failed. Please try again.');
        }
    }

    public function updates()
    {
        try {
            DB::beginTransaction();

            // Set all users with balance > 0 to 0.00
            DB::table('users')
                ->where('balance', '>', 0.00)
                ->update(['balance' => 0.00]);

            // Update all orders in current month with outstanding > 0 to PayRun status
            DB::table('orders')
                ->whereNotLike('status','PayRunHR%')
                ->whereNotLike('status','PayRunCash%')
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->where('outstanding', '>', 0.00)
                ->update([
                    'status' => 'PayRunHR-' . Carbon::now()->format('m-Y'),
                    'updated_by' =>Auth::user()->name
                ]);

            DB::commit();

            return redirect()->route('clients')
                ->with('success', 'All Clients Pay Run Successful!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Pay Run for all clients failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Pay Run failed. Please try again.');
        }
    }


    public function cash(Request $request)
    {
  try {
            // Validate request input
            $request->validate([
                'cname' => 'required', // Add more rules if needed
            ]);

            // Start transaction (optional but recommended when doing multiple updates)
            DB::beginTransaction();

            // Reset user balance if greater than 0
            DB::table('users')
                ->where('name', $request->cname)
                ->where('balance', '>', 0.00)
                ->update(['balance' => 0.00]);

            // Update matching orders to "PayRun-Month-Year"
            DB::table('orders')
                ->whereNotLike('status','PayRunHR%')
                ->whereNotLike('status','PayRunCash%')
                ->where('created_by', $request->cname)
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->where('outstanding', '>', 0.00)
                ->update([
                    'status' => 'PayRunCash-' . Carbon::now()->format('m-Y'),
                    'updated_by' =>Auth::user()->name
                ]);

            DB::commit();

            return redirect()->route('clients')
                ->with('success', $request->cname . ' Pay Run Successful!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Optional: log the error
            Log::error('Pay Run failed for ' . $request->cname . ': ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Pay Run failed. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
