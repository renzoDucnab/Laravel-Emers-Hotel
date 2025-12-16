<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Auth::routes();

// Social Logins
Route::get('social/auth/redirect/{provider}', 'Auth\AuthController@redirectToProvider');
Route::get('social/auth/{provider}', 'Auth\AuthController@handleProviderCallback');

// Routes for Front
Route::get('/', 'Front\HomeController@index')->name('home');
Route::get('/contact', 'Front\PageController@contact');
Route::get('/about', 'Front\PageController@about');
Route::post('/subscribe', 'Front\SubscriberController@store');
Route::get('/room_type', 'Front\RoomTypeController@index');
Route::get('/room_type/{id}', 'Front\RoomTypeController@show');
Route::get('/food', 'Front\FoodController@index');
Route::get('/food/{id}', 'Front\FoodController@show');
Route::get('/event', 'Front\EventController@index');
Route::get('/event/{id}', 'Front\EventController@show');
Route::post('/room_type/{id}/book', 'Front\RoomBookingController@book');
Route::post('/event/{id}/book', 'Front\EventBookingController@book');
Route::post('/contact-submit','Front\HomeController@submitContact')->name('contact.submit');

// Routes for User Dashboard
Route::group(['prefix' => 'user-dashboard', 'middleware' => ['auth','prevent.back.history']], function () {
    Route::get('/', 'Dashboard\HomeController@index');
    Route::get('/room/booking', 'Dashboard\RoomBookingController@index');
    Route::get('/event/booking', 'Dashboard\EventBookingController@index');
    Route::get('room/booking/{id}/cancel', 'Dashboard\RoomBookingController@cancel');
    Route::get('event/booking/{id}/cancel', 'Dashboard\EventBookingController@cancel');

    Route::get('profile', 'Dashboard\UserController@edit_profile');
    Route::put('profile', 'Dashboard\UserController@update_profile');

    Route::get('setting', 'Dashboard\UserController@setting');
    Route::put('setting', 'Dashboard\UserController@update_setting');

    Route::get('room/booking/{id}/review', 'Dashboard\ReviewController@create');
    Route::post('room/booking/{id}/review', 'Dashboard\ReviewController@store');

    Route::post('/payment', 'Dashboard\HomeController@process_payment');
});

// Routes for Employee Dashboard
Route::group(['prefix' => 'employee-dashboard', 'middleware' => ['auth','prevent.back.history']], function () {
    Route::get('/', 'Employee\HomeController@index');
    Route::post('/save-attendance', 'Employee\HomeController@save_attendance');
    Route::get('/check-attendance', 'Employee\HomeController@check_attendance');
    Route::get('/get-attendance', 'Employee\HomeController@get_attendance');

    Route::get('/store-counter', 'Employee\StoreCounterController@store_counter');
    Route::get('/store-counter-api', 'Employee\StoreCounterController@store_counter_api');
    Route::post('/save-order', 'Employee\StoreCounterController@save_order');
    Route::get('/get-total-orders', 'Employee\StoreCounterController@getTotalOrders');
    Route::get('/get-orders-by-room-booking', 'Employee\StoreCounterController@getOrdersByRoomBooking');
    Route::post('/process-order', 'Employee\StoreCounterController@processOrder');

    Route::get('profile', 'Employee\UserController@edit_profile');
    Route::put('profile', 'Employee\UserController@update_profile');

    Route::get('setting', 'Employee\UserController@setting');
    Route::put('setting', 'Employee\UserController@update_setting');

    //Routes for RoomBookings
     Route::get('/room_booking', 'Employee\RoomBookingController@index');
     Route::get('/room_booking/{id}/edit', 'Employee\RoomBookingController@edit');
     Route::put('/room_booking/{id}/edit', 'Employee\RoomBookingController@update');
 
     //Routes for EventBookings
     Route::get('/event_booking', 'Employee\EventBookingController@index');
     Route::get('/event_booking/{id}/edit', 'Employee\EventBookingController@edit');
     Route::put('/event_booking/{id}/edit', 'Employee\EventBookingController@update');

    Route::get('payments', 'Employee\PaymentsController@index');
    Route::post('set-payment', 'Employee\PaymentsController@set_payment');

    Route::resource('linen', 'Employee\LinenController');
    Route::post('linen/qty-in', 'Employee\LinenController@qty_in');
    Route::post('linen/qty-out', 'Employee\LinenController@qty_out');

    Route::resource('store_item', 'Employee\StoreItemController');
    Route::post('store_item/qty-in', 'Employee\StoreItemController@qty_in');
    Route::post('store_item/qty-out', 'Employee\StoreItemController@qty_out');
    Route::get('store_item/get-subcategories/{category}', 'Employee\StoreItemController@getSubcategories');

    Route::resource('restaurant_item', 'Employee\RestaurantItemController');
    Route::post('restaurant_item/qty-in', 'Employee\RestaurantItemController@qty_in');
    Route::post('restaurant_item/qty-out', 'Employee\RestaurantItemController@qty_out');
});


// Routes for Admin
Route::group(['prefix' => 'admin', 'middleware' => ['admin', 'prevent.back.history']], function () {
    Route::get('/', 'Admin\HomeController@index');
    Route::resource('slider', 'Admin\SliderController');
    Route::resource('facility', 'Admin\FacilityController');
    Route::resource('event', 'Admin\EventController');
    Route::resource('food', 'Admin\FoodController');
    Route::resource('bank', 'Admin\BankAccountController');
    Route::resource('employee', 'Admin\EmployeeController');
    Route::resource('room_damage', 'Admin\RoomDamageController');
    Route::resource('cancellation_policy', 'Admin\CancellationPolicyController');
    Route::get('page', 'Admin\PageController@index');
    Route::get('page/{id}/edit', 'Admin\PageController@edit');
    Route::put('page/{id}', 'Admin\PageController@update');
    Route::get('payments', 'Admin\PaymentsController@index');
    Route::post('set-payment', 'Admin\PaymentsController@set_payment');

    Route::resource('linen', 'Admin\LinenController');
    Route::post('linen/qty-in', 'Admin\LinenController@qty_in');
    Route::post('linen/qty-out', 'Admin\LinenController@qty_out');

    Route::resource('store_item', 'Admin\StoreItemController');
    Route::post('store_item/qty-in', 'Admin\StoreItemController@qty_in');
    Route::post('store_item/qty-out', 'Admin\StoreItemController@qty_out');
    Route::get('store_item/get-subcategories/{category}', 'Admin\StoreItemController@getSubcategories');

    Route::resource('restaurant_item', 'Admin\RestaurantItemController');
    Route::post('restaurant_item/qty-in', 'Admin\RestaurantItemController@qty_in');
    Route::post('restaurant_item/qty-out', 'Admin\RestaurantItemController@qty_out');

    // User Routes
    Route::resource('user', 'Admin\UserController');
    Route::get('user/{id}/profile', 'Admin\UserController@profile');
    Route::put('user/{id}/profile', 'Admin\UserController@update_profile');
    Route::get('user/{id}/setting', 'Admin\UserController@setting');
    Route::put('user/{id}/setting', 'Admin\UserController@update_setting');
    Route::get('user/room_type/report', 'Admin\UserController@generateReport')->name('admin.customer.report');
    

    // Routes for Settings
    Route::get('settings', 'Admin\SettingsController@index');
    Route::get('settings/{id}/edit', 'Admin\SettingsController@get_setting');
    Route::put('settings/{id}/update', 'Admin\SettingsController@update_company_setting');


    //Routes for RoomBookings
    Route::get('/room_booking', 'Admin\RoomBookingController@index');
    Route::get('/room_booking/{id}/edit', 'Admin\RoomBookingController@edit');
    Route::put('/room_booking/{id}/edit', 'Admin\RoomBookingController@update');

    //Routes for EventBookings
    Route::get('/event_booking', 'Admin\EventBookingController@index');
    Route::get('/event_booking/{id}/edit', 'Admin\EventBookingController@edit');
    Route::put('/event_booking/{id}/edit', 'Admin\EventBookingController@update');


    Route::get('/review', 'Admin\ReviewController@index');
    Route::get('/review/{id}/approve', 'Admin\ReviewController@approve');
    Route::get('/review/{id}/reject', 'Admin\ReviewController@reject');


    Route::resource('room_type', 'Admin\RoomTypeController');
    Route::get('admin/room_type/report', 'Admin\RoomTypeController@generateReport')->name('admin.room_type.report');
    // Route for room types
    Route::group(['prefix' => 'room_type', 'middleware' => 'auth'], function(){
        // Rutes for Room Type Images
        Route::get('/{id}/image', 'Admin\ImageController@index');
        Route::get('/{id}/image/create', 'Admin\ImageController@create');
        Route::post('/{id}/image', 'Admin\ImageController@store');
        Route::get('/{id}/image/{image_id}/edit', 'Admin\ImageController@edit');
        Route::put('/{id}/image/{image_id}/edit', 'Admin\ImageController@update');
        Route::get('/{id}/image/create_multiple', 'Admin\ImageController@create_multiple');
        Route::post('/{id}/image/create_multiple', 'Admin\ImageController@store_multiple');
        Route::delete('/{id}/image/{image_id}', 'Admin\ImageController@destroy');

        // Routes for Rooms
        Route::get('/{id}/room', 'Admin\RoomController@index');
        Route::get('/{id}/room/create', 'Admin\RoomController@create');
        Route::post('/{id}/room', 'Admin\RoomController@store');
        Route::get('/{id}/room/{room_id}/edit', 'Admin\RoomController@edit');
        Route::put('/{id}/room/{room_id}/edit', 'Admin\RoomController@update');
        Route::delete('/{id}/room/{image_id}', 'Admin\RoomController@destroy');

    });
});



