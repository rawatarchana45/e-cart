@extends('admin.app.app')

@section('css')
<style>
    .form-control {
        margin-bottom: 10px;
    }
    .card {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 10px;
    }
    .card-header {
        background-color: #007bff;
        color: #fff;
        border-bottom: none;
    }
    .alert-message {
        margin: 15px;
        padding: 10px 15px;
        border-radius: 6px;
        font-weight: 500;
    }
    .alert-success {
        background-color: #d1e7dd;
        color: #0f5132;
    }
</style>
@endsection


@section('content')
<section class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Update Product</h4>
        </div>

        {{-- ✅ Success Message --}}
        @if (session('message'))
            <div class="alert-message alert-success">
                {{ session('message') }}
            </div>
        @endif

        <div class="card-body">
            {{-- ✅ Form starts --}}
            <form action="{{ route('products.update', $product->uuid) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Product Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" name="name" id="name" class="form-control"
                        placeholder="Enter product name"
                        value="{{ $product->name ?? old('name') }}">
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Product Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept=".jpg,.jpeg,.png">
                    @if ($product->image)
                        <div class="mt-2">
                            <img src="{{ asset($product->image) }}" alt="Product Image" width="100" height="100" style="border-radius:5px;">
                        </div>
                    @endif
                    @error('image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"
                        placeholder="Enter product description">{{ $product->description ?? old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Vendor Name --}}
                <div class="mb-3">
                    <label for="vendor_name" class="form-label">Vendor Name</label>
                    <input type="text" name="vendor_name" id="vendor_name" class="form-control"
                        placeholder="Enter vendor name"
                        value="{{ $product->vendor_name ?? old('vendor_name') }}">
                    @error('vendor_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Old Price --}}
                <div class="mb-3">
                    <label for="old_price" class="form-label">Old Price</label>
                    <input type="number" name="old_price" id="old_price" class="form-control"
                        placeholder="Enter old price"
                        value="{{ $product->old_price ?? old('old_price') }}">
                    @error('old_price')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Current Price --}}
                <div class="mb-3">
                    <label for="price" class="form-label">Current Price</label>
                    <input type="number" name="price" id="price" class="form-control"
                        placeholder="Enter current price"
                        value="{{ $product->price ?? old('price') }}">
                    @error('price')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Category --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label">Select Category</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option disabled>-- Choose Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
