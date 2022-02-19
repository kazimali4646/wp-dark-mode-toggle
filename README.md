# WP Dark Mode Toggle

A lightweight dark/light switch for any WordPress theme. No jQuery, no external requests.

## Features

- Floating toggle button (bottom right, bottom left or top right)
- `[dark_mode_toggle]` shortcode to place the button anywhere
- Remembers each visitor's choice in `localStorage`
- Optionally starts in dark mode when the visitor's device prefers it
- Applies the theme before first paint, so there's no white flash
- Keyboard accessible, with `aria-pressed` state and focus outline

## Install

1. Copy the folder to `wp-content/plugins/wp-dark-mode-toggle`
2. Activate **WP Dark Mode Toggle**
3. Adjust options under **Settings → Dark Mode**

## Customising colours

Override the CSS variables in your theme:

```css
html.wpdmt-dark {
  --wpdmt-bg: #0f172a;
  --wpdmt-surface: #1e293b;
  --wpdmt-link: #38bdf8;
}
```

## Requirements

- Requires: WordPress 5.6+, PHP 7.4+
- Tested up to: WordPress 5.9

## License

GPL-2.0-or-later
