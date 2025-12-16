<!DOCTYPE html>
<html>

<head>
    <title>Customer Report</title>
    <style>
        /* Add custom styles here if needed */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h2>Customer Report</h2>
    <p>Date Range: {{ $startDate->format('Y-m-d') }} to {{ $endDate->format('Y-m-d') }}</p>

    <table>
        <thead>
            <tr>
                <th>Table ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Customer Address</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $index => $customer)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                <td>{{ $customer->gender }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->address }}</td>
                <td> @if($customer->status == 1)
                    Active
                    @else
                    Inactive
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>