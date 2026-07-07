/* ============================================================================
 * live2d-local.js — Stage 2G-04B/04C, redone in 2G-04E.
 * LOCAL-only 看板娘: Cubism2 model from child appv4 (no prod URL, no api/index.php), 6 local
 * costumes, local tips.json + greeting + LOCAL idle (no api.2heng.xin/hitokoto), model-click talk.
 * 2G-04E: 4 icon buttons (Talk/Switch/Save/Hide) bound via data-act (no inline onclick);
 * costume-aware tips offsets; Hide collapses model+tips and shows a small restore button;
 * X-axis drag (threshold 6px); tips/tools are inside .prpr so they follow drag.
 * 0 eval/Function/document.write, 0 cookie/localStorage, 0 remote, 0 api/index.php.
 * ========================================================================== */
(function () {
    var $ = window.jQuery;
    var CFG = window.wwLive2D || {};
    var COSTUMES = (CFG.costumes && CFG.costumes.length) ? CFG.costumes : (CFG.model ? [CFG.model] : []);
    var TIPS_URL = CFG.tips || '';
    // 2G-06B i18n: pick the 看板娘 language from the BROWSER language. zh* (zh-CN/zh-TW/zh-HK/zh-Hans/
    // zh-Hant -> Simplified & Traditional) -> Chinese; anything else -> English. 100% client-side
    // (navigator.language); NO server call, NO extra request (both languages are bundled here + in
    // tips.json). The model / textures / motions are language-independent and unchanged.
    var LANG = (function () {
        try {
            var l = (navigator.language || (navigator.languages && navigator.languages[0]) || '').toLowerCase();
            return l.indexOf('zh') === 0 ? 'zh' : 'en';
        } catch (e) { return 'zh'; }
    })();
    var IDLE_I18N = {
        zh: ['今天也要元气满满哦~', '要不要休息一下，喝杯茶？', '看屏幕久了记得抬头看看远方~',
             '有什么想对我说的吗？', '保持微笑，会有好事发生的 ^_^', '摸鱼也要适度啦 (｡･ω･｡)'],
        en: ['Stay full of energy today~', 'How about a little break and a cup of tea?',
             'Been staring at the screen a while — look into the distance for a bit~',
             'Anything you want to tell me?', 'Keep smiling, good things will happen ^_^',
             'Slacking off is fine in moderation (。・ω・。)']
    };
    var IDLE = (CFG.idle && CFG.idle.length) ? CFG.idle : (IDLE_I18N[LANG] || IDLE_I18N.zh);
    var MSG = {
        zh: { console: '哈哈，你打开了控制台，是想看看我的秘密吗？',
              copy: '你都复制了些什么呀，转载要记得加上出处哦',
              dress: '换好新衣服啦，好看吗？(*/ω＼*)',
              saved: '保存成功啦！', back: '我回来啦～' },
        en: { console: 'Haha, you opened the console — want to peek at my secrets?',
              copy: 'What did you just copy? Remember to credit the source when reposting~',
              dress: 'All changed! Do I look good? (*/ω＼*)',
              saved: 'Saved successfully!', back: "I'm back~" }
    };
    function MT(k) { return (MSG[LANG] && MSG[LANG][k]) || MSG.zh[k]; }
    // Costume-aware tips offsets (model.moc is shared, so defaults are uniform; tunable per costume).
    // Tip offsets per costume (model.moc is SHARED across all 6 -> identical silhouette -> uniform;
    // each is tunable: left/bottom desktop px, mleft/mbottom mobile px, rot deg tilt, arrow % along bottom).
    var TIP = { left: 40, bottom: 192, mleft: 30, mbottom: 150, rot: -1.6, arrow: 60 };
    var COSTUME_TIP_OFFSETS = {
        0: TIP, /*default*/ 1: TIP, /*Sakura*/ 2: TIP, /*Maid*/
        3: TIP, /*Witch*/   4: TIP, /*Qipao*/  5: TIP  /*Sailor*/
    };
    var idx = 0, inited = false, idleTimer = null;

    function curModel() { return COSTUMES[idx] || CFG.model || ''; }
    function prpr() { return document.querySelector('.prpr'); }
    function isMobile() { return (window.innerWidth || 9999) <= 600; }
    // 2G-04H: clear a text selection ONLY when it was made inside the Live2D UI, so it never
    // disturbs the user's article/comment selections. Fixes the lingering black 'selected' bar.
    function clearLive2DSelection() {
        try {
            var sel = window.getSelection && window.getSelection();
            if (!sel || !sel.rangeCount || !sel.removeAllRanges) { return; }
            var n = sel.anchorNode;
            if (n && n.nodeType === 3) { n = n.parentNode; }
            if (n && n.closest && n.closest('.prpr, #ww-l2d-restore')) { sel.removeAllRanges(); }
        } catch (e) {}
    }
    window.ww_live2d_clear_selection = clearLive2DSelection;

    function loadModel() {
        try {
            if (typeof window.loadlive2d !== 'function') { return false; }
            if (!document.getElementById('live2d')) { return false; }
            window.loadlive2d('live2d', curModel());
            return true;
        } catch (e) { if (window.console) { console.warn('live2d load skipped', e); } return false; }
    }

    /* ---- costume-aware tips placement ---- */
    function positionTipsForCurrentCostume() {
        try {
            var p = prpr(); if (!p) { return; }
            p.setAttribute('data-costume', String(idx));
            var o = COSTUME_TIP_OFFSETS[idx] || COSTUME_TIP_OFFSETS[0];
            var mob = isMobile();
            // drive the bubble via CSS vars on .prpr (the float keyframes read --ww-tip-rot);
            // the tip is a child of .prpr so it follows drag/hide/restore automatically.
            p.style.setProperty('--ww-tip-left', (mob ? o.mleft : o.left) + 'px');
            p.style.setProperty('--ww-tip-bottom', (mob ? o.mbottom : o.bottom) + 'px');
            p.style.setProperty('--ww-tip-rot', (o.rot != null ? o.rot : -1.6) + 'deg');
            p.style.setProperty('--ww-tip-arrow-left', (o.arrow != null ? o.arrow : 60) + '%');
        } catch (e) {}
    }

    /* ---- tips bubble ---- */
    var wwTipLockUntil = 0, wwHideTimer = null;
    function showMessage(text, timeout, opts) {
        try {
            if (!$) { return; }
            opts = opts || {};
            var wwNow = Date.now();
            // 锁定期内忽略 hover/idle 提示,避免它们顶掉告别/还原等重要台词(例如鼠标停在弹出的模型上触发'快把手拿开')
            if (!opts.force && wwNow < wwTipLockUntil) { return; }
            if (opts.lock) { wwTipLockUntil = wwNow + opts.lock; }
            if (Array.isArray(text)) { text = text[Math.floor(Math.random() * text.length)]; }
            var $t = $('.mashiro-tips'); if (!$t.length) { return; }
            positionTipsForCurrentCostume();
            // 换人立刻切词:清掉上一条的隐藏计时 + 动画队列,直接设文本与不透明度(不做淡入,消除"换目标有延迟")
            if (wwHideTimer) { clearTimeout(wwHideTimer); wwHideTimer = null; }
            $t.stop(true, true).html(text).css('opacity', 1);
            wwHideTimer = setTimeout(function () { $t.fadeTo(200, 0); }, timeout || 5000);
            clearLive2DSelection();
        } catch (e) {}
    }
    window.ww_live2d_message = showMessage;
    function tpl(s, el) {
        // el 现在传 DOM 元素:{text}=可读文本, {title}=title 属性(友链卡=干净名字)。传字符串则当 {text} 兼容旧用法。
        var t = (el && el.nodeType) ? String(el.textContent || '').replace(/\s+/g, ' ').trim() : (el || '');
        var ti = (el && el.getAttribute) ? (el.getAttribute('title') || '') : '';
        return String(s).replace(/\{title\}/g, ti).replace(/\{text\}/g, t);
    }

    function bindTips() {
        if (!TIPS_URL || !$) { return; }
        $.getJSON(TIPS_URL, function (res) {
            (res.mouseover || []).forEach(function (tp) {
                $(document).on('mouseover.wwl2d', tp.selector, function () {
                    var txt = (LANG === 'en' && tp.text_en) ? tp.text_en : tp.text;
                    if (Array.isArray(txt)) { txt = txt[Math.floor(Math.random() * txt.length)]; }
                    showMessage(tpl(txt, this), 3000);
                });
            });
            (res.click || []).forEach(function (tp) {
                $(document).on('click.wwl2d', tp.selector, function () {
                    var txt = (LANG === 'en' && tp.text_en) ? tp.text_en : tp.text;
                    if (Array.isArray(txt)) { txt = txt[Math.floor(Math.random() * txt.length)]; }
                    showMessage(tpl(txt, this), 5000);
                });
            });
        });
    }

    /* 2G-06C 每个独立页面/归档的专属载入问候(中英随机);匹配不到的文章走 ART_GREET 暖场轮播。
       按 location.pathname 精确匹配(/audio/ -> 归档语;/audio/某文章 -> 文章池)。 */
    var PAGE_GREET = {
        zh: {
            biography: ["这是主人的自述呀,想更懂他就慢慢读吧~ (◍•ᴗ•◍)","主人站长的故事,都写在这一页里了呢","读读看,主人是怎么一步步走上作曲这条路的~"],
            link: ["这里是友链和留言板~ 留句话给主人吧,他会看到的哦 (๑˃̵ᴗ˂̵)","楼上都是主人的好朋友呢,往下就能留言啦~","念两句诗、说句悄悄话都可以哦,我陪着你~"],
            contact: ["有话想对主人说?写给他吧~ ✉️","别害羞,主人在等你消息呢 (◍•ᴗ•◍)","写几句,我帮你送到主人手里~","悄悄话也行,我不偷看哦 (๑˃̵ᴗ˂̵)"],
            musgpr: ["想聊音乐的话,尽管问 MusGPT 呀~ 💬","作曲、乐理、灵感…它都能陪你聊聊哦","有什么音乐上的疑问,这里问准没错 (◍•ᴗ•◍)"],
            audio: ["这里全是主人的音频作品~ 戴上耳机慢慢听 🎧","一首一首都是主人的心血,挑一首听听吧~","让主人的音乐陪你一会儿,好吗? (◍•ᴗ•◍)"],
            score: ["满屏的五线谱~ 主人的乐谱都收在这儿了 🎵","想跟着弹一曲吗?挑张谱子吧~","一个个音符,都是主人认真写下的哦"],
            video: ["主人的影像作品都在这里~ 找张舒服的椅子坐下吧 🎬","灯光、画面、声音…一起来看主人的片子~","想看动态的作品?这一页管够 (◍•ᴗ•◍)"],
            tesi: ["这里是主人的论文,满满都是学问呢 📖","学术味十足的一页,静下心来读读看?","主人认真钻研的成果,值得慢慢品哦"],
            testo: ["主人写的随笔和文稿都在这~ 字里行间都是心思呢 ✍️","想读点主人的文字吗?挑一篇坐下慢慢看~","这些文字,是主人安静时候的心里话哦"],
            blog: ["欢迎来逛主人的博客~ 记录着日常的点点滴滴 ⌨️","敲键盘的碎碎念都在这儿,随便翻翻吧~","博客里有主人的近况哦,来看看他最近怎么样 (◍•ᴗ•◍)"]
        },
        en: {
            biography: ["This is the master's own story — read slowly to know him better~ (◍•ᴗ•◍)","The tale of master Your Name is all written on this page~","Have a read — how the master found his way into composing~"],
            link: ["Friend links and the message board~ leave the master a note, he'll see it! (๑˃̵ᴗ˂̵)","Up there are the master's dear friends — scroll down to leave a message~","Share a verse or a little whisper — I'll keep you company~"],
            contact: ["Something for the master? Write away~ ✉️","Don't be shy — he's waiting to hear from you (◍•ᴗ•◍)","Drop a line, I'll deliver it~","A little secret's fine — I won't peek (๑˃̵ᴗ˂̵)"],
            musgpr: ["Feel like talking music? Just ask MusGPT~ 💬","Composing, theory, inspiration… it's happy to chat","Any music question — this is the place to ask~ (◍•ᴗ•◍)"],
            audio: ["All the master's audio works are here~ headphones on and enjoy 🎧","Every track is the master's labor of love — pick one to hear~","Let the master's music keep you company for a while~ (◍•ᴗ•◍)"],
            score: ["Staves everywhere~ the master's scores are all gathered here 🎵","Fancy playing one? Pick a score~","Every note here was written by the master with care~"],
            video: ["The master's videos are all here~ find a comfy seat 🎬","Lights, visuals, sound… come watch the master's films~","Want moving works? This page has plenty~ (◍•ᴗ•◍)"],
            tesi: ["Here are the master's theses — full of scholarship 📖","A very academic page — settle in for a read?","The fruit of the master's serious study, worth savoring~"],
            testo: ["The master's essays and drafts live here~ heart in every line ✍️","Fancy some of the master's writing? Pick one and settle in~","These words are the master's quiet thoughts~"],
            blog: ["Welcome to the master's blog~ little bits of everyday life ⌨️","Keyboard musings all here — browse around~","The blog has the master's latest — see how he's been~ (◍•ᴗ•◍)"]
        }
    };
    var ART_GREET = {
        zh: ["翻到这篇《{ti}》啦~ 主人写得可用心了,慢慢看哦 (◍•ᴗ•◍)","《{ti}》——这一篇挺有意思的,我陪你一起读~","正在读《{ti}》呀?读到喜欢的句子记得告诉我 (๑˃̵ᴗ˂̵)","《{ti}》,主人的又一份小心意,请慢用~"],
        en: ["You've reached “{ti}”~ the master wrote it with care, take your time (◍•ᴗ•◍)","“{ti}” — quite an interesting one, let's read together~","Reading “{ti}”? Tell me if you hit a line you love (๑˃̵ᴗ˂̵)","“{ti}”, another little gift from the master — enjoy~"]
    };
    function wwPageGreeting(ti) {
        var path = (location.pathname || '').replace(/^\/+|\/+$/g, '').toLowerCase();
        var P = PAGE_GREET[LANG] || PAGE_GREET.zh;
        var arr = P[path];
        if (arr && arr.length) { return arr[Math.floor(Math.random() * arr.length)]; }
        var F = ART_GREET[LANG] || ART_GREET.zh;
        return F[Math.floor(Math.random() * F.length)].replace(/\{ti\}/g, ti);
    }

    function greeting() {
        var text = '', isHome = /(^|\s)ww-home-fixed(\s|$)/.test(document.body.className) ||
                                 location.pathname.replace(/\/+$/, '') === '';
        if (document.referrer) {
            try {
                var h = new URL(document.referrer).hostname;
                if (h && h !== location.hostname) {
                    text = (LANG === 'en') ? ('Hello! A friend from ' + h + '~') : ('Hello! 来自 ' + h + ' 的朋友~');
                }
            } catch (e) {}
        }
        if (!text) {
            if (isHome) {
                var n = new Date().getHours();
                if (LANG === 'en') {
                    text = (n > 23 || n <= 5) ? "A night owl, huh? So late and still up — will you manage to wake up tomorrow?"
                         : (n <= 7) ? "Good morning! The whole day is ahead — a lovely day is about to begin."
                         : (n <= 11) ? "Morning! Going well? Don't sit too long — get up and move around!"
                         : (n <= 14) ? "It's noon — after a long morning, it's lunch time!"
                         : (n <= 17) ? "Afternoons make you sleepy~ how about a happy little nap?"
                         : (n <= 19) ? "Evening! The sunset outside is beautiful~"
                         : (n <= 21) ? "Good evening, how was your day?"
                         : "It's getting late — rest early, good night~";
                } else {
                    text = (n > 23 || n <= 5) ? '你是夜猫子呀？这么晚还不睡觉，明天起得来嘛?'
                         : (n <= 7) ? '早上好！一日之计在于晨，美好的一天就要开始了'
                         : (n <= 11) ? '上午好！工作顺利嘛？不要久坐，多起来走动走动哦！'
                         : (n <= 14) ? '中午了，工作了一个上午，现在是午餐时间！'
                         : (n <= 17) ? '午后很容易犯困呢，幸福地睡个午觉吧？'
                         : (n <= 19) ? '傍晚了！窗外的夕阳很美丽呢~'
                         : (n <= 21) ? '晚上好，今天过得怎么样？'
                         : '已经这么晚了呀，早点休息吧，晚安~';
                }
            } else {
                var _tp = document.title.split(/\s+[|\-–—]\s+/);
                var ti = (_tp.length > 1) ? _tp.slice(0, -1).join(' – ') : _tp[0];  // 去掉尾部站名/作者后缀(兼容 - – — |),保留标题内破折号
                text = wwPageGreeting(ti);
            }
        }
        showMessage(text, 8000);
    }

    function startIdle() {
        if (idleTimer) { clearInterval(idleTimer); }
        idleTimer = setInterval(function () {
            showMessage(IDLE[Math.floor(Math.random() * IDLE.length)], 6000);
        }, 45000);
    }

    function consoleCopyTips() {
        if (!$) { return; }
        try {
            var re = /x/;
            re.toString = function () { showMessage(MT('console'), 5000); return ''; };
            window.console && window.console.log && window.console.log('%c ', re);
        } catch (e) {}
        try {
            $(document).off('copy.wwl2d').on('copy.wwl2d', function () {
                showMessage(MT('copy'), 5000);
            });
        } catch (e) {}
    }

    /* ---- tools ---- */
    window.pio = function () { loadModel(); };
    window.switch_pio = function () {
        if (COSTUMES.length > 1) { idx = (idx + 1) % COSTUMES.length; }
        if (loadModel()) { positionTipsForCurrentCostume(); showMessage(MT('dress'), 4000); }
        else { idx = 0; loadModel(); }
    };
    window.save_pio = function () {
        try {
            if (window.Live2D) {
                window.Live2D.captureName = 'Live2D-' + (new Date()).getTime() + '.png';
                window.Live2D.captureFrame = true;
                showMessage(MT('saved'), 3000);
            } else {
                var c = document.getElementById('live2d');
                if (c && c.toDataURL) {
                    var a = document.createElement('a');
                    a.href = c.toDataURL('image/png'); a.download = 'live2d.png';
                    document.body.appendChild(a); a.click(); a.remove();
                }
            }
        } catch (e) { if (window.console) { console.warn('live2d save skipped', e); } }
    };
    function restoreEl() {
        var r = document.getElementById('ww-l2d-restore');
        if (!r) {
            r = document.createElement('div');
            r.id = 'ww-l2d-restore'; r.setAttribute('role', 'button');
            r.setAttribute('tabindex', '0'); r.setAttribute('aria-label', '显示看板娘 Show');
            r.setAttribute('title', '显示看板娘 Show'); r.innerHTML = '<span class="ww-l2d-restore-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12.9" r="7"/><path d="M5.9 12.5Q7.5 7.5 12 7.3Q16.5 7.5 18.1 12.5"/><path d="M12 7.3Q11.6 4.1 13.9 3.8Q12.3 4.7 12.9 6.9"/><circle cx="9.5" cy="13" r="1.15" fill="currentColor" stroke="none"/><circle cx="14.5" cy="13" r="1.15" fill="currentColor" stroke="none"/><path d="M10.9 15.5Q12 16.6 13.1 15.5"/><path d="M7 15.2l1 .55" opacity="0.55"/><path d="M17 15.2l-1 .55" opacity="0.55"/></svg></span>';
            r.addEventListener('pointerdown', function (e) {
                if (e.pointerType === 'mouse') { e.preventDefault(); }
                clearLive2DSelection();
            });
            r.addEventListener('click', function () { clearLive2DSelection(); window.hide_live2d(); });
            r.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); window.hide_live2d(); } });
            document.body.appendChild(r);
        }
        return r;
    }
    var BACK_FUNNY = {"zh": ["哈,我就知道你离不开我~ (￣▽￣)ノ", "想我了吧?快说,是不是想我了!", "当当当当——我胡汉三又回来啦!", "憋了好久,可算放我出来了 (ﾉ>ω<)ﾉ", "你看吧,我说你会后悔的~", "刚才在里面差点把我闷坏 (＞﹏＜)", "闪亮登场!我的掌声在哪里?👏", "别眨眼,魔术师回来咯 ✨"], "en": ["Ha, knew you couldn't live without me~ (￣▽￣)ノ", "Missed me? Go on, admit it!", "Ta-da! Did someone order a comeback?", "Phew, finally let out — cozy but cramped in there (ﾉ>ω<)ﾉ", "See? Told you you'd regret it~", "Almost suffocated in there just now (＞﹏＜)", "Grand entrance! Where is my applause? 👏", "Don't blink — the magician is back ✨"]};
    var WW_RM = false;
    try { WW_RM = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches); } catch (e) {}
    // 实时量出模型【当前】屏幕位置(已含拖动的 left + 视口缩放),算出飞向还原按钮(固定左下 ~29, vh-29)的位移
    function ww_suck_transform(p) {
        try {
            var pr = p.getBoundingClientRect();
            var bx = 29, by = (window.innerHeight || document.documentElement.clientHeight) - 29;
            var tx = Math.round(bx - (pr.left + pr.width / 2));
            var ty = Math.round(by - (pr.top + pr.height / 2));
            return 'translate(' + tx + 'px,' + ty + 'px) scale(.05) rotate(-25deg)';
        } catch (e) { return 'scale(.05)'; }
    }
    window.hide_live2d = function () {
        try {
            var p = prpr(); if (!p) { return; }
            var r = restoreEl();
            if (!p.classList.contains('ww-l2d-collapsed')) {
                // 隐藏:先不情愿地说一句,~1.2s 后【被吸进按钮】(实时定位,拖动/任意屏都对准)
                showMessage((HIDE_BYE[LANG] || HIDE_BYE.zh), 2600, { force: true, lock: 1300 });
                setTimeout(function () {
                    if (WW_RM) { p.style.transition = 'opacity .25s ease'; }
                    else {
                        p.style.transformOrigin = 'center';
                        p.style.transition = 'transform .46s cubic-bezier(.6,.04,.98,.34), opacity .42s ease .04s';
                        p.style.transform = ww_suck_transform(p);
                    }
                    p.style.opacity = '0';
                    p.classList.add('ww-l2d-collapsed');
                    r.classList.add('show');
                }, 1200);
            } else {
                // 还原:飞出来 + 带点回弹,回到她原来(可能被拖过)的位置;canvas/GL 全程存活
                p.classList.remove('ww-l2d-collapsed');
                r.classList.remove('show');
                p.style.left = '';                        // 回到最左边默认位置(不是隐藏前被拖到的地方)
                if (WW_RM) {
                    p.style.transition = 'opacity .25s ease';
                    p.style.transform = ''; p.style.opacity = '';
                } else {
                    p.style.transition = 'none';          // 先瞬间摆成"缩在左下角"起始态(此刻不可见)
                    p.style.transformOrigin = 'left bottom';
                    p.style.transform = 'scale(.05) rotate(-25deg)';
                    p.style.opacity = '0';
                    void p.offsetWidth;                   // 强制重排让起始态生效
                    p.style.transition = 'transform .5s cubic-bezier(.34,1.56,.64,1), opacity .42s ease';
                    p.style.transform = '';               // -> 基态:从按钮那里弹出来
                    p.style.opacity = '';
                }
                setTimeout(function () { p.style.transition = ''; p.style.transformOrigin = ''; }, 560);
                try { window.dispatchEvent(new Event('resize')); } catch (_) {}
                positionTipsForCurrentCostume();
                showMessage((BACK_FUNNY[LANG] || BACK_FUNNY.zh), 4000, { force: true, lock: 1800 });
            }
        } catch (e) {}
    };

    // 2G-04I: dedicated 看板娘 dialogue for the Talk (说话) toolbar button (bilingual, cute,
    // varied; NOT the idle lines). 100%% client-side, no remote.
    var TALK_I18N = { zh: ["嗨~有什么想聊的吗？(*´▽｀*)","这里是站长的小站,欢迎常来玩呀~","今天也谢谢你来看我 (｡･ω･｡)ﾉ♡","要不要听听站长分享的音乐？🎵","摸摸头,今天也辛苦啦~","音乐,是会发光的语言哦 ✨","累了就歇一会儿,我陪着你~","你笑起来的样子,一定很好看 (◍•ᴗ•◍)","有烦恼的话,说给我听听嘛?","一、二、三——给你变个好心情!","要不要留个言,让站长知道你来过~","慢慢来,一切都会好的 (๑•̀ㅂ•́)و✧","悄悄告诉你:你是今天最棒的!","记得多喝水,多抬头看看窗外呀~"],
                      en: ["Hi~ anything you feel like chatting about? (*´▽｀*)","This is the site owner's little corner — drop by often~","Thanks for coming to see me today (｡･ω･｡)ﾉ♡","Want to hear some music from this site? 🎵","There, there — you worked hard today too~","Music is a language that glows ✨","Take a little break when you're tired — I'm right here~","I bet your smile looks lovely (◍•ᴗ•◍)","If something's on your mind, tell me about it?","One, two, three — a brighter mood for you!","Leave a message so the site owner knows you stopped by~","Take your time; everything will be okay (๑•̀ㅂ•́)و✧","Psst — you're the best one today!","Remember to sip some water and glance out the window~"] };
    var TALK = (CFG.talk && CFG.talk.length) ? CFG.talk : (TALK_I18N[LANG] || TALK_I18N.zh);
    window.ww_live2d_talk = function () { showMessage(TALK[Math.floor(Math.random() * TALK.length)], 5000); };

    // 2G-04I: 工具栏图标【悬停即反应】的台词 + 【隐藏前不情愿】的告别语(双语,纯本地)
    var TOOL_HOVER = {"talk": {"zh": "想听我说说话嘛? (◍•ᴗ•◍)", "en": "Want me to say something? (◍•ᴗ•◍)"}, "switch": {"zh": "要给我换身新衣服吗？(*/ω＼*)", "en": "Fancy a new outfit for me? (*/ω＼*)"}, "save": {"zh": "要给我拍张照留个念吗？📸", "en": "Want to snap a keepsake photo of me? 📸"}, "hide": {"zh": "呜…你要赶我走了吗？(´•ω•`)", "en": "Aww… are you shooing me away? (´•ω•`)"}};
    var HIDE_BYE = {"zh": ["哼,你会后悔的哦~ (｡•́︿•̀｡)", "你可别后悔呀~", "呜…那我先躲起来啦"], "en": ["Hmph, you'll regret this~ (｡•́︿•̀｡)", "Don't say I didn't warn you~", "Aww… I'll go hide then"]};
    /* ---- toolbar binding (data-act, delegated -> PJAX-safe, no inline onclick) ---- */
    function actFor(name) {
        return name === 'talk' ? window.ww_live2d_talk
             : name === 'switch' ? window.switch_pio
             : name === 'save' ? window.save_pio
             : name === 'hide' ? window.hide_live2d : null;
    }
    function bindTools() {
        if (window.__wwToolsBound || !$) { return; }
        window.__wwToolsBound = true;
        // 悬停(不点)图标 -> 看板娘立刻说一句相关的话
        $(document).on('mouseenter.wwtools', '.ww-l2d-tools .ww-l2d-btn', function () {
            var t = TOOL_HOVER[$(this).attr('data-act')];
            if (t) { showMessage(t[LANG] || t.zh, 2600); }
        });
        // 2G-04H: stop the mouse default (text selection) on press; clear any UI selection.
        $(document).on('pointerdown.wwtools', '.ww-l2d-tools .ww-l2d-btn', function (e) {
            if (e.originalEvent && e.originalEvent.pointerType === 'mouse') { e.preventDefault(); }
            clearLive2DSelection();
        });
        $(document).on('click.wwtools', '.ww-l2d-tools .ww-l2d-btn', function (e) {
            e.preventDefault(); e.stopPropagation();
            clearLive2DSelection();
            var fn = actFor($(this).attr('data-act')); if (fn) { fn(); }
        });
        $(document).on('keydown.wwtools', '.ww-l2d-tools .ww-l2d-btn', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault(); var fn = actFor($(this).attr('data-act')); if (fn) { fn(); }
            }
        });
    }

    /* ---- X-axis drag (local pointer events; NO jQuery UI, NO remote, session-only) ---- */
    function setupDrag() {
        try {
            var p = prpr();
            if (!p || p.__wwDrag) { return; }
            p.__wwDrag = true;
            var dragging = false, decided = false, startX = 0, startY = 0, startLeft = 0;
            var TH = 6;   // 2G-04E: threshold 6px so taps/clicks are not swallowed
            function vw() { return window.innerWidth || document.documentElement.clientWidth || 0; }
            function curLeft() { var l = parseFloat(p.style.left); return isNaN(l) ? 0 : l; }
            p.addEventListener('pointerdown', function (e) {
                if (e.target && e.target.closest && e.target.closest('.ww-l2d-tools')) { return; } // buttons click
                if (e.button !== undefined && e.button !== 0) { return; }
                dragging = true; decided = false;
                clearLive2DSelection();
                startX = e.clientX; startY = e.clientY; startLeft = curLeft();
                try { p.setPointerCapture(e.pointerId); } catch (_) {}
            });
            p.addEventListener('pointermove', function (e) {
                if (!dragging) { return; }
                var dx = e.clientX - startX, dy = e.clientY - startY;
                if (!decided) {
                    if (Math.abs(dx) < TH && Math.abs(dy) < TH) { return; }
                    decided = true;
                    if (Math.abs(dy) > Math.abs(dx)) { dragging = false; return; } // vertical -> page scroll
                    p.style.transition = 'none';
                }
                var nl = startLeft + dx;
                var max = vw() - 280; if (max < 0) { max = 0; }
                if (nl < -20) { nl = -20; }
                if (nl > max) { nl = max; }
                p.style.left = nl + 'px';
                if (e.cancelable) { e.preventDefault(); }
            });
            function end(e) {
                if (!dragging) { return; }
                dragging = false; p.style.transition = '';
                clearLive2DSelection();
                try { p.releasePointerCapture(e.pointerId); } catch (_) {}
            }
            p.addEventListener('pointerup', end);
            p.addEventListener('pointercancel', end);
        } catch (e) {}
    }

    function init() {
        if (inited) { return; }
        if (!document.getElementById('live2d')) { return; }
        if (!loadModel()) { return; }
        inited = true;
        setupDrag(); bindTools(); positionTipsForCurrentCostume();
        if ($) { bindTips(); consoleCopyTips(); greeting(); startIdle(); }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else { init(); }
    window.addEventListener('load', init);
    try {
        if ($) { $(document).on('pjax:end pjax:complete', function () { if (inited) { bindTools(); positionTipsForCurrentCostume(); greeting(); } }); }
    } catch (e) {}
})();
