<?php

namespace App\Http\Controllers\Admin;

use App\Model\Bank;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManagerStatic as ImageManager;

class BankAccountController  extends AdminController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $banks = Bank::get();
        return response()->view('admin.bank.view', ['banks' => $banks]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.bank.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Define validation rules
        $rules = [
            'bank_qr' => 'required|mimes:jpeg,jpg,png',
            'bank_name' => 'required|string|max:255',
            'bank_number' => 'required|string|max:255'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        } else {

            $bank = new Bank();

            // Handle image upload
            if ($request->hasFile('bank_qr')) {
                // Store the new image
                $newImage = $request->file('bank_qr');
                $newImageName = time() . '_' . $newImage->getClientOriginalName();
                $newImagePath = public_path('storage/bank');
                $newImage->move($newImagePath, $newImageName);

                // Resize the new image
                // $room_type_image = ImageManager::make(public_path('storage/bank/' . $newImageName));
                // $room_type_image->fit(950, 400);
                // $room_type_image->save(public_path('storage/bank/' . $newImageName));

                // Set the image name in the database
                $bank->bank_qr = $newImageName;
            }


            $bank->bank_name = $request->input('bank_name');
            $bank->bank_number = $request->input('bank_number');
            $bank->save();

            // Set flash messages and redirect
            Session::flash('flash_title', "Success");
            Session::flash('flash_message', "The bank account has been added.");

            return redirect('/admin/bank');
        }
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
        $bank = Bank::find($id);
        return view('admin.bank.edit')->with('bank', $bank);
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
        $bank = Bank::find($id);

        // Define validation rules
        $rules = [
            'bank_qr' => 'nullable|mimes:jpeg,jpg,png|max:2048', // Added max size constraint
            'bank_name' => 'required|string|max:255',
            'bank_number' => 'required|string|max:255'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        }

        // Handle image upload
        if ($request->hasFile('bank_qr')) {
            // Delete the old image if exists
            if ($bank->bank_qr && file_exists(public_path('storage/bank/' . $bank->bank_qr))) {
                unlink(public_path('storage/bank/' . $bank->bank_qr));
            }

            // Store the new image
            $newImage = $request->file('bank_qr');
            $newImageName = time() . '_' . $newImage->getClientOriginalName();
            $newImagePath = public_path('storage/bank');
            $newImage->move($newImagePath, $newImageName);

            // Resize the new image
            // $room_type_image = ImageManager::make($newImagePath . '/' . $newImageName);
            // $room_type_image->fit(950, 400);
            // $room_type_image->save($newImagePath . '/' . $newImageName);

            // Set the image name in the database
            $bank->bank_qr = $newImageName;
        }

        // Update other bank details
        $bank->bank_name = $request->input('bank_name');
        $bank->bank_number = $request->input('bank_number');
        $bank->save();

        // Set flash messages and redirect
        Session::flash('flash_title', "Success");
        Session::flash('flash_message', "Bank details have been updated successfully.");

        return redirect('/admin/bank');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bank = Bank::find($id);
        $bank->delete();

        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The bank account has been deleted');
        return redirect('admin/bank');
    }
}
