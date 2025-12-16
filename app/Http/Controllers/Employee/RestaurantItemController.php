<?php

namespace App\Http\Controllers\Employee;

use App\Model\RestaurantItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RestaurantItemController extends DashboardController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $restoItems = RestaurantItem::join('restaurant_categories', 'restaurant_items.category_id', 'restaurant_categories.id')->select('restaurant_categories.category', 'restaurant_items.*', 'restaurant_item_inventory.total_in', 'restaurant_item_inventory.total_out', 'restaurant_item_inventory.id as restaurant_inv_id')
            ->leftjoin('restaurant_item_inventory', 'restaurant_items.id', 'restaurant_item_inventory.restaurant_item_id')
            ->get();
        return response()->view('employee.inventory.restaurant_items.view', ['restoItems' => $restoItems]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = DB::table('restaurant_categories')->get();
        return response()->view('employee.inventory.restaurant_items.add', ['categories' =>  $categories]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255|unique:restaurant_items,name',
            'price' => 'required',
            'category' => 'required|string|max:255',
            'qty' => 'required|integer|min:0', // Ensure qty is not negative
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $ri = new RestaurantItem();
        $ri->name = $request->input('name');
        $ri->category_id = $request->input('category');
        $ri->price = $request->input('price');
        $ri->save();

        $restoitemId = $ri->id; // Get the ID of the inserted linen

        if ($request->has('qty')) {
            DB::table('restaurant_item_inventory')->insert([
                'restaurant_item_id' =>  $restoitemId,
                'total_in' => $request->qty,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been added');
        return redirect('employee-dashboard/restaurant_item');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $categories = DB::table('restaurant_categories')->get();
        $restaurant = RestaurantItem::find($id);
        return response()->view('employee.inventory.restaurant_items.edit', ['categories' =>  $categories, 'restaurant' => $restaurant]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $ri = RestaurantItem::find($id);

        $rules = [
            'name' => 'required|string|max:255|unique:restaurant_items,name,' . $id,
            'price' => 'required',
            'category' => 'required|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $ri->name = $request->input('name');
        $ri->category_id = $request->input('category');
        $ri->price = $request->input('price');
        $ri->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been updated');
        return redirect('employee-dashboard/restaurant_item');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $restoItem = RestaurantItem::find($id);
        $restoItem->delete();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been deleted');
        return redirect('employee-dashboard/restaurant_item');
    }


    public function qty_in(Request $request)
    {
        $id = $request->restoitem_inv_id;
        $qty = $request->qty;

        // Ensure the correct table and column names are used
        DB::table('restaurant_item_inventory')->where('id', $id)->increment('total_in', $qty);

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The quantity in has been updated');
        return redirect('employee-dashboard/restaurant_item');
    }

    public function qty_out(Request $request)
    {
        $id = $request->restoitem_inv_id;
        $qty = $request->qty;

        // Ensure the correct table and column names are used
        DB::table('restaurant_item_inventory')->where('id', $id)->increment('total_out', $qty);

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The quantity out has been updated');
        return redirect('employee-dashboard/restaurant_item');
    }
}
