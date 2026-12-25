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
