(() => {
  const initializeMobileMenu = () => {
    if (window.innerWidth > 921) {
      document.querySelector('.boutique-mobile-menu')?.remove();
      return;
    }

    const header = document.querySelector('#masthead');
    const toggle = document.querySelector('#masthead button[aria-label="Main menu toggle"]');

    if (!header || !toggle) {
      return;
    }

    let menu = header.querySelector('.boutique-mobile-menu');

    if (!menu) {
      menu = document.createElement('nav');
      menu.className = 'boutique-mobile-menu';
      menu.setAttribute('aria-label', 'Mobile navigation');
      menu.hidden = true;
      menu.style.top = `${Math.ceil(header.getBoundingClientRect().bottom)}px`;
      menu.style.width = `${document.documentElement.clientWidth}px`;

      const links = [
        ['Cart', '/cart/'],
        ['Checkout', '/checkout/'],
        ['Home', '/'],
        ['Shop', '/shop/']
      ];

      links.forEach(([label, path]) => {
        const link = document.createElement('a');
        link.textContent = label;
        link.href = new URL(path, window.location.origin).href;
        link.addEventListener('click', () => {
          menu.hidden = true;
        });
        menu.appendChild(link);
      });

      header.appendChild(menu);
    }

    if (!toggle.dataset.boutiqueMenuBound) {
      toggle.dataset.boutiqueMenuBound = 'true';
      toggle.addEventListener('click', () => {
        window.setTimeout(() => {
          const shouldOpen = menu.hidden;
          menu.hidden = !shouldOpen;
          menu.style.top = `${Math.ceil(header.getBoundingClientRect().bottom)}px`;
          menu.style.zIndex = '99999';
          menu.style.position = 'fixed';
          menu.style.left = '0';
          menu.style.width = `${document.documentElement.clientWidth}px`;
          menu.style.display = shouldOpen ? 'block' : 'none';
          menu.style.visibility = shouldOpen ? 'visible' : 'hidden';
        }, 50);
      });
    }
  };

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

  document.addEventListener('DOMContentLoaded', () => {
    initializeMobileMenu();
    initializeQuantityControls();
  });
  document.body && initializeMobileMenu();
  document.body && initializeQuantityControls();

  if (document.body) {
    new MutationObserver(() => {
      initializeMobileMenu();
      initializeQuantityControls();
    }).observe(document.body, {
      childList: true,
      subtree: true
    });
  }
})();
