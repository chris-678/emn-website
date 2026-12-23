# EMN Final Verification — 2026-12-15 (reconciled)

Two independent live checks ran minutes apart while the cleanup session was still publishing edits: a desktop-width check (4.3/10) and a phone-width check (5.2/10). Reconciled verdict below uses the phone-width evidence (the surface most visitors use) and merges both defect lists. Baseline before cleanup: 3.3/10.

## Verified score: 5.2/10
- Design & first impression: 6/10 — clean hero, coherent branding; docked for footer contrast, unreadable flyer images, duplicated gallery.
- Content quality: 5/10 — no homepage placeholder text; docked for Lorem ipsum inside one blog post body, "he gospel" typo, About grammar slips.
- Trust & credibility: 6/10 — consistent real email/phone/North York address, fake details gone; docked for four dead social links and blog date contradiction.
- Usability/mobile: 6/10 — phone-width hero, cards, contact render cleanly; docked for 18-player duplicated gallery and footer contrast.
- SEO basics: 5/10 — clean URLs, all six redirects land, EMN titles everywhere; docked for H1 issues, filename alt text, duplicated content.
- Donation readiness: 3/10 — forms and Get Involved exist; no donate/give path yet (donation setup is the next phase).

## Confirmed fixed (live)
- All six /divine-grace-*/ URLs land on clean pages (service-single → new /praise-and-worship-service/).
- Fake U.S. contact details, template pastor cards, dead Help/Donors links: gone.
- Blog lists posts; homepage lorem ipsum gone; hero Get Involved works; duplicate homepage post removed.
- Resources stale event replaced with honest no-events state + service invitation.
- Phone width: hero not clipped, contact email fits, menu works, videos/audio play.

## Still open (priority order)
1. Gallery duplication: second copy of audio player, carousel, 8 videos (18 players total); repeated "You Reap What You Sow!" video also on Get Involved and Praise & Worship Service. Cleanup session had not published the de-duplication at check time.
2. Blog post "Why Do We Need To Keep Our Churches Clean?": Lorem ipsum body + content/title mismatch; both posts: 2021 vs 2025 date mismatch, template tags (Travel/Craft/Handmade/Art), "List Item #3", generic "Blog Details" H1.
3. Dead social links: Twitter/Instagram/YouTube/TikTok still "#".
4. No donation path yet (next phase: Zeffy recommended; needs EMN answers).
5. Typos: "he gospel is powerful" (homepage); "Jesus live and breath", "he inserted" (About).
6. Headings/alt text: header phone is H5 before H1; hero subheading H6; About two H1s; several pages no H1; gallery filename alt text.
7. Footer contrast (dark text on blue) and thin "How Can You Help" links; Resources page thin with carousel clones.

Note: redirect HTTP status (301 vs 302) not visible from browser checks; landing URLs verified. Confirm 301 in WordPress Redirection plugin during finishing pass.
