/* WW root fix — jquery-pjax swaps only #page, never the <body> class. Every body-class-scoped
 * style (body.single article-comment layout, page-id-* rules, etc.) is therefore wrong after a
 * PJAX navigation. This resyncs <body>'s class from the freshly-fetched document on each PJAX
 * load, keeping the client-only visual toggles (dark / serif / skin-*). One general fix. */
(function () {
  if (!window.jQuery) return;
  var KEEP = /^(dark|serif|sans-serif|skin-[\w-]+)$/;
  jQuery(document).on('pjax:complete', function (e, xhr) {
    try {
      var html = xhr && xhr.responseText;
      if (!html) return;
      var m = html.match(/<body[^>]*\bclass=(["'])([\s\S]*?)\1/i);
      if (!m) return;
      var keep = [];
      (document.body.className || '').split(/\s+/).forEach(function (c) { if (c && KEEP.test(c)) keep.push(c); });
      var next = m[2].split(/\s+/).filter(Boolean);
      keep.forEach(function (c) { if (next.indexOf(c) === -1) next.push(c); });
      document.body.className = next.join(' ');
    } catch (err) {}
  });
})();
