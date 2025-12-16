<!DOCTYPE html>
<html>
<head>
    <title>Room Type Report</title>
    <style>
        /* Add custom styles here if needed */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>Room Type Report</h2>
    <p>Date Range: {{ $startDate->format('Y-m-d') }} to {{ $endDate->format('Y-m-d') }}</p>

    <table>
        <thead>
            <tr>
                <th>Table ID</th>
                <th>Name</th>
                <th>Bed</th>
                <th>Free Meal</th>
                <th>Max Adult</th>
                <th>Max Child</th>
                <th>Cost Per Day</th>
                <th>Discount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roomTypes as $index => $roomType)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $roomType->name }}</td>
                <td>{{ $roomType->bed ?? '--' }}</td>
                <td>{{ $roomType->free_meal ? 'Yes' : 'No' }}</td>
                <td>{{ $roomType->max_adult }}</td>
                <td>{{ $roomType->max_child }}</td>
                <td>{{ config('app.currency') . ' ' . number_format($roomType->cost_per_day, 2) }}</td>
                <td>{{ $roomType->discount_percentage . '%' }}</td>
                <td>{{ $roomType->status ? 'Active' : 'Inactive' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
