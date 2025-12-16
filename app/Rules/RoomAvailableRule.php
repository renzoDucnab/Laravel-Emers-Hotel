<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Algo\Booking;

class RoomAvailableRule implements Rule
{
    protected $room_type;
    protected $arrival_date;
    protected $departure_date;
    protected $number_of_adult;
    protected $number_of_child;

    public function __construct($room_type, $arrival_date, $departure_date, $number_of_adult, $number_of_child)
    {
        $this->room_type = $room_type;
        $this->arrival_date = $arrival_date;
        $this->departure_date = $departure_date;
        $this->number_of_adult = $number_of_adult;
        $this->number_of_child = $number_of_child;
    }

    public function passes($attribute, $value)
    {
        $booking = new Booking($this->room_type, $this->arrival_date, $this->departure_date, $this->number_of_adult, $this->number_of_child);
        return $booking->room_available();
    }

    public function message()
    {
        return 'Sorry, no rooms are available in the given dates. Please try another date.';
    }
}
