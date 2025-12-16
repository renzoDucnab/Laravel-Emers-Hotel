<?php

namespace App\Http\Controllers\Front;

use App\Model\Page;
use App\Model\Review;
use Illuminate\Http\Request;

class PageController extends FrontController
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
     * Show the contact page.
     *
     * @return \Illuminate\Http\Response
     */
    public function contact()
    {
        return view('front.contact');
    }

    /**
     * Show the about page.
     *
     * @return \Illuminate\Http\Response
     */
    public function about()
    {
        $page = Page::where('status', true)->first();
        $reviews = Review::whereIn('reviews.rating', [3, 4, 5])
            ->join('room_bookings', 'reviews.room_booking_id', '=', 'room_bookings.id')
            ->join('users', 'room_bookings.user_id', '=', 'users.id')
            ->select('users.first_name', 'users.last_name', 'users.avatar', 'reviews.review')
            ->get();
        return view('front.about')
            ->with(['page' => $page, 'reviews' => $reviews]);
    }
}
