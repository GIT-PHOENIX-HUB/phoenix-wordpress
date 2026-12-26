# Putting the new website live

**Nothing in this pull request is live.** These are the steps for later, on Shane's word. They are written so that every step can be undone, and so that the old site's page content is never edited.

Why it is safe to undo: each page of the new site gets its layout and words from a template inside the theme, matched by the page's address. The existing pages' own content is not read and not changed. Switching back to the old theme puts the old site back exactly as it was.

## Before the day

1. **Back up** the site (files and database) with the host's backup tool. Note the name of the theme that is active now.
2. **Merge** the pull request once reviewed. Download `releases/phoenix-electric-theme-v1.0.0.zip`.
3. **Install without activating:** WP admin → Appearance → Themes → Add New → Upload Theme → choose the zip → Install. Do **not** press Activate. Use **Live Preview** to look at it; Live Preview shows the new theme only to you.
4. **Enter the facts.** The setup screen only appears once the theme is active, so do this on a staging copy first if the host offers one, or straight after step 7. Everything it asks for is listed in `facts-needed.md`.
5. **Get the real list of old addresses.** Open `https://phoenixelectric.life/wp-sitemap.xml` (or the SEO plugin's sitemap) and note every page address. After activation the setup screen's "Old addresses" section lists every published page that has no place in the new structure. For each: keep it, or unpublish it and add one line (`old-path /new-path/`) so its address forwards. The list shipped in `data/redirects.php` is a set of likely names only; it was not taken from the live site.
6. **Check the plugins.** `phoenix-electric-estimate-form` and `phoenix-mail` must stay active. If an SEO plugin is active, it keeps control of titles and descriptions and the theme's own stand down.

## On the day

7. **Activate** the theme: Appearance → Themes → Phoenix Electric → Activate. Do steps 7 to 11 in one sitting at a quiet hour: until step 11, visitors see the "Preview build" ribbon and the placeholder tags.
8. **Create the pages:** Appearance → Phoenix Site Setup → "Create the missing pages as drafts". This never touches a page that exists. Then publish each draft (Pages → All Pages → Drafts → Publish). Pages that already existed at the same address, such as `/free-estimate/`, pick up the new layout on their own.
9. **Enter the facts** (if not done on staging) and save.
10. **Look at every page** on a phone and a computer, signed out. Send one test estimate request and confirm it arrives in the office inbox and under Estimate Entries.
11. **Turn preview mode off:** Appearance → Phoenix Site Setup → untick "Preview mode is on" → Save. The ribbon and every "Needs Shane" tag disappear; anything still not entered is simply left out.
12. **Settings → Permalinks → Save** (no changes needed; this refreshes the address rules).
13. Clear the host's cache, if it has one.

## Afterwards

- In Google Search Console, submit `/wp-sitemap.xml` and watch "Not found" for a few weeks; add a line to "Old addresses" for anything that turns up.
- Update the Google Business Profile's website link if an address it points to has changed.
- Replace the gallery's empty frames with real photos (Site Editor → Templates → Project Gallery → add a Gallery block).

## To undo

Appearance → Themes → activate the previous theme. The old site returns as it was. The pages created in step 8 can be set back to draft; nothing else was changed.
