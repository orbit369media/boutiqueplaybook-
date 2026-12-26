(() => {
  const initializeQuantityControls = () => {
    document.querySelectorAll('.woocommerce .quantity, .woocommerce-page .quantity').forEach((quantity) => {
      const input = quantity.querySelector('input.qty');

      if (!input || quantity.querySelector('.boutique-quantity-button')) {
        return;
      }

      quantity.classList.add('boutique-quantity');

      const createButton = (direction, label, symbol) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'boutique-quantity-button';
        button.setAttribute('aria-label', label);
        button.textContent = symbol;
        button.addEventListener('click', () => {
          const step = Number(input.step) > 0 ? Number(input.step) : 1;
          const current = Number(input.value) || 0;
          const minimum = input.min === '' ? 0 : Number(input.min);
          const maximum = input.max === '' ? Infinity : Number(input.max);
          const next = Math.min(maximum, Math.max(minimum, current + direction * step));
          const decimals = (input.step.split('.')[1] || '').length;

          input.value = String(Number(next.toFixed(decimals)));
          input.dispatchEvent(new Event('input', { bubbles: true }));
          input.dispatchEvent(new Event('change', { bubbles: true }));
        });
        return button;
      };

      quantity.insertBefore(createButton(-1, 'Decrease quantity', '-'), input);
      quantity.appendChild(createButton(1, 'Increase quantity', '+'));
    });
  };

  document.addEventListener('DOMContentLoaded', initializeQuantityControls);
  document.body && initializeQuantityControls();

  if (document.body) {
    new MutationObserver(initializeQuantityControls).observe(document.body, {
      childList: true,
      subtree: true
    });
  }
})();
