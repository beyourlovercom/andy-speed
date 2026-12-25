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
- A/B/R benchmark on the owner-supplied template is running. One early block overlaps the smoke test and will be discarded and repeated in isolation. No source or option is deployed to WWW or public LOCAL from this rehearsal.
- The existing plugin deliberately blocks preloads if Rocket/another owner is active; do not enable this feature in WWW without separately validating root cause, cache ownership and the invalidation procedure. No cache flush or change to Rocket configuration has been performed.
- Existing Woo 11.3.2 synthetic commerce test remains separate, 129/129 assertions across OFF/ON/KILL; live Woo/Andy Commerce/payment/currency/GTM/affiliate consent behavior remains unverified. Production NO-GO pending exact source dependency and runtime verification.
