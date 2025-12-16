<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Dashboard\DashboardController;
use App\Model\RoomBooking;
use App\Model\EventBooking;
use App\Model\Bank;
use App\Model\Transaction;
use App\Model\RoomType;
use Faker\Provider\ar_SA\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class HomeController extends DashboardController
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $submissionToken = Str::random(40);
        session(['submission_token' => $submissionToken]);

        $banks = Bank::get();
        $room_bookings = RoomBooking::with('room')
            ->where('user_id', Auth::user()->id)
            ->limit(5)
            ->orderBy('created_at', 'asc')
            ->get();
        $total_room_bookings =  RoomBooking::where('user_id', Auth::user()->id)->count();
        $event_bookings = EventBooking::where('user_id', Auth::user()->id)
            ->limit(5)
            ->orderBy('created_at', 'asc')
            ->get();
        $total_event_bookings =  EventBooking::where('user_id', Auth::user()->id)->count();

        $total_pending_payments = RoomBooking::where('user_id', Auth::user()->id)->where('payment', 0)->count()
            + EventBooking::where('user_id', Auth::user()->id)->where('payment', 0)->count();


        $room_booking_with_reviews =  RoomBooking::whereHas('review', function ($query) {
            $query->where('user_id', Auth::user()->id)->orderBy('updated_at', 'desc')->limit('5');
        })->get();
        return view('user.home')->with([
            'room_bookings' => $room_bookings,
            'total_room_bookings' => $total_room_bookings,
            'event_bookings' => $event_bookings,
            'total_event_bookings' => $total_event_bookings,
            'total_pending_payments' => $total_pending_payments,
            'room_booking_with_reviews' => $room_booking_with_reviews,
            'banks' => $banks,
            'submissionToken' => $submissionToken
        ]);
    }

    public function process_payment(Request $request)
    {   
        $rules = [
            'transaction_id' => 'required|integer',
            'transaction_type' => 'required|string',
            'user_id' => 'required|integer|',
            'payment' => 'required|integer',
            'proof_payment' => 'required|mimes:jpeg,jpg,png',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $transact_id = $request->input('transaction_id');

        // Check the submission token
        $submissionToken = $request->input('submission_token');
        if (session()->has('submission_token') && session('submission_token') === $submissionToken) {
            // Remove the token from the session to prevent reuse
            session()->forget('submission_token');

            $transaction = new Transaction();
            $transaction->bank_id = $request->input('payment');
            $transaction->user_id = $request->input('user_id');
            $transaction->transaction_id = $transact_id;
            $transaction->transaction_type = $request->input('transaction_type');

            if ($request->hasFile('proof_payment')) {
                $image = $request->file('proof_payment');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $imagePath = public_path('storage/uploads/');
                $image->move($imagePath, $imageName);

                $transaction->proof_payment = $imageName;
            }

            $transaction->save();

            RoomBooking::where('id', $transact_id)->update(['payment' => 3]);

            Session::flash('flash_title', "Success");
            Session::flash('flash_message', "Payment Submitted. Please wait for confirmation. Thank you!");

            return back();
        } else {
            // Token mismatch or reused
            Session::flash('flash_title', "Error");
            Session::flash('flash_message', "Double submission detected. Please try again.");

            return redirect()->back()->withInput($request->all());
        }
    }
}
