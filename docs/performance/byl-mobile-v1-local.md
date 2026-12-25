# BYL Mobile V1.0 - LOCAL engineering candidate (0.2.2-dev)

Status: LOCAL engineering verification, not a release. Main/tag v0.2.1 was
ba1e2d7a30bed7eed07c302d1e5e6912db8e6436. PairDoll draft #5 excluded.
The v0.2.1 signed Stable workflow and immutable ZIP source are unchanged.
No WWW write, CDN change, global caching, CSS/JS bundling, plugin upgrades,
review mutation, transaction, customer communication, or release publication.

## S0: evidence and parity boundary (2026-12-25)

LOCAL actual SSH/WordPress: Shoptimizer Child 092003, WordPress home page
ID 3, active Woo 11.2.1/CusRev 5.124.0/Andy Commerce 1.0.14/Core 2.3.8.
WP Rocket 3.23.1 and YayCurrency Pro 3.3.5 inactive. LOCAL safety plugin
blocks mail, external WordPress HTTP, payments and webhooks. Public
anonymous response is Coming Soon (200, 70,350 bytes); this protection was
not changed. Private PHP source rendering uses the same installed WP and
template with a synthetic anonymous GET context, not a public browser
access bypass and not actual server TTFB. No live checkout or submissions.

Actual LOCAL front-page.php is a single Black Friday picture, not the
WWW seasonal carousel. Original SHA256:
7faffa6a1904d202e30d658d45e09810560ca614948fbcd1d4ec71455da250da.
Only existing Minaka and Creator img slots match the audited source;
Rugos is absent from this LOCAL template.

A fresh read-only WWW public HTML check from the LOCAL host confirms
Rugos /2026/11/28093759/rugos.jpg, Minaka, Creator all eager/high.
First WWW carousel asset is banner17 while two image preloads target
banner15. This is public output evidence, **not** production PHP source
verification. The installed inactive LOCAL WP Rocket 3.23.1
AboveTheFold/Frontend/Controller.php uses a database row's LCP JSON to
generate data-rocket-preload tags and sets fetchpriority only if absent.
That is a plausible stale source, not proof of the WWW row. WWW source,
Rocket owner/row refresh and active caching must be verified separately;
no extra preloads are added while another owner is active.

WWW Woo 11.3.2/CusRev 5.130.0/Core 2.3.15 and active WP Rocket/currency
set from the independent audit. Production parity and first-carousel
preload repair remain UNVERIFIED. Do not change LOCAL versions to force
a match or disable site protection for benchmarking.

## S1: behavior and safety

Three new opt-in switches are false by default. Only Safe mode with
Emergency OFF cleared, exact LOCAL hostname and Shoptimizer Child,
anonymous GET, known public home/product/category/shop context, and no
query strings, POST, login, checkout/cart/account/transaction route,
REST/AJAX/cron/feed/preview or Woo session/cookie/cart items can change
images. New features do not operate in Advanced mode. Production
hostname is deliberately excluded even if options are enabled.
Prior CSS adapter, newsletter and analytics switches remain OFF and are
not enabled for BYL work. No general tag rewriting or output buffering.
The optional hooks apply only to explicit homepage slots, same-source
hero data and WordPress custom-logo output.

## S2: front-page optional adapter

adapters/byl-local-front-page.py takes the exact original file as input,
verifies its SHA-256, refuses drift and creates a separate candidate.
It does not install or overwrite input. Candidate SHA256:
4755aa8bf4808e3628fe3fd447e57ab07af472a0fbba4dd4f9b2425c98039021.

- Two LOCAL offscreen img tags change only eager/high to lazy/low. URL,
  dimensions, alt, source variants and markup remain. No JS gate.
- A third optional Rugos source was confirmed in WWW public HTML and
  tested as a named source slot; no LOCAL adapter calls it. The existing
  WWW template must be acquired and checked before integrating that slot.
- The single LOCAL first picture sources are taken from one template
  variable for both the image and two mutually exclusive breakpoints in
  the WP native preload resource API. No other owner or image preload is
  replaced. WP Rocket active, conflicting preload or unexpected shape
  fails closed. WWW carousel mismatch does not get a speculative fix.
- OFF, plugin absent and emergency OFF generate the original resource tags.

## S3: logo and optional images

Only verified original custom-logo family (2560x433) from real WordPress
attachment metadata, 300x51 and 441x75 candidates, sizes 130px mobile /
220px desktop. Retain original src, width/height, alt/link and CSS shape.
No product gallery/variant/review images are touched. Local category and
Clock detail image additional optimization is deferred: no verified parity
or source/benefit for a minimal separate change.

## S4: evidence before browser measurements

Actual LOCAL candidate assembled, linted and installed; plugin active,
persistent settings Audit + Emergency OFF, old and new switches false.
Only front-page.php replaced via exact SHA and private backup; functions.php
and four existing review file SHA256 values identical. Public Coming Soon
still 200/70,350 bytes.

Private real PHP rendered HTML: original, plugin-off, adapter-off and kill
all have 237 exact resource tags (img/source/link/script), equal attributes
and order. Independent change scope:
- offscreen: exactly 2 img loading/fetchpriority changes.
- preload: exactly 2 additional media-specific image preload tags; all
  existing resource tags exactly unchanged.
- logo: exactly 1 img source-selection change, original src retained.
- combined high-priority img count 15 -> 12; no script/style changes.
- cart/checkout/account 139/142/152 resource tags exactly unchanged
  between OFF and ALL, real WordPress scope false.
- category 181 resource tags: logo only.
- Clock 264 resources: original random related-product block changes 8
  images; excluding that block and custom logo, exact resources; script
  and style order identical. Product/add-to-cart/review controls and
  existing review gallery/filter/sort/form unchanged in the template.

Isolated browser smoke loaded OFF/ALL/KILL with zero static resource
errors; mobile logo selected 300x51 and displayed ~129 px vs 130 px
original; actual new-arrivals swiper 1 -> 2 and scroll-loaded both target
images. No stored user browser session or page protection changes.

Full browser protocol: fresh isolated Chrome contexts; snapshot document
only fulfilled by DevTools Fetch (no public-site access bypass).
GET only verified static local/CDN resources. Dynamic APIs, payment SDK,
third-party, writes, login, navigation and real submission blocked.
M mobile 390x844 DPR2, CPU4x, 10 Mbps/1 Mbps, 80ms; W 4 Mbps/1 Mbps,
150ms; D 1440x900 DPR1 no throttling. Three repeated blocks per environment:
A, each independent B (offscreen/preload/logo), and R emergency OFF.
A/R are shared controls within each block, not contemporaneous real user
field measurements. TTFB of the fulfilled document is synthetic. LCP,
CLS and long-task TBT* observation measured after load +3s; TBT* is not
Lighthouse TBT or INP. Report actual selected LCP element and sample
dispersion; do not claim a Google PageSpeed score or production benefit.

## Rollback

1. Persistent state stays Audit / Emergency OFF (or switch an individual
   gate OFF). New requests return original resource tags; a separate
   previously cached copy is never purged automatically.
2. If an adapter rollback is needed, verify current candidate SHA and
   restore the exact private original front-page.php (original SHA above)
   atomically, preserving permissions. Never overwrite drift or other
   review/theme changes. Plugin remains harmless with gates off.
3. If plugin rollback needed, deactivate only Andy Speed. Since it was
   absent at baseline, its installed candidate directory can be removed
   from LOCAL only after confirming exact candidate and private archive.
4. Verify render, public protection, and four untouched review hashes.
   Never change public production, existing payments, plugins or CDN.

Production deployment remains NO-GO. Requires same-source WWW adapter
review, scoped existing preload ownership, LOCAL/WWW version parity or
a safe equivalent staging environment, full transaction/attribution
regression and separate explicit owner release approval.

## Completed measurement results (45/45 valid)

Each cell is the median of three raw runs, seconds; A = original OFF,
B1 = two LOCAL image slots, B2 = same-source preload, B3 = logo,
R = emergency OFF. Raw samples and all other metrics in
[local evidence](byl-mobile-v1-local-evidence.json).

| Network | A | B1 | B2 | B3 | R |
| --- | ---: | ---: | ---: | ---: | ---: |
| Mobile | 4.104 | 3.020 | 4.036 | 3.948 | 4.004 |
| Weak mobile | 12.340 | 4.112 | 12.248 | 8.828 | 6.092 |
| Desktop | 1.504 | 1.472 | 1.408 | 1.400 | 1.288 |

All 45 loaded the same true LOCAL first picture (mobile/desktop
breakpoint correct), no failed allowed static resources, exactly one
hero request per run. Preload ON matched exactly one breakpoint; other
modes matched zero. Native image and original logo fallback returned on
R. No image URL replacement for offscreen slots. Mobile/weak first
picture is 625 KB and differs from WWW's audited banner17.

Two-slot strategy: creator request deferred in all 9 B1 samples until
scroll; observed transfer medians 6.514 -> 5.839 MB (M),
6.512 -> 5.836 MB (W), 5.349 -> 4.674 MB (D). Minaka may still
download at native lazy threshold but gets lower priority. Mobile and
weak LCP medians lower than both A and R, **network variability is
substantial** (W A raw 12.352/9.884/12.340, R 6.092/6.060/6.296,
B1 4.112/4.072/8.884). Do not claim the entire A-to-B weak difference
as causal savings; R also changed substantially. Desktop LCP no
consistent speed gain. Recommend retaining B1 as leading local
candidate because byte and request evidence is repeatable.

Logo: all 9 B3 selected existing 300x51; measured mobile width
130->129px, desktop 225->224px; total transfer ~69KB lower; CLS
essentially unchanged. Recommend B3 as low-risk byte saving, not a
promised LCP gain. 441w remains DPR-dependent; full src retained.
Preload: structural pass, no duplicate download, but no repeatable LCP
benefit against both controls. Keep B2 OFF; WWW Rocket mismatch still
separate. All persistent settings remain default OFF.

Actual WordPress/Woo cart scope test: 10/10, including actual WC_Cart
instance, synthetic in-memory cart item without cookies, raw add query,
session cookie, exact attribute pass-through, and restoration of empty
cart in the same process. No cart action request, order, checkout
submission, price mutation or persistent settings write.

Final installed LOCAL SHA256:
- andy-speed.php: 0966ac6a187295a72d0fffec6aa1e9167ecd2e7e33973ba5ac7ddd5b2aa8e995
- includes/byl-images.php: ce9d3a74f8100fc3663d83f7e0fd79752bfd48617fa420f7cd55b14659cb6667
- front-page.php: 4755aa8bf4808e3628fe3fd447e57ab07af472a0fbba4dd4f9b2425c98039021
- original private backup: 7faffa6a1904d202e30d658d45e09810560ca614948fbcd1d4ec71455da250da

Recheck after final named Rugos source addition (unreferenced LOCAL)
passed original functions.php/four review file checksums, public
Coming Soon 200/70,350, exact default settings (no persistent option even
created), real private renders OFF 336,045B/high15, ALL 336,636B/high12,
KILL 336,045B/high15. Existing stable signing package exact old SHA
cce5f9755f7944e4ddbf0776ed87ec3b4d29721101da2d88cff2a0eb84aba9ae
reproduced without publishing or accessing production signing secrets.

### Browser regression result (11/11) and release boundary

After the 45 performance runs, 10 separate browser loads of real LOCAL
category, Clock, empty cart, checkout and account render snapshots
(OFF/ALL pairs) plus one no-JS homepage load all completed. No allowed
static resource failures. A/B DOM counts equal for each pair:
category 12 product cards, 12 total sort options across two selectors,
2 pagination controls, 12 add controls; Clock 11 product-gallery
elements, 7 review filter controls, 10 gallery DOM thumbnails
(includes duplicate/hidden elements, not ten unique visible photos),
4 review sort options, review/form controls. On both OFF and ALL actual
CusRev gallery modal opened and closed. JavaScript-disabled browser
loaded hero and both target images after scroll, verifying native
fallback. These are real browser/static-control checks, not a claim
about every dynamic endpoint.

Six business groups:
1. Homepage first frame, carousel slide and quick scroll PASS; search
   and cart entry controls exist. Subscription submission and live
   drawer data UNVERIFIED (blocked intentionally).
2. Category product cards/sort/pagination controls PASS; functional
   navigation/data changes and live add-to-cart UNVERIFIED.
3. Product gallery/price/add controls and other resource order PASS;
   variant/inventory/currency/attribution/add transaction UNVERIFIED.
4. Empty cart route and exact resource isolation PASS; actual Woo cart
   in-memory state guard PASS; full coupon, tax, shipping, session
   recalculation workflow UNVERIFIED.
5. Checkout route/scope/resource isolation PASS; no payment gateway
   displayed in this isolated empty-cart LOCAL check. Address, totals,
   payment SDK and attribution/consent order UNVERIFIED.
6. Review gallery native popup open/close PASS and existing filter,
   sort, form controls same. Real AJAX filter/pagination/vote/submission
   blocked by test design (no review data writes), dynamic behavior
   UNVERIFIED here. Existing V2.3.3 custom review files unchanged.

Total: 45 performance + 3 smoke + 11 regression = 59 Chrome loads,
59 PHP candidate assertions + original safety/contract tests and 10
real WordPress in-process cart guard assertions. All LOCAL persistent
switches remain OFF. S0 source parity and full business UAT are not
complete; no production claim. Next step only after authorized scope:
obtain exact WWW homepage source and owner of existing Rocket preload,
reconcile a safe staging environment and test full transaction/
attribution flows with synthetic data. Rehearse independently, then
seek release approval. Keep all CSS/JS changes excluded and do not
touch PairDoll.

## S4 extension: independent Woo 11.3.2 commerce and attribution (2026-12-25)

This is an additional real-runtime control test, not a WWW checkout test.
A fresh private MySQL 8.4 socket-only database was initialized, WordPress
7.2 and WooCommerce 11.3.2 program files copied from an already
authorized isolated fixture, and ONLY synthetic products, variation,
coupon, tax, shipping and address data created. No production database,
users, credentials, orders, live gateway or real analytics SDK copied.
A minimal synthetic theme uses the same scope slug, not the actual
Shoptimizer theme. Woo external HTTP/mail/webhooks/real orders blocked;
the only available gateway throws on process_payment. The isolated
database was stopped after tests; no live service touched.

[Structured evidence](byl-mobile-v1-isolated-commerce-evidence.json)
contains all three PHP runs and six browser runs, exact source/script
hashes, and no real customer data. The reproduction helpers under
scripts/fixtures/byl-woo are for the isolated fixture only.

### Actual Woo commerce result: 129/129 assertions, exact parity

Each OFF, ALL gates ON and KILL run passed 43 actual PHP runtime checks.
The three result objects (apart from mode label) match exactly:
- Real add, increase/reduce, remove/restore; actual variable product
  selected at 25 and stock limit 5 rejected excess quantity.
- Cart product subtotal 80.00, fixed coupon 10.00, flat shipping 5.00,
  product tax 7.00, shipping tax 0.50, total 82.50; repeated exact totals.
  Invalid coupon rejected, event count for valid coupon 1, no duplicate
  cart actions compared with baseline.
- Real Woo default currency USD; synthetic display currency hook EUR
  preserved. This is not actual YayCurrency conversion/rounding.
- Real checkout validation: 10 billing/9 shipping fields, valid
  synthetic address and shipping selected accepted; invalid email and
  missing country rejected. Only synthetic no-submit gateway present;
  validated twice without calling payment or order processing.
- Real Woo order attribution 16 fields, native element and
  sourcebuster-js -> wc-order-attribution dependency order preserved.
- All real cart/query contexts fail closed to original image attrs;
  no inventory decrement; zero orders by Woo API and legacy SQL.
  No checkout submission, payment or external network request.

### Actual native Woo attribution browser test: equivalent modes,
not fully correct consent behavior

Six fresh headless Chrome contexts, OFF/ON/KILL x consent initially
true/false. Fixture document and the two exact Woo 11.3.2 scripts
fulfilled from local files by DevTools; DNS denied and every other
request blocked; synthetic UTM source/medium/campaign only. All six
loaded in correct script order with 0 JS exceptions and 0 external HTTP.
Two native attribution groups deduplicated to one with 16 unique inputs;
API values and Sourcebuster cookies respect grant/revoke in every mode.
The three output objects for each initial-consent state are identical
apart from mode. However **existing baseline failure independently
reproduced**:
- Starting consent true, revoke tracking clears all seven synthetic
  Sourcebuster cookies and returns null API attribution; existing 16
  checkout hidden inputs retain previous values.
- Starting consent false, grant tracking fills API attribution and
  cookies but the 16 existing hidden inputs remain empty.
- The real upgraded custom element has an own `values` property and
  no own `_values` property in all six runs. The copied native JS
  initializes values before defining the custom element; constructor
  checks `_values`, leaving the own `values` property capable of
  shadowing its prototype setter. The behavior was observed in the
  synthetic fixture; production custom template/script timing may differ.

This is **not caused by Andy Speed** (original OFF has the same issue).
Do not infer that WWW has the issue without its actual checkout/consent
configuration and browser evidence. Do not fix or replace third-party
Woo source in this Speed project. Isolate a separate review of consent
transitions if reproduced on actual authorized staging. Native Woo
core transaction equivalence has improved substantially; full WWW
GTM4WP/AffiliateWP/consent manager, YayCurrency, Andy Commerce, real
gateway, custom Shoptimizer checkout and dynamic browser parity remain
UNVERIFIED. Production remains NO-GO.

### WWW source read-access boundary

Read-only WordPress connector confirms active Shoptimizer Child.
Homepage ID3 stored modified 2026-07-28 11:31 and stored body contains
09/10/05 banner references; it is not today's actual rendered 17/15
carousel. Connector metadata does not expose current PHP source.
Fresh public HTML confirmed actual first banner17 and two banner15
preloads, but does not prove the production template or Rocket row.
Known 007 Windows authorized WWW backup folders contain historical
functions.php (2026-12-12 final-readback hash
1576f1553e8dd84625444cac51745465af7ff8143fa41965207d8bb93a0ff60d),
not current front-page.php. Previous WWW SSH remains unverified, China
Mac unavailable, and 007 read-only browser list-tabs plan was denied.
No repeat authorization, bypass or guessed production SSH.

Next needed from Owner's authorized WWW file manager: source-only
front-page.php and any actual included hero/header/logo source, plus
narrow read-only WP Rocket homepage LCP/preload metadata identifying
banner15 and its owner (no full DB/config/account secrets). Only then
prepare exact branch adapter and separate isolated staging review.
All current LOCAL defaults stay OFF; draft PR only, no Stable release
or production deployment.
