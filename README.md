# The Lookbook WooCommerce Plugin

A premium-feel, interactive lookbook solution for WooCommerce. This plugin allows store owners to create shoppable images with interactive hotspots, enabling customers to "buy the look" directly from a single editorial section.

## Features

- **Visual Hotspot Editor**: Point-and-click interface to place interactive markers directly on your featured images.
- **AJAX Product Search**: Fast, searchable dropdowns using WooCommerce's native `selectWoo` (Select2) for finding products and variations.
- **Variation Support**: Deep integration with variable products, allowing you to link specific variations to a hotspot.
- **Grouped Add to Cart**: A "Buy the Look" feature that bundles all available items in the lookbook and adds them to the cart with one click.
- **Responsive Design**: Mobile-friendly hotspots and tooltips that adapt to various screen sizes.
- **Dark/Gothic Aesthetic**: Designed to fit elegantly into premium and editorial boutique themes.

## Installation

1. Upload the `lookbook-woocommerce` folder to your `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Ensure **WooCommerce** is active, as this plugin depends on it.

## How to Use

### Creating a Lookbook
1. Go to **Lookbooks** > **Add New** in your WordPress dashboard.
2. Set a **Featured Image**. This image will serve as the canvas for your hotspots.
3. In the **Lookbook Details** metabox:
   - Click a row in the products table.
   - Click on the image preview to place the hotspot for that row.
   - Use the product search to link a WooCommerce product.
   - (Optional) Select a specific variation if the product is variable.
4. **Publish** your Lookbook.

### Displaying the Lookbook
Use the following shortcode in any page or post content:

`[lookbook_woocommerce id="123"]`

*(Replace `123` with the ID of your Lookbook post)*

## Potential Improvements

- **Drag & Drop Support**: Enhance the admin editor to allow dragging existing markers.
- **Custom Marker Icons**: Option to upload custom SVGs or icons for each hotspot.
- **Video Backgrounds**: Support for interactive hotspots over short, looping video clips.
- **Analytics**: Track clicks on hotspots and conversion rates for "Buy the Look" clicks.
- **Animations**: Add entrance animations for hotspots (e.g., pulse or fade-in).

## Collaboration Guidelines

Contributions are welcome! To maintain code quality and consistency, please follow these general guidelines:

1. **Naming Conventions**: Use BEM (`block__element--modifier`) for CSS and `lookbook_woocommerce_` prefix for PHP functions.
2. **Security**: Always escape output (`esc_html`, `wp_kses_post`, etc.) and sanitize inputs. Use nonces for all AJAX actions.
3. **Vanilla JS**: Prefer Vanilla JavaScript over jQuery for front-end functionality to ensure performance and compatibility.
4. **WooCommerce Standards**: Utilize native WooCommerce components (like `selectWoo` and standard data structures) whenever possible.

## License

This project is licensed under the GPLv2 or later.
