
@extends('layouts.app')

@section('title', $viewData["title"])
@section('subtitle', $viewData["subtitle"])

@section('content')

<div class="card">

    <div class="card-header">
        Purchase Completed
    </div>

    <div class="card-body">

        <div class="alert alert-success" role="alert">

            Congratulations, purchase completed!

            <br>

            Your order number is

            <strong>
                #{{ $viewData["order"]->getId() }}
            </strong>

        </div>

        <a
            href="{{ route('product.index') }}"
            class="btn btn-primary"
        >
            Back to Products
        </a>

    </div>

</div>

@endsection
