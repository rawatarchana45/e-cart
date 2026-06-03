@extends('admin.app.app')

@section('css')
    <style>
        /* General table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            vertical-align: middle;
        }

        th,
        td {
            vertical-align: middle !important;
        }
        td:last-child {
            white-space: nowrap;
            text-align: center;
        }

        /* Add button container */
        .addnew {
            text-align: right;
            margin: 15px 0;
        }

        /* Add button styling (small + neat) */
        .addnew a {
            background-color: #007bff;
            color: white;
            padding: 5px 12px;
            /* smaller size */
            border-radius: 4px;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .addnew a:hover {
            background-color: #0056b3;
            color: white;
            transform: scale(1.05);
        }

    </style>
@endsection


@section('content')
    <div class="container">
        <section class="indexheading">
            <div class="indexdiv">
                <div class="addnew">
                    <h3>
                        <a href="{{ route('products.create') }}">
                            <i class="fa-solid fa-plus"></i> Add
                        </a>
                    </h3>
                </div>

                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>name</th>
                            <th>phone</th>
                            <th>email</th>
                            <th>address</th>
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name}}</td>
                                <td>{{ $user->phone }}</td>
                                <td>{{ $user->email }}</td>
                                 <td>{{$user->address}}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
