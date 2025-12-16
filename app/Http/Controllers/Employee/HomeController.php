<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Dashboard\DashboardController;
use App\Model\RoomBooking;
use App\Model\EventBooking;
use App\Model\Bank;
use App\Model\Transaction;
use App\Model\RoomType;
use Faker\Provider\ar_SA\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Model\EmployeeAttendance;
use App\Model\EmployeeSchedule;
use Carbon\Carbon;


class HomeController extends DashboardController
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

        return view('employee.home');
    }

    public function save_attendance(Request $request)
    {
        $userId = auth()->user()->id;
        $today = Carbon::today();

        $clockInTime = $request->input('clock_in_time');
        $clockOutTime = $request->input('clock_out_time');

        // Check if there's an existing record for today
        $attendance = EmployeeAttendance::where('employee_id', $userId)
            ->where('today_date', $today)
            ->first();

        // Get the employee's schedule
        $employeeSched = EmployeeSchedule::where('user_id', $userId)->first();

        if (!$employeeSched) {
            return response()->json(['error' => 'Employee schedule not found'], 404);
        }

        // Convert schedule times to Carbon instances
        $scheduledStart = Carbon::parse($employeeSched->time_from, 'Asia/Manila');
        $scheduledEnd = Carbon::parse($employeeSched->time_to, 'Asia/Manila');

        if ($clockInTime) {
            $clockIn = Carbon::parse($clockInTime, 'Asia/Manila')->format('H:i:s');

            // If no record exists, create a new one for clock-in
            if (!$attendance) {
                $attendance = new EmployeeAttendance();
                $attendance->employee_id = $userId;
                $attendance->clock_in = $clockIn;
                $attendance->today_date = $today;

                // Determine if the employee is late
                if (Carbon::parse($clockIn)->greaterThan($scheduledStart)) {
                    $attendance->status = 'Late';
                } else {
                    $attendance->status = 'On time';
                }
            }
        }

        if ($clockOutTime) {
            $clockOut = Carbon::parse($clockOutTime, 'Asia/Manila')->format('H:i:s');

            // Ensure we have an attendance record to update the clock-out time
            if ($attendance) {
                $attendance->clock_out = $clockOut;

                if (Carbon::parse($clockOut)->lessThan($scheduledEnd)) {
                    $attendance->status = 'Undertime';
                } else {
                    // Maintain the existing status if clock-in was marked late or on time
                    if ($attendance->status == 'On time' || $attendance->status == 'Late') {
                        $attendance->status = 'Completed';
                    }
                }
            } else {
                return response()->json(['error' => 'Clock-in time must be set before clock-out time'], 400);
            }
        }

        // Determine if the employee is absent if no clock-in record by end of day
        if (!$attendance && Carbon::now('Asia/Manila')->greaterThan($scheduledEnd)) {
            $attendance = new EmployeeAttendance();
            $attendance->employee_id = $userId;
            $attendance->today_date = $today;
            $attendance->status = 'Absent';
        }

        if ($attendance) {
            $attendance->save();
        }

        return response()->json(['success' => true, 'data' => $attendance]);
    }

    public function check_attendance()
    {
        $userId = auth()->user()->id;
        $today = Carbon::today()->toDateString();

        $attendanceExists = EmployeeAttendance::where('employee_id', $userId)
            ->where('today_date', $today)
            ->exists();

        $attendance = EmployeeAttendance::where('employee_id', $userId)
            ->where('today_date', $today)
            ->first();

        return response()->json(['attendanceExists' => $attendanceExists, 'attendance' => $attendance]);
    }

    public function get_attendance()
    {
        $userId = auth()->user()->id;
        $attendances = EmployeeAttendance::where('employee_id', $userId)->get();

        // Iterate through each attendance record and format the times
        $formattedAttendances = $attendances->map(function ($attendance) {
            return [
                'clock_in' => $attendance->clock_in ? Carbon::parse($attendance->clock_in)->format('h:i A') : '--',
                'clock_out' => $attendance->clock_out ? Carbon::parse($attendance->clock_out)->format('h:i A') : '--',
                'today_date' => $attendance->today_date,
                'status' => $attendance->status,
            ];
        });

        return response()->json(['attendances' => $formattedAttendances]);
    }
}
