<?php

namespace App\Http\Controllers\Employee;

use App\Model\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PaymentsController extends DashboardController
{
    public function index()
    {
        $transactions = Transaction::orderBy('transactions.id', 'desc')
            ->join('users', 'transactions.user_id', 'users.id')
            ->join('banks', 'transactions.bank_id', 'banks.id')
            ->leftjoin('room_bookings', 'transactions.transaction_id', 'room_bookings.id')
            ->leftjoin('rooms', 'room_bookings.room_id', 'rooms.id')
            ->leftjoin('room_types', 'rooms.room_type_id', 'room_types.id')
            ->select('users.first_name', 'users.last_name', 'transactions.*', 'banks.bank_name', 'room_bookings.room_cost', 'room_types.name', 'rooms.room_number')->get();

            //dd($transactions);

        return response()->view('employee.payments.view', ['transactions' => $transactions]);
    }

    public function set_payment(Request $request)
    {
        $id = $request->transaction_id;

        $transaction = Transaction::find($id);

        if (!$transaction) {
            Session::flash('flash_title', 'Error');
            Session::flash('flash_message', 'No transaction was found.');
            return back();
        }

        $transaction->update(['status' => 1]);

        // If the transaction type is 'Room Booking', update related data
        if ($transaction->transaction_type === 'Room Booking') {
            DB::beginTransaction();
            try {
                DB::table('room_bookings')
                    ->where('id', $transaction->transaction_id)
                    ->update([
                        'payment' => 1,
                        'status' => 'checked_out'
                    ]);

                // Commit the transaction if all updates succeed
                DB::commit();
            } catch (\Exception $e) {
                // Rollback changes if an error occurs
                DB::rollback();
                Session::flash('flash_title', 'Error');
                Session::flash('flash_message', 'An error occurred while updating the room booking.');
                return back();
            }
        }

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The payment has been successfully set as paid.');
        return redirect('employee-dashboard/payments');
    }
}
