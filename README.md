# Exit Links Manager

Warn visitors before they leave your site. Exit Links Manager automatically detects external links and displays a branded warning page, giving users the choice to continue or go back.

**Contributors:** ocenchris, mosescursor, mikiflavor
**Tags:** external links, exit warning, link redirect, outbound links, link manager
**Requires at least:** 6.7
**Tested up to:** 7.2
**Stable tag:** 1.2.0
**Requires PHP:** 8.1
**License:** GPLv2 or later
**License URI:** [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

## How It Works

1. A visitor clicks any link that points to a different domain.
2. The plugin intercepts the click and displays a "You are leaving our website" warning page.
3. The visitor can choose to **continue** to the external site or **go back** to your site.

The warning page inherits your theme's header and footer, so it looks like a natural part of your site.

## Features

- **Automatic external link detection** — Every outbound link on your site is intercepted, across all posts, pages, and custom post types.
- **Dynamic content support** — Works with AJAX-loaded content, Gutenberg blocks, and page builders (Elementor, Divi, Beaver Builder, etc.).
- **Responsive warning page** — Clean, mobile-friendly interstitial page with your site's branding.
- **Zero configuration** — Activate the plugin and it works immediately. No setup required.
- **Customisable** — Change the page title, warning text and button labels, and list trusted domains that skip the warning.
- **Lightweight** — Pure vanilla JavaScript (no jQuery dependency), under 4 KB. No server-side processing on regular page loads.
- **Translation-ready** — All strings use WordPress i18n functions with the `exit-links-manager` text domain.
- **Secure** — Outbound links include `rel="noopener noreferrer nofollow"`. The "Go Back" button is keyboard-accessible.

## Screenshots

> **Note to contributors:** The following screenshots need to be captured and added to the `/assets` directory (for WordPress.org) or the repository root.

1. **Warning page** — The interstitial page displayed when a visitor clicks an external link.
   <!-- TODO: Add screenshot-1.png -->
2. **External link in content** — An external link on a post before being clicked.
   <!-- TODO: Add screenshot-2.png -->

## Installation

1. Upload the plugin files to `/wp-content/plugins/exit-links-manager`, or install via the WordPress plugin installer.
2. Activate the plugin through **Plugins > Installed Plugins**.
3. Done. All external links will now route through a warning page at `/leaving`.

### What happens on activation

- A WordPress page with the slug `leaving` is created automatically. This page serves as the warning/interstitial page.
- Rewrite rules are registered so that `/leaving?url=...` routes correctly.

### Uninstalling

When you delete the plugin (not just deactivate), it removes the `leaving` page it created (unless you have edited that page) and all stored options.

## Frequently Asked Questions

### Does this plugin require any configuration?

No. It works immediately after activation with sensible defaults. To change the warning page or add trusted domains, go to **Settings > Exit Links Manager**.

### Which links are intercepted?

Only links pointing to a different domain, except the trusted domains you list. Internal links, anchor links (`#`), `mailto:`, and `tel:` links are all ignored.

### What happens if I delete the "Leaving Site" page?

The plugin will automatically re-create the page when needed. Your site will not break.

### Does it work with page builders?

Yes. The plugin listens for clicks on the whole page, so links added after the initial page load are covered too, whichever page builder or plugin adds them.

### Will it slow down my site?

No. The plugin loads a single small JavaScript file and a minimal CSS stylesheet. There is no server-side processing on regular page loads.

### Does it work with caching plugins?

Yes. The JavaScript runs client-side, so it works with WP Rocket, W3 Total Cache, LiteSpeed Cache, and others. The warning page uses query string parameters, so each destination URL is cached separately.

### Can I customise the warning page text?

Yes. Go to **Settings > Exit Links Manager** to change the page title, warning text and button labels. Leave a field empty to use the default text.

### Can some links skip the warning?

Yes. Add their domains to **Trusted domains** under **Settings > Exit Links Manager**, one per line. Subdomains are included. If you use a caching plugin, clear its cache after changing the list.

### Does it handle protocol-relative URLs?

Yes. As of v1.1.0, protocol-relative URLs (like `//example.com`) are correctly detected and intercepted.

## Changelog

### 1.2.0

- **Added:** Settings page under Settings > Exit Links Manager.
- **Added:** Change the page title, warning text and button labels on the warning page.
- **Added:** List trusted domains whose links open without the warning.
- **Fixed:** The warning page now shows the theme's own header and footer on block themes.
- **Security:** The external site can no longer control the tab the visitor came from.

### 1.1.1

- **Fixed:** External links in menus, headers and footers now show the warning page.
- **Fixed:** Protocol-relative links (`//example.com`) no longer lead to an "Invalid URL" error.
- **Fixed:** Destination URLs containing encoded characters (such as `%20` or `%2B`) are no longer altered.
- **Fixed:** The "Leaving Site" page is re-created if it has been deleted.
- **Fixed:** The warning page now works with plain permalinks.
- **Fixed:** Deleting the plugin now removes the "Leaving Site" page it created.

### 1.1.0

- **Fixed:** Infinite redirect loop on the leaving page.
- **Security:** Fixed protocol-relative URL bypass — links like `//external.com` are now correctly intercepted.
- **Security:** Added `rel="noopener noreferrer nofollow"` to the outbound continue link.
- **Security:** Escaped blog name output on the warning page.
- **Fixed:** Global CSS selectors no longer leak outside the warning page container.
- **Fixed:** "Go Back" button is now a proper `<button>` element with keyboard accessibility and a `history.back()` fallback.
- **Updated:** Minimum WordPress version raised to 6.7.
- **Updated:** Minimum PHP version raised to 8.1.

### 1.0.0

- Initial release: Automatic external link detection and redirect functionality.
- Auto-creates a "Leaving Site" warning page on activation.
- MutationObserver support for dynamically loaded content.

## Contributing

Contributions are welcome. Please open an issue or submit a pull request on the [GitHub repository](https://github.com/chrisjrocen/exit-links-manager).

## Support

For support, open an issue on [GitHub](https://github.com/chrisjrocen/exit-links-manager/issues) or [buy me a coffee](https://buymeacoffee.com/ocenchris).
