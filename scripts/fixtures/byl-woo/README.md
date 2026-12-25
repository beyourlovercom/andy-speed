# Synthetic WooCommerce transaction/attribution fixture helpers

These three scripts are only for a fresh private fixture, not a real
website. They are not bundled in the plugin and not run in default CI.
Copy them into a private fixture root containing `wordpress/` with
WP 7.2, Woo 11.3.2 and Andy Speed candidate; configure a new dedicated
socket-only MySQL database named `andy_speed_fixture`, synthetic
minimal theme slug shoptimizer-child-theme, home URL used by LOCAL
scope, disable external HTTP/email/webhooks/order creation/cron. No
production database, keys, settings exports, or real account data.

Populate a simple price40 product stock20, variable product Small25
and Large30 each stock5, fixed-cart coupon fixture10, US:CA
10% tax incl shipping, flat-rate 5, checkout/cart pages, USD.
Store the synthetic IDs in the fixture setting andy_speed_fixture_seed
as the evidence's field names indicate (product, variable, variations,
coupon, shipping_method, tax_rate, front). These helpers reject another
DB name. Run test-commerce.php off/on/kill separately. Actual payment
processing is forbidden by the mock gateway; process_checkout is never
called.

For attribution, render-attribution.php off/on/kill yes/no creates six
test HTML documents in the private fixture root. Run
test-attribution-browser.mjs there using Node with WebSocket support
and isolated headless Chrome. Browser DNS denied, exact document and
two local Woo static scripts fulfilled, all other requests blocked.
Test reports API/cookie/dedup behavior plus hidden-field consistency
without claiming production consent behavior.

Inspect the structured evidence; no raw WordPress DB or plugin code
is distributed with these helpers. Shut down only the dedicated
fixture DB after tests.
