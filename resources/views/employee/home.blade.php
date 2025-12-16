@extends('layouts.dashboard')

@section('content')
<div class="row">
    <div class="col-lg-12 col-md-12 col-12">
        <!-- Page header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="mb-2 mb-lg-0">
                <h3 class="mb-0 text-white">Hi {{ Auth::check() ? (Auth::user()->first_name ?? 'Anonymous') . " " . (Auth::user()->last_name ?? 'Anonymous') : 'Anonymous' }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6 col-lg-6 col-md-12 col-12 mb-5">
        <!-- card -->
        <div class="card h-100 card-lift">
            <!-- card body -->
            <div class="card-body">
                <!-- heading -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">Clock - IN</h4>
                    </div>
                    <div class="icon-shape icon-md bg-primary-soft text-primary rounded-2">
                        <i class="fa-regular fa-clock" height="30" width="30"></i>
                    </div>
                </div>
                <!-- project number -->
                <div class="lh-1 mb-3">
                    <h1 id="clockInTime" class="mb-1 fw-bold">00:00:00</h1>
                </div>
                <div class="d-flex justify-content-center">
                    <button id="clockInButton" class="btn btn-primary">TIME IN</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-lg-6 col-md-12 col-12 mb-5">
        <!-- card -->
        <div class="card h-100 card-lift">
            <!-- card body -->
            <div class="card-body">
                <!-- heading -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">Clock - Out</h4>
                    </div>
                    <div class="icon-shape icon-md bg-primary-soft text-primary rounded-2">
                        <i class="fa-regular fa-clock" height="30" width="30"></i>
                    </div>
                </div>
                <!-- project number -->
                <div class="lh-1 mb-3">
                    <h1 id="clockOutTime" class="mb-1 fw-bold">00:00:00</h1>
                </div>
                <div class="d-flex justify-content-center">
                    <button id="clockOutButton" class="btn btn-primary" disabled>TIME OUT</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row ">
    <!-- card  -->
    <div class="col-xl-12 col-lg-12 col-md-12 col-12 mb-5 mb-xl-0">
        <div class="card h-100">
            <!-- card header  -->
            <div class="card-header">
                <h4 class="mb-0">My Attendance Record</h4>
            </div>
            <!-- table  -->
            <div class="card-body">
                <div class="table-responsive" data-simplebar="">
                    <table class="table mb-0 mt-4 table-centered table-hover" id="attendanceTable">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start text-lg-start">Clock In</th>
                                <th class="text-start text-lg-start">Clock Out</th>
                                <th class="text-start text-lg-start">Date</th>
                                <th class="text-start text-lg-start">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')

<script>
    $(document).ready(function() {
        let clockInButton = $('#clockInButton');
        let clockOutButton = $('#clockOutButton');
        let clockInTimeDisplay = $('#clockInTime');
        let clockOutTimeDisplay = $('#clockOutTime');
        let clockInStatusDisplay = $('#clockInStatus');
        let clockOutStatusDisplay = $('#clockOutStatus');
        let startTime, endTime;
        let clockInInterval, clockOutInterval; // Hold interval references


        var tbl = $('#attendanceTable').DataTable({
            ajax: {
                url: 'employee-dashboard/get-attendance',
                dataSrc: 'attendances'
            },
            columns: [{
                    data: "clock_in",
                    class: "text-start text-lg-start",
                    render: function(data, type, row) {
                        return data === null ? '--' : data;
                    }
                },
                {
                    data: "clock_out", // is it possible convert this to 12 hour format use moment
                    class: "text-start text-lg-start",
                    render: function(data, type, row) {
                        return data === null ? '--' : data;
                    }
                },
                {
                    data: "today_date",
                    class: "text-start text-lg-start"
                },
                {
                    data: "status",
                    class: "text-start text-lg-start"
                },
            ],
            paging: false,
            lengthChange: true,
            searching: true,
            autoWidth: false,
            responsive: true,
            processing: true,
            ordering: false,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            info: false,
            dom: 'lfrtip',
        });


        function clearStorageAtMidnight() {
            let now = new Date();
            let midnight = new Date();
            midnight.setHours(24, 0, 0, 0); // Set to next midnight
            let timeUntilMidnight = midnight.getTime() - now.getTime();

            setTimeout(function() {
                localStorage.clear(); // Clear local storage at midnight
                clearStorageAtMidnight(); // Set timeout for the next day
            }, timeUntilMidnight);
        }


        clearStorageAtMidnight();


        // Function to format time as HH:MM:SS
        function formatTime(date) {
            var hours = date.getHours();
            var minutes = date.getMinutes();
            var seconds = date.getSeconds();
            return (
                (hours < 10 ? "0" : "") + hours + ":" +
                (minutes < 10 ? "0" : "") + minutes + ":" +
                (seconds < 10 ? "0" : "") + seconds
            );
        }

        // Function to update Clock-In time
        function updateClockInTime() {
            var now = new Date();
            var formattedTime = formatTime(now);
            clockInTimeDisplay.text(formattedTime);
        }

        // Function to update Clock-Out time
        function updateClockOutTime() {
            var now = new Date();
            var formattedTime = formatTime(now);
            clockOutTimeDisplay.text(formattedTime);
        }

        // Function to start Clock-In interval
        function startClockInInterval() {
            clockInInterval = setInterval(updateClockInTime, 1000);
        }

        // Function to start Clock-Out interval
        function startClockOutInterval() {
            clockOutInterval = setInterval(updateClockOutTime, 1000);
        }

        // Function to stop Clock-In interval
        function stopClockInInterval() {
            clearInterval(clockInInterval);
        }

        // Function to stop Clock-Out interval
        function stopClockOutInterval() {
            clearInterval(clockOutInterval);
        }

        // Start Clock-In interval immediately upon page load
        startClockInInterval();

        // Check if there is a stored Clock-In start time and update the UI accordingly
        var storedClockInStartTime = localStorage.getItem('clockInStartTime');
        if (storedClockInStartTime) {
            startTime = new Date(parseInt(storedClockInStartTime));
            clockInButton.prop('disabled', true);
            clockOutButton.prop('disabled', false);
            startClockInInterval(); // Start interval for Clock-In time

            // Update Clock-In status dynamically
            clockInStatusDisplay.text('2'); // Update this dynamically based on your logic
        }

        // Check if there is a stored Clock-Out start time and update the UI accordingly
        var storedClockOutStartTime = localStorage.getItem('clockOutStartTime');
        if (storedClockOutStartTime) {
            endTime = new Date(parseInt(storedClockOutStartTime));
            clockOutButton.prop('disabled', true);
            startClockOutInterval(); // Start interval for Clock-Out time

            // Update Clock-Out status dynamically
            clockOutStatusDisplay.text('1'); // Update this dynamically based on your logic
        }


        function checkAttendanceExists() {
            $.ajax({
                type: 'GET',
                url: '/employee-dashboard/check-attendance',
                dataType: 'json',
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
                },
                success: function(response) {

                    if (response.attendance) {
                        if (response.attendance.clock_in !== null  && response.attendanceExists) {
                            stopClockInInterval();
                            clockInButton.prop('disabled', true);
                        }

                        if (response.attendance.clock_out !== null  && response.attendanceExists) {
                            stopClockOutInterval();
                            clockOutButton.prop('disabled', true);
                            clockOutStatusDisplay.text('00:00:00');
                        }

                        if (response.attendance.clock_in !== null && response.attendance.clock_out !== null && response.attendanceExists) {
                            stopClockInInterval();
                            stopClockOutInterval();
                            clockInButton.prop('disabled', true);
                            clockOutButton.prop('disabled', true);
                        }
                    } else {
                        // Handle the case where response.attendance is null or undefined
                        console.log('No attendance data found for today.');
                        clockInButton.prop('disabled', false);
                        clockOutButton.prop('disabled', true);
                    }

                },
                error: function(xhr, status, error) {
                    console.error('Error checking attendance:', error);
                    // Handle error scenario if needed (e.g., show an alert)
                }
            });
        }


        // Call function to check attendance status on page load
        checkAttendanceExists();

        // Clock-In button click handler
        clockInButton.on('click', function() {
            stopClockInInterval(); // Stop Clock-In interval
            let startTime = moment().tz("Asia/Manila").format('HH:mm:ss');
            localStorage.setItem('clockInStartTime', startTime);
            clockInButton.prop('disabled', true);
            clockOutButton.prop('disabled', false);
            updateClockInTime(); // Update immediately after clicking
            startClockOutInterval(); // Start Clock-Out interval

            let formData = {
                clock_in_time: startTime
            };

            let ajaxOptions = {
                type: 'POST',
                url: '/employee-dashboard/save-attendance',
                dataType: 'json',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
                }
            };

            $.ajax(ajaxOptions)
                .done(function(data) {
                    $('#attendanceTable').DataTable().ajax.reload();

                    clockInStatusDisplay.text('00:00:00');

                    // Check attendance again after successful Clock-In
                    checkAttendanceExists();

                })
                .fail(function(data) {
                    console.log(data);
                });

            // Update Clock-In status dynamically
            clockInStatusDisplay.text('2'); // Update this dynamically based on your logic
        });

        // Clock-Out button click handler
        clockOutButton.on('click', function() {
            stopClockOutInterval(); // Stop Clock-Out interval
            let endTime = moment().tz("Asia/Manila").format('HH:mm:ss');
            localStorage.setItem('clockOutEndTime', endTime);
            localStorage.removeItem('clockInStartTime');
            clockOutButton.prop('disabled', true);
            updateClockOutTime(); // Update immediately after clicking

            let formData = {
                clock_out_time: endTime // format this to time only and use asia manila timezone
            };

            let ajaxOptions = {
                type: 'POST',
                url: '/employee-dashboard/save-attendance',
                dataType: 'json',
                data: formData,
                beforeSend: function(xhr) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', $('meta[name="csrf-token"]').attr('content'));
                }
            };

            $.ajax(ajaxOptions)
                .done(function(data) {
                    $('#attendanceTable').DataTable().ajax.reload();
                    location.reload();
                    checkAttendanceExists();

                })
                .fail(function(data) {
                    console.log(data);
                });

            // Update Clock-Out status dynamically
            clockOutStatusDisplay.text('1'); // Update this dynamically based on your logic
        });

        // Ensure to clear intervals when leaving the page to avoid memory leaks
        $(window).on('beforeunload', function() {
            clearInterval(clockInInterval);
            clearInterval(clockOutInterval);
        });
    });
</script>
@endpush