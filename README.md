# Fioritura

**Fioritura** 是一个面向个人博客、音乐创作者和作品集站点的 WordPress 主题。  
它基于开源主题 [Sakura](https://github.com/mashirozx/Sakura) 改造，但目标不是做一个通用皮肤，而是做一个有“音乐感、纸感、个人气息”的创作者小站。

Fioritura 这个词在音乐里有“装饰音、花腔、旋律性的点缀”的意思。这个主题的设计也围绕这个概念展开：全屏封面、暖色宣纸感、透明玻璃导航、音符与花、音乐播放器、作品归档、互动传记、友链和留言板，都服务于一个更像“个人作品空间”的网站体验。

> Demo / 样板站：[www.wuweixin.art](https://www.wuweixin.art/)  
> 这是 Fioritura 的原型站：一个作曲家个人网站，包含 Biography、Audio、Score、Thesis、Video、Text、Links&留言板、Contact 等栏目。建议先浏览样板站，再决定如何配置自己的首页、作品页、传记页和留言板。

Repository: <https://github.com/Wu-Weixin/Fioritura-theme>

## 从样板站看 Fioritura

Fioritura 不是从空白模板开始设计的，而是从 [www.wuweixin.art](https://www.wuweixin.art/) 这个真实站点中整理出来的。样板站展示的是一个作曲家的个人空间：前台不是单纯的信息列表，而是把作品、传记、论文、影像、友链和留言组织成一个有舞台感的小型档案馆。

你可以重点看这些地方：

- **Home**：全屏封面、个人标识、社交入口和背景切换，建立第一眼的个人气质。
- **Biography**：对话式传记与长文履历并存，既轻松也能承载正式介绍。
- **My Works**：Audio、Score、Thesis、Video 分开归档，适合作曲家、音乐人或任何需要按媒介展示作品的创作者。
- **Links&留言板**：友链和留言合并成更像私人会客厅的页面，而不是冷冰冰的评论列表。
- **Contact**：保留独立联系入口，适合放邮箱、社交媒体和合作方式。

## 适合谁

- 个人博客作者，尤其是想让网站比普通文章列表更有记忆点的人。
- 作曲、演奏、影像、写作、设计等创作者，用来展示作品、文章、乐谱、音频和项目。
- 喜欢 Sakura 的轻盈动效，但希望站点更偏“个人品牌 / 作品集 / 音乐气质”的用户。
- 需要中英文并存的个人站点。

## 设计亮点

- **首页是一张舞台。** 首页封面采用接近一屏的沉浸式布局，适合放头像、名字、短句、社交入口和代表性视觉图。
- **音乐是视觉语言的一部分。** 主题里有音符分隔线、音乐加载动画、文章内音乐播放器，以及带音乐气质的 favicon。
- **暖纸色与玻璃感。** 页面大量使用暖纸底、半透明层、柔和阴影和轻量模糊，让内容有手稿、谱纸和私人书桌的感觉。
- **不是纯装饰。** 背景切换、深色模式、PJAX 过渡、评论灯箱、归档折叠、文章目录等功能都已经整合进主题。
- **互动传记页。** `page-biography.php` 使用本地 BotUI 做对话式介绍，默认文案已脱敏，可以改成自己的经历和作品引导。
- **留言板更像便签墙。** 友链 / 留言相关样式做成更轻松的卡片、图钉和纸张效果，不只是默认评论列表。
- **本地音乐播放器。** 通过 `[ww_music]` 短代码在文章里插入单曲或多曲列表，适合发布作品、Demo 或练习录音。

## 页面与功能

主题内置或整理了这些页面模板：

- `page-biography.php`：对话式个人简介页。
- `page-contact.php`：联系页。
- `page-friends.php`：友链页。
- `page-links.php`：留言 / 友链入口页。
- `page-archive.php`：归档页。

常见功能包括：

- 中英文语言文件：`languages/zh_CN.*`、`languages/en_US.*`
- 首页封面与随机背景切换
- 深色模式与皮肤切换
- PJAX 页面过渡
- 文章目录、图片灯箱、复制版权提示
- 评论区表情、图片预览和本地回退头像
- 可选 Live2D 看板娘外壳
- JSON-LD / Open Graph / Twitter Card 基础 SEO 输出

## 音乐短代码

在文章或页面中使用：

```text
[ww_music]
曲名 | 音频URL | 作者/演奏者 | 封面URL
第二首曲子 | 音频URL | 作者/演奏者 | 封面URL
[/ww_music]
```

只写一行时显示单曲播放器；写多行时显示可切换曲目列表。播放器使用本地 Plyr 资源，只有页面真正用到 `[ww_music]` 时才加载相关脚本和样式。

## 安装

1. 下载或克隆本仓库。
2. 将 `Fioritura/` 文件夹放入 WordPress 的 `wp-content/themes/`。
3. 在后台进入 **外观 → 主题**，启用 Fioritura。
4. 进入 **外观 → Fioritura 主题设置**，填写站点标题、头像、社交链接、SEO、背景、评论和页脚等信息。
5. 根据需要创建传记页、联系页、友链页和归档页，并选择对应页面模板。

## 开站前建议先替换

这些文件和配置最适合换成你自己的内容：

- `images/avatar.jpg`、`images/avatar.jpeg`：默认头像。
- `assets/img/name-art.png`：传记页标题图。
- `assets/img/seal/*`、`assets/img/poem-seal.png`：印章类装饰图。如果它们是私人印章，请不要直接开源或公开使用。
- `assets/skin-bg/*`：站点背景图。
- `footer.php`、`footer-front.php`、`functions.php` 中的页脚署名或站主相关文案。
- `inc/ww-seo.php` 中的站主身份、简介和结构化数据。
- `assets/botui/botui-init.js` 中的传记对话。
- README 顶部的 Demo / 样板站链接。如果你是直接 fork 本仓库，可以把它换成自己的站点。

## 开源说明

Fioritura 从一个真实线上站点整理而来，已经移除了私有测试模块、个人 favicon、个人 BotUI 照片和明显的私人介绍内容。但如果你要把它用于自己的公开仓库，仍建议再检查一遍图片、字体、背景、头像、印章、音乐和第三方素材的授权。

主题基于 Sakura，遵循 GPL-2.0-or-later。详见 `LICENSE`。  
也请阅读 `OPEN_SOURCE_CHECKLIST.md`，里面记录了发布前需要复核的素材和远程服务。

## Credits

- Based on [Sakura](https://github.com/mashirozx/Sakura), GPL-2.0.
- Options Framework by Devin Price, GPL-2.0.
- Plyr, BotUI, Vue and other bundled libraries retain their respective licenses.

---

# Fioritura

**Fioritura** is a WordPress theme for personal blogs, music creators, and portfolio sites.  
It is derived from the open-source [Sakura](https://github.com/mashirozx/Sakura) theme, but it has been reshaped into a more personal, music-oriented creator site.

In music, *fioritura* means an ornamental melodic flourish. The theme follows that idea visually: a full-screen cover, warm paper tones, translucent navigation, flowers and notes, music playback, archives, an interactive biography, friends, and a message board.

> Live demo: [www.wuweixin.art](https://www.wuweixin.art/)  
> This is the original Fioritura site: a composer's personal website with Biography, Audio, Score, Thesis, Video, Text, Links & message board, and Contact sections.

Repository: <https://github.com/Wu-Weixin/Fioritura-theme>

## Learn From The Demo

Fioritura was not designed as an abstract starter theme. It was extracted and cleaned from [www.wuweixin.art](https://www.wuweixin.art/), a real composer portfolio site. The demo shows how the theme turns biography, works, papers, videos, friends, and comments into a small personal archive with a stage-like first impression.

Useful places to inspect:

- **Home**: full-screen cover, personal mark, social links, and background switching.
- **Biography**: interactive BotUI introduction plus a long-form formal biography.
- **My Works**: Audio, Score, Thesis, and Video archives for media-based creative work.
- **Links & Message Board**: friends and comments presented as a warmer visiting-room page.
- **Contact**: a dedicated place for email, social links, and collaboration information.

## Who It Is For

- Personal bloggers who want a site with a stronger visual identity.
- Composers, performers, writers, designers, filmmakers, and other creators.
- Users who like Sakura's light interaction style but want something closer to a personal brand or portfolio.
- Bilingual Chinese / English personal sites.

## Highlights

- **A stage-like homepage.** The home cover is designed as a first impression for avatar, name, motto, social links, and visual identity.
- **Music as interface language.** Fioritura includes note-shaped dividers, a music loading motif, an article music player, and a flower-note favicon.
- **Warm paper and glass.** The visual system uses warm paper backgrounds, translucent surfaces, soft shadows, and light blur.
- **Practical interactions.** Background switching, dark mode, PJAX transitions, image lightbox, archive folding, and article navigation are integrated.
- **Interactive biography.** `page-biography.php` uses local BotUI assets for a replaceable dialogue-style bio.
- **Message board styling.** The friends / message area uses paper-note and pin-inspired cards instead of plain comment lists.
- **Local music player.** Use the `[ww_music]` shortcode to embed a single track or a playlist inside posts and pages.

## Included Templates

- `page-biography.php`: interactive biography page.
- `page-contact.php`: contact page.
- `page-friends.php`: friends page.
- `page-links.php`: message / links page.
- `page-archive.php`: archive page.

## Music Shortcode

```text
[ww_music]
Title | Audio URL | Artist | Cover URL
Second track | Audio URL | Artist | Cover URL
[/ww_music]
```

One line creates a single player. Multiple lines create a playlist. The player uses local Plyr assets and only loads when the shortcode is present.

## Installation

1. Download or clone this repository.
2. Put the `Fioritura/` folder into `wp-content/themes/`.
3. Activate Fioritura in **Appearance → Themes**.
4. Configure the theme in **Appearance → Fioritura Theme Options**.
5. Create pages for biography, contact, friends, and archives, then assign the matching templates.

## Replace Before Publishing

Review and replace these before using the theme publicly:

- `images/avatar.jpg`, `images/avatar.jpeg`
- `assets/img/name-art.png`
- `assets/img/seal/*`, `assets/img/poem-seal.png`
- `assets/skin-bg/*`
- footer credits in `footer.php`, `footer-front.php`, and related functions
- owner metadata in `inc/ww-seo.php`
- biography dialogue in `assets/botui/botui-init.js`
- the live demo link at the top of this README, if you are publishing your own fork

## Open Source Notes

Fioritura was extracted from a real site and cleaned for redistribution. Private test modules, personal favicon files, the BotUI personal photo, and obvious private biography text have been removed. Still, please review bundled images, fonts, icons, wallpapers, music, and third-party assets before publishing your own fork.

Fioritura is released under GPL-2.0-or-later. See `LICENSE` and `OPEN_SOURCE_CHECKLIST.md`.

## Credits

- Based on [Sakura](https://github.com/mashirozx/Sakura), GPL-2.0.
- Options Framework by Devin Price, GPL-2.0.
- Bundled third-party libraries retain their own licenses.
