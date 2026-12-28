@extends('layouts.app')


@section('title', $title)


@section('subtitle', $subtitle)


@section('content')

<div class="container">

    <p class="lead">
        {{ $description }}
    </p>

    <p class="lead">
        {{ $author }}
    </p>

</div>

@endsection