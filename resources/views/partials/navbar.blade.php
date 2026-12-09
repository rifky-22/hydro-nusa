<div
    id="vue-navbar"
    data-props="{{ json_encode([
        'homeUrl' => route('home'),
        'productsUrl' => route('products.index'),
        'loginUrl' => route('login.page'),
        'isProductsActive' => request()->routeIs('products.*'),
    ], JSON_UNESCAPED_SLASHES) }}"
></div>
