@extends('admin.app.app')
@section('css')
    <style>
        /* ======= General Table Styling ======= */
        .table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 15px;
            background-color: #fff;
        }

        .table thead {
            background-color: #d1e7dd;
            /* light green header */
            color: #155724;
            font-weight: 600;
        }

        .table th,
        .table td {
            padding: 12px 10px;
            vertical-align: middle;
        }

        .table tbody tr {
            border-bottom: 1px solid #dee2e6;
            transition: background 0.2s ease-in-out;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
            /* light hover */
        }

        /* ======= Thumbnail Image ======= */
        .table img {
            border-radius: 8px;
            object-fit: cover;
            height: 60px;
            width: 80px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* ======= Status Badges ======= */
        .badge-sm-success {
            background-color: #198754;
            color: white;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 13px;
        }

        .badge-sm-danger {
            background-color: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 13px;
        }

        /* ======= Action Buttons Container ======= */
        .categoryform {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            /* space between edit & delete buttons */
        }

        /* remove form default margin */
        .categoryform form {
            margin: 0;
            padding: 0;
        }

        /* ======= Button Styling ======= */
        .categoryform .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease-in-out;
        }

        /* Edit Button */
        .categoryform .btn-info {
            background-color: #0dcaf0;
            color: #fff;
        }

        .categoryform .btn-info:hover {
            background-color: #0bb5d5;
        }

        /* Delete Button */
        .categoryform .btn-danger {
            background-color: #dc3545;
            color: #fff;
        }

        .categoryform .btn-danger:hover {
            background-color: #b02a37;
        }

        /* ======= Icons ======= */
        .categoryform i {
            font-size: 14px;
        }

        /* ======= Card Header ======= */
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .card-title {
            font-weight: 600;
            color: #333;
        }


    </style>

@section('content')
     @if (session('success'))
        <span class="alert alert-success mt-2 ">
            {{ session('success') }}</span>
    @elseif (session('success'))
        <span class="alert alert-danger mt-2">{{ session('failure') }}</span>
    @endif

    <section class="card mt-3">
        <div class="card-header d-flex justify-content-between">
            <h5 class="card-title">All Categories</h5>
            <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">Add </a>
        </div>
        <div class="card-body">

            <table class="table table-borderless ">

                <thead class="table-success">
                    <th>Id</th>
                    <th>Name</th>
                    <th>Thumbnail</th>
                    <th>Status</th>
                    <th>Created at</th>
                    <th>Action</th>
                </thead>

                <tbody>

                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            {{-- <td><img src="{{ asset(public_path($category->thumbnail)) }}" alt="image"></td> --}}
                            <td><img src="{{ asset($category->thumbnail) }}" alt="image" width="80"></td>

                            {{-- <td>{{public_path($category->thumbnail)}}</td> --}}
                            <td>
                                @if ($category->status == 1)
                                    <a href="{{ route('admin.togglestatus',['uuid'=>$category->uuid,]) }}" class="badge-sm-success">Active</a>
                                @else
                                    <a href="{{ route('admin.togglestatus',['uuid'=>$category->uuid,]) }}" class="badge-sm-danger">Inactive</a>
                                @endif
                            </td>
                            <td>{{ $category->created_at }}</td>

                            <td>
                                <div class="categoryform ">
                                    <a href="{{ route('categories.edit', $category->uuid) }}"
                                        class="btn btn-info  btn-sm"><i class="fa-solid fa-pen"></i> </a>

                                    <form action="{{ route('categories.destroy', $category->uuid) }}" method="post">
                                        @method('delete')
                                        @csrf()
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i></a>
                                    </form>
                                </div>

                            </td>


                        </tr>
                    @endforeach



                </tbody>
            </table>
        </div>
    </section>
@endsection
