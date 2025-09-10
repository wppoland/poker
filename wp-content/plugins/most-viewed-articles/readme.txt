=== Most Viewed Articles ===
Contributors: wppoland
Tags: widget, popular posts, views
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPLv2 or later

Widget displaying most viewed articles with "This Week" and "This Month" tabs. Works with caching plugins.

== Description ==

Displays top 10 most viewed articles with tabbed interface. Tracks views via AJAX (cache-safe) with rate limiting (1 view per hour per IP).

= Features =

* Tabbed interface: "This Week" (7 days) and "This Month" (30 days)
* AJAX tab switching (no page reload)
* Top 10 articles per timeframe
* Works with WP Rocket, W3 Total Cache, etc.
* Rate limiting prevents double counting
* Widget, shortcode, and Gutenberg block

== Installation ==

1. Upload plugin to `/wp-content/plugins/most-viewed-articles/`
2. Activate through Plugins screen
3. Add widget via Appearance > Widgets

== Usage ==

= Widget =
Go to Appearance > Widgets, drag "Most Viewed Articles" to desired area.

= Shortcode =
`[most_viewed_articles]` or `[most_viewed_articles title="Popular Posts"]`

= Gutenberg Block =
Search for "Most Viewed Articles" in block editor.

== Troubleshooting ==

**No articles showing?** Visit some posts to generate view data first.

**Views not tracked?** Check JavaScript is enabled and you're on single post pages.

== Changelog ==

= 1.0.0 =
* Initial release
* Widget, shortcode, and block support
* AJAX tab switching
* View tracking with rate limiting
* Cache compatibility