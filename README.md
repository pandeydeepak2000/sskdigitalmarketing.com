# sskdigitalmarketing.com

WordPress site for **SSK Digital Marketing** – practical guides on SEO, paid ads,
marketing automation and conversion optimisation.

## Structure

| Path | What it is |
| --- | --- |
| `wp-content/themes/twentytwentyfive/` | Customised block theme (SSK design) |
| `…/inc/ssk-site.php` | SEO meta, AdSense / GA4 / Search Console settings, `ads.txt`, security |
| `…/assets/css/ssk-site.css` | Site design (pine green · saffron · cream) |
| `deploy/ssk-setup.php` | One-time DB setup: pages, images, URLs (CLI only) |
| `deploy/ssk-pages.php` | Text of About / Contact / Privacy / Terms / Disclaimer |

`wp-config.php` and database dumps are **not** in git – they stay on the server.

## Deploy on cPanel (Terminal)

```bash
cd ~/sskdigitalmarketing.com          # folder that contains wp-config.php
cp -p wp-config.php ~/wp-config.ssk.bak
git fetch origin main && git reset --hard origin/main
[ -f wp-config.php ] || cp -p ~/wp-config.ssk.bak wp-config.php
php deploy/ssk-setup.php
```

## AdSense

WP Admin → **Settings → Ads & Analytics** → paste your `ca-pub-…` ID.
This adds the AdSense code to every page and serves `/ads.txt` automatically.
