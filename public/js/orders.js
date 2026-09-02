(function ($) {
    const i18n = window.AppConfig.i18n;

    function renderOrders(orders) {
        const $root = $('#order-history').empty();

        if (!orders.length) {
            $root.append($('<p class="muted">').text(i18n.ordersEmpty));
            return;
        }

        orders.forEach(function (order) {
            const $card = $('<article class="order-card">');
            $card.append($('<h2>').text(i18n.order + ' #' + order.id));
            $card.append($('<p class="muted">').text(
                i18n.placedAt + ': ' + new Date(order.created_at).toLocaleString() +
                ' · ' + i18n.status + ': ' + (order.status === 'confirmed' ? i18n.confirmed : order.status)
            ));

            const $table = $('<table>');
            $table.append(
                $('<thead>').append(
                    $('<tr>').append(
                        $('<th>').text(i18n.items),
                        $('<th>').text(i18n.qty),
                        $('<th>').text(i18n.subtotal)
                    )
                )
            );

            const $body = $('<tbody>');
            (order.items || []).forEach(function (item) {
                $body.append(
                    $('<tr>').append(
                        $('<td>').text(item.name || ('#' + item.grocery_item_id)),
                        $('<td>').text(item.quantity),
                        $('<td>').text(GroceryApp.money(item.subtotal))
                    )
                );
            });

            $table.append($body);
            $card.append($table);
            $card.append($('<p>').append($('<strong>').text(i18n.total + ': ' + GroceryApp.money(order.total_amount))));
            $root.append($card);
        });
    }

    if (!GroceryApp.requireAuth()) {
        return;
    }

    function showAdminBlocked() {
        $('#admin-blocked-notice').prop('hidden', false);
        $('#order-history').empty();
    }

    if (GroceryApp.isAdminOnly()) {
        showAdminBlocked();
        return;
    }

    GroceryApp.api({
        url: '/api/orders',
        method: 'GET',
    }).done(function (res) {
        renderOrders(res.data || []);
    }).fail(function (xhr) {
        if (xhr.status === 401) {
            GroceryApp.clearSession();
            window.location.href = window.AppConfig.loginUrl;
            return;
        }

        if (xhr.status === 403 || GroceryApp.isAdminOnly()) {
            showAdminBlocked();
            return;
        }

        $('#order-history').html($('<p class="form-error">').text(GroceryApp.errorMessage(xhr)));
    });
})(jQuery);
