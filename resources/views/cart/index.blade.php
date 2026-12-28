
@extends('layouts.app')

@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')

<div class="card">

    <div class="card-header">
        Products in Cart
    </div>

    <div class="card-body">

        <!-- Pesan jika pembelian gagal -->
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Keranjang -->
        <table class="table table-bordered table-striped text-center">

            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($viewData["products"] as $product)

                    @php
                        $quantity = session(
                            'products.' . $product->getId(),
                            0
                        );
                    @endphp

                    <tr>
                        <td>{{ $product->getId() }}</td>

                        <td>{{ $product->getName() }}</td>

                        <td>${{ $product->getPrice() }}</td>

                        <td>{{ $quantity }}</td>

                        <td>
                            ${{ $product->getPrice() * $quantity }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            Your shopping cart is empty.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <!-- Total dan Tombol -->
        <div class="row">

            <div class="text-end">

                <!-- Total Harga -->
                <span class="btn btn-outline-secondary mb-2">
                    <b>Total to pay:</b>
                    ${{ $viewData["total"] }}
                </span>

                <!-- Tombol hanya muncul jika ada produk -->
                @if (count($viewData["products"]) > 0)

                    <!-- Purchase -->
                    <form
                        method="POST"
                        action="{{ route('cart.purchase') }}"
                        class="d-inline"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-primary mb-2"
                            onclick="return confirm('Are you sure you want to purchase these products?')"
                        >
                            Purchase
                        </button>
                    </form>

                    <!-- Remove All Products -->
                    <form
                        method="POST"
                        action="{{ route('cart.delete') }}"
                        class="d-inline"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-danger mb-2"
                            onclick="return confirm('Remove all products from cart?')"
                        >
                            Remove all products from Cart
                        </button>
                    </form>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
