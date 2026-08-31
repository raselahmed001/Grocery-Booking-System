@extends('layouts.app')

@section('title', __('messages.app_name'))

@section('content')
<section class="hero">
    <div>
        <p class="eyebrow">Parameter-X</p>
        <h1>{{ __('messages.home.hero_title') }}</h1>
        <p class="lede">{{ __('messages.home.hero_text') }}</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="{{ route('shop') }}">{{ __('messages.home.cta_shop') }}</a>
            <a class="btn btn-ghost" href="{{ route('login') }}" data-guest-only>{{ __('messages.home.cta_login') }}</a>
        </div>
    </div>
    <div class="hero-card">
        <h2>{{ __('messages.shop.title') }}</h2>
        <ul class="sample-list">
            <li><span>Miniket Rice</span><strong>৳ 78 / kg</strong></li>
            <li><span>Soybean Oil</span><strong>৳ 185 / liter</strong></li>
            <li><span>Fresh Eggs</span><strong>৳ 145 / dozen</strong></li>
        </ul>
    </div>
</section>

<section class="feature-grid">
    <article>
        <h3>{{ __('messages.home.feature_1_title') }}</h3>
        <p>{{ __('messages.home.feature_1_text') }}</p>
    </article>
    <article>
        <h3>{{ __('messages.home.feature_2_title') }}</h3>
        <p>{{ __('messages.home.feature_2_text') }}</p>
    </article>
    <article>
        <h3>{{ __('messages.home.feature_3_title') }}</h3>
        <p>{{ __('messages.home.feature_3_text') }}</p>
    </article>
</section>
@endsection
