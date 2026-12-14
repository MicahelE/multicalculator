# SEO Roast Roadmap: multicalculator.itechy.xyz (2026-12-14)

Verdict: Google can read every calculator. It doesn't trust any of them: DR 0, a cloaking-hack history, and a subdomain of an unrelated store.

State at roast time: 1 page indexed, 4.7K not indexed (almost all leftover `?p=` spam URLs from the hack). Every real calculator Google has crawled sits in "Crawled – currently not indexed". Request Indexing quota is down to about 1/day. Ahrefs DR is 0 for both multicalculator.itechy.xyz and itechy.xyz; calculator.net is DR 84 and omnicalculator.com DR 83.

| # | Tier | Issue | Revenue impact | Fix | Owner | Status |
|---|---|---|---|---|---|---|
| 1 | FATAL | Cloaking backdoor served spam to Googlebot; ~6K `?p=` spam URLs got indexed and 301'd into the homepage | Google picked a spam domain as the homepage canonical, so the site had no rankings at all | Backdoor removed, `index.php`/`.htaccess` chattr-locked, `?p=` now returns 410 (4db0d44) | agent | shipped |
| 2 | REVENUE | 7 calculators (monthly-income, child-tax-credit, cd, interest-rate, tariff, cap-rate, tdee) had zero links from other calculator pages | Orphans get crawled last and look unimportant | Added to the `related` lists of topical siblings; no-tax-on-overtime also linked from take-home-pay and federal-income-tax | agent | shipped in PR |
| 3 | COMPOUNDING | Zero referring domains (DR 0) | With no outside signal, Google won't index thin-looking tool pages; this is why "Crawled – currently not indexed" won't move | First 15–20 clean referring domains: free-tool directories (directory-submissions skill), then outreach to personal-finance and payroll bloggers for the timely no-tax-on-overtime/tips and child-tax-credit pages (honest-link-outreach skill) | founder | next |
| 4 | COMPOUNDING | itechy.xyz (the hub) never links to the calculator site. Hub checked 2026-12-14: WordPress core matches official checksums, no injected code, 14 pages indexed, no security issues or manual actions, so it is not the problem | The one indexed, trusted site you own passes nothing to the calculators | Add a "Calculators" link to the itechy.xyz main menu and footer, plus contextual links from any post that touches prices, budgets or pay | founder (wp-admin login) + agent | next |
| 5 | REVENUE | 50 templated calculators launched in two days (Oct 22–23) on a DR-0 domain, 300–500 words each | Reads as scaled content; Google holds back all of them instead of ranking the best few | Pick 3 money pages (no-tax-on-overtime, take-home-pay, child-tax-credit) and run blitz-seo on them: worked examples, cited IRS sources, real FAQs | agent | next |
| 6 | REVENUE | Request Indexing quota throttled to ~1/day; sitemap still "Couldn't fetch" (live test passes) | New pages wait weeks to be seen | Request one money page a day, in priority order (capital-gains-tax first); sitemap resubmitted 2026-12-10 | founder | ongoing |
| 7 | REVENUE | No monetization on the site (Google Analytics only) | Traffic, once it comes, earns nothing | Decide on ads or finance affiliate links after rows 3–5 move pages into the index | founder | later |

Passed: robots.txt default-allow with a sitemap line; real 404s for unknown paths; Googlebot, Bingbot, GPTBot, OAI-SearchBot, PerplexityBot and ClaudeBot all get the full 43 KB server-rendered page; calculators give an instant result with no login; canonicals correct on query and `index.php` variants; WebApplication + Breadcrumb JSON-LD on every calculator; no locale sprawl.

## Fluff (ignore until rows above ship)
- `/index.php` and `/index.php/<page>` return 200 (canonical already points at the clean URL)
- `/?s=anything` returns 200 for the homepage (canonical handles it)
- No `llms.txt`
