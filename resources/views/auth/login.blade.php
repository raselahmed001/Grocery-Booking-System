@extends('layouts.app')

@section('title', __('messages.auth.login_title'))

@section('content')
<section class="auth-panel">
    <h1>{{ __('messages.auth.login_title') }}</h1>
    <p>{{ __('messages.auth.login_subtitle') }}</p>

    <form id="login-form" class="stack-form">
        <label>
            {{ __('messages.auth.email') }}
            <input type="email" name="email" required autocomplete="email" value="user@example.com">
        </label>
        <label>
            {{ __('messages.auth.password') }}
            <input type="password" name="password" required autocomplete="current-password" value="password">
        </label>
        <button type="submit" class="btn btn-primary">{{ __('messages.auth.login_action') }}</button>
        <p class="muted">{{ __('messages.auth.demo_hint') }}</p>
        <p>{{ __('messages.auth.no_account') }} <a href="{{ route('register') }}">{{ __('messages.auth.register_action') }}</a></p>
        <p id="auth-error" class="form-error" hidden></p>
    </form>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}"></script>
@endpush
