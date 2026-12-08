=== Tamasino – Floating Contact & Chat Buttons ===
Contributors: davoodinia
Tags: whatsapp, telegram, floating button, contact, bale
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Floating contact buttons for WhatsApp, Telegram, Bale, Eitaa, Rubika and more — one click takes visitors straight into a chat with your support team.

== Description ==

Tamasino adds professional floating contact buttons to your WordPress site. For every messenger you activate, a round button in that messenger's official colour appears on your site; when several channels are active, the buttons stack neatly on top of each other. A visitor clicks a button and lands directly in a chat with you inside that app — no forms, no built-in chat system, no friction.

Unlike most floating-button plugins, Tamasino was built for Iranian websites as well as international ones.

**Supported channels**

* WhatsApp
* Telegram
* Bale (بله)
* Eitaa (ایتا)
* Rubika (روبیکا)
* Soroush Plus (سروش‌پلاس)
* Instagram
* Phone call, SMS and email

**Features**

* A dedicated, professional admin panel with a live preview
* Drag & drop ordering of the channel buttons
* Position (top/bottom, left/right), size, spacing, circle or rounded-square shape
* Channel name labels: on hover, always visible, or hidden
* Greeting bubble with adjustable delay, plus an "Online support" label
* Pre-filled message for WhatsApp, SMS and email — on WooCommerce product pages the product name and link are added automatically
* Working hours with a custom outside-hours message
* Separate visibility for mobile and desktop, and per-page exclusions
* Click statistics per channel, stored only in your own database — nothing is ever sent to external servers
* Fully translatable; ships with a complete Persian (fa_IR) translation and RTL support
* Lightweight: no external requests, no jQuery on the front end, works on PHP 7.4 to 8.x and on older shared hosting

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install it through the WordPress plugins screen.
2. Activate the plugin through the "Plugins" screen in WordPress.
3. Open the "Tamasino" menu in your dashboard, enter the ID or number of each messenger, and save.

== Frequently Asked Questions ==

= Does Tamasino slow down my site? =
No. It loads one small CSS and one small JavaScript file, uses inline SVG icons, and makes no external requests.

= Do I need an account or API key for the messengers? =
No. Tamasino simply links to your public messenger profile or chat link, so there is nothing to connect and no API keys.

= Is any visitor data collected? =
Only anonymous click counts per channel, stored in your own WordPress database. Nothing is sent to the developer or any third party.

= Does it work with WooCommerce? =
Yes. On product pages, the product name and link can be added automatically to the pre-filled WhatsApp/SMS/email message.

== Screenshots ==

1. Floating buttons on the front end, stacked with official channel colours.
2. The Tamasino admin panel — channels with drag & drop ordering and a live preview.
3. Design settings: position, shape, size and labels.

== Changelog ==

= 1.0.2 =
* Custom channel icons: drop an SVG named after the channel (e.g. bale.svg, rubika.svg) into assets/icon/ and the floating button uses your image instead of the built-in glyph.
* Real brand glyphs for Bale, Eitaa, Rubika and Soroush Plus are bundled in assets/icon/.
* iGap removed.

= 1.0.1 =
* Review fixes: admin assets now load on the plugin screen, front-end configuration moved to wp_localize_script, nonce check added to the click-tracking endpoint, and bundled translation files removed in favour of translate.wordpress.org.

= 1.0.0 =
* First release: stacked floating contact buttons for WhatsApp, Telegram, Bale, Eitaa, Rubika, Soroush Plus, Instagram, phone, SMS and email.
* Professional admin panel with live preview, drag & drop channel ordering and click statistics.
* Greeting bubble, pre-filled messages, WooCommerce product message, working hours and per-page exclusions.
* Fully translatable; complete Persian (fa_IR) translation and RTL support included.

