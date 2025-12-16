<?php

namespace App\Http\Controllers\Employee;

use App\Model\Linen;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class LinenController extends DashboardController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $linens = Linen::join('linen_type', 'linens.type_id', 'linen_type.id')->select('linen_type.name', 'linens.*','linen_inventory.total_in','linen_inventory.total_out','linen_inventory.id as linen_inv_id')
        ->leftjoin('linen_inventory','linens.id','linen_inventory.linen_id')
        ->get();
        return response()->view('employee.inventory.linen.view', ['linens' => $linens]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $linen_types = DB::table('linen_type')->get();
        return response()->view('employee.inventory.linen.add', ['linen_types' =>  $linen_types]);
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
            'type' => 'required|integer|unique:linens,type_id',
            'size' => 'required|string|max:255',
            'material' => 'required|string|max:255',
            'qty' => 'required|integer|min:0', // Ensure qty is not negative
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $linen = new Linen();
        $linen->type_id = $request->input('type');
        $linen->size = $request->input('size');
        $linen->material = $request->input('material');
        $linen->save();

        $linenId = $linen->id; // Get the ID of the inserted linen

        if ($request->has('qty')) {
            DB::table('linen_inventory')->insert([
                'linen_id' => $linenId,
                'total_in' => $request->qty,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been added');
        return redirect('employee-dashboard/linen');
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
        $linen_types = DB::table('linen_type')->get();
        $linen = Linen::find($id);
        return response()->view('employee.inventory.linen.edit', ['linen_types' =>  $linen_types, 'linen' => $linen]);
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
        $linen = Linen::find($id);

        $rules = [
            'type' => 'required|integer|unique:linens,type_id,' . $id,
            'size' => 'required|string|max:255',
            'material' => 'required|string|max:255',
        ];


        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $linen->type_id = $request->input('type');
        $linen->size = $request->input('size');
        $linen->material = $request->input('material');
        $linen->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been updated');
        return redirect('employee-dashboard/linen');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $linen = Linen::find($id);
        $linen->delete();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The item has been deleted');
        return redirect('employee-dashboard/linen');
    }


    public function qty_in(Request $request){
        $id = $request->linen_inv_id; 
        $qty = $request->qty;
    
        // Ensure the correct table and column names are used
        DB::table('linen_inventory')->where('id', $id)->increment('total_in', $qty);
    
        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The quantity in has been updated');
        return redirect('employee-dashboard/linen');
    }

    public function qty_out(Request $request){
        $id = $request->linen_inv_id;
        $qty = $request->qty;
    
        // Ensure the correct table and column names are used
        DB::table('linen_inventory')->where('id', $id)->increment('total_out', $qty);
    
        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The quantity out has been updated');
        return redirect('employee-dashboard/linen');
    }
}
