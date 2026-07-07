# Fioritura

A self-contained, bilingual (中文 / English) WordPress theme, derived from the
open-source **Sakura** theme by mashirozx (GPL-2.0). Fioritura has been
de-branded, desensitized, and cleaned for redistribution.

## Credits & License

- Based on **Sakura** (https://github.com/mashirozx/Sakura), GPL-2.0.
- Theme-options framework: Options Framework by Devin Price (GPL-2.0).
- Fioritura is released under the **GNU General Public License v2 or later**
  (see `LICENSE`).

## Install

1. Copy the `Fioritura/` folder into `wp-content/themes/`.
2. In WordPress admin: **Appearance → Themes → activate Fioritura**.
3. Configure under **Appearance → Fioritura 主题设置** (site title, avatar,
   footer credit, social links, colors, etc.).

## Before you deploy publicly — please read

This theme was extracted from a live single-site install. The following are
**intentionally NOT bundled / not yet localized** — review them for your use:

- **Owner data is removed.** Personal email/name/photo/IDs were stripped. Set
  your own in *Fioritura 主题设置* and in `footer.php` / `footer-front.php`
  (the "Crafted by Your Name" credit) and the placeholder avatar in
  `images/avatar.jpg`.
- **Live2D (看板娘) is OFF by default** — no model is bundled (the original
  model was third-party licensed). To enable, drop a Live2D model under
  `assets/live2d/<Model>/` and update the paths in the Live2D enqueue block in
  `functions.php`.
- **Skin backgrounds are local sample assets.** Review `assets/skin-bg/*` before
  publishing, or replace them with your own under *Fioritura 主题设置 → 切换网页背景*.
- **Optional remote assets.** Some runtime code historically loaded from
  third-party CDNs (jsdelivr, 2heng.xin, api.mashiro.top, cn.gravatar.com,
  fonts.googleapis.com). These still exist in `functions.php`, `inc/swicher.php`,
  `inc/api.php`, `inc/theme_plus.php`, `inc/classes/*`. For a fully self-hosted
  build, localize or disable them. They are documented but **not** removed in
  this package.
- **Third-party integrations** (image hosts, Bilibili bangumi, CNZZ stats,
  Qiniu/cover CDN) were removed from the settings panel; residual code paths may
  remain and are inert without configuration.
- **Private site modules are not included.** The original site's private test
  module and related answer/content files were removed before publication. Keep
  `page-test.php`, `inc/test-earapp-*.php`, and any `wp-test/` assets out of Git.
- **Asset licensing still matters.** Before publishing, review bundled images,
  fonts, icons, cursor files, wallpapers, and manifest gallery images. See
  `OPEN_SOURCE_CHECKLIST.md`.

## Testing

Test on a fresh WordPress install before publishing. At minimum, activate the
theme, open the home page, a post page, archives, comments, search, contact, and
the admin theme options page.

## Requirements

- WordPress (tested lineage: 6.x)
- PHP 8.x
