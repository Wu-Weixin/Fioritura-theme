# Fioritura

<p align="center">
  <img src="assets/readme/fioritura-cover.png" alt="Fioritura 特色图：会唱歌的小房间" width="100%">
</p>

**Fioritura** 是我为自己的个人网站 [www.wuweixin.art](https://www.wuweixin.art/) 做的 WordPress 主题。  
它基于开源主题 [Sakura](https://github.com/mashirozx/Sakura) 改造，但已经被我一路打磨成了一个更适合作曲家、音乐创作者和个人作品集的小站主题。
在设计方向上，它也参考了 Sakura 分支主题 [Sakurairo](https://github.com/mirai-mamori/Sakurairo) 的部分思路：更柔和的二次元氛围、更强的个人站表达，以及比传统博客更丰富的首页和页面体验。

Fioritura 在音乐里有“装饰音、花腔、旋律性的点缀”的意思。  
所以这个主题也不是只想做一个普通博客皮肤，而是想做成一个有音乐感、有纸张温度、也有一点点二次元小灵魂的创作者小窝。(*´▽｀*)

> Demo / 我的样板站：[www.wuweixin.art](https://www.wuweixin.art/)  
> 这是我自己的作曲家个人网站，也是 Fioritura 最原本的样子。你可以先看看它的首页、Biography、Audio、Score、Thesis、Video、Text、Links&留言板 和 Contact，再决定要怎么改成你自己的小世界。

Repository: <https://github.com/Wu-Weixin/Fioritura-theme>

## 为什么做它

我想要的网站不是一个冷冰冰的文章列表。  
它应该像一个能慢慢逛的小房间：进门先看到封面和名字，往里有作品、乐谱、论文、影像、文字、友链、留言，也有一些小机关和轻轻的动效。

Fioritura 就是为了这种感觉做的：

- 首页像一个小舞台，适合放头像、名字、短句、社交入口和代表性封面。
- 作品页可以按 Audio、Score、Thesis、Video 这样的媒介分开整理。
- Biography 可以写正式履历，也可以用 BotUI 做一段可爱的对话式自我介绍。
- 留言板和友链更像朋友来串门的地方，而不是普通评论区。
- 音乐播放器、音符分隔线、花朵 favicon、暖纸色背景，都尽量围绕“音乐创作者的小站”来设计。
- 在 Sakura 的基础骨架之外，也吸收了 [Sakurairo](https://github.com/mirai-mamori/Sakurairo) 那种更柔软、更有角色感的个人站气质。

## 从我的网站看 Fioritura

如果你想知道这个主题最终能长成什么样，可以直接参考 [www.wuweixin.art](https://www.wuweixin.art/)。

建议重点看看：

- **Home**：全屏封面、个人标识、社交入口、背景切换，负责第一眼的氛围。
- **Biography**：传记页可以同时承载正式介绍和互动对话。
- **My Works**：Audio / Score / Thesis / Video 分栏，更适合创作者整理不同类型的作品。
- **Text**：保留博客阅读体验，用来写随笔、札记、文章。
- **Links&留言板**：友链和留言做成更轻松的会客厅。
- **Contact**：放邮箱、社交账号和合作方式。

## 适合谁

- 想做个人博客，但又不想只是一排文章卡片的人。
- 作曲、演奏、写作、影像、设计、绘画等创作者。
- 喜欢 Sakura 的轻盈感，但希望网站更像“自己的作品空间”的用户。
- 想做中英文并存个人站的人。
- 喜欢一点点可爱、一点点二次元、一点点音乐气质的人。🎼

## 设计小心思

- **音乐感**：音符分隔线、文章音乐播放器、音乐加载动画、花朵音符 favicon。
- **纸感**：暖色背景、柔和阴影、轻微磨砂，让页面像纸张、谱面和私人手账。
- **玻璃导航**：顶部导航和一些悬浮控件使用半透明、模糊和轻量阴影，不抢内容的戏。
- **Sakurairo 式的柔和气氛**：参考了 [Sakurairo](https://github.com/mirai-mamori/Sakurairo) 在二次元个人站里那种更轻、更软、更愿意表达“站主本人”的方向。
- **首页骰子**：首页导航里有一个骰子按钮，可以切换封面背景，像抽一张今日小卡片。
- **传记对话**：BotUI 不是必须项，但很适合做一段“和站主聊天”的介绍。
- **留言便签墙**：留言板用了纸片、图钉、错落阴影，让访客留言更像贴在墙上的小纸条。
- **本地音乐播放器**：用 `[ww_music]` 短代码可以在文章里插入单曲或播放列表。

## 页面模板

主题里整理了这些页面模板：

- `page-biography.php`：传记 / 对话式个人简介页。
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

在文章或页面里这样写：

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

## 开站前请先替换

这个仓库是公开主题，不是我的整站内容备份。  
如果你要拿去做自己的站，请先把这些换成你自己的东西：

- `images/avatar.jpg`、`images/avatar.jpeg`：头像。
- `assets/img/name-art.png`：传记页标题图。
- `assets/img/seal/*`、`assets/img/poem-seal.png`：印章类装饰图。如果你不想用我的风格，请换掉它们。
- `assets/skin-bg/*`：背景图。
- `footer.php`、`footer-front.php`、`functions.php` 中的页脚署名或站主相关文案。
- `inc/ww-seo.php` 中的站主身份、简介和结构化数据。
- `assets/botui/botui-init.js` 中的传记对话。

## 开源说明

Fioritura 是我从自己的网站主题里整理出来并清理后开源的版本。  
私有测试模块、个人 favicon、BotUI 个人照片和明显的私人介绍内容已经移除。发布你自己的 fork 前，仍建议检查图片、字体、背景、头像、印章、音乐和第三方素材授权。

主题基于 Sakura，遵循 GPL-2.0-or-later。详见 `LICENSE`。  
也请阅读 `OPEN_SOURCE_CHECKLIST.md`，里面记录了发布前需要复核的素材和远程服务。

## Credits

- Based on [Sakura](https://github.com/mashirozx/Sakura), GPL-2.0.
- Also inspired by [Sakurairo](https://github.com/mirai-mamori/Sakurairo), a Sakura-family theme, especially its softer personal-site atmosphere.
- Options Framework by Devin Price, GPL-2.0.
- Plyr, BotUI, Vue and other bundled libraries retain their respective licenses.

---

# Fioritura

**Fioritura** is the WordPress theme I built for my own website: [www.wuweixin.art](https://www.wuweixin.art/).  
It started from the open-source [Sakura](https://github.com/mashirozx/Sakura) theme, then gradually became a music-oriented personal site theme for composers, creators, and portfolio blogs.
Its design also references parts of [Sakurairo](https://github.com/mirai-mamori/Sakurairo), a Sakura-family theme: a softer anime-inspired atmosphere, a stronger sense of personal identity, and a richer homepage / page experience than a traditional blog.

In music, *fioritura* means an ornamental melodic flourish.  
That is also the feeling I wanted for this theme: a creator's little room with music, warm paper, soft glass, gentle motion, and a tiny bit of anime charm. (*´▽｀*)

> Live demo / my own site: [www.wuweixin.art](https://www.wuweixin.art/)  
> This is the original home of Fioritura. You can inspect the homepage, Biography, Audio, Score, Thesis, Video, Text, Links & message board, and Contact pages to see how the theme is meant to feel in use.

Repository: <https://github.com/Wu-Weixin/Fioritura-theme>

## Why I Made It

I did not want my website to feel like a plain list of posts.  
I wanted it to feel like a small room people can wander through: a cover at the entrance, then works, scores, papers, videos, writing, friends, messages, and little interactive details.

Fioritura was made for that kind of site:

- The homepage works like a small stage for avatar, name, motto, social links, and cover visuals.
- Works can be organized by medium, such as Audio, Score, Thesis, and Video.
- Biography can be formal, playful, or both, with an optional BotUI dialogue.
- The friends and message board page feels more like a visiting room than a default comment list.
- Music player, note dividers, flower-note favicon, and warm paper tones all serve the music-creator identity.
- Beyond Sakura's base structure, it also borrows some of [Sakurairo](https://github.com/mirai-mamori/Sakurairo)'s softer and more characterful personal-site feeling.

## Learn From My Site

The best reference is [www.wuweixin.art](https://www.wuweixin.art/).

Useful places to inspect:

- **Home**: full-screen cover, personal mark, social links, and background switching.
- **Biography**: formal biography plus an interactive introduction.
- **My Works**: Audio / Score / Thesis / Video archives for creative work.
- **Text**: a more traditional reading space for essays and notes.
- **Links & Message Board**: friends and comments presented as a warmer visiting-room page.
- **Contact**: email, social links, and collaboration information.

## Who It Is For

- Personal bloggers who want more than a row of post cards.
- Composers, performers, writers, designers, filmmakers, artists, and other creators.
- Users who like Sakura's light interaction style but want something closer to a personal portfolio.
- Bilingual Chinese / English personal sites.
- People who like a little cuteness, a little anime feeling, and a little music in the interface.

## Design Details

- **Musical feeling**: note dividers, article music player, music loading motif, and a flower-note favicon.
- **Paper warmth**: warm backgrounds, soft shadows, and a notebook-like atmosphere.
- **Glass navigation**: translucent navigation and floating controls with blur and soft shadows.
- **Sakurairo-like softness**: part of the visual direction comes from [Sakurairo](https://github.com/mirai-mamori/Sakurairo)'s lighter, gentler, more expressive personal-site mood.
- **Homepage dice**: a dice button switches the cover background, like drawing a small daily card.
- **Biography dialogue**: BotUI can turn the biography into a short chat with the site owner.
- **Pinned-note message board**: friends and messages are styled like small paper notes.
- **Local music player**: `[ww_music]` embeds a single track or playlist in posts and pages.

## Included Templates

- `page-biography.php`: biography / interactive introduction page.
- `page-contact.php`: contact page.
- `page-friends.php`: friends page.
- `page-links.php`: message / links page.
- `page-archive.php`: archive page.

Features include:

- Chinese and English language files
- homepage cover and random background switching
- dark mode and skin switching
- PJAX transitions
- table of contents, image lightbox, copy notice
- comment emoji panel, image preview, and local avatar fallback
- optional Live2D shell
- JSON-LD / Open Graph / Twitter Card output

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

This repository is a public theme package, not a full backup of my website.  
Before using it for your own site, replace:

- `images/avatar.jpg`, `images/avatar.jpeg`
- `assets/img/name-art.png`
- `assets/img/seal/*`, `assets/img/poem-seal.png`
- `assets/skin-bg/*`
- footer credits in `footer.php`, `footer-front.php`, and related functions
- owner metadata in `inc/ww-seo.php`
- biography dialogue in `assets/botui/botui-init.js`

## Open Source Notes

Fioritura is the cleaned open-source version of the theme I built for my own website.  
Private test modules, personal favicon files, the BotUI personal photo, and obvious private biography text have been removed. Please still review bundled images, fonts, icons, wallpapers, music, and third-party assets before publishing your own fork.

Fioritura is released under GPL-2.0-or-later. See `LICENSE` and `OPEN_SOURCE_CHECKLIST.md`.

## Credits

- Based on [Sakura](https://github.com/mashirozx/Sakura), GPL-2.0.
- Also inspired by [Sakurairo](https://github.com/mirai-mamori/Sakurairo), a Sakura-family theme, especially its softer personal-site atmosphere.
- Options Framework by Devin Price, GPL-2.0.
- Bundled third-party libraries retain their own licenses.
