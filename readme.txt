=== Exit Links Manager ===

Contributors:      ocenchris, mosescursor, mikiflavor
Donate link:       https://buymeacoffee.com/ocenchris
Tags:              external links, exit warning, link redirect, outbound links, link manager
Requires at least: 6.7
Tested up to:      7.2
Stable tag:        1.2.1
Requires PHP:      8.1
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Show a warning page before visitors follow external links. Set your own text and button labels, and list trusted domains that skip it.

== Description ==

Exit Links Manager shows visitors a warning page before they follow a link to another website. They see which domain they are about to visit, then choose to continue or go back.

It works as soon as you activate it. There is nothing to add to your links or content.

= What you can change =

Go to **Settings > Exit Links Manager** to set:

* The page title and warning text, for example your own legal disclaimer.
* The labels of the "Continue" and "Go Back" buttons.
* Trusted domains, such as your shop or a partner site. Links to them, including their subdomains, open without a warning.

= What it covers =

* External links anywhere on the page: content, menus, headers, footers and widgets.
* Links added after the page loads, for example by page builders or AJAX.
* Classic themes and block themes. The warning page uses your theme's header and footer.

Internal links, anchor links, `mailto:` and `tel:` links work as usual.

= Who it is for =

* Organisations that need a disclaimer before visitors reach third-party content.
* Schools, health and public service sites that want visitors to know when they leave.
* News sites and blogs that link out often.

= Lightweight =

The plugin loads one small JavaScript file and one small CSS file, with no jQuery. It is ready for translation.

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

No. It works immediately after activation with sensible defaults. To change the warning page or add trusted domains, go to **Settings > Exit Links Manager**.

= Which links are intercepted? =

Only links pointing to a different domain than your site, except the trusted domains you list. Internal links, anchor links (`#`), `mailto:`, and `tel:` links are all ignored.

= What happens if I delete the "Leaving Site" page? =

The plugin will automatically re-create the page when it is needed. Your site will not break.

= Does it work with page builders like Elementor or Divi? =

Yes. The plugin listens for clicks on the whole page, so links added after the initial page load are covered too, whichever page builder or plugin adds them.

= Will it slow down my site? =

No. The plugin loads a single small JavaScript file (under 4 KB) and a minimal CSS file. There is no server-side processing on regular page loads.

= Does it work with caching plugins? =

Yes. The JavaScript runs client-side, so it works with all major caching plugins (WP Rocket, W3 Total Cache, LiteSpeed Cache, etc.). The warning page uses query string parameters, so each destination URL is treated as a separate cached page.

= Can I customise the warning page text? =

Yes. Go to **Settings > Exit Links Manager** to change the page title, warning text and button labels. Leave a field empty to use the default text.

= Can some links skip the warning? =

Yes. Add their domains to **Trusted domains** under **Settings > Exit Links Manager**, one per line. Subdomains are included. If you use a caching plugin, clear its cache after changing the list.

= Does it handle protocol-relative URLs like //example.com? =

Yes. As of v1.1.0, protocol-relative URLs are correctly detected as external links and intercepted.

= Is the plugin translation-ready? =

Yes. All user-facing strings use WordPress i18n functions and the `exit-links-manager` text domain. You can translate it using any standard WordPress translation method.

== Screenshots ==

1. The warning page, with the header and footer of the active theme.
2. The settings page, where you set the texts and trusted domains.

== Changelog ==

= 1.2.1 =
* Fixed: The "Leaving Site" page no longer appears in automatic page menus.
* Updated: Plugin description and screenshots.

= 1.2.0 =
* Added: Settings page under Settings > Exit Links Manager.
* Added: Change the page title, warning text and button labels on the warning page.
* Added: List trusted domains whose links open without the warning.
* Fixed: The warning page now shows the theme's own header and footer on block themes.
* Security: The external site can no longer control the tab the visitor came from.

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

= 1.2.1 =
Hides the "Leaving Site" page from automatic page menus.

= 1.2.0 =
Adds a settings page: customise the warning page text and list trusted domains that skip the warning.

= 1.1.1 =
Fixes external links in menus and footers being missed, broken destination URLs, and uninstall cleanup. Recommended for all users.

= 1.1.0 =
Security and compatibility update. Fixes a bypass where protocol-relative URLs were not intercepted, adds security attributes to outbound links, and resolves a global CSS leak. Recommended for all users.
