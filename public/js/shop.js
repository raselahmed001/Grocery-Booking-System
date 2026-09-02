(function ($) {
    const i18n = window.AppConfig.i18n;
    const CART_KEY = 'grocery_cart';
    let catalog = [];

    function loadCart() {
        const raw = window.localStorage.getItem(CART_KEY);
        return raw ? JSON.parse(raw) : [];
    }

    function saveCart(cart) {
        window.localStorage.setItem(CART_KEY, JSON.stringify(cart));
        renderCart();
    }

    function cartTotal(cart) {
        return cart.reduce(function (sum, line) {
            return sum + (Number(line.price) * Number(line.quantity));
        }, 0);
    }

    function renderCatalog(items) {
        const query = ($('#item-search').val() || '').toLowerCase();
        const filtered = items.filter(function (item) {
            return item.name.toLowerCase().indexOf(query) !== -1;
        });

        const $grid = $('#grocery-grid').empty();

        if (!filtered.length) {
            $grid.append($('<p class="muted">').text(i18n.shopEmpty));
            return;
        }

        filtered.forEach(function (item) {
            const outOfStock = Number(item.stock_quantity) < 1;
            const $card = $('<article class="grocery-card">');
            $card.append($('<h3>').text(item.name));
            $card.append($('<p>').text(item.description || ''));
            $card.append($('<div class="price">').text(GroceryApp.money(item.price) + ' / ' + item.unit));
            $card.append(
                $('<div class="stock-note">')
                    .toggleClass('is-low', item.stock_quantity > 0 && item.stock_quantity <= 5)
                    .text(outOfStock ? i18n.outOfStock : (i18n.stock + ': ' + item.stock_quantity + ' ' + item.unit))
            );

            const $qty = $('<input class="qty-input" type="number" min="1">')
                .val(1)
                .attr('max', Math.max(item.stock_quantity, 1))
                .prop('disabled', outOfStock);

            const $status = $('<div class="live-status">');
            const $add = $('<button type="button" class="btn btn-primary">')
                .text(outOfStock ? i18n.outOfStock : i18n.add)
                .prop('disabled', outOfStock);

            $qty.on('change', function () {
                checkStock(item.id, Number(this.value), $status, $add);
            });

            $add.on('click', function () {
                addToOrder(item, Number($qty.val()), $status);
            });

            $card.append($('<div class="card-actions">').append($qty, $add));
            $card.append($status);
            $grid.append($card);
        });
    }

    function checkStock(id, quantity, $status, $add) {
        $status.removeClass('is-ok is-bad').text(i18n.checking);

        GroceryApp.api({
            url: '/api/grocery-items/' + id,
            method: 'GET',
        }).done(function (res) {
            const available = Number(res.data.stock_quantity);
            const ok = quantity >= 1 && quantity <= available;

            $status
                .toggleClass('is-ok', ok)
                .toggleClass('is-bad', !ok)
                .text(ok ? i18n.stockOk : i18n.insufficient);

            if ($add) {
                $add.prop('disabled', !ok);
            }
        }).fail(function (xhr) {
            $status.addClass('is-bad').text(GroceryApp.errorMessage(xhr));
        });
    }

    function addToOrder(item, quantity, $status) {
        if (quantity < 1) {
            return;
        }

        $status.removeClass('is-ok is-bad').text(i18n.checking);

        GroceryApp.api({
            url: '/api/grocery-items/' + item.id,
            method: 'GET',
        }).done(function (res) {
            const liveItem = res.data;
            const available = Number(liveItem.stock_quantity);
            const cart = loadCart();
            const existing = cart.find(function (line) {
                return Number(line.grocery_item_id) === Number(liveItem.id);
            });
            const nextQty = (existing ? Number(existing.quantity) : 0) + quantity;

            if (nextQty > available) {
                $status.addClass('is-bad').text(i18n.insufficient);
                GroceryApp.toast(i18n.insufficient, true);
                return;
            }

            if (existing) {
                existing.quantity = nextQty;
                existing.price = liveItem.price;
                existing.stock_quantity = available;
                GroceryApp.toast(i18n.updated);
            } else {
                cart.push({
                    grocery_item_id: liveItem.id,
                    name: liveItem.name,
                    unit: liveItem.unit,
                    price: liveItem.price,
                    quantity: quantity,
                    stock_quantity: available,
                });
                GroceryApp.toast(i18n.added);
            }

            saveCart(cart);
            $status.addClass('is-ok').text(i18n.stockOk);
        }).fail(function (xhr) {
            $status.addClass('is-bad').text(GroceryApp.errorMessage(xhr));
            GroceryApp.toast(GroceryApp.errorMessage(xhr), true);
        });
    }

    function renderCart() {
        const cart = loadCart();
        const $box = $('#cart-items').empty();

        if (!cart.length) {
            $box.append($('<p class="muted">').text(i18n.cartEmpty));
            $('#cart-total').text(GroceryApp.money(0));
            $('#place-order-btn').prop('disabled', true);
            return;
        }

        cart.forEach(function (line, index) {
            const $line = $('<div class="cart-line">');
            $line.append(
                $('<div>').append(
                    $('<strong>').text(line.name),
                    $('<div class="muted">').text(line.quantity + ' × ' + GroceryApp.money(line.price))
                )
            );
            $line.append(
                $('<button type="button" class="link-button">')
                    .text(i18n.remove)
                    .on('click', function () {
                        const next = loadCart();
                        next.splice(index, 1);
                        saveCart(next);
                        GroceryApp.toast(i18n.removed);
                    })
            );
            $box.append($line);
        });

        $('#cart-total').text(GroceryApp.money(cartTotal(cart)));
        $('#place-order-btn').prop('disabled', false);
    }

    function loadItems() {
        GroceryApp.api({
            url: '/api/grocery-items',
            method: 'GET',
        }).done(function (res) {
            catalog = res.data || [];
            renderCatalog(catalog);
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

            $('#grocery-grid').html($('<p class="form-error">').text(GroceryApp.errorMessage(xhr)));
        });
    }

    function showAdminBlocked() {
        $('#admin-blocked-notice').prop('hidden', false);
        $('#item-search').prop('hidden', true);
        $('#grocery-grid').empty();
        $('.cart-panel').prop('hidden', true);
    }

    $('#item-search').on('input', function () {
        renderCatalog(catalog);
    });

    $('#clear-cart-btn').on('click', function () {
        saveCart([]);
    });

    $('#place-order-btn').on('click', function () {
        const cart = loadCart();
        if (!cart.length) {
            return;
        }

        const payload = {
            items: cart.map(function (line) {
                return {
                    grocery_item_id: line.grocery_item_id,
                    quantity: Number(line.quantity),
                };
            }),
        };

        GroceryApp.api({
            url: '/api/orders',
            method: 'POST',
            data: JSON.stringify(payload),
        }).done(function () {
            saveCart([]);
            GroceryApp.toast(i18n.placed);
            loadItems();
        }).fail(function (xhr) {
            GroceryApp.toast(GroceryApp.errorMessage(xhr), true);
            loadItems();
        });
    });

    if (GroceryApp.requireAuth()) {
        if (GroceryApp.isAdminOnly()) {
            showAdminBlocked();
            return;
        }

        renderCart();
        loadItems();
    }
})(jQuery);
