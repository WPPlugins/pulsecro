=== PulseCRO – Heatmaps, Popups & A/B Testing ===
Contributors: theclickvariant
Tags: heatmap, ab testing, exit intent, popup, conversion
Requires at least: 5.7
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Heatmaps, exit-intent popups, lead forms and A/B tests for WordPress. Paste your Site ID and you're done.

== Description ==

PulseCRO shows where visitors click and how far they scroll, catches visitors as they leave with exit-intent popups, collects leads with inline forms, and tests changes with A/B tests. You set all of this up in the PulseCRO dashboard; this plugin adds the PulseCRO snippet to every page of your site, so you don't need to edit your theme.

* Paste your Site ID under Settings → PulseCRO. That's all.
* The snippet is added near the top of `<head>`, so A/B test changes show without a flash.
* Not loaded on WordPress admin screens or feeds. Optionally skip it for logged-in admins.
* The PulseCRO script sets no cookies. It can wait for visitor consent (Cookiebot, OneTrust, Google Consent Mode or your own banner): turn on "Wait for visitor consent" in your PulseCRO container settings.

PulseCRO has a free plan with no time limit and no credit card. See https://pulsecro.com/plans-and-pricing/

== External services ==

This plugin connects your site to PulseCRO (https://pulsecro.com), a hosted service run by PulseCRO. It is needed for the plugin to do anything.

* What is loaded: on every public page, the visitor's browser loads the PulseCRO script from `https://app.pulsecro.com/api/ab-tool/script.min.js`, with your Site ID and your site's address (origin).
* What is sent: the script sends anonymous experiment, heatmap, popup and form events (page address, clicks, scroll depth, which version was shown, and form fields the visitor submits in a PulseCRO form) to app.pulsecro.com. Visitor IP addresses are not stored.
* When: on each page view, unless you have set PulseCRO to wait for consent and the visitor has not given it.
* Terms of service: https://pulsecro.com/terms/
* Privacy policy: https://pulsecro.com/privacy/

== Installation ==

1. Install and activate the plugin.
2. In PulseCRO, open your container, click Settings and copy the Container ID (looks like AB-123-C4-D5).
3. In WordPress go to Settings → PulseCRO, paste it into Site ID and click Save Changes.
4. In PulseCRO, click Verify installation.

== Frequently Asked Questions ==

= Do I need a PulseCRO account? =
Yes. Sign up free at https://app.pulsecro.com — no credit card.

= Verify says "not found". =
Clear your caching plugin and any host or CDN cache, then verify again. More help: https://pulsecro.com/help/install-on-wordpress/

= I already added the snippet with WPCode or my theme. =
Remove it there and use only this plugin, so the snippet isn't loaded twice.

= Does it slow my site? =
The script loads asynchronously and only includes the code for features you have live.

== Changelog ==

= 1.1.0 =
* Uses WordPress's inline script function, skips feeds, optional "don't load for admins" setting, removes its settings on uninstall, clearer settings page.

= 1.0.0 =
* First release.
