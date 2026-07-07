# Open Source Checklist

Before publishing this repository:

- Confirm all bundled images, fonts, icons, cursor files, and wallpapers are licensed for redistribution.
- The previously bundled Founder/FZ logo font files were removed for safer redistribution.
- Confirm `images/avatar.*`, `images/logo.png`, `manifest/gallary/*`, `manifest/jpeg/*`, `manifest/webp/*`, and `assets/skin-bg/*` are acceptable to publish.
- Do not commit production `wp-config.php`, SMTP credentials, Cloudinary credentials, Bilibili cookies, API tokens, database dumps, logs, or backups.
- The private test module has been removed from the public theme package. Keep `page-test.php`, `inc/test-earapp-*.php`, and any `wp-test/` assets out of Git.
- Review optional remote integrations in `functions.php`, `inc/api.php`, `inc/classes/*`, and `inc/theme_plus.php` before deploying a fully self-hosted site.
- Re-test comment image upload and contact form behavior on a fresh WordPress install if those features are enabled.
