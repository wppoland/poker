You are building a production-ready custom WordPress plugin. Follow WordPress Coding Standards (PHPCS, escaping/sanitisation, nonces, i18n placeholders ready). Add concise English comments in code. Output all files as separate code blocks with file paths.

Plugin name: Most Viewed Articles
Text-domain: most-viewed-articles
Slug / folder: most-viewed-articles
Namespace (PHP): WPP\MostViewed
Author header (exactly):
```
/*
Author: WPPoland
Author URI: https://www.wppoland.com/
*/
```
Functional Requirements

Provide a Widget (classic WP_Widget) named “Most Viewed Articles” with a tabbed interface:

Tabs: “This Week” (default active) and “This Month”.

Clicking a tab updates the list without page reload (AJAX/REST).

Each tab lists Top 10 most viewed standard posts (post) in a rolling window:

Week = last 7 full days (including today).

Month = last 30 full days (including today).

Output: title, ranking number, and post link, one per line in a simple column layout. Include basic, non-blocking CSS.

Counting views must be cache-safe:

Assume full page cache (e.g., WP Rocket).

Do not rely on PHP executing on every page view.

Implement a client-side script that fires a REST API request to record a view when a single post page is visited.

Count views only for post post type.

Reduce double counting:

Register max 1 view per post per hour per IP.

Do not store raw IPs. Store a HMAC-SHA256 hash of the IP using wp_salt() (or AUTH_SALT) + a time bucket (YYYYMMDDHH).

Respect proxies: use $_SERVER['REMOTE_ADDR'] only; no external libs.

Data model:

On activation, create a custom table {$wpdb->prefix}mva_views:

id (BIGINT, PK, AI)

post_id (BIGINT, indexed)

view_date (DATE, indexed)

views (INT UNSIGNED, default 0)

Another table {$wpdb->prefix}mva_iplocks:

id (BIGINT, PK, AI)

post_id (BIGINT, indexed)

ip_hash (CHAR(64), indexed)

hour_bucket (CHAR(10), indexed) // format: YYYYMMDDHH

created_at (DATETIME)

For each valid view:

Upsert (insert/update) mva_views row for post_id + view_date = CURDATE() incrementing views.

Insert a lock row into mva_iplocks. Use unique composite index on (post_id, ip_hash, hour_bucket) to avoid duplicates.

Add a daily WP-Cron task to purge:

mva_views rows older than 35 days,

mva_iplocks rows older than 48 hours.

Fetching Top Lists:

Provide a REST endpoint:

GET /wp-json/most-viewed/v1/top?window=7|30

Returns top 10 post items aggregated by summing views in the last N days (7 or 30).

Return fields: rank, post_id, title, permalink.

The Widget’s JS calls this endpoint on tab switch and renders the list.

Security & Performance:

Use nonces for the view recording endpoint (deliver a nonce via localised script).

Rate-limit server work: if lock exists (unique constraint), skip further processing.

Use prepared statements and $wpdb methods.

Escape all output in the widget template.

Load scripts only when:

On singular post pages for the view counter.

When the widget is rendered for the top lists UI.

Keep CSS/JS minimal, async/deferred where appropriate to protect Core Web Vitals.

README:

Installation, activation, DB creation, how counting works (cache-safe REST call), privacy note on IP hashing, cron, and how to add the widget.

Include WP-CLI examples to activate the plugin and to run the cleanup event manually.

File structure to generate
most-viewed-articles/
├─ most-viewed-articles.php
├─ readme.txt
├─ includes/
│  ├─ class-activator.php
│  ├─ class-deactivator.php
│  ├─ class-plugin.php
│  ├─ class-rest.php
│  ├─ class-view-recorder.php
│  ├─ class-top-service.php
│  ├─ class-widget.php
│  └─ helpers.php
├─ assets/
│  ├─ css/widget.css
│  ├─ js/widget.js        // tabs + fetch top lists
│  └─ js/view-counter.js  // fires REST to record view on single post

Implementation details

most-viewed-articles.php

Plugin header (with the given Author block), autoload includes, WPP\MostViewed\Plugin::init() hooks.

includes/class-activator.php

On register_activation_hook: create tables with proper charset/collation via dbDelta.

Create indexes:

mva_views index on (post_id, view_date)

mva_iplocks unique composite index (post_id, ip_hash, hour_bucket)

Schedule a daily cron event: mva_daily_cleanup.

includes/class-deactivator.php

Clear scheduled events (do not drop tables).

includes/class-plugin.php

Register scripts and styles, enqueue conditionally:

view-counter.js on is_singular('post')

widget.js and widget.css only when widget renders.

Localise data: REST URL, nonce, window defaults.

includes/class-rest.php

Register namespace most-viewed/v1.

Endpoint POST /record with nonce check: body = { post_id }.

Validate post_id is post type and publish.

Build ip_hash = hash_hmac('sha256', $ip, wp_salt('auth')).

Build hour_bucket = gmdate('YmdH').

Try to insert lock; if duplicate, return early.

Upsert into mva_views (insert on duplicate key update views = views + 1).

Endpoint GET /top?window=7|30 returning aggregated top 10.

includes/class-view-recorder.php

Low-level DB helpers for locks and upserts using $wpdb->query() with prepared statements.

Helper to ensure DATE(view_date) aggregation queries are efficient.

includes/class-top-service.php

Query sum of views grouped by post_id where view_date >= CURDATE() - INTERVAL N DAY.

Return array with post_id, title, permalink, computed rank.

includes/class-widget.php

Extends WP_Widget.

Frontend renders:

Tabs markup (Week/Month), default active Week.

Empty list container → filled by widget.js through REST call.

Admin form (optional): title override.

Escape all output.

assets/js/view-counter.js

On DOM ready for singular post pages, POST to /record with post_id, using nonce from wp_localize_script.

Use navigator.sendBeacon if available; fallback to fetch().

assets/js/widget.js

Add click handlers for tabs, fetch /top?window=7 or 30.

Render list with rank numbers and links.

Minimal error handling (retry once, then show friendly message).

assets/css/widget.css

Basic, modern, accessible styles for tabs and a vertical list (one item per line).

Avoid heavy fonts, keep CLS low.

readme.txt

Clear install steps, cron note, privacy/IP hashing explanation, and WP-CLI examples:

wp plugin activate most-viewed-articles

wp cron event run mva_daily_cleanup

Deliverables

Provide each file as a separate code block with the exact path shown above, ready to be saved.

Ensure PHP files start with <?php (no closing ?>).

Ensure nonces and escaping are implemented.

Ensure DB creation is idempotent and uses dbDelta.

Ensure text strings are wrapped in translation functions with text-domain most-viewed-articles.