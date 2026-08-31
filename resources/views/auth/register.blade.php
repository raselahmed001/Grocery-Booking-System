@extends('layouts.app')

@section('title', __('messages.auth.register_title'))

@section('content')
<section class="auth-panel">
    <h1>{{ __('messages.auth.register_title') }}</h1>
    <p>{{ __('messages.auth.register_subtitle') }}</p>

    <form id="register-form" class="stack-form">
        <label>
            {{ __('messages.auth.name') }}
            <input type="text" name="name" required autocomplete="name">
        </label>
        <label>
            {{ __('messages.auth.email') }}
            <input type="email" name="email" required autocomplete="email">
        </label>
        <label>
            {{ __('messages.auth.password') }}
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
        </label>
        <label>
            {{ __('messages.auth.password_confirmation') }}
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </label>
        <button type="submit" class="btn btn-primary">{{ __('messages.auth.register_action') }}</button>
        <p>{{ __('messages.auth.has_account') }} <a href="{{ route('login') }}">{{ __('messages.auth.login_action') }}</a></p>
        <p id="auth-error" class="form-error" hidden></p>
    </form>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}"></script>
@endpush
