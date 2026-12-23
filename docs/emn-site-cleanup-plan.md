# EMN Site Total Cleanup Plan

Site: https://evangelismmobilizationnetwork.org (WordPress)
Authorized by Chris 2026-12-15: total cleanup first, then re-score. Donation setup follows after the re-score.

## Safety first
1. Full backup before any change (UpdraftPlus free backup to local storage + download; or host backup if available). Verify backup completed.
2. Prefer trash + redirects over hard deletion so anything can be restored.
3. Work in this order: structure → links → content → mobile/accessibility → verification.

## 1. Remove the parallel template site
Redirect map (301):
- /divine-grace-about-us/ → /about/
- /divine-grace-services/ → /resources/ (or a new real Services page if EMN wants one)
- /divine-grace-blog/ → /blog/
- /divine-grace-contact/ → /contact/
- /divine-grace-gallery/ → /gallery/
- /divine-grace-service-single/ → keep only if rebuilt as a real service page; otherwise redirect to /resources/

Actions:
- Move template pages to Trash, add 301 redirects (Redirection plugin, free).
- Repoint every footer link to the clean pages; remove fake U.S. address, duplicated fake email/phone, Brooklyn gym map, template pastor cards.
- Fix the service-page breadcrumb that links to demo.templately.com.
- Set one consistent contact block everywhere: info@evangelismmobilizationnetwork.org, +1 (416) 605-9959, North York, Toronto (street address only if EMN confirms one to publish).

## 2. Fix dead links and conversion paths
- "Get Involved" (#) → real page or section (volunteer/visit/partner) — create a simple Get Involved page if none exists.
- Footer Help/FAQ, Help desk, Partners, Donors (#) → point to real pages or remove.
- Social links: keep Facebook (real); add real YouTube/X/Instagram only if EMN provides them; otherwise remove dead icons.
- Header: add Donate button slot (link target added when donation route is chosen; until then link to /donate/ placeholder page with Interac/contact giving info only if EMN approves).

## 3. Repair content systems
- Blog: fix /blog/ showing "No posts found!" (check Reading settings/posts page assignment, theme blog template, and post status); confirm homepage posts appear on /blog/.
- Remove/replace the lorem-ipsum excerpt under "Spirituality As A New Convert" with a real excerpt.
- Remove the duplicate "Why Do We Need To Keep Our Churches Clean?" post (keep the clean one; redirect the duplicate URL).
- Replace the May 17, 2025 "Upcoming Events" item with current events or an honest "No upcoming events — check back soon" state.
- Fix typos: "Preach the world of God" → "word"; lowercase "bible" → "Bible"; remove "Get Derections" with the template contact page.
- Service page: add venue address, what-to-expect, parking/children/accessibility info if EMN provides; remove "pre-book a seat" claim unless a booking link exists.

## 4. Mobile and accessibility
- Fix hero subheading overflow/clipping at phone width (responsive font size / wrapping).
- Fix long email overflow on /contact/ (word-break).
- Fix About "View All" overlap (removed with template page; verify clean About page).
- Darken low-contrast light-grey body text and coral-on-teal headings to meet contrast.
- One H1 per page; fix H1 → H6 jumps.
- Replace filename alt text ("WhatsApp Image 2026-03-09...") with descriptive alt text; logo alt → "Evangelism Mobilization Network".
- Gallery: remove duplicated carousel/video blocks; check videos play (buffering at 0:00 observed); compress or lazy-load heavy media.

## 5. Trust content
- About: feature real leadership (Paul Oha, Visionary, as named on Resources) with real photos if EMN provides.
- Add privacy policy page; add charity-status line only as confirmed by EMN (no receipt promises unless CRA-registered).
- Add testimonials/partners only with real content from EMN.

## Verification (re-score evidence)
Revisit live: homepage, /about/, /blog/, /contact/, /gallery/, /resources/, service page, and every old /divine-grace-*/ URL (must 301 to clean pages). Confirm: no lorem ipsum, no dead # links in header/footer, blog lists posts, mobile hero not clipped, contact details consistent, no template titles in page titles. Then re-score with the same rubric (Design, Content, Trust, Usability/mobile, SEO, Donation readiness).
