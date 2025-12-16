<?php

namespace App\Http\Controllers\Employee;

use App\Model\StoreItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class StoreItemController extends DashboardController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $storeitems = StoreItem::join('store_categories', 'store_items.category_id', 'store_categories.id')->select('store_categories.category', 'store_categories.subcategory', 'store_items.*', 'store_item_inventory.total_in', 'store_item_inventory.total_out', 'store_item_inventory.id as store_inv_id')
            ->leftjoin('store_item_inventory', 'store_items.id', 'store_item_inventory.store_item_id')
            ->get();
        return response()->view('employee.inventory.store_items.view', ['storeitems' => $storeitems]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = DB::table('store_categories')
            ->where('category', '!=', 'Restaurant Food')
            ->groupBy('category')
            ->get();
        return response()->view('employee.inventory.store_items.add', ['categories' =>  $categories]);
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
            'name' => 'required|string|max:255|unique:store_items,name',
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

        $si = new StoreItem();
        $si->name = $request->input('name');
        $si->category_id = $request->input('subcategory_id');
        $si->price = $request->input('price');
        $si->save();

        $storeitemId = $si->id; // Get the ID of the inserted linen

        if ($request->has('qty')) {
            DB::table('store_item_inventory')->insert([
                'store_item_id' => $storeitemId,
                'total_in' => $request->qty,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been added');
        return redirect('employee-dashboard/store_item');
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
        // Retrieve the store item by ID
        $storeitem = StoreItem::find($id);

        if (!$storeitem) {
            // Handle case where store item is not found
            return response()->view('errors.404');
        }

        $categories = DB::table('store_categories')->groupBy('category')->get();

        $find_category =  DB::table('store_categories')->where('id', $storeitem->category_id)->pluck('category')->first();

        return response()->view('employee.inventory.store_items.edit', [
            'storeitem' => $storeitem,
            'categories' => $categories,
            'find_category' => $find_category
        ]);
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

        $si = StoreItem::find($id);

        $rules = [
            'name' => 'required|string|max:255|unique:store_items,name,' . $id,
            'price' => 'required',
            'category' => 'required|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $si->name = $request->input('name');
        $si->category_id = $request->input('subcategory_id');
        $si->price = $request->input('price');
        $si->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been updated');
        return redirect('employee-dashboard/store_item');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $storeItem = StoreItem::find($id);
        $storeItem->delete();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been deleted');
        return redirect('employee-dashboard/store_item');
    }

    public function qty_in(Request $request)
    {
        $id = $request->storeitem_inv_id;
        $qty = $request->qty;

        // Ensure the correct table and column names are used
        DB::table('store_item_inventory')->where('id', $id)->increment('total_in', $qty);

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The quantity in has been updated');
        return redirect('employee-dashboard/store_item');
    }

    public function qty_out(Request $request)
    {
        $id = $request->storeitem_inv_id;
        $qty = $request->qty;

        // Ensure the correct table and column names are used
        DB::table('store_item_inventory')->where('id', $id)->increment('total_out', $qty);

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The quantity out has been updated');
        return redirect('employee-dashboard/store_item');
    }

    public function getSubcategories($category)
    {
        $subcategories = DB::table('store_categories')
            ->where('category', $category)
            ->pluck('subcategory', 'id')
            ->toArray();
        return response()->json($subcategories);
    }
}
