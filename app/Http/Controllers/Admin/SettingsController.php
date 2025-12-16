<?php

namespace App\Http\Controllers\Admin;

use App\Model\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SettingsController extends AdminController
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.view')->with('setting', $setting);
    }

    public function get_setting($id)
    {
        $setting = Setting::find($id);

        return view('admin.settings.edit', compact('setting'));
    }


    public function update_company_setting(Request $request, $id)
    {
        $setting = Setting::find($id);
        $rules = [
            'name' => 'required|max:255',
            'address' => 'required|max:255',
            'email' => 'required|email',
            'phone' => ['required', 'regex:/^09\d{9}$/'],
        ];

        if ($request->hasFile('logo')) {
            $rules['logo'] = 'mimes:webp,png,PNG|max:2048';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator)
                ->with('setting', $setting);
        } else {
            $setting->company_name = $request->input('name');
            $setting->company_address = $request->input('address');
            $setting->company_email = $request->input('email');
            $setting->company_phone = $request->input('phone');

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $oldLogo = $setting->company_logo;
                if ($oldLogo && file_exists(public_path('assets/images/brand/logo/' . $oldLogo))) {
                    unlink(public_path('assets/images/brand/logo/' . $oldLogo));
                }

                $logo = $request->file('logo');
                $logoName = time() . '_' . $logo->getClientOriginalName();
                $logo->move(public_path('assets/images/brand/logo/'), $logoName);
                $setting->company_logo = 'assets/images/brand/logo/' . $logoName;
            }

            $setting->save();
            Session::flash('flash_title', "Success");
            Session::flash('flash_message', "Company settings have been updated.");
            return redirect('/admin/settings');
        }
    }
}
