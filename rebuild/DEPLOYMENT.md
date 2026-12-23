# EMN Rebuild — Deployment Guide

Packages: `emn-theme.zip` (custom theme) and `emn-dashboard.zip` (EMN Dashboard plugin). Build on staging first; nothing touches the live site until the verified swap.

## 1. Staging setup
1. Create staging (host staging or `staging.evangelismmobilizationnetwork.org`) cloned from the current live site so real content, media and users carry over.
2. Full backup of staging (UpdraftPlus) before installing anything.
3. Install + activate `emn-dashboard.zip` first, then `emn-theme.zip`. Activate the theme last.
4. Settings → Permalinks → Post name → Save (flushes `/emn-login/` and `/events/` rules).
5. Create pages if missing, with these slugs: `about`, `praise-and-worship-service`, `blog` (set as Posts page under Settings → Reading), `gallery`, `get-involved`, `donate`, `contact`, `privacy-policy`, `charity-status`. Assign templates: About, Praise & Worship Service, Gallery, Get Involved, Donate, Contact, Charity Status.
6. Appearance → Menus: Primary = Home, About, Services, Events, Blog, Gallery, Contact. (The theme falls back to this menu automatically, but assign it explicitly.)
7. Create users: Paul = **EMN Owner** role; team members = **EMN Editor**. Administrators keep full access. Owners log in at `/emn-login/` and land on the EMN Dashboard.

## 2. Settings to enter (EMN Dashboard → Settings / Pages / Donations)
- Contact email: `info@evangelismmobilizationnetwork.org`
- Contact phone: `+1 (416) 605-9959`
- Address: `North York, Toronto, ON, Canada` (street address only if EMN confirms one to publish)
- Service time: `Sundays at 10:00 AM` · Venue: `North York, Toronto`
- Facebook: `https://www.facebook.com/profile.php?id=61573185400857` · YouTube/Instagram/X/TikTok: only real URLs from EMN, otherwise leave empty (empty links are hidden automatically)
- Notification email: `info@evangelismmobilizationnetwork.org`
- Hero photo: select the existing upload `WhatsApp_Image_2025-02-17_at_14.14.06__1_-removebg-preview.png` (already in the Media Library from the current site) in Dashboard → Pages → Hero photo; name `Paul Oha`, role `Visionary, EMN`. Ask EMN for the high-resolution original and replace when received.
- Leadership: Paul Oha (Visionary) + team EMN confirms, with real photos.
- Donations: paste the Zeffy form embed URL when EMN's Zeffy account is verified; Interac e-Transfer email only when EMN confirms an official donations email; Receipt mode stays **Non-profit** until EMN confirms CRA charity status + charity number (the site cannot promise tax receipts before then — enforced in code).

## 3. Content migration checklist
- [ ] **Blog posts (2):** rewrite bodies to match titles. "Why Do We Need To Keep Our Churches Clean?" currently contains Lorem ipsum + new-members-class text — replace with real content on church cleanliness/stewardship. Fix both posts: correct publish dates (2021 vs 2025 mismatch), remove template tags (Travel, Craft, Handmade, Art) and "List Item #3", use ministry categories (Teachings, Outreach, Youth, Announcements), add cover images + excerpts.
- [ ] **Homepage copy:** fix "he gospel is powerful" → "The gospel is powerful".
- [ ] **About copy:** fix "Jesus live and breath the gospel" and "he inserted that it was the reason"; theme already carries corrected Vision/Mission/Philosophy text.
- [ ] **Gallery de-duplication:** in Dashboard → Media & Files, flag each unique attachment once with album + alt text + "Add to Gallery". Do NOT re-upload duplicates; the current 18-player duplication came from repeated Elementor blocks — the new gallery renders each attachment once. Remove the repeated "You Reap What You Sow!" embeds from Get Involved / service page content (the gallery is the single home for media).
- [ ] **Events:** re-add real events via Dashboard → Events (the stale May 17, 2025 item stays archived; do not carry it over as upcoming).
- [ ] **Pages:** move real text into About/Services/Contact pages; delete Elementor demo content; set page excerpts (shown in page heroes).
- [ ] **Media:** set alt text on gallery images (dashboard enforces it for new uploads; backfill the WhatsApp-filename ones). WebP copies generate automatically where the server supports it.
- [ ] **Deactivate Elementor** and the old theme after migration; keep the backup.

## 4. Redirects to preserve (verify 301 in Redirection plugin)
- `/divine-grace-about-us/` → `/about/`
- `/divine-grace-services/` → `/events/` (or `/praise-and-worship-service/` if EMN prefers)
- `/divine-grace-blog/` → `/blog/`
- `/divine-grace-contact/` → `/contact/`
- `/divine-grace-gallery/` → `/gallery/`
- `/divine-grace-service-single/` → `/praise-and-worship-service/`
- Duplicate blog post URL (if slug changes during rewrite) → kept post URL
- Any old Elementor page slugs discovered in migration → nearest equivalent

## 5. Verification checklist (staging, phone + desktop)
- [ ] Home: hero shows owner photo + nameplate, CTAs work, service strip correct, no clipped text at 360px width
- [ ] Every header/footer/mobile-bar link resolves (no `#` anywhere); social icons show only real URLs
- [ ] Events: add a test event → appears on Home + Events; set its date to the past → moves to Past Events
- [ ] Blog: listing shows real excerpts/dates; single post has one H1, share links work
- [ ] Gallery: filters work; each item appears once; lightbox plays video/audio; alt text present
- [ ] Forms end-to-end: Plan Your Visit, Contact, Volunteer, Newsletter → each lands in Dashboard → Messages AND emails the notification address; honeypot blocks a test spam submit; missing email shows the error state
- [ ] Donate: placeholder state shows while Zeffy URL is empty; after Zeffy setup, embed loads, test $1 gift + monthly signup/cancel path work, receipt wording matches EMN's confirmed status
- [ ] Dashboard as EMN Owner: tiles load, upload a photo (album + alt enforced), add event, edit page fields, mark a message read; EMN Editor cannot open Settings/Donations/plugins
- [ ] Mobile bar (Call/Visit/Donate) works; menu sheet opens/closes; forms usable at phone width
- [ ] SEO spot-check: one H1 per page, titles say EMN, schema validates (Organization/Church + Event), sitemap present
- [ ] Speed: homepage loads <2s on throttled 4G; images lazy-load

## 6. Launch swap
1. Final backup of live site.
2. Push staging → live (host push or migration plugin), then re-run §5 quickly on live.
3. Confirm redirects return **301** (Redirection plugin log).
4. Submit sitemap in Google Search Console; announce on Facebook/WhatsApp.
5. Owner walkthrough: 15-minute call + this guide; Paul logs in at `/emn-login/`.

## 7. Rollback
- Restore the pre-launch backup (UpdraftPlus → Restore) or switch Appearance → Themes back to the previous theme and deactivate EMN Dashboard. Content (posts/events/media) is standard WordPress data and survives either way; the six redirects live in the Redirection plugin and are unaffected.

## Notes
- The theme works with zero plugins besides EMN Dashboard (+ backup/redirect utilities). Forms degrade to an email notice if the plugin is deactivated — never a dead form.
- No card details are ever collected on the site; Zeffy hosts payment fields.
- Fonts (Google Fonts) are the only external request on page load. Linked YouTube/Vimeo videos (below) contact the provider only after a visitor clicks Play.

## 8. Videos by link (YouTube / Vimeo) — added in EMN Dashboard 1.1.0 + theme 1.0.7
The owner can add a video to the Gallery with a link instead of uploading a large file to the server. The video file stays on YouTube/Vimeo; the site stores only the link, title, thumbnail and album.

**How the owner adds one (EMN Dashboard → Media & Files → Add Video by Link):**
1. Copy the video's link from YouTube or Vimeo and paste it into **Video link**.
2. Tap **Fetch details** — the title and thumbnail fill in automatically from the video page.
3. Check the title, choose an **Album** (Outreach, Services, Youth, Tracts, Sermons), add a short **Description**, keep **Add to Gallery** ticked, and tap **Add Video**.
4. The video appears in the Gallery (and can appear in the homepage "From the Gallery" strip) with its thumbnail, a play badge and a YouTube/Vimeo label. Visitors click the tile, then click **Play** — only then does the player load (privacy-friendly: YouTube via youtube-nocookie.com, Vimeo with Do-Not-Track; nothing autoplays).
5. Manage entries under **Linked Videos** on the same screen: tick/untick **Add to Gallery** to publish/unpublish, **Edit** to change title/album/description, **Delete** to remove it from the website (the original video on YouTube/Vimeo is untouched). Adding the same video twice is blocked with a plain-English message.

**Supported links:** YouTube watch links, youtu.be short links, Shorts and Live links, and Vimeo links (including unlisted links with their private hash). **Facebook and Instagram embeds are not supported** — they require special app tokens and break often; upload those videos to YouTube or Vimeo first, then paste that link. YouTube/Vimeo are the recommended hosts.

**Deploying this update:** upload `emn-dashboard.zip` (1.1.0) and `emn-theme.zip` (1.0.7) over the current versions (Plugins → Add New → Upload / Appearance → Themes → Add New → Upload, "Replace current"), then verify: add a test YouTube link on staging → appears in the Gallery under its album filter → click tile → Play loads the player → delete the test entry. If the plugin is ever deactivated, the Gallery keeps working with uploaded files only; linked videos simply stop appearing until it is reactivated (no content is lost).
