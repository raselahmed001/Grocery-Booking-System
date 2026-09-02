@extends('layouts.app')

@section('title', __('messages.orders.title'))

@section('content')
<section data-requires-auth>
    <header class="section-heading">
        <div>
            <h1>{{ __('messages.orders.title') }}</h1>
            <p>{{ __('messages.orders.subtitle') }}</p>
        </div>
    </header>
    <div id="admin-blocked-notice" class="notice-panel" hidden>
        <strong>{{ __('messages.orders.admin_blocked_title') }}</strong>
        <p>{{ __('messages.orders.admin_blocked_text') }}</p>
        <p class="muted">{{ __('messages.shop.admin_blocked_hint') }}</p>
    </div>
    <div id="order-history">
        <p class="muted">{{ __('messages.common.loading') }}</p>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/orders.js') }}"></script>
@endpush
