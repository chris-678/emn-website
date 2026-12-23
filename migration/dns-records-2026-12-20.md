# DNS Record Sheet — EMN Migration to VPS (2026-12-20)

Domain: evangelismmobilizationnetwork.org (Evangelism Mobilization Network)
Target server: 104.207.66.94 (Chris's VPS, cPanel account elajremo)
Current host: Namecheap Stellar Plus shared hosting, server premium297.web-hosting.com, IP 66.29.137.102
Current nameservers: dns1.namecheaphosting.com / dns2.namecheaphosting.com (hosting-managed zone — dies with the plan)

## Recommended cutover route

Move DNS off the expiring hosting nameservers entirely: in the Namecheap domain
panel set nameservers to **Namecheap BasicDNS** (dns1.registrar-servers.com /
dns2.registrar-servers.com), then create the records below in Advanced DNS.
This makes DNS survive the hosting expiry. Lower TTL to 300 at cutover; raise later.

Alternative (faster, temporary): edit A/MX/TXT in the old cPanel Zone Editor and
keep namecheaphosting NS — but DNS then still dies when the plan expires, so
BasicDNS is the right end state either way.

## Records to create (BasicDNS Advanced DNS)

| Type | Host | Value | TTL | Priority |
|---|---|---|---|---|
| A | @ | 104.207.66.94 | 300 | — |
| A | www | 104.207.66.94 | 300 | — |
| A | mail | 104.207.66.94 | 300 | — |
| MX | @ | mail.evangelismmobilizationnetwork.org | 300 | 0 |
| TXT | @ | v=spf1 +a +mx +ip4:104.207.66.94 ~all | 300 | — |
| TXT | default._domainkey | v=DKIM1; k=rsa; p=MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA0PkmKBGM+d5UBoiSWUgWc2xjRy9qiUqUgtgQ24aKslLSV9g2qDpCvaM9qUsOfGl3fkVkHHyxIp41vtFbRpjXiutj+ZcT5qfBEYL2IN8SpSI5BSolw3JqCcaxxqnfNGEhruBcuXs7smfS+uf0Bs/9u33cfPHuU+hRoKknNO8nCONSLAteFAiA9o1a40ppp1DYE TaQv5TQF/8crndmZ2uwHdia9sX3TmyjKpJafTm5SnoRxB0n2w1b/JmHwM0dxRa0EjLpKEQNaiPidXE6Tm+ey9+R0nYxNR9x0O9QGpWiWoU9DWfCqgKeAbmBOYFenCYqMlUAMi8Bzfea3snW0ccolwIDAQAB; | 300 | — |
| TXT | _dmarc | v=DMARC1; p=none; rua=mailto:info@evangelismmobilizationnetwork.org | 300 | — |
| SRV | _autodiscover._tcp | 0 0 443 cpanelemaildiscovery.cpanel.net | 300 | 0 |

Notes:
- DKIM value is cPanel's generated 2048-bit key from the VPS zone
  (/var/named/evangelismmobilizationnetwork.org.db), pasted as ONE continuous
  string — remove the space where the two zone-file chunks join (after "...DYE").
- Delete any eforward MX/SPF BasicDNS adds by default; Mail Settings = Custom MX.
- Optional hosts (ftp/webmail/cpanel/autodiscover A records) exist on the old
  host; recreate as A → 104.207.66.94 only if EMN uses them (webmail useful).

## Rollback values (current public DNS, captured 2026-12-20)

- NS: dns1.namecheaphosting.com, dns2.namecheaphosting.com
- A @ → 66.29.137.102 (TTL 14400)
- www → CNAME evangelismmobilizationnetwork.org
- A mail / ftp / webmail / cpanel / autodiscover → 66.29.137.102
- MX @ → 5 mx1-hosting.jellyfish.systems; 10 mx2-hosting.jellyfish.systems; 20 mx3-hosting.jellyfish.systems
- TXT @ → v=spf1 +a +mx +ip4:66.29.137.63 +ip4:66.29.137.92 include:spf.web-hosting.com ~all
- SRV _autodiscover._tcp → 0 0 443 cpanelemaildiscovery.cpanel.net
- SRV _caldavs._tcp → 0 0 2080 premium297.web-hosting.com
- No DMARC record currently. SSL: Sectigo DV, expires 2027-01-10.

## After the flip

1. Verify dig @8.8.8.8 returns 104.207.66.94 for @/www/mail and MX → mail.evangelismmobilizationnetwork.org.
2. AutoSSL: `whmapi1 start_autossl_check_for_user user=elajremo` → Let's Encrypt for domain/www/mail; HTTPS already forced by vhost.
3. Mail test: send to info@evangelismmobilizationnetwork.org from outside; confirm delivery to VPS mailbox; check SPF/DKIM/DMARC pass on an outbound test.
