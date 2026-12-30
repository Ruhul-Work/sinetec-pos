(function () {
    const selector = [
        'input[type="number"][name="quantity"]',
        'input[type="number"][name$="_quantity"]',
        'input[type="number"][name$="[quantity]"]',
        'input[type="number"][name$="_quantity]"]'
    ].join(', ');
    const initialized = new WeakSet();
    const displayPrecision = 3;

    function significantDecimals(value) {
        const [coefficient, exponent = '0'] = String(value).toLowerCase().split('e');
        const [whole, fraction = ''] = coefficient.split('.');
        const trailingZeros = (whole + fraction).match(/0+$/)?.[0].length ?? 0;
        return Math.max(0, fraction.length - trailingZeros - Number(exponent));
    }

    function trimZeros(value) {
        return value.replace(/(\.\d*?)0+$/, '$1').replace(/\.$/, '');
    }

    function adjust(input, direction) {
        if (!input || input.matches(':disabled, [readonly]')) return;

        const current = Number(input.value || 0);
        const minimum = input.min === '' ? 0 : Number(input.min);
        const maximum = input.max === '' ? Infinity : Number(input.max);
        const next = current + (direction > 0 ? 1 : -1);
        if (next < minimum) return;

        const bounded = Math.min(next, maximum);
        if (bounded < minimum) return;

        // Keep exact fractional quantities already loaded from saved records or a recipe.
        const precision = Math.max(displayPrecision, significantDecimals(input.value), significantDecimals(bounded));
        input.value = trimZeros(bounded.toFixed(Math.min(precision, 6)));
        input.setCustomValidity('');
        input.dispatchEvent(new Event('input', { bubbles: true }));
    }

    function addArrows(input) {
        // Use the existing plus/minus buttons on cart rows.
        if (input.parentElement.querySelector('button[data-direction]')) return;

        const control = document.createElement('div');
        control.className = 'quantity-input-control';
        const arrows = document.createElement('div');
        arrows.className = 'quantity-input-arrows';

        for (const [direction, label, icon] of [
            [1, 'Increase quantity by 1', 'mdi:chevron-up'],
            [-1, 'Decrease quantity by 1', 'mdi:chevron-down']
        ]) {
            const button = document.createElement('button');
            button.type = 'button';
            button.setAttribute('aria-label', label);
            button.title = label;
            const glyph = document.createElement('iconify-icon');
            glyph.setAttribute('icon', icon);
            glyph.setAttribute('aria-hidden', 'true');
            button.append(glyph);
            button.addEventListener('click', () => adjust(input, direction));
            arrows.append(button);
        }

        input.before(control);
        control.append(input, arrows);
    }

    function initialize(input) {
        if (initialized.has(input)) return;
        initialized.add(input);
        input.classList.add('quantity-input');
        input.inputMode = 'decimal';
        input.value = trimZeros(input.value);
        addArrows(input);

        input.addEventListener('input', event => {
            if (!event.isTrusted) return;
            const invalidPrecision = Number(input.value) !== 0 && significantDecimals(input.value) > displayPrecision;
            input.setCustomValidity(invalidPrecision ? 'Enter a quantity with up to 3 decimal places.' : '');
        });
        input.addEventListener('blur', () => {
            input.value = trimZeros(input.value);
        });
        input.addEventListener('keydown', event => {
            if (event.key !== 'ArrowUp' && event.key !== 'ArrowDown') return;
            event.preventDefault();
            adjust(input, event.key === 'ArrowUp' ? 1 : -1);
        });
        input.addEventListener('wheel', event => {
            if (document.activeElement !== input || !event.deltaY || event.ctrlKey || input.readOnly) return;
            event.preventDefault();
            adjust(input, event.deltaY < 0 ? 1 : -1);
        }, { passive: false });
    }

    function initializeWithin(element) {
        if (element.matches(selector)) initialize(element);
        element.querySelectorAll(selector).forEach(initialize);
    }

    window.QuantityInput = { adjust };

    initializeWithin(document.body);
    new MutationObserver(mutations => {
        for (const mutation of mutations) {
            for (const node of mutation.addedNodes) {
                if (node instanceof HTMLElement) initializeWithin(node);
            }
        }
    }).observe(document.body, { childList: true, subtree: true });
})();
