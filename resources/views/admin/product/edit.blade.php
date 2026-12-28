
@extends('layouts.admin')

@section('title', $viewData["title"])

@section('content')

<!-- Edit Product -->
<div class="card">

    <div class="card-header">
        Edit Product
    </div>

    <div class="card-body">

        <!-- Menampilkan pesan error -->
        @if ($errors->any())
            <ul class="alert alert-danger list-unstyled">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <!-- Form Edit Product -->
        <form
            method="POST"
            action="{{ route('admin.product.update', ['id' => $viewData['product']->getId()]) }}"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">
                    Name:
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $viewData['product']->getName()) }}"
                >
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label class="form-label">
                    Price:
                </label>

                <input
                    type="number"
                    name="price"
                    class="form-control"
                    min="1"
                    value="{{ old('price', $viewData['product']->getPrice()) }}"
                >
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">
                    Description:
                </label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3"
                >{{ old('description', $viewData['product']->getDescription()) }}</textarea>
            </div>

            <!-- Image -->
            <div class="mb-3">
                <label class="form-label">
                    Image:
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control"
                    accept="image/*"
                >

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti gambar.
                </small>
            </div>

            <!-- Buttons -->
            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>

            <a
                href="{{ route('admin.product.index') }}"
                class="btn btn-secondary"
            >
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection
