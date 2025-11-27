# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WooCommerce ZipCode Order Number is a WordPress/WooCommerce plugin that sets order numbers based on customer postal codes instead of sequential numbers. It handles collision detection, multi-country postal code validation, and fallback mechanisms.

## Plugin Structure

```
src/wc-zipcode-order-number/
├── wc-zipcode-order-number.php    # Main plugin file, entry point, singleton pattern
├── includes/
│   ├── class-zipcode-validator.php      # Postal code validation (multi-country)
│   ├── class-order-number-manager.php   # Order number generation & collision handling
│   ├── class-admin-settings.php         # WP Admin settings page
│   └── class-logger.php                 # Logging system
├── assets/
│   ├── css/admin.css
│   └── js/admin.js
└── languages/                     # i18n POT file
```

## Architecture

- **Singleton Pattern**: `WC_ZipCode_Order_Number` main class uses `get_instance()`
- **Hook-based**: Integrates via WooCommerce filters (`woocommerce_order_number`, `woocommerce_checkout_order_processed`)
- **Custom DB Table**: `{prefix}_wc_zipcode_order_numbers` tracks order numbers for collision detection
- **Settings Storage**: Uses `wc_zipcode_order_settings` option in wp_options

## Key Workflows

### Order Number Assignment (process_order_number)
1. Get billing postcode from order
2. Validate via `WC_ZipCode_Validator`
3. Generate order number via `WC_ZipCode_Order_Number_Manager`
4. Check for collisions and handle (suffix, reject, or fallback)
5. Store in post meta (`_zipcode_order_number`) and tracking table

### Collision Handling Strategies
- `suffix`: Add incremental suffix (28001-01, 28001-02...)
- `reject`: Throw exception
- `skip`: Use fallback number

### Fallback Number Modes
- `sequential`: FB000001, FB000002...
- `timestamp`: TS{timestamp}{microtime}
- `hash`: HS{md5-hash-8chars}

## Development Notes

- Requires WordPress 5.8+, WooCommerce 6.0+, PHP 7.4+
- Plugin text domain: `wc-zipcode-order-number`
- Logs stored in: `wp-content/uploads/wc-zipcode-logs/`
- Admin page: WooCommerce > ZipCode Orders

## Testing the Plugin

1. Install in WordPress with WooCommerce active
2. Go to WooCommerce > ZipCode Orders
3. Use the "Prueba de Validación" tool to test postal code validation
4. Create test orders with various postal codes

## WordPress Plugin Standards

- Follow WordPress Coding Standards for PHP
- Use prepared statements for all database queries (`$wpdb->prepare()`)
- Sanitize inputs (`sanitize_text_field`, etc.)
- Escape outputs (`esc_html`, `esc_attr`, etc.)
- Use nonces for AJAX actions

## Extending the Plugin

Available filters for customization:
- `wc_zipcode_order_validated_zipcode` - Modify validated postal code
- `wc_zipcode_order_number_generated` - Modify generated order number
- `wc_zipcode_order_fallback_number` - Modify fallback number
