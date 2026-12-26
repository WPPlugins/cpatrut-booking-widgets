=== Cpatrut Booking Widgets ===
Contributors: cpatrut
Tags: booking, appointments, calendar, scheduling, reservations
Requires at least: 6.1
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Cpatrut Booking Widgets adds booking, availability, reviews and a floating Book now button. Requires a free account on pointr.org.

== Description ==

Cpatrut Booking Widgets adds a booking page and calendar to your WordPress site for small businesses: salons, therapists, coaches, trades, studios and clinics. The widgets are loaded from pointr.org.

* **Booking block** – add "Cpatrut Booking Widgets" in the block editor and pick what to show.
* **Shortcode** – `[cpatrut_booking]` works in Elementor, Divi, WPBakery and the classic editor.
* **Floating "Book now" button** – opens your booking in a popup on every page. Choose its text, colour and corner.
* **Six widgets** – booking, services + availability, live availability, full calendar, reviews and a mini business card.
* **Speaks your customers' language** – English, German, French, Italian, Spanish, Brazilian Portuguese and Romanian. Follows your site language automatically, including WPML and Polylang.
* **Customers book as guests** – no account or password needed.
* **Loaded from pointr.org** – the widgets are served by pointr.org, so booking-service updates appear without a plugin update.

Requires a free account on pointr.org. [Create one at pointr.org](https://pointr.org).

= Shortcode =

`[cpatrut_booking]` – booking widget for the business in your settings.

Options:

* `widget` – `booking` (default), `services-availability`, `availability`, `calendar`, `reviews`, `business-card`
* `locale` – `en`, `de`, `fr`, `it`, `es`, `pt`, `ro` (default: your setting)
* `height` – height in pixels (default: recommended for the widget)
* `align` – `left`, `center` (default), `right`
* `slug` – show a different business on pointr.org

Example: `[cpatrut_booking widget="reviews" locale="fr"]`

= For developers =

* `cpatrut_bw_show_button` filter – hide the floating button on some pages.
* `cpatrut_bw_widget_url` filter – change the widget URL (e.g. add UTM parameters).
* `cpatrut_bw_base_url` filter or `CPATRUT_BW_BASE_URL` constant – point at another server. The default is https://pointr.org.

== External services ==

This plugin embeds widgets from pointr.org (https://pointr.org) in iframes. Cpatrut Booking Widgets does not include the booking application. The visitor's browser loads it from pointr.org.

What is sent: the business slug and the locale are part of the iframe URL (`https://pointr.org/{locale}/widget/{type}/{slug}`), together with the widget type. The visitor's browser then loads that page from pointr.org. pointr.org receives the request, including the usual connection data (IP address, browser, and the address of the page that embeds the widget). When a visitor books, the details they type into the widget (name, email, phone and chosen time) are submitted to pointr.org so the booking can be confirmed. The plugin does not send WordPress account data to pointr.org.

When: an iframe is loaded when a visitor views a page that contains the Cpatrut Booking Widgets block or the `[cpatrut_booking]` shortcode. When the floating button is enabled, the button is shown on the page and the iframe is loaded from pointr.org when the visitor opens the popup. On the settings screen, a preview iframe is loaded from pointr.org after a booking link has been saved.

pointr.org is the booking service this plugin connects to. It is operated by the plugin author.

* Terms of service: https://pointr.org/en/terms
* Privacy policy: https://pointr.org/en/terms/privacy-policy

The plugin itself stores no visitor data in WordPress and sets no cookies.

== Installation ==

1. Install and activate the plugin.
2. Go to **Settings → Cpatrut Booking Widgets** and paste your booking link from pointr.org → My business → Widgets.
3. Add the "Cpatrut Booking Widgets" block to a page, use `[cpatrut_booking]`, or turn on the floating button.

== Frequently Asked Questions ==

= Is it free? =

Yes. The plugin is free and requires a free account on pointr.org.

= Do my customers need an account? =

No. They enter their name, email and phone and get a confirmation email with a link to manage the booking.

= The widget is cut off =

Set a larger height in the block settings or with `height="900"` in the shortcode. Some page builders set `overflow: hidden` on sections; turn that off for the section with the widget.

= The widget doesn't appear =

Some security plugins remove iframes. Allow iframes from pointr.org. If you use a caching plugin, clear its cache after changing the settings.

== Screenshots ==

1. Booking widget on a page.
2. Floating "Book now" button and popup.
3. Block settings in the editor.
4. Plugin settings with live preview.

== Changelog ==

= 1.1.6 =
* Renamed the plugin to Cpatrut Booking Widgets. The shortcode is now `[cpatrut_booking]`; the block, text domain and settings use the new name.

= 1.1.5 =
* Renamed the plugin.

= 1.1.4 =
* Removed a comparative claim from the description.
* Plugin URI now points at the WordPress install guide.

= 1.1.2 =
* Translations are loaded by WordPress.org. Removed the manual text-domain loader.

= 1.1.1 =
* Text domain now matches the plugin slug.

= 1.1.0 =
* Added Brazilian Portuguese (pt) widget language; pt_BR sites are detected automatically.

= 1.0.0 =
* First release: block, shortcode, floating button, six widgets, six languages.
