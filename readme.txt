=== SinoEV China EV VIN Decoder ===
Contributors: sinoev
Tags: vin decoder, electric vehicle, china ev, car dealer, automotive
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed a free 17-character China EV and auto VIN decoder with instant WMI lookup, typo repair, and live factory pre-check via shortcode or block.

== Description ==

SinoEV China EV VIN Decoder lets automotive dealers, import brokers, and EV review sites embed a clean, responsive 17-character China VIN checker on any WordPress page using the `[sinoev_vin_decoder]` shortcode or the **SinoEV VIN Decoder** Gutenberg block.

Features:
* Instant offline WMI manufacturer decode covering 46 China-built codes, model year, and ISO 3779 check digit validation.
* Automatic normalization for Cyrillic lookalike characters and suggested repairs for forbidden I, O, Q mistakes or visual typos.
* Independent MIIT H-prefix detection routed clearly to manual pre-check guidance.
* Optional 1-click free factory pre-check via your WordPress server proxy (with 24-hour transient caching) displaying model, powertrain, battery kWh, CLTC range, cell maker, SAMR batch recall status, and China compulsory insurance presence.
* Built-in 6-language interface: English, Ukrainian, Russian, Arabic (RTL), Polish, and German, with Light and Dark themes.
* Credit link ("Powered by SinoEV VIN") is disabled by default and can be toggled in Settings.

== External Services ==

This plugin connects to the SinoEV VIN pre-check API (`https://www.sinoev.net/api/vin/check`) **only** when a visitor enters a valid 17-character China L-prefix VIN and clicks the **Free Check** button.

* Data sent: the requested 17-character VIN and the widget display language (`en`, `de`, `ar`, `ru`, `pl`, or `uk`). No visitor cookies, user emails, or WordPress account data are sent.
* Proxying and caching: requests run server-side through your WordPress REST endpoint (`/wp-json/sinoev-vin/v1/check`) and eligible responses are cached locally as WordPress transients for 24 hours.
* Terms of Service: https://www.sinoev.net/vin/en/policies/terms
* Privacy Policy: https://www.sinoev.net/vin/en/policies/privacy

== Installation ==

1. Upload the `sinoev-china-ev-vin-decoder` folder to `/wp-content/plugins/` or install the zip file via Plugins > Add New > Upload Plugin.
2. Activate the plugin through the Plugins screen.
3. Optionally configure default language, theme, and credit link under Settings > SinoEV VIN.
4. Add `[sinoev_vin_decoder]` (or `[sinoev_vin_decoder lang="uk" theme="dark"]`) to any page, or insert the **SinoEV VIN Decoder** block in the editor.

== Frequently Asked Questions ==

= Does this plugin make external requests on page load? =
No. Decoding the WMI manufacturer, model year, and ISO 3779 check digit runs 100% locally in the browser. An API request is made only when a visitor explicitly clicks Free Check.

= Does it show any backlink by default? =
No. The optional "Powered by SinoEV VIN" link is turned off by default in Settings > SinoEV VIN.

= What vehicles are supported? =
All 17-character China-built L-prefix electric, hybrid, and passenger vehicles. Independent MIIT H-prefix codes are flagged for manual verification via support@sinoev.net.

== Screenshots ==

1. Embedded light-theme decoder widget showing offline decode and live factory pre-check.
2. Gutenberg block settings with 6 languages (including Arabic RTL) and dark theme.

== Changelog ==

= 1.0.0 =
* Initial release with shortcode, Gutenberg block, offline WMI/ISO 3779 decoder, server-side REST proxy with 24-hour transient cache, 6 languages (including Arabic RTL), and Light/Dark themes.
