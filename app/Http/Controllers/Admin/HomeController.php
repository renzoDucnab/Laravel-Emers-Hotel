<?php

namespace App\Http\Controllers\Admin;

use App\Model\RoomBooking;
use App\Model\EventBooking;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Http\Request;

class HomeController extends AdminController
{
    //
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $total_room_bookings =  RoomBooking::count();
        $total_event_bookings =  EventBooking::count();
        $total_pending_payments = RoomBooking::where('payment', 0)->count() + EventBooking::where('payment', 0)->count();

        return view('admin.home')->with([
            'total_room_bookings' => $total_room_bookings,
            'total_event_bookings' => $total_event_bookings,
            'total_pending_payments' => $total_pending_payments,
        ]);
    }

    public function login()
    {
        return view('admin.login');
    }
}
