@extends('layouts.app')

@section('title', __('messages.shop.title'))

@section('content')
<section class="shop-layout" data-requires-auth>
    <div>
        <header class="section-heading">
            <div>
                <h1>{{ __('messages.shop.title') }}</h1>
                <p>{{ __('messages.shop.subtitle') }}</p>
            </div>
            <input type="search" id="item-search" placeholder="{{ __('messages.shop.search') }}">
        </header>
        <div id="admin-blocked-notice" class="notice-panel" hidden>
            <strong>{{ __('messages.shop.admin_blocked_title') }}</strong>
            <p>{{ __('messages.shop.admin_blocked_text') }}</p>
            <p class="muted">{{ __('messages.shop.admin_blocked_hint') }}</p>
        </div>
        <div id="grocery-grid" class="grocery-grid">
            <p class="muted">{{ __('messages.common.loading') }}</p>
        </div>
    </div>

    <aside class="cart-panel">
        <h2>{{ __('messages.cart.title') }}</h2>
        <div id="cart-items"></div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>{{ __('messages.cart.total') }}</span>
                <strong id="cart-total">৳ 0.00</strong>
            </div>
            <button type="button" id="place-order-btn" class="btn btn-primary" disabled>{{ __('messages.cart.place') }}</button>
            <button type="button" id="clear-cart-btn" class="btn btn-ghost">{{ __('messages.cart.clear') }}</button>
        </div>
    </aside>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/shop.js') }}"></script>
@endpush
