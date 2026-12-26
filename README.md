# Boutique Playbook landing page

This repository contains the static page preview and an installable WordPress plugin. The plugin replaces the WordPress front page and applies a separate luxury style to WooCommerce shop, product, cart, checkout, and payment-confirmation pages. WooCommerce and Razorpay continue to handle catalog, cart, orders, and payments.

## Install in WordPress

1. Download this repository as a ZIP from GitHub.
2. In WordPress, open **Plugins → Add New Plugin → Upload Plugin**.
3. Upload the ZIP, install it, and activate **Boutique Playbook Landing Page**.
4. Visit the site homepage to preview it. Deactivate the plugin to restore the previous homepage.

The full playbook PDF is intentionally excluded. WooCommerce-specific styling and quantity controls are isolated in `woocommerce.css` and `woocommerce.js`; coupon entry is disabled because the store is not offering coupons. These changes do not affect the homepage styles or payment processing.
