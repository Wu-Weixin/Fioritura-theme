/* ============================================================================
 * bg-dice.js — 首页导航「骰子」换封面(移植 Sakurairo 的随机换壁纸交互)。
 * 点骰子 -> 把 .centerbg 背景换成随机封面(走 fioritura_option.cover_api 本地接口,?n 递增做
 * cache-bust)。取代原 hero 上那对「‹ ›」箭头(已从根上删除:clean app 的 bgn/nextBG/preBG +
 * 绑定、imgbox 的 4 个 li 都没了)。委托到 document -> PJAX 不掉;点一下骰子转一圈。纯原生。
 * ========================================================================== */
(function () {
    var n = 1;
    function shuffle() {
        var api = (window.fioritura_option && fioritura_option.cover_api) || '';
        var bg = document.querySelector('.centerbg');
        if (!bg || !api) { return; }
        n += 1;
        bg.style.backgroundImage = 'url(' + api + '?' + n + ')';
    }
    function roll(el) {
        el.classList.remove('ww-dice-roll');
        void el.offsetWidth;              // reflow so每次点击都重放动画
        el.classList.add('ww-dice-roll');
    }
    document.addEventListener('click', function (e) {
        var d = e.target && e.target.closest ? e.target.closest('.ww-bg-dice') : null;
        if (!d) { return; }
        shuffle();
        roll(d);
    }, false);
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ' && e.keyCode !== 13 && e.keyCode !== 32) { return; }
        var t = e.target;
        if (!t || !t.classList || !t.classList.contains('ww-bg-dice')) { return; }
        e.preventDefault();
        shuffle();
        roll(t);
    }, false);
})();
