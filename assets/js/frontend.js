/**
 * Exit Links Manager - Frontend JavaScript
 * Handles external link detection and redirection
 */

(function() {
    'use strict';

    const config = {
        siteUrl: exitLinksManager.siteUrl,
        leavingUrl: exitLinksManager.leavingUrl,
        trustedDomains: exitLinksManager.trustedDomains
    };

    /**
     * Strip a leading "www." so that example.com and www.example.com match
     * @param {string} hostname - The hostname to normalise
     * @returns {string} The normalised hostname
     */
    function normaliseHost(hostname) {
        return hostname.toLowerCase().replace(/^www\./, '');
    }

    const siteHost = normaliseHost(new URL(config.siteUrl, window.location.href).hostname);

    /**
     * Check if a host is a trusted domain or one of its subdomains
     * @param {string} host - The normalised hostname to check
     * @returns {boolean} True if links to the host skip the warning
     */
    function isTrusted(host) {
        return config.trustedDomains.some(domain => host === domain || host.endsWith('.' + domain));
    }

    /**
     * Get the absolute URL of a link if it needs the warning page
     * @param {Element} link - The link to check
     * @returns {string} The absolute external URL, or an empty string
     */
    function getExternalUrl(link) {
        let url;

        try {
            // Resolves relative and protocol-relative (//example.com) links.
            url = new URL(link.getAttribute('href'), document.baseURI);
        } catch (e) {
            return '';
        }

        if (url.protocol !== 'http:' && url.protocol !== 'https:') {
            return '';
        }

        const host = normaliseHost(url.hostname);

        return host === siteHost || isTrusted(host) ? '' : url.href;
    }

    /**
     * Send clicks on external links to the leaving page
     *
     * Listening on the document covers every link on the page, including menus,
     * headers, footers and links added after the page has loaded.
     *
     * @param {Event} event - The click event
     */
    function handleClick(event) {
        if (event.defaultPrevented || !(event.target instanceof Element)) {
            return;
        }

        const link = event.target.closest('a[href]');

        // The admin bar is WordPress's own interface, not site content.
        if (!link || link.hasAttribute('data-exit-links-processed') || link.closest('#wpadminbar')) {
            return;
        }

        const externalUrl = getExternalUrl(link);

        if (!externalUrl) {
            return;
        }

        event.preventDefault();

        const redirectUrl = new URL(config.leavingUrl, window.location.href);
        redirectUrl.searchParams.set('url', externalUrl);

        window.open(redirectUrl.href, '_blank');
    }

    document.addEventListener('click', handleClick);
})();
