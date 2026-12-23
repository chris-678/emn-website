# EMN Website Rebuild — UI/UX Design Brief

Prepared 2026-12-15 for Chris's approval before build. Client: Evangelism Mobilization Network (EMN), evangelismmobilizationnetwork.org. Current site verified at 5.2/10 after cleanup; this rebuild replaces the Elementor template site with a custom build.

## Design direction

**Feel:** warm, reverent, confident — a ministry that looks trustworthy enough to donate to. Generous whitespace, real photography of EMN outreach (no stock pastors), large readable type, one clear action per screen.

**Design system**
- Colours: Deep navy `#0F2A43` (primary), warm gold `#C9A227` (accent/CTA), soft cream `#FAF7F0` (background), slate text `#2B2B2B` on white; all text meets WCAG AA contrast (fixes the current pale-grey and dark-on-blue problems).
- Type: Fraunces or Playfair Display for headlines (warm, editorial), Inter for body/UI. Base 18px, line-height 1.6.
- Buttons: gold pill primary ("Donate", "Plan Your Visit"), navy outline secondary. Minimum 48px tap height on mobile.
- Imagery: EMN's real gallery/outreach photos, optimized WebP, descriptive alt text written at upload (dashboard prompts for it).
- Motion: subtle fade-up on scroll; no carousels that duplicate content; respect reduced-motion.

## Public site — sitemap and page UX

Global header: EMN logo left; nav — Home, About, Services, Events, Blog, Gallery, Contact; gold **Donate** button always visible (sticky on mobile). Footer: one consistent contact block (info@evangelismmobilizationnetwork.org, +1 (416) 605-9959, North York, Toronto), real social links only, privacy + charity-status links.

1. **Home** — Hero: "Mobilizing Hearts for Christ" + one-line mission + two CTAs (Plan Your Visit / Donate). Service strip (Sunday 10 AM, location, what to expect). "Who we are" intro with real photo. Upcoming events (auto from dashboard; honest empty state). Latest blog posts (real excerpts). Gallery teaser (6 photos, no duplication). Partner/donate band with impact line. Newsletter signup.
2. **About** — Story, vision/mission (existing copy, grammar-cleaned), real leadership (Paul Oha, Visionary + team EMN confirms), statement of faith, partner churches. One H1, clean hierarchy.
3. **Services** — Praise & Worship Service detail: time, venue, what to expect, children, parking, accessibility; "Plan Your Visit" form (name, phone/email, date, guests) that emails EMN and stores the entry in the dashboard.
4. **Events** — Cards from the dashboard (date, venue, image, register/RSVP link); past events auto-archive; empty state when none.
5. **Blog** — Clean listing + article template (real dates, ministry categories only, reading time, share buttons). Existing two posts migrated with bodies rewritten to match titles.
6. **Gallery** — Filterable grid (Outreach / Services / Youth / Media), lightbox, video embeds lazy-loaded; each item uploaded once from the dashboard (duplication impossible by design).
7. **Get Involved** — Three paths: Visit, Volunteer, Partner (give/pray). Volunteer form → dashboard inbox.
8. **Donate** — Zeffy embed (one-time/monthly, CAD amounts $10–$250 + custom, designations), Interac e-Transfer fallback, receipt wording per EMN's confirmed CRA status, FAQ (including Zeffy's optional contribution explained), thank-you state.
9. **Contact** — Form + map + consistent details; messages land in dashboard inbox and email.
10. **Privacy / Charity status** — plain-language pages (new; trust builders).

Mobile: bottom sticky bar with Call / Visit / Donate; menu as full-screen sheet; hero type scales without clipping; all forms single-column with large fields.

## Owner dashboard (the heart of the request)

A simplified, EMN-branded dashboard inside WordPress (custom plugin + owner role), so Paul/his team never face raw wp-admin or Elementor. Login at /emn-login/ → dashboard home.

**Dashboard home:** greeting + quick stats (new messages, upcoming events, recent donations via Zeffy link-out, site health), big action tiles: Upload Photos/Videos, Add Event, Write Post, Edit Pages, View Messages, Donations.

**Modules:**
- **Media & Files:** drag-and-drop upload (photos, videos, PDFs/flyers, audio sermons), folders/albums (Outreach, Services, Youth, Tracts), auto image optimization, required alt-text prompt, one-click "Add to Gallery" / "Attach to Event/Post". Replaces the duplicated Elementor blocks permanently.
- **Events:** add/edit events (title, date/time, venue, image, description, RSVP link); past events auto-archive; homepage + Events page update instantly.
- **Posts:** simple editor (title, cover image, body, category) with preview; no template tags, no date confusion.
- **Pages:** edit About/Services/Get Involved text blocks through labelled fields (service time, venue, welcome text) — no page builder.
- **Messages:** contact + Plan-Your-Visit + volunteer submissions in one inbox, with email notifications and mark-as-read.
- **Donations:** Zeffy status card (link to Zeffy dashboard, recent activity if API allows), donation page settings (amounts, designations, Interac email), receipt wording toggle tied to CRA status.
- **Settings:** service times, social links (validated — dead "#" links impossible), contact details (single source of truth feeding header/footer/contact), logo, announcement banner.
- **Users & safety:** Owner role (Paul) + Editor role (team); automatic backups; update notices in plain language; activity log.

**UX principles for the dashboard:** plain English labels, one task per screen, big buttons, works on a phone, every destructive action confirms, "View site" preview before publish, drafts auto-save.

## Technical approach

- Custom WordPress theme (block-editor native, no Elementor) + custom EMN Dashboard plugin; free plugins only (backup, redirects, forms built into the dashboard plugin, image optimization).
- Build on staging (staging.evangelismmobilizationnetwork.org or host staging), migrate real content (posts, gallery media, pages), keep every existing URL or 301 it (including the six template redirects already live).
- Performance: WebP + lazy load + caching; target <2s mobile load. SEO: one H1/page, schema for church/events, sitemap, descriptive alt text enforced by dashboard.
- Security: owner/editor roles, 2FA option, automatic backups, login hardening.
- Launch: verify phone + desktop paths (visit form, donate test gift, upload test), then swap staging → live with redirects intact; old site backup retained.

## Build phases
1. Design approval (this brief + mockups) — Chris/Paul sign-off.
2. Theme + dashboard build on staging.
3. Content migration + donation integration (Zeffy embed; needs EMN answers: bank account, CRA status, donations email).
4. Verification (forms, uploads, donate test, mobile) + owner walkthrough (short video guide).
5. Launch swap + re-score.

## What approval means
Approving this design authorizes the staging build. Nothing touches the live site until the verified swap. Open items for EMN (from the client message): bank account in org name, CRA charity status, donations email, real social links, leadership photos, current events, street address decision.
