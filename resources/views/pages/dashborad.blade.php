@extends('app.app')
@section('content')
@section('css')
    <style>
        section {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #4f46e5;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }

        .welcome-section {
            padding: 20px;
            background: #333;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logout-btn {
            text-decoration: none;
            background: #aa0000;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 10px;
        }
    </style>
@endsection

@section('content')
    <section class="welcome-section">
        Welcome- {{ auth()->user()->name ?? '' }}
        <a href="{{ route('auth.logout') }}" class="logout-btn">Logout</a>
    </section>
    <section>

        <h3>MY ORDERS</h3>
        <div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Amount</th>
                        <th>Order Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>6500</td>
                        <td>09-15-2006</td>
                        <td>completed</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>6500</td>
                        <td>09-15-2006</td>
                        <td>completed</td>

                    </tr>
                    <tr>
                        <td>3</td>
                        <td>6500</td>
                        <td>09-15-2006</td>
                        <td>completed</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>6500</td>
                        <td>09-15-2006</td>
                        <td>completed</td>

                    </tr>
                </tbody>


            </table>
        </div>
    </section>
@endsection
@endsection
