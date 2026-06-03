@extends('admin.app.app')
@section('content')
@section('css')
    <style>
        .tablesdata {
            width: 100%;
            margin: 20px auto;
            font-family: "Poppins", sans-serif;
            font-size: 16px;
            text-align: left;
            border-radius: 8px;

        }

        .tablesdata thead {
            background-color: #3b82f6;
            color: white;
        }

        .tablesdata th,
        .tablesdata td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;/
        }

        .tablesdata tbody tr:hover {
            background-color: #f5f5f5;
        }
    </style>
@endsection
<section>
    <div>
        <table class="tablesdata">
            <thead>
                <th>User_id</th>
                <th>Created_at</th>
                <th>Amount</th>
            </thead>

            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->user_id }}</td>
                        <td>{{ $order->created_at }}</td>
                        <td>{{ $order->amount }}</td>
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>
</section>
@endsection
