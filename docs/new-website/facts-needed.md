# What the new website needs from Shane

The build environment was not allowed to reach `phoenixelectric.life`, so **nothing on the live site could be read**. Every business fact below is therefore unconfirmed. Facts are entered at **Appearance → Phoenix Site Setup**; until then each one shows on the site as a gold "Needs Shane" tag.

## 1. Facts to enter (each is a placeholder today)

| Fact | Where it appears |
|---|---|
| Office phone | Header, phone bar, every call button, contact page, search data |
| Public email | Contact page, footer |
| Office hours | Contact page, footer |
| What happens after hours (one sentence, or leave empty) | Contact page |
| Credentials line, e.g. "Licensed · Insured" | Home hero, footer, about |
| Licence line, exactly as it should read | Footer, about |
| Generac status, in the wording Generac allows | Generator page, home hero, footer |
| Year founded (optional) | About |
| Towns and counties served, one per line | Service-area page and checker, search data |
| Office address (optional; leave empty if not open to the public) | Contact, search data |
| The company story, two or three short paragraphs in your own words | About |
| Link to your reviews (Google profile) and Facebook page (optional) | Contact page links only; the site never prints review text or stars |
| Jurisdictions where Phoenix holds a licence (for builders) | New-construction page (text to add) |

## 2. Things the site states that came from other Phoenix material, not the live site. Please confirm or correct.

| Statement | Taken from |
|---|---|
| The ten services, and that Phoenix does Generac generators and new construction | The "What We Do" tags in the public customer mini app (`phoenix-electric-miniapp/miniapp/index.html`) and the brief for this job |
| Generator maintenance list: annual service, battery replacement, WiFi module, load-shedding module, extended warranty processing, repair | The mini app's maintenance screen (names only, no prices) |
| "Residential and commercial electrical contractor on the Colorado Front Range" | `skills/phoenix-web-steward/reference/brand.md` in this repository |
| Estimates are free | The existing page name `/free-estimate/` in this repository's README |

## 3. Wording that makes a promise. Please approve or change.

- The four steps of a job: we look and price it before work starts; permits and inspections when the job requires them; changes are raised before they are done; we walk you through it and clean up.
- Builders page: bids from plans, a schedule you can build around, inspections handled, changes in writing.
- About page, "How we work": plain words, done to code, no surprises, respect for the place.
- Panel upgrades: "A like-for-like panel replacement is usually planned as a single working day without power."
- Free estimate page: "We get back to you to ask anything we need and to arrange a time to look."

## 4. Photos

The theme ships **no photos** and invents no projects. Wanted, with the customer's permission and with no house numbers, faces or licence plates in shot:

- 9 or more finished jobs for the gallery: panels, a service upgrade, generator installs, an EV charger, kitchen and exterior lighting, a new-construction rough-in, a commercial job.
- For the about page: the crew, a Phoenix truck, Shane on a job.

## 5. Decisions

- **Privacy page.** The estimate form stores names, addresses, phone numbers and the sender's IP address. The site should have a privacy page; the footer links to it automatically once one is set at Settings → Privacy.
- **Sending plans and reports.** The estimate form has no file upload. The copy therefore says "tell us and we will reply with where to send them". Say if you would rather add an upload to the form.
- **The old address list.** See `go-live.md`, step 5. The redirect list in the theme is a set of likely names, not the real list.
- **`brand.md`.** `skills/phoenix-web-steward/reference/brand.md` still describes the older look (`#f4cf7f`, `#e20b00`, Georgia). This build follows the design folder instead and leaves that file untouched. It should be updated so Ash and Kindle write to the new look.

## 6. A bug found in the existing estimate form (not changed here)

`phoenix-electric-estimate-form` v1.1.0 redirects after a submit to `wp_get_referer()`. WordPress returns `false` from that function when a form posts to its own address, so the plugin falls back to the home page and the visitor never sees "Thank you" or the list of errors. Reproduced on a local WordPress 7.2. The theme works around it (it sends the redirect back to the form page), so the new site behaves correctly, but the plugin should be fixed at source: use `wp_get_raw_referer()` or the request address instead. Worth checking on the live site today: submit a test request and see where you land.
