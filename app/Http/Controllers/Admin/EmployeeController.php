<?php

namespace App\Http\Controllers\Admin;

use App\Model\User;
use App\Model\EmployeeSchedule;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Retrieve all employees with their associated employee schedules
        $employees = User::where('role', 'employee')->with('EmployeeSchedule')->get();
        return view('admin.employee.view')->with('employees', $employees);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.employee.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'first_name' => 'required|max:25',
            'last_name' => 'required|max:25',
            'gender' => 'required|in:male,female,others',
            'email' => 'required|email|max:50|unique:users',
            'address' => 'max:200',
            'about' => 'max:300',
            'password' => 'required|min:6',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i',
        ];

        if (!empty($request->input('phone'))) {
            $rules['phone'] = ['required', 'regex:/^09\d{9}$/']; // Ensuring phone starts with 09 and has 11 digits
        }

        if ($request->hasFile('avatar')) {
            $rules['avatar'] = 'mimes:jpeg,jpg,png,JPG,JPEG,PNG|max:2048'; // Added max size limit of 2MB
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator);
        } else {
            $user = new User();
            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->gender = $request->input('gender');
            $user->phone = $request->input('phone');
            $user->email = $request->input('email');
            $user->address = $request->input('address');
            $user->about = $request->input('about');
            $user->role = 'employee';
            $user->status = $request->input('status');
            $user->password = bcrypt($request->input('password'));

            // Avatar Upload
            if ($request->hasFile('avatar')) {
                $avatar = $request->file('avatar');
                $avatarName = time() . '_' . $avatar->getClientOriginalName();
                $avatar->move(public_path('avatars'), $avatarName);
                $user->avatar = 'avatars/' . $avatarName;
            }

            $user->save();

            if ($user->id) {
                if ($request->has('time_from') && $request->has('time_to')) {
                    $employeesched = new EmployeeSchedule();
                    $employeesched->user_id = $user->id;
                    $employeesched->time_from = $request->input('time_from');
                    $employeesched->time_to = $request->input('time_to');
                    $employeesched->save();
                }
            }



            Session::flash('flash_title', "Success");
            Session::flash('flash_message', "Employee has been added. You can add more employee from the form below.");
            return redirect('/admin/employee');
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $employee = User::with('EmployeeSchedule')->find($id);
        return view('admin.employee.edit')->with([
            'employee' => $employee
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $employee = User::find($id);
        $rules = [
            'first_name' => 'required|max:25',
            'last_name' => 'required|max:25',
            'gender' => 'required|in:male,female,others',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'address' => 'max:200',
            'about' => 'max:300',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i'
        ];

        if (!empty($request->input('phone'))) {
            $rules['phone'] = ['required', 'regex:/^09\d{9}$/']; // Ensuring phone starts with 09 and has 11 digits
        }

        if ($request->hasFile('avatar')) {
            $rules['avatar'] = 'mimes:jpeg,jpg,png,JPG,JPEG,PNG|max:2048'; // Added max size limit of 2MB
        }

        if (!empty($request->input('password'))) {
            $rules['password'] = 'min:6';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all())
                ->withErrors($validator)
                ->with('user', $employee);
        } else {
            $employee->first_name = $request->input('first_name');
            $employee->last_name = $request->input('last_name');
            $employee->gender = $request->input('gender');
            $employee->phone = $request->input('phone');
            $employee->email = $request->input('email');
            $employee->address = $request->input('address');
            $employee->about = $request->input('about');
            $employee->role = 'employee';
            $employee->status = $request->input('status');

            if ($request->input('password')) {
                $employee->password = bcrypt($request->input('password'));
            }

            // Avatar Upload
            if ($request->hasFile('avatar')) {
                if (!in_array($employee->avatar, ['boy.png', 'boy-1.png', 'girl.png', 'girl-1.png', 'girl-2.png', 'man.png', 'man-1.png', 'man-2.png', 'man-3.png']) && file_exists(public_path('avatars/' . $employee->avatar))) {
                    unlink(public_path('avatars/' . $employee->avatar));
                }

                $avatar = $request->file('avatar');
                $avatarName = time() . '_' . $avatar->getClientOriginalName();
                $avatar->move(public_path('avatars'), $avatarName);
                $employee->avatar = 'avatars/' . $avatarName;
            }

            $employee->save();

            $employeesched = EmployeeSchedule::where('user_id', $id)->first();

            if ($request->has('time_from') || $request->has('time_to')) {
                $employeesched->time_from = $request->input('time_from');
                $employeesched->time_to = $request->input('time_to');
                $employeesched->save();
            }

            Session::flash('flash_title', "Success");
            Session::flash('flash_message', "Employee profile has been updated.");
            return redirect('/admin/employee');
        }
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function profile($id)
    {
        $employee = User::find($id);
        return view('admin.employee.profile')->with([
            'employee' => $employee,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update_profile(Request $request, $id)
    {
        $user = User::find($id);
        $rules = [
            'first_name' => 'required|max:25',
            'last_name' => 'required|max:25',
            'gender' => 'required|in:male,female,others',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'address' => 'max:200',
            'about' => 'max:300'
        ];
        if ($request->hasFile('avatar')) {
            $rules['avatar'] = 'mimes:jpeg,jpg,png,JPG,JPEG,PNG';
        }

        if (!empty($request->input('phone'))) {
            $rules['phone'] = 'numeric|max:999999999999999';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()
                ->withInput($request->all)
                ->withErrors($validator)
                ->with('user', $user);
        } else {
            $user = User::find($id);
            $user->first_name = $request->input('first_name');
            $user->last_name = $request->input('last_name');
            $user->gender = $request->input('gender');
            $user->phone = $request->input('phone');
            $user->email = $request->input('email');
            $user->address = $request->input('address');
            $user->about = $request->input('about');

            if ($request->hasFile('avatar')) {
                if (!in_array($user->avatar, ['boy.png', 'boy-1.png', 'girl.png', 'girl-1.png', 'girl-2.png', 'man.png', 'man-1.png', 'man-2.png', 'man-3.png'])) {
                    Storage::delete('public/avatars/' . $user->avatar);
                }
                $path = $request->file('avatar')->store('', 'avatar');
                $user->avatar = $path;
            }

            $user->save();
            Session::flash('flash_title', "Success");
            Session::flash('flash_message', "Employee profile has been updated.");
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $employee = User::find($id);

        // Check if the employee has an avatar and delete it if it exists
        if ($employee->avatar && file_exists(public_path('avatars/' . $employee->avatar))) {
            unlink(public_path('avatars/' . $employee->avatar));
        }

        // Delete the employee record
        $employee->delete();

        // Flash message
        Session::flash('flash_title', 'Success');
        Session::flash('flash_message', 'The employee has been deleted');

        // Redirect back to the employee list page
        return redirect('/admin/employee');
    }
}
