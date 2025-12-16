<?php

namespace App\Algo;

use Carbon\Carbon;

class Booking
{
    protected $room_type;
    protected $new_arrival_date;
    protected $new_departure_date;
    protected $number_of_adult;
    protected $number_of_child;

    public function __construct($room_type, $new_arrival_date, $new_departure_date, $number_of_adult, $number_of_child)
    {
        $this->room_type = $room_type;
        $this->new_arrival_date = $new_arrival_date;
        $this->new_departure_date = $new_departure_date;
        $this->number_of_adult = $number_of_adult;
        $this->number_of_child = $number_of_child;
    }

    public function passes($attribute, $value)
    {
        return $this->room_available();
    }

    public function message()
    {
        return 'Sorry, no rooms are available on the given dates. Please try another date.';
    }

    public function room_available()
    {
        if (!$this->rooms_exist()) {
            return false;
        }

        foreach ($this->room_type->rooms as $room) {
            if ($room->status == 0 || $room->available_person < ($this->number_of_adult + $this->number_of_child)) {
                continue;
            }

            if ($this->room_bookings_exist($room)) {
                if ($this->room_bookings_check($room->room_bookings) == false) {
                    continue;
                }
            }

            // Check if the room is already booked for the same dates
            $existing_booking = $room->room_bookings()->where('arrival_date', '<', $this->new_departure_date)
                ->where('departure_date', '>', $this->new_arrival_date)
                ->first();

            if ($existing_booking) {
                return false;
            }

            return true;
        }

        return false;
    }


    public function available_room_number()
    {
        if (!$this->rooms_exist()) {
            return null;
        }

        foreach ($this->room_type->rooms as $room) {
            if ($room->status == 0 || $room->available_person < ($this->number_of_adult + $this->number_of_child)) {
                continue;
            }

            if ($this->room_bookings_exist($room)) {
                if ($this->room_bookings_check($room->room_bookings) == false) {
                    continue;
                }
            }

            return $room->room_number;
        }

        return null;
    }

    protected function rooms_exist()
    {
        return count($this->room_type->rooms) > 0;
    }

    protected function room_bookings_exist($room)
    {
        return count($room->room_bookings) > 0;
    }

    protected function room_bookings_check($room_bookings)
    {
        foreach ($room_bookings as $room_booking) {
            $old_arrival_date = Carbon::parse($room_booking->arrival_date)->format('Y/m/d');
            $old_departure_date = Carbon::parse($room_booking->departure_date)->format('Y/m/d');
            if ($this->new_arrival_date < $old_departure_date && $this->new_departure_date > $old_arrival_date) {
                return false;
            }
        }

        return true;
    }
}
