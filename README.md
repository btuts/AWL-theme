# Timber Tailwind Starter Theme

This is a starter WordPress theme using Timber, Tailwind CSS, and Alpine.js.

## Prerequisites

- WordPress installed
- Composer
- Node.js & NPM

## Installation

1.  Clone or copy this folder into your WordPress themes directory (`wp-content/themes/`).
2.  Run `composer install` to install PHP dependencies (Timber).
3.  Run `npm install` to install Node dependencies (if you haven't already).

## Development

To start the development server with Hot Module Replacement (HMR):

```bash
npm run dev
```

Ensure your `wp-config.php` has `define('WP_ENV', 'development');` or `define('VITE_DEV', true);` to load assets from the Vite dev server.

## Production Build

To build the assets for production:

```bash
npm run build
```

This will generate the compiled assets in the `dist/` directory.

## Structure

- `views/`: Twig templates
- `resources/css/`: Source CSS files (Tailwind)
- `resources/js/`: Source JavaScript files (Alpine.js)
- `functions.php`: Theme setup and asset loading
- `index.php`: Main template file (Timber context)
