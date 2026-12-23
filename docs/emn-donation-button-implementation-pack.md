# Evangelism Mobilization Network — Donation Button Implementation Pack

Prepared 2026-12-15 for Chris. Client site: https://evangelismmobilizationnetwork.org

## What we found

- EMN's site is live at evangelismmobilizationnetwork.org with Home, About, and service pages indexed. The site already has a "Want To Support Our Cause?" section on at least one service page, which is a natural home for the donation call to action.
- Public records list Evangelism Mobilization Network as a Canadian federal corporation based in North York, Ontario, with Paul Oha named as a director in public listings. That supports a Canadian donation setup in CAD.
- The site appears to run on WordPress with a church-style theme. Direct inspection was blocked by the host firewall from the research crawler, so final placement should be confirmed inside WordPress admin.
- Important compliance point: a Canadian non-profit corporation is not automatically a CRA-registered charity. EMN may accept donations as a non-profit, but it may only promise official tax receipts if it is a registered charity/qualified donee with a CRA charity number. Confirm this before any receipt wording goes live.

## Recommended route: Zeffy (zero-fee)

Zeffy is the best fit for EMN because it is built for nonprofits and charges the organization no platform fee and no card-processing fee; donors are invited to add an optional contribution to Zeffy at checkout, and the organization still receives 100% of the donation. Canadian organizations must be nonprofits with a bank account in the organization's name. A CRA charity number is not required to use Zeffy, but it is required to issue tax receipts through Zeffy.

Why Zeffy wins here:
- $0 platform fee and $0 processing fee to EMN.
- One-time and recurring donation forms, embeddable on the WordPress site or hosted as a donation page.
- Donor records, receipts, campaigns, events, and memberships in one free account.
- Canadian nonprofit eligibility fits EMN's federal corporation profile, subject to Zeffy verification and an EMN bank account.

Caveats to explain to the client:
- Donors see an optional Zeffy contribution prompt at checkout; it can be set to zero, but the default suggested amount should be explained in donor communications so nobody feels surprised.
- Payouts are typically weekly.
- Tax receipts require CRA charity status and an authorized signature in Zeffy settings.

## Fallback route: Stripe Payment Links

Use Stripe if EMN already has Stripe or prefers to keep payments inside its own Stripe account.

- One-time donations: create a Payment Link with "Customers choose what to pay," set suggested amounts, title, description, and image.
- Monthly giving: create recurring prices/subscriptions for fixed monthly amounts ($10, $25, $50, $100) and set the call to action to Donate. Stripe's no-code donor-chooses-amount links do not support recurring custom amounts, so monthly giving should use fixed tiers plus a one-time custom option.
- Canada standard card pricing is 2.9% + CA$0.30 per successful domestic card payment, with extra charges possible for international cards/currency conversion; pre-authorized debit is cheaper for recurring gifts. Stripe may offer nonprofit discount pricing to eligible registered charities whose volume is primarily tax-deductible donations, but approval is required.
- Stripe payment confirmations are not CRA official donation receipts. If EMN is a registered charity, receipting must be handled through Zeffy, CanadaHelps, a donor CRM, or a compliant receipt workflow.

## WordPress-native option: GiveWP (not recommended for zero-spend)

GiveWP is mature and WordPress-native, with donor management and forms. However, the free version adds a 2% fee on one-time Stripe donations, and recurring donations require a paid plan (about US$350–399/year in current reviews). Under Chris's zero-spend preference and EMN's likely small-team reality, Zeffy is cleaner and cheaper.

## Donation experience design

### Placement
1. Header: persistent "Donate" button in the main navigation (desktop and mobile menu).
2. Homepage hero: secondary button "Partner With Us" or "Donate" beside the main invitation.
3. Existing "Want To Support Our Cause?" section: primary donation button + short impact line.
4. Dedicated page: /donate/ with the embedded form, giving options, Interac e-Transfer fallback, and contact for designated gifts.
5. Footer: "Give" link on every page.
6. Event/service pages: small giving banner after service details ("Partner with EMN to reach more souls").

### Amounts and designations (CAD)
- One-time: $10, $25, $50, $100, $250, custom amount.
- Monthly: $10, $25, $50, $100, custom where the platform supports it.
- Designations: Where Needed Most; Outreach & Evangelism; Youth Conference; Discipleship & Training; Media & Online Ministry.
- Add a note field: "Prayer request / dedication / designation note" (optional).

### Copy blocks

Hero/button microcopy:
"Partner with EMN to reach the lost, equip believers, and transform lives through the gospel."

Donate page headline:
"Your Giving Helps Us Go Further With the Gospel"

Donate page intro:
"Evangelism Mobilization Network exists to create urgency for evangelism among believers and equip churches for the Great Commission. Your gift helps fund outreach, discipleship, youth conferences, media ministry, and the practical work of taking the gospel to more people. Give once or become a monthly partner."

Trust line (use only after confirming charity status):
- If CRA registered charity: "Evangelism Mobilization Network is a registered Canadian charity. Official tax receipts are issued for eligible gifts."
- If not CRA registered: "Thank you for partnering with EMN. Donations support our ministry work; please contact us if you need a record of your gift." Do not promise tax receipts.

Interac fallback copy (only if EMN confirms an official donations email):
"Prefer Interac e-Transfer? Send your gift to [official EMN donations email] and include your name, phone number, and gift designation in the message. Please contact EMN after sending so we can acknowledge your gift."

Thank-you message:
"Thank you for partnering with EMN. Your generosity helps us preach Christ, equip believers, and reach more lives. We are grateful for your obedience and partnership. God bless you."

### Button HTML (replace URL after Zeffy/Stripe setup)

```html
<a class="emn-donate-button" href="https://REPLACE-WITH-DONATION-LINK" target="_blank" rel="noopener">Donate</a>
<style>
.emn-donate-button{display:inline-block;background:#b8860b;color:#fff!important;padding:14px 28px;border-radius:999px;font-weight:700;text-decoration:none;line-height:1.2}
.emn-donate-button:hover{filter:brightness(.95)}
</style>
```

If embedding Zeffy, use Zeffy's embed code on /donate/ and link all header/hero buttons to /donate/ so donors stay on EMN's site as long as possible.

## Setup checklist

### Chris/client must provide
- Confirmation that EMN has a bank account in the organization's legal name.
- Whether EMN is a CRA-registered charity; if yes, charity number and authorized signer for receipts.
- The official donations email (prefer donations@evangelismmobilizationnetwork.org or similar, not a personal email).
- WordPress admin access through secure entry, or a temporary admin user created for implementation.
- Logo/brand colours if different from the current site, preferred donation amounts, and any designated funds.
- Approval of final copy, especially receipt wording.

### Implementation steps
1. Create/verify EMN's Zeffy account (organization details, bank account, branding).
2. Build the donation form: CAD, one-time + monthly, suggested amounts, designations, optional note field, thank-you message.
3. Create WordPress page /donate/ and embed the form; add header Donate button, homepage CTA, service-page CTA, and footer Give link.
4. Add Interac e-Transfer fallback only after EMN confirms the official email and internal acknowledgement process.
5. Test: $1 one-time gift, monthly gift signup/cancel path, mobile view, receipt email, donor record, payout report, and button links from header/homepage/footer.
6. Launch: publish, announce on Facebook/WhatsApp, and add the donate link to social profiles and email signatures.

## Risks and controls
- Receipt risk: never promise tax-deductible receipts unless CRA status is confirmed.
- Donor confusion: explain Zeffy's optional contribution prompt in the FAQ ("You may set the optional Zeffy contribution to $0; EMN receives 100% of your gift either way").
- Fraud prevention: donations must go only to accounts in EMN's legal name; never collect card details on the WordPress site itself.
- Privacy: collect only donor name/email/amount/designation needed for acknowledgement and records; publish a short privacy note on /donate/.
- Recurring cancellation: include clear instructions for donors to cancel monthly gifts through Zeffy/Stripe or by contacting EMN.

## Sources consulted
- EMN site/search results: https://evangelismmobilizationnetwork.org and https://evangelismmobilizationnetwork.org/about/
- Zeffy fees/eligibility: https://getcommunal.com/blog/zeffy-fees and https://www.zeffy.com/compare/zeffy-vs-actblue
- Stripe donations in Canada: https://mohid.net/online-giving-in-canada-with-stripe-a-guide-for-masjid-treasurers/ and https://www.paycove.io/blog/stripe-donations
- GiveWP free/paid limits: https://wordpress.org/plugins/give/ and https://www.fs-code.com/blog/best-wordpress-donation-plugins
