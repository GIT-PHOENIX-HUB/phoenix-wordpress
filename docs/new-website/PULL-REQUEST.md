# New phoenixelectric.life website: Phoenix Electric block theme (built, not live)

*This is the description written for the draft pull request from `claude/new-website` into `main`.*

## What this is

A complete new website for phoenixelectric.life, built as an installable WordPress block theme in `themes/phoenix-electric/`. **Nothing is live.** Nothing was deployed, uploaded or changed on the live site, and no message was sent to anyone. This branch only adds files to this repository.

Branch `claude/new-website` was cut from `origin/main` at `d375d47`. No existing file was deleted or replaced; `plugins/`, `skills/` and `mcp-server/` are untouched. The other three Phoenix repositories were read only.

## What is built

- **21 pages, each with its own template and pattern:** home, services, ten service pages (troubleshooting and repair, panel upgrades, EV chargers, lighting, ceiling fans, circuits and outlets, whole-home rewiring, remodel wiring, code corrections, commercial), Generac generators, new construction for builders, project gallery, about, service area, free estimate, contact, a "What do I need?" guide, and a page-not-found page. Plus plain templates for any other page, posts, archives and search.
- **Seven reusable section patterns:** page hero, service cards, how a job goes, checklist cards, questions and answers, photo frames, call-to-action band.
- **The existing estimate form, restyled.** `/free-estimate/` shows `[phoenix_estimate_form]` from the existing plugin. There is no second form and the plugin is not modified.
- **Things a visitor uses:**
  - *What do I need?* Three questions and a few optional details, then a recommendation and the estimate form with the answers already typed into the description.
  - *Generator load worksheet.* The visitor lists what must run and reads the amps off each nameplate; it multiplies and adds. It is labelled a rough guide that a licensed electrician must confirm, recommends no model and quotes no price. Rules used, all shown on the page: watts = volts × amps; a 240-volt service delivers at most 240 × the main breaker rating; NEC (NFPA 70) 702.4, with load calculated under Article 220.
  - *Calling from a phone.* A Call tab fixed to the bottom of every page on phones, a call button in the header and every page heading, and a "No power right now?" strip under the home hero.
  - *Service-area check.* Type a town, see if it is on the list.
- **One screen for the facts:** Appearance → Phoenix Site Setup holds the phone, licence line, towns, hours and the company story; creates the pages (as drafts only); takes old-address rules; and has the preview switch.
- **Findability:** page titles and descriptions for every page, a social sharing card, schema.org data (Electrician, services, breadcrumbs, questions) that only includes facts that have been entered, and old-address redirects that only fire on "page not found".
- **Small logo files:** the originals are 350 KB to 1.6 MB; the site uses 4 KB to 66 KB copies. Cross intact, not recoloured, not stretched.

## How it follows the existing pattern

The look is the design system's **BRAND track**, unchanged: `#0a0a0a` canvas, Phoenix Red `#FF1A1A`, gold `#D4AF37`, Cinzel headings, Inter text, glass cards with the inset red warmth, the radial red glow and the breathing phoenix watermark. The Gateway OS track is not used. No colour was invented.

[`design-direction.md`](design-direction.md) (one page) lists each element carried over and the file it came from: tokens from `colors_and_type.css`; the four stacked action buttons, category grid, urgency chips and tick-box grid from the mini app's `style.css`; the sticky red-edged header, phoenix backdrop and zone headers from the Ops hub; the glass card, splash accent line, bottom navigation and readiness tags from the Command App kit. It also covers who visits and what each needs in the first ten seconds.

Existing screens beside the new site. The "existing" halves are rendered from the public `phoenix-electric-miniapp` and `phoenix-sharepoint-theme` repositories.

![Phone: mini app home beside the new website home](screenshots/compare-phone-miniapp-vs-website.webp)

![Desktop: Ops hub beside the new website home](screenshots/compare-desktop-ops-hub-vs-website.webp)

Two deliberate differences, both because this is a public website and not an app: Lucide line icons (the brand track's stated set) in place of emoji, and quieter motion (only the watermark's scale animates).

**`brand.md` disagrees and was left alone.** `skills/phoenix-web-steward/reference/brand.md` still describes the older look (`#f4cf7f`, `#e20b00`, Georgia). As instructed, the design folder wins and that file is untouched. It should be updated separately so Ash and Kindle write to the new look.

## How to see it

- **Screenshots:** every page at phone (390 px) and desktop (1440 px) width is in [`screenshots/`](screenshots/), with the guide result, the pre-filled estimate form, the filled worksheet, the open phone menu and the setup screen.
- **Running copy on your own computer:** `tools/local-preview.sh` builds a throwaway WordPress at `http://localhost:8872` with the theme and the estimate form. It needs PHP 8 with SQLite, git and curl, and never contacts the live site.
- **On the real site, visible only to you:** upload `releases/phoenix-electric-theme-v1.0.0.zip` and use Live Preview without activating (step 3 of the go-live steps).

| Home, desktop | Generators, desktop | Free estimate, desktop |
|---|---|---|
| ![](screenshots/home-desktop.webp) | ![](screenshots/generac-generators-desktop.webp) | ![](screenshots/free-estimate-desktop.webp) |

## What was tested

All on a local WordPress 7.2 (PHP 8.3, SQLite) with the theme and estimate-form plugin v1.1.0 active, in Chromium.

| Check | Result |
|---|---|
| All 21 pages at 390 px and 1440 px | Render, no sideways scrolling, no script errors |
| Automated accessibility scan (axe-core: WCAG 2.0 / 2.1 / 2.2 A and AA, best practice), every page, both sizes | 0 violations, after fixing the 2 kinds it found (a list markup issue, a skipped heading level) |
| All 28 patterns parsed in the block editor | 0 invalid blocks |
| Guide: validation, emergency advice, recommendation, focus, hand-off | Works; answers arrive in the form's description |
| Worksheet: add rows, total, notes, hand-off | Works: 2,400 + 720 + 6,000 W = 9.1 kW |
| Guide, worksheet and menu with JavaScript switched off (phone width) | All questions show at once and submit as plain forms; the server fills in the description. Found and fixed one problem: the phone menu stayed open and covered the page |
| Estimate form: real submit, success message, error list | Works (see the bug below) |
| Hostile values in the address bar | Unknown keys dropped; worksheet labels reduced to letters and digits |
| Phone menu: open, services submenu, Escape closes | Works |
| Setup screen: save facts, phone becomes a `tel:` link, towns reach the area checker and schema data, custom redirect, preview off | Works; with preview off there are 0 placeholder tags and no ribbon |
| Redirects | `/gallery/` → `/project-gallery/` (301); unknown address → the not-found page |
| Page weight | About 250 KB uncompressed and 7 requests per page: 1 stylesheet, 1 script, 2 fonts, 2 or 3 images |
| `tools/local-preview.sh` | Run from scratch; serves the site |

Text contrast on the dark canvas (WCAG AA needs 4.5:1): white 19.8, secondary text 9.7, gold 9.4, Phoenix Red labels 5.1 on the canvas and 4.7 on a card, white on the red button 5.4 where the label sits.

**Not tested, and why:**

- Nothing was checked against the live site, its current theme, its plugins or its host. The build environment's network policy blocks `phoenixelectric.life` (and wordpress.org), so the live site could not be read at all.
- No real phones, no Safari or Firefox, no person using a screen reader.
- No Lighthouse run and no speed figure from a real host.
- With JavaScript off, the worksheet's submit was only confirmed with reduced motion set in the test browser.
- One contrast caveat: at the very top edge of the red button gradient, white is 4.2:1. The label sits in the middle, at 5.4:1.

## A bug found in the existing estimate form

After a submit, plugin v1.1.0 redirects to `wp_get_referer()`. WordPress returns `false` from that when a form posts to its own address, so the plugin falls back to the home page and the visitor never sees "Thank you" or the error list. Reproduced locally. The theme works around it, so the new site behaves correctly; the plugin itself is unchanged and should be fixed at source. **Worth a test submit on the live site today.**

## What is a placeholder

Every business fact. Because the live site could not be read, none could be confirmed, so none is hard-coded:

- Phone, email, hours, after-hours line, credentials line, licence line, Generac dealer status, year founded, towns served, the company story, licensing jurisdictions, builder references. Each shows as a gold dashed **Needs Shane** tag, under a "Preview build. Not live." ribbon.
- Every photo. The gallery and about page show labelled empty frames. The theme ships no photos and names no projects.
- The redirect list. `data/redirects.php` holds likely old page names, not the real ones. It is safe as shipped because a rule only fires when the page would otherwise be "not found".

With preview mode off, anything still missing is left out; no placeholder can reach a visitor.

There are no reviews, ratings, prices, years in business, licence numbers, staff names, customer names or finished projects anywhere in the theme.

## Needed from Shane

Full list in [`facts-needed.md`](facts-needed.md). In short:

1. **Facts to enter:** office phone, public email, hours, after-hours line, credentials line, licence line, Generac status wording, towns and counties served, the company story, and optionally year founded, address, reviews link and Facebook page.
2. **Confirm or correct** what came from other Phoenix material instead of the live site: the ten services and the generator maintenance list (from the public mini app), "residential and commercial, Colorado Front Range" (from `brand.md`), and that estimates are free (from the page name).
3. **Approve the wording that makes promises:** the four steps of a job, the four builder commitments, "How we work" on the about page, and "usually a single working day without power" for a panel swap.
4. **Photos:** nine or more finished jobs, plus the crew, a truck, and Shane on a job. With the customer's permission; no house numbers, faces or licence plates.
5. **Decisions:** a privacy page (the form stores names, addresses and IP addresses); whether the form should accept file uploads for plans and inspection reports; the real list of old addresses.

## Putting it live later, on Shane's word

Full steps with the undo in [`go-live.md`](go-live.md). The old pages' content is never edited, so switching the theme back restores the old site exactly.

1. Back up the site. Note the active theme's name.
2. Merge the pull request. Download `releases/phoenix-electric-theme-v1.0.0.zip`.
3. Appearance → Themes → Add New → Upload Theme → Install. Do not activate. Check it with Live Preview.
4. From the site's sitemap, note every current page address.
5. Confirm `phoenix-electric-estimate-form` and `phoenix-mail` are active.
6. At a quiet hour, in one sitting: activate the theme.
7. Appearance → Phoenix Site Setup → "Create the missing pages as drafts", then publish each draft. Existing pages at the same address, such as `/free-estimate/`, pick up the new layout on their own.
8. Enter the facts and save.
9. Under "Old addresses", decide for each listed page: keep it, or unpublish it and add a forwarding line.
10. Check every page on a phone and a computer, signed out. Send one test estimate and confirm it arrives.
11. Untick "Preview mode is on" and save.
12. Settings → Permalinks → Save. Clear the host's cache.

To undo: activate the previous theme.

## For the reviewer

- Assumptions: the live site is at the domain root; `/free-estimate/` keeps its address; the service list in the mini app is current.
- `inc/content.php` holds all service copy; `inc/tools.php` holds the guide and worksheet; `inc/estimate.php` is the only place that touches the plugin's output.
- Fonts (Cinzel, Inter: SIL OFL 1.1) and icons (Lucide: ISC) are recorded in `themes/phoenix-electric/CREDITS.md` with their licence texts.
- This work has not been reviewed by anyone.
