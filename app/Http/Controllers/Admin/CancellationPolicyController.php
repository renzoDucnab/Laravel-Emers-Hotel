<?php

namespace App\Http\Controllers\Admin;

use App\Model\CancellationPolicy;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CancellationPolicyController extends AdminController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $c_policies = CancellationPolicy::get();
        return response()->view('admin.policies.view', compact('c_policies'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return response()->view('admin.policies.add');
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
            'name' => 'required',
            'hbc' => 'required',
            'rp' => 'required',
        ];

        $messages = [
            'hbc.required' => 'The hours before cancellation is required',
            'rp.required' => 'The refund percentage is required'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $cp = new CancellationPolicy();
        $cp->name = $request->input('name');
        $cp->hours_before_cancellation = $request->input('hbc');
        $cp->refund_percentage = $request->input('rp');
        $cp->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The policy has been added successfully');

        return response()->redirectTo('admin/cancellation_policy');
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
        $c_policy = CancellationPolicy::find($id);
        return response()->view('admin.policies.edit', compact('c_policy'));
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
            'name' => 'required',
            'hbc' => 'required',
            'rp' => 'required',
        ];

        $messages = [
            'hbc.required' => 'The hours before cancellation is required',
            'rp.required' => 'The refund percentage is required'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        $cp = CancellationPolicy::find($id);
        $cp->name = $request->input('name');
        $cp->hours_before_cancellation = $request->input('hbc');
        $cp->refund_percentage = $request->input('rp');
        $cp->save();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The policy has been updated successfully');

        return response()->redirectTo('admin/cancellation_policy');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $c_policy = CancellationPolicy::find($id);
        $c_policy->delete();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The policy has been deleted successfully');
        return response()->redirectTo('admin/cancellation_policy');
    }
}
