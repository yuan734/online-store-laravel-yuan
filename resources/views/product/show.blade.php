
@extends('layouts.app')

@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')

<div class="card mb-3">

    <div class="row g-0">

        <!-- Gambar Produk -->
        <div class="col-md-4">

            <img
                src="{{ asset('/storage/' . $viewData['product']->getImage()) }}"
                class="img-fluid rounded-start"
                alt="{{ $viewData['product']->getName() }}"
            >

        </div>

        <!-- Informasi Produk -->
        <div class="col-md-8">

            <div class="card-body">

                <!-- Nama dan Harga -->
                <h5 class="card-title">
                    {{ $viewData["product"]->getName() }}
                    (${{ $viewData["product"]->getPrice() }})
                </h5>

                <!-- Deskripsi -->
                <p class="card-text">
                    {{ $viewData["product"]->getDescription() }}
                </p>

                <!-- Add to Cart -->
                <p class="card-text">
                    <small class="text-muted">
                        Add to Cart
                    </small>
                </p>

                <!-- Form Shopping Cart -->
                <form
                    method="POST"
                    action="{{ route('cart.add', ['id' => $viewData['product']->getId()]) }}"
                >

                    @csrf

                    <div class="row g-2 align-items-center">

                        <!-- Quantity -->
                        <div class="col-auto">

                            <div class="input-group">

                                <span class="input-group-text">
                                    Quantity
                                </span>

                                <input
                                    type="number"
                                    name="quantity"
                                    class="form-control"
                                    min="1"
                                    max="10"
                                    value="{{ old('quantity', 1) }}"
                                    required
                                    style="width: 80px;"
                                >

                            </div>

                        </div>

                        <!-- Tombol Add to Cart -->
                        <div class="col-auto">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Add to Cart
                            </button>

                        </div>

                    </div>

                    @error('quantity')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </form>
                <!-- End Form Shopping Cart -->

            </div>

        </div>

    </div>

</div>

@endsection
