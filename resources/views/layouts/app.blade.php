<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.app_name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,600;0,9..40,700;1,9..40,400&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">PX</span>
                <span>
                    <strong>{{ __('messages.app_name') }}</strong>
                    <small>{{ __('messages.tagline') }}</small>
                </span>
            </a>

            <nav class="nav">
                <a href="{{ route('home') }}">{{ __('messages.nav.home') }}</a>
                <a href="{{ route('shop') }}">{{ __('messages.nav.shop') }}</a>
                <a href="{{ route('orders') }}" data-auth-only hidden>{{ __('messages.nav.orders') }}</a>
                <a href="{{ route('login') }}" data-guest-only>{{ __('messages.nav.login') }}</a>
                <a href="{{ route('register') }}" data-guest-only>{{ __('messages.nav.register') }}</a>
                <button type="button" class="link-button" id="logout-btn" data-auth-only hidden>{{ __('messages.nav.logout') }}</button>
            </nav>

            <div class="lang-switch" aria-label="{{ __('messages.nav.language') }}">
                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'is-active' : '' }}">EN</a>
                <a href="{{ route('locale.switch', 'bn') }}" class="{{ app()->getLocale() === 'bn' ? 'is-active' : '' }}">বাং</a>
            </div>
        </header>

        <main class="site-main">
            @yield('content')
        </main>

        <div id="toast" class="toast" hidden></div>
    </div>

    <script>
        window.AppConfig = {
            locale: @json(app()->getLocale()),
            loginUrl: @json(route('login')),
            shopUrl: @json(route('shop')),
            ordersUrl: @json(route('orders')),
            i18n: {
                loading: @json(__('messages.common.loading')),
                error: @json(__('messages.common.error')),
                currency: @json(__('messages.common.currency')),
                added: @json(__('messages.cart.added')),
                updated: @json(__('messages.cart.updated')),
                removed: @json(__('messages.cart.removed')),
                placed: @json(__('messages.cart.placed')),
                checking: @json(__('messages.cart.checking')),
                stockOk: @json(__('messages.cart.stock_ok')),
                insufficient: @json(__('messages.cart.insufficient')),
                outOfStock: @json(__('messages.shop.out_of_stock')),
                add: @json(__('messages.shop.add')),
                cartEmpty: @json(__('messages.cart.empty')),
                shopEmpty: @json(__('messages.shop.empty')),
                ordersEmpty: @json(__('messages.orders.empty')),
                order: @json(__('messages.orders.order')),
                placedAt: @json(__('messages.orders.placed_at')),
                status: @json(__('messages.orders.status')),
                items: @json(__('messages.orders.items')),
                qty: @json(__('messages.orders.qty')),
                subtotal: @json(__('messages.orders.subtotal')),
                total: @json(__('messages.orders.total')),
                confirmed: @json(__('messages.orders.confirmed')),
                price: @json(__('messages.shop.price')),
                stock: @json(__('messages.shop.stock')),
                unit: @json(__('messages.shop.unit')),
                quantity: @json(__('messages.shop.quantity')),
                remove: @json(__('messages.cart.remove')),
            }
        };
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
