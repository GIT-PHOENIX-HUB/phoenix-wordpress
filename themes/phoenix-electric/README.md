# Phoenix Electric: WordPress block theme

The website theme for phoenixelectric.life. It follows the **BRAND track** of the Phoenix Electric design system: black canvas, Phoenix Red, gold, Cinzel and Inter, glass cards, the radial red glow and the breathing phoenix watermark. See `docs/new-website/design-direction.md` for what is carried over and from where.

**Status: built, not live.** Putting it live is a separate, later step: `docs/new-website/go-live.md`.

## What is in it

| Address | Template | Pattern |
|---|---|---|
| `/` | `front-page.html` | `phoenix-electric/page-home` |
| `/services/` | `page-services.html` | `page-services` |
| `/services/<service>/` (ten of them) | `page-<service>.html` | `service-<service>` (built from `inc/content.php`) |
| `/generac-generators/` | `page-generac-generators.html` | `page-generac-generators` |
| `/new-construction/` | `page-new-construction.html` | `page-new-construction` |
| `/project-gallery/` | `page-project-gallery.html` | `page-project-gallery` |
| `/about/` | `page-about.html` | `page-about` |
| `/service-area/` | `page-service-area.html` | `page-service-area` |
| `/free-estimate/` | `page-free-estimate.html` | `page-free-estimate` |
| `/contact/` | `page-contact.html` | `page-contact` |
| `/what-do-i-need/` | `page-what-do-i-need.html` | `page-what-do-i-need` |
| any other page | `page.html` (title + content) or "Phoenix: full-width sections" | |
| posts, archives, search, not found | `single`, `index`, `archive`, `search`, `404` | |

A page template is chosen by the page's address, so a page only has to exist at that address. The page's own content is not used by these templates, which is what makes switching themes back safe.

Reusable section patterns (inserter → "Phoenix: sections"): page hero, service cards, how a job goes, two checklist cards, questions and answers, photo frames, call-to-action band.

## Where things live

```
theme.json            colours, type, spacing, shadows as editor presets
assets/css/phoenix.css  the whole front-end stylesheet (also loaded in the editor)
assets/js/phoenix.js    menu, guide steps, worksheet total, area check (deferred, no libraries)
assets/fonts/           Cinzel and Inter, self-hosted (OFL)
assets/img/             web-sized logo files
inc/facts.php         business facts: one option, placeholders when empty
inc/content.php       page map, the ten services and their copy
inc/blocks.php        block-markup builders the patterns are made from
inc/components.php    header, footer, call buttons, service cards (shortcodes)
inc/tools.php         the "What do I need?" guide and the generator load worksheet
inc/estimate.php      styling hooks and pre-fill for the existing estimate form
inc/seo.php           titles, descriptions, social card, schema.org data
inc/redirects.php     old address -> new address (only on "not found")
inc/setup.php         Appearance -> Phoenix Site Setup
data/redirects.php    the redirect list
patterns/             page and section patterns
templates/, parts/    block templates
```

## Changing things

- **A phone number, licence line, town list, hours, the story:** Appearance → Phoenix Site Setup. Never in a template.
- **A service's wording, or adding a service:** `inc/content.php`. A new service also needs `templates/page-<slug>.html` (copy an existing one and change the slug).
- **A page's layout:** its file in `patterns/`, or the Site Editor.
- **A colour:** do not. The palette is the design system's; `theme.json` and the top of `phoenix.css` mirror it.

## The estimate form

The theme does not contain a form. `/free-estimate/` shows the existing `[phoenix_estimate_form]` from the `phoenix-electric-estimate-form` plugin, restyled by CSS. `inc/estimate.php` filters the plugin's output to add phone-keyboard and autofill hints, default the state to Colorado, and pre-fill the description with answers from the guide or the worksheet. Only answers from a fixed list are accepted from the address bar; worksheet labels are reduced to letters, digits and basic punctuation.

## Visitor tools

- **What do I need?** (`[phoenix_guide]`): what is going on, how urgent, what kind of property, a few optional details, then a recommendation and the estimate form with the answers filled in. Choosing "Emergency", or ticking burning smell or sparks, shows the 911 / utility / call-us advice.
- **Generator load worksheet** (`[phoenix_load_worksheet]`): the visitor lists what must run and reads the amps off each nameplate. The worksheet multiplies and adds. It is labelled a rough guide that a licensed electrician must confirm, recommends no model and quotes no price. Rules used, all stated on the page: watts = volts × amps; a 240-volt service can deliver at most 240 × the main breaker rating; NEC (NFPA 70) 702.4 on standby capacity with load calculated under Article 220.
- **Call:** a Call tab fixed to the bottom of the screen on phones, a call button in the header and every hero, `tel:` links throughout.
- **Service-area check:** type a town, see whether it is on the list.

All four work without JavaScript.

## Accessibility and speed

- Skip link, one `h1` per page, headings in order, landmarks, labelled navigation, visible focus ring, 44px or larger touch targets, form controls with real labels, `aria-live` on results.
- `prefers-reduced-motion` stops the watermark, the fade-ins and hover movement.
- Text contrast meets WCAG AA on the dark canvas; figures are in the pull request.
- One stylesheet, one deferred script, two fonts, small WebP logo files. No jQuery, no external requests.

## Preview locally

```bash
tools/local-preview.sh        # from the repository root; needs PHP 8 with SQLite, git, curl
```

It builds a throwaway WordPress with this theme and the estimate-form plugin at `http://localhost:8872`. It never contacts the live site.

## Licence

GPL-2.0-or-later. Fonts, icons and logo artwork: see `CREDITS.md`.
