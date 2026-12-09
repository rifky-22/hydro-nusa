<div
    id="vue-navbar"
    data-props="{{ json_encode([
        'homeUrl' => route('home'),
        'productsUrl' => route('products.index'),
        'isProductsActive' => request()->routeIs('products.*'),
    ]) }}"
></div>
