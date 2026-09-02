(function ($) {
    const TOKEN_KEY = 'grocery_jwt';
    const USER_KEY = 'grocery_user';

    window.GroceryApp = {
        token() {
            return window.localStorage.getItem(TOKEN_KEY);
        },

        user() {
            const raw = window.localStorage.getItem(USER_KEY);
            return raw ? JSON.parse(raw) : null;
        },

        setSession(payload) {
            window.localStorage.setItem(TOKEN_KEY, payload.token);
            window.localStorage.setItem(USER_KEY, JSON.stringify(payload.user));
            this.syncNav();
        },

        clearSession() {
            window.localStorage.removeItem(TOKEN_KEY);
            window.localStorage.removeItem(USER_KEY);
            this.syncNav();
        },

        isAuthed() {
            return Boolean(this.token());
        },

        hasRole(role) {
            const user = this.user();
            const roles = user && Array.isArray(user.roles) ? user.roles : [];

            return roles.indexOf(role) !== -1;
        },

        isAdminOnly() {
            return this.hasRole('admin') && !this.hasRole('user');
        },

        syncNav() {
            const authed = this.isAuthed();
            $('[data-auth-only]').prop('hidden', !authed);
            $('[data-guest-only]').prop('hidden', authed);
        },

        toast(message, isError) {
            const $toast = $('#toast');
            $toast
                .text(message)
                .toggleClass('is-error', Boolean(isError))
                .prop('hidden', false);

            window.clearTimeout(this._toastTimer);
            this._toastTimer = window.setTimeout(function () {
                $toast.prop('hidden', true);
            }, 3200);
        },

        api(options) {
            const headers = options.headers || {};
            const token = this.token();

            if (token) {
                headers.Authorization = 'Bearer ' + token;
            }

            headers.Accept = 'application/json';

            return $.ajax($.extend(true, {
                headers: headers,
                contentType: 'application/json',
                dataType: 'json',
            }, options));
        },

        errorMessage(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                return xhr.responseJSON.message;
            }

            return window.AppConfig.i18n.error;
        },

        requireAuth() {
            if (!this.isAuthed()) {
                window.location.href = window.AppConfig.loginUrl;
                return false;
            }

            return true;
        },

        money(value) {
            return window.AppConfig.i18n.currency + ' ' + Number(value).toFixed(2);
        }
    };

    $(function () {
        GroceryApp.syncNav();

        if ($('[data-requires-auth]').length && !GroceryApp.requireAuth()) {
            return;
        }

        $('#logout-btn').on('click', function () {
            const finish = function () {
                GroceryApp.clearSession();
                window.location.href = window.AppConfig.loginUrl;
            };

            if (!GroceryApp.token()) {
                finish();
                return;
            }

            GroceryApp.api({
                url: '/api/auth/logout',
                method: 'POST',
            }).always(finish);
        });
    });
})(jQuery);
