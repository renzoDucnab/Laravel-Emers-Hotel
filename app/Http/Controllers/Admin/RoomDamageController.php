<?php

namespace App\Http\Controllers\Admin;

use App\Model\RoomDamage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RoomDamageController extends AdminController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $room_damages = RoomDamage::get();
        return response()->view('admin.room_damage.view', compact('room_damages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response()->view('admin.room_damage.add');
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
            'name' => 'required|unique:room_damages,name',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|boolean',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $rd = new RoomDamage();
        $rd->name = $request->input('name');
        $rd->amount = $request->input('amount');
        $rd->status = $request->input('status');
        $rd->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The room damage has been added successfully');
        return response()->redirectTo('admin/room_damage');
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
        $room_damage = RoomDamage::find($id);
        return view('admin.room_damage.edit')->with('room_damage', $room_damage);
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
        $rules = [
            'name' => 'required|unique:room_damages,name,' . $id,
            'amount' => 'required|numeric|min:0',
            'status' => 'required|boolean',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $rd = RoomDamage::find($id);
        $rd->name = $request->input('name');
        $rd->amount = $request->input('amount');
        $rd->status = $request->input('status');
        $rd->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The room damage has been updated successfully');
        return response()->redirectTo('admin/room_damage');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $room_damage = RoomDamage::find($id);
        $room_damage->delete();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The room damage has been deleted successfully');
        return response()->redirectTo('admin/room_damage');
    }
}
