/* 2G-06U — 联系页自管表单前端。Mio酱 逐字段说话(中英双行) + 点击展开的图片验证码 + 独立状态横幅。
   提交走 admin-ajax(nonce+蜜罐+验证码)。15 秒超时 + 双重防重复。纯本地,无库依赖。PJAX 安全。 */
(function () {
    'use strict';
    // 每句台词:{zh, en} 两行分开显示(窄屏各自换行,不重叠)
    var MIO = {
        greet:   { zh: '嗨~ 我是 Mio酱，有什么想对主人说的？写给我，我帮你送到主人的信箱 📮', en: "Hi~ I'm Mio! Got something for my master? Write it here and I'll pop it into his mailbox 📮" },
        hint:    { zh: '对了~ 发送前记得帮 Mio 算一算下边那道小算术，证明你不是小机器人哦 🧮', en: "Psst~ before sending, solve Mio's little sum below to prove you're human 🧮" },
        f_name:  { zh: '怎么称呼你呀~ 让 Mio 记住你 ✍️', en: 'What should I call you? Let Mio remember~ ✍️' },
        f_email: { zh: '留个能收信的邮箱，主人好把回信送到你手里~ 📧', en: 'Leave an email so my master can write back to you~ 📧' },
        f_subj:  { zh: '想跟主人聊点什么呢？🎵', en: 'What would you like to talk about? 🎵' },
        f_msg:   { zh: '把想说的都写给主人吧，Mio 会好好保管~ 💌', en: 'Pour your heart out — Mio will keep it safe~ 💌' },
        f_cap:   { zh: '算出来啦？把答案填进去就好~ 🧮', en: 'Got the answer? Just type it in~ 🧮' },
        reveal:  { zh: '来~ 帮 Mio 算一算这道小题，证明你不是小机器人哦 🧮', en: "Here we go — solve Mio's little sum to prove you're human 🧮" },
        needCap: { zh: '先点一下那个「小验证」，帮 Mio 算道题再发嘛~ 🧮', en: "Tap the little verify first and solve Mio's sum before sending~ 🧮" },
        noName:  { zh: '咦，还不知道怎么称呼你呢~ 先填个名字嘛 ✍️', en: "Hmm, I don't know your name yet~ please fill it in ✍️" },
        noMail:  { zh: '留个能收信的邮箱，主人好把回信送到你手里呀~ 📧', en: 'Please leave an email so my master can reply to you~ 📧' },
        badMail: { zh: '这个邮箱好像写得不太对，再检查一下？📧', en: 'That email looks a bit off — mind checking it? 📧' },
        sending: { zh: 'Mio 正在把你的信送出去…请稍等 📮✨', en: 'Mio is sending your letter… hold on 📮✨' },
        capErr:  { zh: '验证码没加载出来 T_T 点一下它换一张试试~', en: "Captcha didn't load T_T tap it to try another~" },
        netErr:  { zh: '网络好像开小差了，过一会儿再试试？🌧️', en: 'The network seems to be napping — please try again later? 🌧️' }
    };
    function $(id) { return document.getElementById(id); }

    function bind() {
        var form = $('wwContactForm');
        if (!form || form.__wwInit) { return; }
        form.__wwInit = true;

        var say = $('wwMioSay'), sayZh = say && say.querySelector('.ww-cf-say-zh'), sayEn = say && say.querySelector('.ww-cf-say-en'),
            status = $('wwStatus'), sendBtn = $('wwSend'),
            trigger = $('wwVerifyTrigger'), box = $('wwCaptchaBox'),
            img = $('wwCaptchaImg'), idIn = $('wwCaptchaId'), tIn = $('wwCaptchaTime');
        var revealed = false;

        function mio(zh, en) { if (sayZh) { sayZh.textContent = zh || ''; } if (sayEn) { sayEn.textContent = en || ''; } }
        function mioKey(k) { var o = MIO[k]; if (o) { mio(o.zh, o.en); } }
        function splitBi(s) { var a = String(s == null ? '' : s).split(/\s*[｜|]\s*/); return { zh: a[0] || '', en: a[1] || '' }; }
        function mioStr(s) { var b = splitBi(s); mio(b.zh, b.en); }   // 服务端 "zh ｜ en" 消息
        function showStatus(kind, s) { if (!status) { return; } var b = splitBi(s); status.className = 'ww-cf-status show ' + kind;
            status.innerHTML = ''; var z = document.createElement('span'); z.className = 'ww-cf-st-zh'; z.textContent = b.zh; status.appendChild(z);
            if (b.en) { var e = document.createElement('span'); e.className = 'ww-cf-st-en'; e.textContent = b.en; status.appendChild(e); } }
        function clearStatus() { if (status) { status.className = 'ww-cf-status'; status.innerHTML = ''; } }

        var focusMap = { wwName: 'f_name', wwEmail: 'f_email', wwSubject: 'f_subj', wwMessage: 'f_msg', wwCaptcha: 'f_cap' };
        Object.keys(focusMap).forEach(function (fid) { var el = $(fid); if (el) { el.addEventListener('focus', function () { mioKey(focusMap[fid]); }); } });

        var SPIN = 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 38 38" stroke="#c9743e"><g fill="none" fill-rule="evenodd"><g transform="translate(1 1)" stroke-width="2"><circle stroke-opacity=".3" cx="18" cy="18" r="18"/><path d="M36 18c0-9.94-8.06-18-18-18"><animateTransform attributeName="transform" type="rotate" from="0 18 18" to="360 18 18" dur="1s" repeatCount="indefinite"/></path></g></g></svg>');

        function loadCaptcha() {
            if (!img || !idIn || !tIn || !window.WW_CONTACT) { return; }
            img.src = SPIN; img.classList.remove('error');
            var url = WW_CONTACT.captcha + (WW_CONTACT.captcha.indexOf('?') > -1 ? '&' : '?') + 't=' + Date.now();
            fetch(url, { method: 'GET', credentials: 'same-origin', cache: 'no-store', headers: { 'Accept': 'application/json' } })
                .then(function (r) { if (!r.ok) { throw 0; } return r.json(); })
                .then(function (d) { if (!d || d.code !== 0 || !d.data || !d.id || !d.time) { throw 0; } img.src = d.data; idIn.value = String(d.id); tIn.value = String(d.time); })
                .catch(function () { img.classList.add('error'); mioKey('capErr'); });
        }
        function reveal(focus) {
            if (!box) { return; }
            box.hidden = false;
            if (trigger) { trigger.classList.add('done'); trigger.setAttribute('aria-expanded', 'true'); }
            if (!revealed) { revealed = true; loadCaptcha(); mioKey('reveal'); }
            if (focus && $('wwCaptcha')) { setTimeout(function () { $('wwCaptcha').focus(); }, 60); }
        }
        if (trigger) { trigger.addEventListener('click', function () { reveal(true); }); }
        if (img) { img.addEventListener('click', loadCaptcha); }

        setTimeout(function () { if (sayZh && sayZh.textContent.indexOf('信箱') !== -1) { mioKey('hint'); } }, 5000);

        var busy = false, lock = false, toTimer = null;
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (busy || lock) { return; }
            lock = true; setTimeout(function () { lock = false; }, 1200);
            clearStatus();

            var name = ($('wwName').value || '').trim();
            var email = ($('wwEmail').value || '').trim();
            if (!name) { mioKey('noName'); $('wwName').focus(); return; }
            if (!email) { mioKey('noMail'); $('wwEmail').focus(); return; }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { mioKey('badMail'); $('wwEmail').focus(); return; }
            if (!revealed || !($('wwCaptcha').value || '').trim()) { mioKey('needCap'); showStatus('info', MIO.needCap.zh + ' ｜ ' + MIO.needCap.en); reveal(true); return; }

            busy = true; sendBtn.disabled = true; mioKey('sending'); showStatus('info', '正在寄出… ｜ Sending…');

            var fd = new FormData(form);
            fd.append('action', 'ww_contact_submit');
            fd.append('ww_contact_nonce', WW_CONTACT.nonce);

            var ctrl = new Promise(function (_, rej) { toTimer = setTimeout(function () { rej(new Error('timeout')); }, 15000); });
            Promise.race([
                fetch(WW_CONTACT.ajax, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); }),
                ctrl
            ]).then(function (data) {
                clearTimeout(toTimer);
                var m = (data && data.data && data.data.message) ? data.data.message : '';
                if (data && data.success) {
                    mioStr(m || '寄出去啦~ ｜ Sent!'); showStatus('ok', m || '寄出去啦~ ｜ Sent!');
                    form.reset(); if (box) { box.hidden = true; } if (trigger) { trigger.classList.remove('done'); } revealed = false;
                } else {
                    mioStr(m || '出了点小状况，稍后再试~ ｜ Something went wrong, please try later.'); showStatus('err', m || 'Something went wrong.');
                    if (!data || !data.data || data.data.reload !== false) { if (revealed) { loadCaptcha(); } }
                }
            }).catch(function () {
                clearTimeout(toTimer); mioKey('netErr'); showStatus('err', MIO.netErr.zh + ' ｜ ' + MIO.netErr.en);
                if (revealed) { loadCaptcha(); }
            }).then(function () { busy = false; sendBtn.disabled = false; });
        });
    }

    if (document.readyState !== 'loading') { bind(); }
    document.addEventListener('DOMContentLoaded', bind);
    document.addEventListener('pjax:complete', bind);
    document.addEventListener('pjax:end', bind);
})();
