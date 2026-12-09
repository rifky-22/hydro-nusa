@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
    <div
        id="vue-product-catalog"
        data-props="{{ json_encode([
            'products' => $products,
            'categories' => $categories,
            'initialCategory' => $initialCategory,
            'homeUrl' => route('home'),
        ]) }}"
    ></div>
@endsection
