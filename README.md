# Purity Tutoring theme

Custom classic WordPress theme for puritytutoringservice.com. It replaces Astra + Elementor/Elementor Pro and bundles the site's former custom plugins, so the site no longer depends on a page builder.

## Structure

```
purity/
├── style.css, functions.php       theme header + bootstrap (loads inc/ and modules)
├── header.php, footer.php         site header (Astra layout) and footer (old Elementor footer #1266)
├── front-page.php                 home page
├── page.php, index.php, 404.php   default page / posts / 404 (Astra-style layout)
├── page-templates/{slug}.php      one template per former Elementor page, picked by page slug
├── template-parts/                cta-band.php, instructor-contact.php (shared sections)
├── assets/css/main.css            base styles, header, footer, shared components
├── assets/css/pages/{slug}.css    per-page styles (auto-loaded by slug; home = home.css)
├── assets/js/main.js              mobile menu, accordions, counters, entrance animations
└── inc/
    ├── setup.php, assets.php, template-tags.php
    └── modules/                   features that used to be plugins (see below)
```

Pages use `page-templates/{page-slug}.php` when one exists, otherwise `page.php`. Renaming a page slug therefore changes which template it uses. Images are referenced by media-library attachment ID (`purity_media( 1637 )`), so they keep working across domains.

## Modules (`inc/modules/`)

| Module | Replaces | Shortcode(s) |
| --- | --- | --- |
| class-registration-cards | Class Registration Cards plugin | `[class_registration_cards]` |
| purity-tutoring-form | Purity Tutoring Enrollment & Consultation Form plugin | `[purity_tutoring_booking_form]` |
| smart-whatsapp-enquiries | Smart WhatsApp Enquiry Widget plugin | `[smart_whatsapp]` + floating widget |
| student-testimonials | Student Testimonials plugin (incl. survey) | `[student_testimonials]`, `[student_survey_form]` |
| site-reviews | Site Reviews Integration plugin | `[submit_review_form]`, `[display_site_reviews]` |
| seo-sync | Purity SEO Sync v1/v2 (one-time Rank Math/Yoast meta writer; already applied) | — |
| enquiry-form | Elementor Pro "ENQUIRIES" form + Extensions for Elementor Form (phone country code) | `[purity_enquiry_form]` |
| google-reviews | Widgets for Google Reviews (Trustindex) | `[purity_google_reviews]` (also answers `[trustindex]`) |
| youtube-feed | Feeds for YouTube Pro (`streamtube-pro-developer`) | `[purity_youtube_feed]` (also answers `[youtube-feed]`) |
| github-deploy | WP Pusher (deploys the theme from GitHub, including private repos) | — |

The first five are the original plugin code with only their bootstrap changed. Their data (post types, options, the `wp_purity_*` tables) is untouched.

While an old plugin is still active, its theme module stays off and wp-admin shows a notice. Deactivate the plugin to switch over.

- **Enquiries** (wp-admin → Enquiries): submissions from the home-page form. Each one is emailed to the same two addresses the Elementor form used. Change the recipients with the `purity_enquiry_emails` filter. Older Elementor submissions remain in the `wp_e_submissions` table.
- **Google Reviews** (wp-admin → Google Reviews): imported once from Trustindex's table and editable there. The "Verified by Trustindex" badge has been removed.
- **YouTube feed**: reads the channel's public RSS feed (no API key) and caches it for an hour, keeping a backup copy.

## Deploying from GitHub

The theme deploys itself from GitHub (module `github-deploy`, wp-admin → Appearance → Theme Deploy), so WP Pusher isn't needed. It works with a public or a private repository.

- **Deploy now** downloads the latest commit on the branch and replaces the theme's files. The theme folder keeps its current name.
- **Push-to-deploy**: add the webhook shown on that page to the GitHub repo (Settings → Webhooks, content type `application/json`, the secret from the page, push event only). Every push to the branch then deploys within a few seconds. Requests without GitHub's signature are rejected.
- **Private repository**: create a fine-grained personal access token (GitHub → Settings → Developer settings → Fine-grained tokens) limited to this repository, with *Contents: Read-only*. Paste it on the Theme Deploy page, or add `define( 'PURITY_DEPLOY_TOKEN', 'github_pat_…' );` to `wp-config.php`. Replace it before it expires; the page shows GitHub's error if it stops working.
- A theme folder that is a git checkout (like a local development copy) refuses to deploy, so a deploy can never wipe your repo.

The status table on the page shows the deployed commit, the latest commit on GitHub and the last error. The `purity_deployed` action fires after each deploy (for example, to purge a page cache).

First-time setup on a site that doesn't have this module yet: install the theme once by any means (WP Pusher while the repo is still public, or upload a zip), then configure Theme Deploy, then make the repo private if you want and remove WP Pusher so the two don't both deploy.

Never edit the theme's files through the WordPress dashboard. The next deploy overwrites them. Change them in git and push.

## Going live

1. Install the theme (see "First-time setup" above), then activate **Purity Tutoring** (Appearance → Themes). Activation assigns `main-menu` to the Primary location and carries over Astra's logo.
2. Load any front-end page once so the Google reviews import runs. It must run before Trustindex is deleted, because deleting the plugin can drop its table.
3. Deactivate, then delete, these plugins: Elementor, Elementor Pro, Extensions for Elementor Form, Class Registration Cards, Purity SEO Sync (both), Purity Tutoring Form, Site Reviews Integration, Smart WhatsApp Enquiries, Student Testimonials, Feeds for YouTube Pro, Widgets for Google Reviews.
4. Also remove, as planned: Astra, Internal Link Juicer, NitroPack, WP-Optimize, UpdraftPlus and WP Migrate DB Pro. Then delete their leftovers: `wp-content/mu-plugins/wp-migrate-db-pro-compatibility.php`, plus WP-Optimize's `advanced-cache.php` and `define('WP_CACHE', true)` in `wp-config.php`. Keep `mu-plugins/burst_rest_api_optimizer.php`, because Burst stays.
5. Keep: Rank Math, Site Kit, All-in-One Security, Burst Statistics, Akismet.
6. If it's present, delete `wp-content/mu-plugins/purity-preview.php`. It was a local-only preview switch used during the rebuild.
