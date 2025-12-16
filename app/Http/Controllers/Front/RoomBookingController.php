<?php

namespace App\Http\Controllers\Front;

use App\Algo\Booking;
use App\Model\RoomBooking;
use App\Model\RoomType;
use App\Rules\RoomAvailableRule;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use App\Mail\RoomBooked;

class RoomBookingController extends FrontController
{
    public function book(Request $request, $room_type_id)
    {
        // Check if the user is authenticated
        if (!Auth::check()) {
            return Redirect::to("/login");
        }

        $room_type = RoomType::findOrFail($room_type_id);
        $new_arrival_date = $request->input('arrival_date');
        $new_departure_date = $request->input('departure_date');
        $number_of_adult = $request->input('number_of_adult');
        $number_of_child = $request->input('number_of_child');
        $total_person = $number_of_adult + $number_of_child;

        $max_adult = $room_type->rooms->max('max_adult');
        $max_child = $room_type->rooms->max('max_child');

        $rules = [
            'number_of_adult' => "required|numeric|min:1|max:$max_adult",
            'number_of_child' => "required|numeric|min:0|max:$max_child",
            'arrival_date' => 'required|date|after_or_equal:today',
            'departure_date' => 'required|date|after_or_equal:'.$request->input('arrival_date'),
        ];

        // Custom validation rule to check room availability
        $rules['booking_validation'] = [new RoomAvailableRule($room_type, $new_arrival_date, $new_departure_date, $number_of_adult, $number_of_child)];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $room_booking = new RoomBooking();
        $user = Auth::user();

        $room_booking->arrival_date = $request->input('arrival_date');
        $room_booking->departure_date = $request->input('departure_date');

        // Calculate total cost
        $startTime = Carbon::parse($room_booking->arrival_date);
        $finishTime = Carbon::parse($room_booking->departure_date);
        $no_of_days = $finishTime->diffInDays($startTime) ? $finishTime->diffInDays($startTime) : 1;
        $room_booking->room_cost = $no_of_days * $room_type->finalPrice;
        $room_booking->user_id = $user->id;

        // Select available room for booking
        $booking = new Booking($room_type, $new_arrival_date, $new_departure_date, $number_of_adult, $number_of_child);
        $available_room_number = $booking->available_room_number();

        if ($available_room_number === null) {
            return redirect()->back()->withErrors(['booking_validation' => 'Sorry, no rooms are available on the given dates. Please try another date.']);
        }

        $room_booking->room_id = $available_room_number;
        $room_booking->user_id = $user->id;
        $room_booking->save();

        // Update the room's available capacity
        $room = $room_type->rooms->where('room_number', $available_room_number)->first();
        $room->available_person -= $total_person;
        if ($room->available_person <= 0) {
            $room->available = 0; // Set status to occupied if no more capacity
        }
        $room->save();

        $this->send_email(Auth::user()->email);

        Session::flash('flash_title', "Success");
        Session::flash('flash_message', "Room has been booked.");
        return redirect('/user-dashboard/room/booking');
    }

    private function send_email($email)
    {
        if (empty($email)) {
            $email = Auth::user()->email;
        }
        Mail::to($email)->send(new RoomBooked());
    }
}
