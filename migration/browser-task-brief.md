# Browser Task Brief — EMN Migration (for parent agent to delegate)

Two browser jobs are needed. Neither contacts Paul Oha / EMN. Chris approved
the migration 2026-12-20 ("This hosting is expiring, point it to my vps").

## Job 1 — Retrieve the site backup + inventory the old hosting (DO FIRST)

Sign in to Namecheap (saved login) → Hosting → the Stellar Plus plan for
evangelismmobilizationnetwork.org → cPanel. In cPanel collect:

1. **Full backup download**: cPanel → Backup → Download a Full Account Backup
   (or Backup Wizard). Save the .tar.gz so it lands in the workspace
   (~/workspace/proactivity/emn-migration-2026-12-20/) — if the browser
   download lands elsewhere, report the exact path. If full backup is
   unavailable, fallback: WordPress admin (saved login for
   evangelismmobilizationnetwork.org) → UpdraftPlus → Backup Now (files+DB)
   → download all backup parts (db, plugins, themes, uploads, others).
2. **Email inventory**: cPanel → Email Accounts — list every mailbox address
   and quota/usage; Email → Forwarders — list every forwarder. (Addresses
   only; do not open mail.)
3. **Plan inventory**: Namecheap hosting panel — plan name, expiry/renewal
   date, every domain/addon domain on the plan (anything else that would die
   with it), disk usage.
4. **Versions**: cPanel → MultiPHP Manager — PHP version for the domain;
   WordPress admin → Dashboard — WP version; note total site size if shown.
5. **Zone dump**: cPanel → Zone Editor — screenshot or transcribe all records
   for evangelismmobilizationnetwork.org (to catch anything public DNS probes
   missed, e.g. verification TXTs).

Report all of the above. Do not change anything on the old host.

## Job 2 — DNS cutover (ONLY after the VPS restore is verified)

Follow dns-records-2026-12-20.md in this folder exactly:
Namecheap domain panel → evangelismmobilizationnetwork.org → Nameservers →
Namecheap BasicDNS; Advanced DNS → create the table's records (Custom MX,
TTL 300, DKIM pasted as one continuous string without the chunk space);
delete default eforward records. Verify in UI; report saved state.
Rollback values are in the same sheet.
