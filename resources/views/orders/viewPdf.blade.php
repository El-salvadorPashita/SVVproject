<!DOCTYPE html>
<html>
<head>
    <title>Order Export</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>Orders</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Paid</th>
                <th>PayType</th>
                <th>Outstanding</th>
                <th>Created By</th>
                <th>Created At</th>
                <th>Updated By</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->price }}</td>
                <td>{{ $order->quantity }}</td>
                <td>{{ $order->status }}</td>
                <td>{{ $order->paid }}</td>
                <td>{{ $order->paytype }}</td>
                <td>{{ $order->outstanding }}</td>
                <td>{{ $order->created_by }}</td>
                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('Y-m-d h:i:sa') }}</td>
                <td>{{ $order->updated_by }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
