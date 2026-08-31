(function ($) {
    function firstValidationError(xhr) {
        const errors = xhr.responseJSON && xhr.responseJSON.errors;
        if (!errors) {
            return GroceryApp.errorMessage(xhr);
        }

        const firstKey = Object.keys(errors)[0];
        return errors[firstKey][0];
    }

    function handleAuthSuccess(res) {
        GroceryApp.setSession(res.data);
        window.location.href = window.AppConfig.shopUrl;
    }

    $('#login-form').on('submit', function (event) {
        event.preventDefault();

        const $error = $('#auth-error').prop('hidden', true);
        const payload = {
            email: this.email.value,
            password: this.password.value,
        };

        GroceryApp.api({
            url: '/api/auth/login',
            method: 'POST',
            data: JSON.stringify(payload),
        }).done(handleAuthSuccess).fail(function (xhr) {
            $error.text(firstValidationError(xhr)).prop('hidden', false);
        });
    });

    $('#register-form').on('submit', function (event) {
        event.preventDefault();

        const $error = $('#auth-error').prop('hidden', true);
        const payload = {
            name: this.name.value,
            email: this.email.value,
            password: this.password.value,
            password_confirmation: this.password_confirmation.value,
        };

        GroceryApp.api({
            url: '/api/auth/register',
            method: 'POST',
            data: JSON.stringify(payload),
        }).done(handleAuthSuccess).fail(function (xhr) {
            $error.text(firstValidationError(xhr)).prop('hidden', false);
        });
    });
})(jQuery);
