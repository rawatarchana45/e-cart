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

        /* Buttons inside table (edit, view, delete) */
        .indexdiv button {
            margin-right: 5px;
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            background: rgb(83, 0, 0);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .indexdiv button:hover {
            background: #b30000;
            transform: scale(1.05);
        }

        /* Fix action column alignment */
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

        /* Image style */
        td img {
            max-width: 80px;
            height: auto;
            border-radius: 5px;
        }

        /* Header margin fix */
        .indexheading h3 {
            margin: 0;
            padding: 0;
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
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>vendor_name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>


                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td><img src="{{asset($product->image??"") }}" alt=""></td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->price }}</td>
                                <td>{{ $product->description }}</td>
                                 <td>{{$product->vendor_name}}</td>
                                <td>{{ $product->status }}

                                    @if ($product->status == 1)
                                        <a href="{{ route('admin.togglestatus', ['uuid' => $product->uuid]) }}"
                                            class="badge-sm-success">Active</a>
                                    @else
                                        <a href="{{ route('admin.togglestatus', ['uuid' => $product->uuid]) }}"
                                            class="badge-sm-danger">Inactive</a>
                                    @endif

                                </td>



                                <td>
                                    <div class="categoryform d-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('products.edit', $product->uuid) }}" class="btn btn-info btn-sm">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="{{ route('products.destroy', $product->uuid) }}" method="post"
                                            style="display:inline;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection





