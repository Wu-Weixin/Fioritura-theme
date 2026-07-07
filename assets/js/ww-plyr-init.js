/* 2G-06S: 文章内嵌音乐播放器初始化(Plyr,纯本地)。支持单曲 + 多曲列表(点击切换/自动续播)。
   PJAX 安全。图标 sprite 走本地 WW_PLYR.icon。无远程、无 jQuery 依赖。 */
(function () {
    'use strict';
    function initOne(box) {
        if (box.__wwPlyr) { return; }
        var audio = box.querySelector('.ww-mp-audio');
        if (!audio || typeof window.Plyr === 'undefined') { return; }
        box.__wwPlyr = true;
        var opts = {
            loadSprite: true,
            controls: ['play', 'progress', 'current-time', 'duration', 'mute', 'volume', 'settings'],
            settings: ['speed'],
            speed: { selected: 1, options: [0.75, 1, 1.25, 1.5] },
            tooltips: { controls: true, seek: true }
        };
        if (window.WW_PLYR && WW_PLYR.icon) { opts.iconUrl = WW_PLYR.icon; }
        var player = new Plyr(audio, opts);

        var coverImg = box.querySelector('.ww-mp-cover-img');
        var titleEl  = box.querySelector('.ww-mp-title');
        var artistEl = box.querySelector('.ww-mp-artist');
        var items    = box.querySelectorAll('.ww-mp-item');

        function load(item, autoplay) {
            for (var i = 0; i < items.length; i++) { items[i].classList.remove('active'); }
            item.classList.add('active');
            var src = item.getAttribute('data-src');
            var type = item.getAttribute('data-type') || 'audio/mpeg';
            var title = item.getAttribute('data-title') || '';
            player.source = { type: 'audio', title: title, sources: [{ src: src, type: type }] };
            if (coverImg) { var c = item.getAttribute('data-cover'); if (c) { coverImg.src = c; } }
            if (titleEl)  { titleEl.textContent = title; }
            if (artistEl) { artistEl.textContent = item.getAttribute('data-artist') || ''; }
            if (autoplay) { var p = player.play(); if (p && p.catch) { p.catch(function () {}); } }
        }

        for (var k = 0; k < items.length; k++) {
            (function (item) {
                item.addEventListener('click', function () { load(item, true); });
                item.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); load(item, true); }
                });
            })(items[k]);
        }
        // 播放列表:一曲放完自动续下一曲
        if (items.length > 1) {
            player.on('ended', function () {
                var active = box.querySelector('.ww-mp-item.active');
                if (!active) { return; }
                var next = active.nextElementSibling;
                if (next && next.classList.contains('ww-mp-item')) { load(next, true); }
            });
        }
    }
    function initAll() {
        var boxes = document.querySelectorAll('.ww-music-player');
        for (var i = 0; i < boxes.length; i++) { initOne(boxes[i]); }
    }
    if (document.readyState !== 'loading') { initAll(); }
    document.addEventListener('DOMContentLoaded', initAll);
    window.addEventListener('load', initAll);
    document.addEventListener('pjax:complete', initAll);
    document.addEventListener('pjax:end', initAll);
})();
