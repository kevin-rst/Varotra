document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('order-form');
    if (!form) {
        return;
    }

    const body = document.getElementById('order-lines-body');
    const template = document.getElementById('order-line-template');
    const addButton = document.getElementById('add-line-btn');
    const totalDisplay = document.getElementById('montant-total-display');

    const parseNumber = (value) => {
        const n = Number.parseFloat(String(value));
        return Number.isFinite(n) ? n : 0;
    };

    const parseInteger = (value) => {
        const n = Number.parseInt(String(value), 10);
        return Number.isInteger(n) ? n : 0;
    };

    const formatAmount = (value) => value.toFixed(2);

    const refreshIndexes = () => {
        const rows = body.querySelectorAll('[data-line-row]');
        rows.forEach((row, index) => {
            const product = row.querySelector('.js-product');
            const qty = row.querySelector('.js-qty');

            if (product) {
                product.name = `lines[${index}][product_id]`;
            }
            if (qty) {
                qty.name = `lines[${index}][quantite]`;
            }
        });
    };

    const updateRow = (row) => {
        const product = row.querySelector('.js-product');
        const qty = row.querySelector('.js-qty');
        const priceEl = row.querySelector('.js-price');
        const subtotalEl = row.querySelector('.js-subtotal');

        const selectedOption = product?.selectedOptions?.[0] ?? null;
        const unitPrice = parseNumber(selectedOption?.dataset?.price ?? 0);
        const quantity = Math.max(0, parseInteger(qty?.value ?? 0));

        const subtotal = unitPrice * quantity;

        if (priceEl) {
            priceEl.textContent = formatAmount(unitPrice);
        }
        if (subtotalEl) {
            subtotalEl.textContent = formatAmount(subtotal);
        }

        return subtotal;
    };

    const updateTotals = () => {
        let total = 0;
        body.querySelectorAll('[data-line-row]').forEach((row) => {
            total += updateRow(row);
        });

        if (totalDisplay) {
            totalDisplay.textContent = formatAmount(total);
        }
    };

    const bindRowEvents = (row) => {
        const product = row.querySelector('.js-product');
        const qty = row.querySelector('.js-qty');
        const removeButton = row.querySelector('.js-remove-line');

        if (product) {
            product.addEventListener('change', updateTotals);
        }

        if (qty) {
            qty.addEventListener('input', updateTotals);
            qty.addEventListener('change', updateTotals);
        }

        if (removeButton) {
            removeButton.addEventListener('click', () => {
                row.remove();

                if (!body.querySelector('[data-line-row]')) {
                    addLine();
                }

                refreshIndexes();
                updateTotals();
            });
        }
    };

    const addLine = () => {
        if (!template || !template.content) {
            return;
        }

        const row = template.content.firstElementChild.cloneNode(true);
        body.appendChild(row);

        bindRowEvents(row);
        refreshIndexes();
        updateTotals();
    };

    body.querySelectorAll('[data-line-row]').forEach((row) => bindRowEvents(row));
    refreshIndexes();
    updateTotals();

    if (addButton) {
        addButton.addEventListener('click', addLine);
    }
});
