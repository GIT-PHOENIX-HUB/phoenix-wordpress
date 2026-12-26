# New website: design direction

One page. What is carried over, who visits, and what each visitor gets in the first ten seconds.

## The look was already decided

The website follows the **BRAND track** of the Phoenix Electric design system, the same language as the customer mini app, the Command App and the Ops hub. Nothing here is a new look. The Gateway OS track (warm black, burnished gold, Cormorant, Geist) is not used anywhere.

| Carried over | From | Where it shows on the site |
|---|---|---|
| Canvas `#0a0a0a`, Phoenix Red `#FF1A1A`, gold `#D4AF37`, surfaces, text opacities, success / warning / danger | design system `colors_and_type.css` (brand section) | Every page. Token names and values are unchanged in `assets/css/phoenix.css` and `theme.json`. |
| Cinzel for headings (uppercase, tracked), Inter for everything else | `colors_and_type.css`, brand type cards | Headings and the wordmark in Cinzel; body, buttons and forms in Inter. Fonts are self-hosted. |
| Spacing 4 / 8 / 16 / 24 / 32 / 48; radii 8 inputs, 10 buttons, 16 cards | spacing and radii cards | Layout rhythm, cards, buttons, form fields. |
| Glass card: 165° white wash, red-tinted hairline, inset red warmth, soft drop shadow | glass-card and shadows cards; Command App kit | Every card, the estimate form, the guide, the worksheet. |
| Radial red glow and the breathing phoenix watermark (4 s, 1.0 to 1.03, gold halo) | Ops hub `index.html`; Command App splash; backdrop card | Home hero (phoenix as centrepiece, as on the Ops hub) and, dimmer, behind every page title. |
| Sticky header: dark red-to-black gradient, 3px red edge, red glow; bird mark + Cinzel wordmark | Ops hub header; logo usage rule 2 | Site header. |
| Four stacked action buttons: red, gold, gold-edged, outline, each with icon, title, one-line hint and chevron | mini app home (`.action-btn`) | "Start here" card in the home hero. |
| Category grid, urgency chips with red / amber / teal dots, residential / commercial chips, tick-box grid | mini app service request and generator sizing screens | The "What do I need?" guide and the load worksheet. |
| Red and gold gradient buttons with glow, outline button, dashed gold button; hover lifts 1px, press scales to 0.98 | brand buttons card; mini app | All buttons. |
| Zone headers: coloured dot + tracked uppercase label | Ops hub section headers | Section labels on every page. |
| Bottom navigation: dark gradient bar, 2px coloured top edge on the active tab | Command App bottom nav | The phone bar: Call, Estimate, What do I need? |
| Readiness honesty: label what is not real yet | readiness tags in the Command App kit | Gold dashed "Needs Shane" tags and the "Preview build" ribbon. |
| Splash accent: 3px red line fading out at both ends | Command App splash | Under every hero and at the foot of the page. |
| Voice: direct, plain, first person plural, middle-dot fact lines, no exclamation marks | design system content rules; mini app copy | All copy. "Keep your Generac running strong." is the mini app's own line. |
| Logo: full lockup and bird-only mark, cross intact, never recoloured or stretched | logo card and rules | Header and footer (bird), about page and social card (lockup). Web-sized copies only. |

Two deliberate differences from the source screens, both for a public website rather than an app:

- **Icons are Lucide line icons, not emoji.** Lucide is the brand track's stated icon set; emoji render differently on every phone and read poorly to screen readers.
- **Motion is quieter.** Only the watermark's scale animates (not its glow), and everything stops for visitors who ask their device for reduced motion.

## Who visits, and what they need in ten seconds

**A homeowner with no power.** Stressed, on a phone, possibly in the dark. Needs: a number to call, and to know whether to call us or the utility.
*What they get:* a Call tab fixed to the bottom of the phone screen on every page; "Something is not working" as the first, red button in the hero; a "No power right now?" strip directly under the hero that says what to check and offers the call button again.

**A generator buyer.** Comparing dealers, unsure about size and cost, wants to feel the installer knows the subject. Needs: proof of competence and a next step that is not a sales call.
*What they get:* "Backup power" as the gold button in the hero and "Generators" in the menu; a page that explains how standby power works, a load worksheet that does honest arithmetic and says what it cannot do, the installation steps, and maintenance for people who already own one.

**A builder choosing an electrician.** Skimming between other tasks, has been burned by a subcontractor before. Needs: to know we bid from plans, hold a schedule and pass inspection.
*What they get:* "I am a builder" in the hero and "Builders" in the menu; a page that leads with four commitments, the stages of the job, and what to have ready for a tight bid.

Everyone else gets "Not sure what I need": three questions, a recommendation, and the estimate form with their answers already typed in.

## Rules the build holds itself to

- No fact about the business is hard-coded. Phone, licence line, towns, hours and the company story are entered in one screen; anything not entered shows as a labelled placeholder in preview and is left out when live.
- No reviews, ratings, prices, counts or project names anywhere.
- One form: the existing `[phoenix_estimate_form]`, restyled, not replaced.
- Works without JavaScript, by keyboard, and with a screen reader.
