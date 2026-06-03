@extends('admin.app.app')
@section('css')
@endsection

@section('content')
<section class="card">
        <div class="card-header">
            <h4 class="card-title">edit Category</h4>
        </div>
        @if (session('message'))
            <span>{{ session('message') }}</span>
        @endif


        <form action="{{ route('categories.update', $category->uuid) }}" method="post" enctype="multipart/form-data">
            @method('put')
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" class="form-control" placeholder="name" value="{{($category->name ?? old('name') ?? '') }}">
                    @error('name')
                        <span class="text-success mb-2">{{ $message }}</span>
                    @enderror


                </div>

                <div class="form-group">
                    <label for="name">Thumbnail</label>
                    <input type="file" name="thumbnail" class="form-control" placeholder="Thumbnail"
                        accept=".jpg, .png, .jpeg">
                    @error('thumbnail')
                        <span>{{ $message }}</span>
                    @enderror

                </div>

            </div>
            <div class="card-footer d-flex justify-content-end">
                <a><button class="btn btn-primary" type="submit">Submit</button></a>
            </div>
        </form>
    </section>
@endsection
