<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Front\FrontController;
use App\Model\Event;
use App\Model\Food;
use App\Model\Review;
use App\Model\Facility;
use Illuminate\Http\Request;
use App\Model\Slider;
use App\Model\RoomType;
use App\Notifications\ContactFormNotification;
use Illuminate\Support\Facades\Notification;

class HomeController extends FrontController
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
        $slider_images = Slider::where('status', 1)->get();
        $room_types = RoomType::whereHas('images', function ($query){
           $query->where('is_primary', true);
        })->with([
            'images' => function($query){
            $query->where('is_primary', true)->where('status', true);
        },
            'rooms' => function($query){
                $query->where('status', true);
            }])
            ->where('status', 1)
            ->orderBy('id', 'asc')
            ->get();

        $events = Event::where('status', 1)
            ->orderBy('date', 'desc')
            ->limit('4')
            ->get();

        $foods = Food::where('status', 1)->limit(6)->get();

        $facilities = Facility::get();

        $reviews = Review::where('approval_status', "approved")
            ->orderBy('updated_at', 'desc')
            ->limit('4')
            ->get();

        return view('front.home')->with([
            'slider_images' => $slider_images,
            'room_types' => $room_types,
            'events' => $events,
            'foods' => $foods,
            'facilities' => $facilities,
            'reviews' => $reviews,
        ]);
    }

    public function submitContact(Request $request){
        $details = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ];

        // Send the notification
        Notification::route('mail', 'recipient@example.com')->notify(new ContactFormNotification($details));

        return back()->with('success', 'Your message has been sent!');
    }
}
