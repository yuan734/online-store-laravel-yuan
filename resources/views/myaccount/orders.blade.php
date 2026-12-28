
@extends('layouts.app')

@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')

<!-- Daftar Riwayat Pesanan -->
@forelse ($viewData["orders"] as $order)

    <div class="card mb-4">

        <!-- Nomor Pesanan -->
        <div class="card-header">
            Order #{{ $order->getId() }}
        </div>

        <div class="card-body">

            <!-- Informasi Pesanan -->
            <p>
                <strong>Date:</strong>
                {{ $order->getCreatedAt() }}
                <br>

                <strong>Total:</strong>
                ${{ $order->getTotal() }}
            </p>

            <!-- Tabel Produk yang Dibeli -->
            <table class="table table-bordered table-striped text-center mt-3">

                <thead>
                    <tr>
                        <th scope="col">Item ID</th>
                        <th scope="col">Product Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($order->getItems() as $item)

                        <tr>

                            <!-- ID Item -->
                            <td>
                                {{ $item->getId() }}
                            </td>

                            <!-- Nama Produk -->
                            <td>
                                @if ($item->getProduct())

                                    <a
                                        class="link-success"
                                        href="{{ route('product.show', ['id' => $item->getProduct()->getId()]) }}"
                                    >
                                        {{ $item->getProduct()->getName() }}
                                    </a>

                                @else

                                    <span class="text-muted">
                                        Product unavailable
                                    </span>

                                @endif
                            </td>

                            <!-- Harga -->
                            <td>
                                ${{ $item->getPrice() }}
                            </td>

                            <!-- Jumlah -->
                            <td>
                                {{ $item->getQuantity() }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@empty

    <!-- Jika Belum Ada Pesanan -->
    <div class="alert alert-warning" role="alert">

        You have not purchased anything in Toko Yuan yet.

        <br>

        <a href="{{ route('product.index') }}">
            Start Shopping
        </a>

    </div>

@endforelse

@endsection
