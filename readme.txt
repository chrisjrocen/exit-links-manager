=== Exit Links Manager ===

Contributors:      ocenchris, successfulsebunya, mikiflavor
Donate link:       https://buymeacoffee.com/ocenchris
Tags:              external links, exit warning, link redirect, outbound links, link manager
Requires at least: 6.7
Tested up to:      7.2
Stable tag:        1.1.1
Requires PHP:      8.1
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Warn visitors before they leave your site. Exit Links Manager automatically detects external links and displays a branded warning page, giving users the choice to continue or go back.

== Description ==

Exit Links Manager is a lightweight WordPress plugin that intercepts clicks on external (outbound) links across your entire site and routes visitors through a customisable warning page before they leave.

**How it works:**

1. When a visitor clicks any link that points to a different domain, the plugin intercepts the click.
2. A "You are leaving our website" warning page is displayed, showing the destination domain.
3. The visitor can choose to continue to the external site or go back to your site.

**Why use an exit warning page?**

* **Transparency** — Let visitors know they are leaving your site and entering a third-party domain.
* **Liability protection** — Display a disclaimer that your site is not responsible for external content.
* **User trust** — Give visitors control over their browsing experience.

**Key features:**

* Automatic detection of external links across all posts, pages, and custom post types.
* Works with dynamically loaded content (AJAX, Gutenberg blocks, page builders).
* Clean, responsive warning page that inherits your theme's header and footer.
* Zero configuration required — activate and it works out of the box.
* Lightweight — no jQuery dependency, pure vanilla JavaScript.
* Translation-ready with full i18n support.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/exit-links-manager` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. That's it. All external links on your site will now route through a warning page at `/leaving`.

**What happens on activation:**

* The plugin automatically creates a WordPress page with the slug `leaving`. This page serves as the warning/interstitial page.
* Rewrite rules are registered so that `/leaving?url=...` routes correctly.

**Uninstalling:**

When you delete the plugin (not just deactivate), it will clean up after itself by removing the `leaving` page it created (unless you have edited that page) and any stored options.

== Frequently Asked Questions ==

= Does this plugin require any configuration? =

No. It works immediately after activation with sensible defaults. A future release will add an admin settings page for customisation.

= Which links are intercepted? =

Only links pointing to a different domain than your site. Internal links, anchor links (`#`), `mailto:`, and `tel:` links are all ignored.

= What happens if I delete the "Leaving Site" page? =

The plugin will automatically re-create the page when it is needed. Your site will not break.

= Does it work with page builders like Elementor or Divi? =

Yes. The plugin listens for clicks on the whole page, so links added after the initial page load are covered too, whichever page builder or plugin adds them.

= Will it slow down my site? =

No. The plugin loads a single small JavaScript file (under 4 KB) and a minimal CSS file. There is no server-side processing on regular page loads.

= Does it work with caching plugins? =

Yes. The JavaScript runs client-side, so it works with all major caching plugins (WP Rocket, W3 Total Cache, LiteSpeed Cache, etc.). The warning page uses query string parameters, so each destination URL is treated as a separate cached page.

= Can I customise the warning page text? =

Not yet in this version. Customisable warning text, button labels, and page title will be available in a future release (v1.2.0).

= Does it handle protocol-relative URLs like //example.com? =

Yes. As of v1.1.0, protocol-relative URLs are correctly detected as external links and intercepted.

= Is the plugin translation-ready? =

Yes. All user-facing strings use WordPress i18n functions and the `exit-links-manager` text domain. You can translate it using any standard WordPress translation method.

== Screenshots ==

1. The warning page displayed when a visitor clicks an external link.
2. Example of an external link on a post before being clicked.

== Changelog ==

= 1.1.1 =
* Fixed: External links in menus, headers and footers now show the warning page.
* Fixed: Protocol-relative links (`//example.com`) no longer lead to an "Invalid URL" error.
* Fixed: Destination URLs containing encoded characters (such as `%20` or `%2B`) are no longer altered.
* Fixed: The "Leaving Site" page is re-created if it has been deleted.
* Fixed: The warning page now works with plain permalinks.
* Fixed: Deleting the plugin now removes the "Leaving Site" page it created.

= 1.1.0 =
* Fixed: Infinite redirect loop on the leaving page.
* Security: Fixed protocol-relative URL bypass — links like `//external.com` are now correctly intercepted.
* Security: Added `rel="noopener noreferrer nofollow"` to the outbound continue link.
* Security: Escaped blog name output on the warning page.
* Fixed: Global CSS selectors no longer leak outside the warning page container.
* Fixed: "Go Back" button is now a proper `<button>` element with keyboard accessibility and a `history.back()` fallback.
* Updated: Minimum WordPress version raised to 6.7.
* Updated: Minimum PHP version raised to 8.1.

= 1.0.0 =
* Initial release: Automatic external link detection and redirect functionality.
* Auto-creates a "Leaving Site" warning page on activation.
* MutationObserver support for dynamically loaded content.

== Upgrade Notice ==

= 1.1.1 =
Fixes external links in menus and footers being missed, broken destination URLs, and uninstall cleanup. Recommended for all users.

= 1.1.0 =
Security and compatibility update. Fixes a bypass where protocol-relative URLs were not intercepted, adds security attributes to outbound links, and resolves a global CSS leak. Recommended for all users.
