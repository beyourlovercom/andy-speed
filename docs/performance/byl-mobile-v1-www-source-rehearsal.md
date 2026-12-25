# WWW source rehearsal (2026-12-25)
Owner downloaded three source-only files at 13:51 CST; actual current public HTML corroborates the first and third carousel banners and all three nominated offscreen images. This is a private LOCAL render of that source with LOCAL runtime, not a release or full WWW runtime acceptance.

| Source | Bytes | SHA-256 |
|---|---:|---|
| front-page.php | 39383 | 3a6ce834dbaa63077a5690b3e620da111e249b401e88025e378b6963750d7ba9 |
| header.php | 450 | 8d97494efe9feaa5e0110d7d872421762616477db586c048b7e90f5c2b5dfcc7 |
| functions.php (downloaded as functions (4).php) | 144586 | b1c3dd343d66df6da57685438a3876a2250d98deead2323acb0fdddd024566c8 |
| Candidate private front-page.php | 40758 | 96723d0b3dccc6e82a825c2170804a9e7fe59a7426dd7540ba38dffd90d16c6e |

- Source lines 33–34 first slide mobile/home-banner17, 49–50 third mobile/home-banner15; 125/143/345 nominated RUGOS/MINAKA/Creator images eager/high. The public WWW preloads still target banner15 instead of banner17.
- header.php delegates to template-parts/header/header-post and header-global. The real WWW header-global source, logo hook/metadata and precise Rocket LCP ownership remain unverified. functions source contains home-swiper enqueue but no matching preload/custom-logo code. Yesterday's functions download is hash-identical.
- The public index.css matches Local SHA-256 7de8d906fcccb3006afd37838a5d223fca12971a8b41f69c22f54a0b2873863c. Public home-swiper.js direct read returned HTTP 445; no retry or bypass, JS parity unverified.
- The adapter builder refuses changed input hashes, same-path output, or overwriting existing output. It generates only a separate candidate; full downloaded PHP is not included in this repo. The tested candidate modifies five hunks (one source handoff before get_header, first hero source, three named image attributes). The source and candidate hashes were verified again on the Local host; PHP lint and exact rebuild passed. Wrong source rejection passed.
- LOCAL PHP renders (all exit 0) use the actual existing WP and Woo plugins and authenticated private execution outside public webroot without enabling persistent settings. Resource-tag multisets against original template:

| Mode | Tags | Removed | Added | high img attributes |
|---|---:|---:|---:|---:|
| Original/OFF/KILL | 273 | 0 | 0 | 18 |
| Offscreen | 273 | 3 | 3 | 15 |
| Preload | 275 | 0 | 2 | 18 |
| Logo | 273 | 1 | 1 | 17 |
| All | 275 | 4 | 6 | 14 |

Offscreen touches only exact three images; all change to lazy/low. Preload adds two mutually exclusive media links to banner17. Logo changes only the one existing custom-logo. No secondary carousel slide is changed: eager/high for slide 2/3 remains an explicit outstanding decision; do not infer a safe or faster transition from this patch.
- Browser smoke (3 isolated mobile loads, all completed, zero failed allowed resources): candidate ALL native carousel 1→2, all three target images loaded after scrolling, search/cart controls present; logo selected the 300×51 asset; baseline/KILL kept original. Smoke timing is not used for benchmark because it overlapped a measurement process.
- A/B/R benchmark completed: 45 valid runs; five overlapping mobile cases excluded and replaced by a separately completed five-case repeat. No source or option is deployed to WWW or public LOCAL from this rehearsal.
- The existing plugin deliberately blocks preloads if Rocket/another owner is active; do not enable this feature in WWW without separately validating root cause, cache ownership and the invalidation procedure. No cache flush or change to Rocket configuration has been performed.
- Existing Woo 11.3.2 synthetic commerce test remains separate, 129/129 assertions across OFF/ON/KILL; live Woo/Andy Commerce/payment/currency/GTM/affiliate consent behavior remains unverified. Production NO-GO pending exact source dependency and runtime verification.

## Final isolated A/B/R results

Three runs per mode and environment. Median LCP (s) / transferred MB:

| Condition | OFF | Three images | Preload | Logo | KILL |
|---|---|---|---|---|---|
| Mobile | 1.844 / 6.546 | 1.600 / 5.867 | 1.884 / 6.546 | 1.820 / 6.474 | 1.804 / 6.542 |
| Weak mobile | 6.124 / 6.543 | 2.704 / 5.867 | 6.312 / 6.544 | 5.728 / 6.474 | 3.336 / 6.542 |
| Desktop | 1.416 / 5.843 | 1.392 / 5.168 | 1.528 / 5.922 | 1.364 / 5.774 | 1.448 / 5.922 |

All 45 valid runs completed, zero failed allowed static resources and Fetch-interception failures; all LCP observations were the correct viewport version of banner17 and every run issued exactly one matching hero request. PRELOAD matches exactly one media link per tested viewport. Swiper loop clones mean the first DOM IMG after initialization can be banner15; it is not the measured LCP. All modes had one isolated browser promise rejection, including baseline/KILL. Two additional isolated OFF/ALL diagnostic runs reproduced the identical TypeError: Failed to fetch for the same nonce-bearing dynamic GET intentionally blocked by the test harness; line number shifted by two added preload links. The candidate does not remove this baseline limitation and the test does not claim complete live dynamic behavior. Explicitly blocked external/dynamic requests are intentional.

The most repeatable benefit is the three-image gate, saving about 0.675–0.678 MB (roughly 10% per run) and maintaining very low CLS. Large weak-network LCP change is not attributed causally because the KILL restoration median is also substantially faster than OFF; do not advertise a precise weak-network speedup. Logo saves roughly 69–72 KB and retains geometry. Preload showed no consistent incremental LCP gain in this runtime. Desktop does not show a meaningful LCP improvement.

## Rocket ownership and safe read-only handoff

Production plugin connector confirms WP Rocket 3.23.1 active, same installed version as Local (inactive). Fresh public HTML has two explicit data-rocket-preload tags targeting banner15 with mobile max-width 768px and desktop min-width 768.1px. Local source of same version confirms AboveTheFold Frontend Controller lines 61–103/275 builds these tags from DB row LCP JSON. Its Subscriber uses ATF data to affect lazy-load exclusions. This establishes the output owner, not the current stored homepage rows. A separate private render simulating the WP_ROCKET_VERSION ownership signal (without activating the plugin) verified PRELOAD results exactly match OFF's 273 resource tags, adding no image preload.

The two homepage row snapshots can be obtained read-only through phpMyAdmin or an already authorized WWW WP-CLI connection. Confirm actual prefix with SHOW TABLES LIKE '%wpr_above_the_fold'; then SELECT url,is_mobile,status,modified,lcp,viewport FROM actual_table WHERE url IN ('https://www.beyourlover.com/','https://beyourlover.com/','https://www.beyourlover.com','https://beyourlover.com') ORDER BY modified DESC; export only those homepage rows. Do not share database credentials or the full database. The actual header-global.php is the only additional source file needed initially for logo; read only referenced sub-files if required.

If separately authorized after baseline/backup, the official URL-only toolbar action is Clear Priority Elements of this URL while logged into the homepage. It affects that URL's stored critical images, fonts, preconnect and lazy rendering, not just LCP, so preflight/rollback evidence matters. See https://docs.wp-rocket.me/article/1317-preload-fonts and local same-version AdminBar.php:79, Controller.php:203–205. Do not use full-site Clear Priority Elements or direct DB deletes. Recheck freshly generated homepage hints and anonymous HTML before further rollout. No purge or settings change was performed.

Public LOCAL installed template and plugin hashes remain unchanged, persistent Andy Speed option absent. Existing draft only: no merge, production deploy, stable tag or plugin publication. Production NO-GO for remaining dependency/transaction verification; strongest candidate gates are three images and logo once the formal dependencies are accepted.
