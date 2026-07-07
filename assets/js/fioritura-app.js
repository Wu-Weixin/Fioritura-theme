/*
 * Application bundle for example.com — customized & rebuilt for 站长 Your Name.
 * Base: Sakura (GPL-2.0); cleaned of remote dependencies. Served in place of the original app.
 */
fioritura_global.variables = new function () {
    this.has_hls = false;
    this.skinSecter = true;
}
fioritura_global.ini = new function () {
    this.normalize = function () { // initial functions when page first load (首次加载页面时的初始化函数)
        lazyload();
        social_share();
        post_list_show_animation();
        copy_code_block();
        coverVideoIni();
        checkskinSecter();
        scrollBar();
        load_bangumi();
    }
    this.pjax = function () { // pjax reload functions (pjax 重载函数)
        pjaxInit();
        social_share();
        post_list_show_animation();
        copy_code_block();
        coverVideoIni();
        checkskinSecter();
        load_bangumi();
    }
}

function setCookie(name, value, days) {
    var expires = "";
    if (days) {
        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + fioritura_option.cookie_version_control + "=" + (value || "") + expires + "; path=/";
}

function getCookie(name) {
    var nameEQ = name + fioritura_option.cookie_version_control + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

function removeCookie(name) {
    document.cookie = name + fioritura_option.cookie_version_control + '=; Max-Age=-99999999;';
}

function imgError(ele, type) {
    // 2G-06B: local-only fallback (no remote avatar/image hosts).
    ele.src = '/wp-content/themes/Fioritura/assets/avatars/avatar-default.svg';
    ele.onerror = null;
}

function post_list_show_animation() {
    if ($("article").hasClass("post-list-thumb")) {
        var options = {
            root: null,
            threshold: [0.66]
        }
        var io = new IntersectionObserver(callback, options);
        var articles = document.querySelectorAll('.post-list-thumb');

        function callback(entries) {
            entries.forEach((article) => {
                if (!window.IntersectionObserver) {
                    article.target.style.willChange = 'auto';
                    if( article.target.classList.contains("post-list-show") === false){
                        article.target.classList.add("post-list-show");
                    }
                } else {
                    if (article.target.classList.contains("post-list-show")) {
                        article.target.style.willChange = 'auto';
                        io.unobserve(article.target)
                    } else {
                        if (article.isIntersecting) {
                            article.target.classList.add("post-list-show");
                            article.target.style.willChange = 'auto';
                            io.unobserve(article.target)
                        }
                    }
                }
            })
        }
        articles.forEach((article) => {
            io.observe(article)
        })
    }
}
fioritura_global.font_control = new function () {
    this.change_font = function () {
        if ($("body").hasClass("serif")) {
            $("body").removeClass("serif");
            $(".control-btn-serif").removeClass("selected");
            $(".control-btn-sans-serif").addClass("selected");
            setCookie("font_family", "sans-serif", 30);
        } else {
            $("body").addClass("serif");
            $(".control-btn-serif").addClass("selected");
            $(".control-btn-sans-serif").removeClass("selected");
            setCookie("font_family", "serif", 30);
            if (document.body.clientWidth <= 860) {
                addComment.createButterbar("将从网络加载字体，流量请注意");
            }
        }
    }
    this.ini = function () {
        if (document.body.clientWidth > 860) {
            if (!getCookie("font_family") || getCookie("font_family") == "serif")
                $("body").addClass("serif");
        }
        if (getCookie("font_family") == "sans-serif") {
            $("body").removeClass("sans-serif");
            $(".control-btn-serif").removeClass("selected");
            $(".control-btn-sans-serif").addClass("selected");
        }
    }
}
fioritura_global.font_control.ini();

function code_highlight_style() {
    function gen_top_bar(i) {
        var attributes = {
            'autocomplete': 'off',
            'autocorrect': 'off',
            'autocapitalize': 'off',
            'spellcheck': 'false',
            'contenteditable': 'false',
            'design': 'by Mashiro'
        }
        var ele_name = $('pre:eq(' + i + ')')[0].children[0].className;
        var lang = ele_name.substr(0, ele_name.indexOf(" ")).replace('language-', '');
        if (lang.toLowerCase() == "hljs") var lang = $('pre:eq(' + i + ') code').attr("class").replace('hljs', '')?$('pre:eq(' + i + ') code').attr("class").replace('hljs', ''):"text";
        $('pre:eq(' + i + ')').addClass('highlight-wrap');
        for (var t in attributes) {
            $('pre:eq(' + i + ')').attr(t, attributes[t]);
        }
        $('pre:eq(' + i + ') code').attr('data-rel', lang.toUpperCase());
    }
    $('pre code').each(function (i, block) {
        hljs.highlightBlock(block);
    });
    for (var i = 0; i < $('pre').length; i++) {
        gen_top_bar(i);
    }
    hljs.initLineNumbersOnLoad();
    $('pre').on('click', function (e) {
        if (e.target !== this) return;
        $(this).toggleClass('code-block-fullscreen');
        $('html').toggleClass('code-block-fullscreen-html-scroll');
    });
}
try {
    code_highlight_style();
} catch (e) {}

if (Poi.reply_link_version == 'new') {
    $('body').on('click', '.comment-reply-link', function () {
        addComment.moveForm("comment-" + $(this).attr('data-commentid'), $(this).attr('data-commentid'), "respond", $(this).attr('data-postid'));
        return false;
    });
}

/* WW client-side compression: shrink the photo in the browser BEFORE upload -> big phone
 * photos become a few hundred KB, so they never hit the 5MB cap and upload fast (esp. on slow /
 * mainland connections), and use less image-bed storage. GIFs are kept as-is (canvas would drop
 * the animation); anything we cannot compress is sent untouched. */
function ww_compress_image(file, cb) {
    try {
        if (!file || !/^image\/(jpe?g|png|webp)$/i.test(file.type || '')) { cb(file, (file && file.name) || 'image'); return; }
        var MAX = 1600, Q = 0.82;
        var url = URL.createObjectURL(file);
        var img = new Image();
        img.onload = function () {
            var w = img.naturalWidth || img.width, h = img.naturalHeight || img.height;
            try { URL.revokeObjectURL(url); } catch (e) {}
            var scale = Math.min(1, MAX / Math.max(w, h || 1));
            var tw = Math.max(1, Math.round(w * scale)), th = Math.max(1, Math.round(h * scale));
            var canvas = document.createElement('canvas');
            canvas.width = tw; canvas.height = th;
            var ctx = canvas.getContext('2d');
            ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, tw, th);   // JPEG has no alpha -> white bg so transparent PNGs don't go black
            ctx.drawImage(img, 0, 0, tw, th);
            var done = function (blob) {
                if (blob && blob.size > 0 && blob.size < file.size) {
                    cb(blob, ((file.name || 'image').replace(/\.[^.]+$/, '') || 'image') + '.jpg');
                } else { cb(file, file.name || 'image'); }   // didn't get smaller -> keep original
            };
            try { canvas.toBlob(done, 'image/jpeg', Q); } catch (e) { cb(file, file.name || 'image'); }
        };
        img.onerror = function () { try { URL.revokeObjectURL(url); } catch (e) {} cb(file, file.name || 'image'); };
        img.src = url;
    } catch (e) { cb(file, (file && file.name) || 'image'); }
}

function attach_image() {
    var cached = $('.insert-image-tips');
    $('#upload-img-file').off('change').on('change', function () {
        var files = this.files;
        if (files.length > 10) {
            addComment.createButterbar("每次上传上限为10张.<br>10 files max per request.");
            return 0;
        }
        for (var i = 0; i < files.length; i++) {
            (function (rawFile) {
                ww_compress_image(rawFile, function (fileToSend, sendName) {
                    var formData = new FormData();
                    formData.append('cmt_img_file', fileToSend, sendName);   // compressed blob + name
                    $.ajax({
                        url: Poi.api + 'fioritura/v1/image/upload?_wpnonce=' + Poi.nonce,
                        type: 'POST',
                        processData: false,
                        contentType: false,
                        data: formData,
                        beforeSend: function (xhr) {
                            cached.html('<i class="fa fa-spinner rotating" aria-hidden="true"></i>');
                            addComment.createButterbar("上传中...<br>Uploading...");
                        },
                        success: function (res) {
                            cached.html('<i class="fa fa-check" aria-hidden="true"></i>');
                            setTimeout(function () { cached.html('<i class="fa fa-picture-o" aria-hidden="true"></i>'); }, 1000);
                            if (res.status == 200) {
                                var get_the_url = res.proxy;
                                $('#upload-img-show').append('<img class="upload-image-preview" src="' + get_the_url + '" title="' + sendName + '" onclick="window.open(\'' + get_the_url + '\')" onerror="imgError(this)" />');
                                lazyload();
                                addComment.createButterbar("图片上传成功~<br>Uploaded successfully~");
                                grin(get_the_url, type = 'Img');
                            } else {
                                addComment.createButterbar("上传失败~<br>Upload failed: " + (res.message || ''), 3000);
                            }
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            cached.html('<i class="fa fa-times" aria-hidden="true" style="color:red"></i>');
                            addComment.createButterbar("上传失败,请重试~<br>Upload failed, please try again.", 3000);
                            setTimeout(function () { cached.html('<i class="fa fa-picture-o" aria-hidden="true"></i>'); }, 1000);
                        }
                    });
                });
            })(files[i]);
        }
    });
}

function clean_upload_images() {
    $('#upload-img-show').html('');
}

function add_upload_tips() {
    // 2G-06Q ROOT:只放一个隐藏的文件输入(真正的上传器),由工具栏 .ww-fl-upload 触发它。
    // 不再注入父主题那个可见的 .insert-image-tips 按钮(重复/丑/PJAX 会露出),也不重复注入。
    if (!document.getElementById('upload-img-file')) {
        $('<input id="upload-img-file" type="file" accept="image/*" multiple="multiple" class="insert-image-button" style="display:none" tabindex="-1" aria-hidden="true">').insertAfter($(".form-submit #submit"));
    }
    attach_image();
}

// 2G-06R: click_to_view_image(window.open 新标签开原图)已删 —— 评论图片改用 ww-image-lightbox 灯箱。

function original_emoji_click() {
    $(".emoji-item").click(function () {
        grin($(this).text(), type = "custom", before = "`", after = "` ");
    });
}
original_emoji_click();

function cmt_showPopup(ele) {
    var popup = $(ele).find("#thePopup");
    popup.addClass("show");
    $(ele).find("input").blur(function () {
        popup.removeClass("show");
    });
}

function scrollBar() {
    if (document.body.clientWidth > 860) {
        $(window).scroll(function () {
            // Sakura #bar reading-progress removed at the root; see #ww-reading-bar (functions.php footer).
            $(".toc-container").css("height", $(".site-content").outerHeight());
            $(".skin-menu").removeClass('show');
        });
    }
}

function checkskinSecter() {
    // 从根上铲掉"窄版皮肤布局":任何主题都保持满宽 .pattern-center,永不切到 800px 的 -sakura。
    $(".pattern-center-sakura").removeClass('pattern-center-sakura').addClass('pattern-center');
    $(".headertop-bar-sakura").removeClass('headertop-bar-sakura').addClass('headertop-bar');
}

function checkBgImgCookie() {
    var bgurl = getCookie("bgImgSetting");
    if (!bgurl) {
        $("#white-bg").click();
    } else {
        $("#" + bgurl).click();
    }
}

function checkDarkModeCookie() {
    var dark = getCookie("dark"),
        today = new Date(),
        hour = today.getHours();
        if (fioritura_option.darkmode && ((!dark && (hour > 21 || hour < 7) ) || (dark == '1' && (hour >= 22 || hour <= 6)))) {
            setTimeout(function () {
                $("#dark-bg").click();
            }, 100);
            $("#moblieDarkLight").html('<i class="fa fa-sun-o" aria-hidden="true"></i>');
        } else {
            if (document.body.clientWidth > 860) {
                setTimeout(function () {
                    checkBgImgCookie();
                }, 100);
            } else {
                $("html").css("background", "unset");
                $("body").removeClass("dark");
                $("#moblieDarkLight").html('<i class="fa fa-moon-o" aria-hidden="true"></i>');
                setCookie("dark", "0", 0.33);
            }
    }
}
if (!getCookie("darkcache") && (new Date().getHours() > 21 || new Date().getHours() < 7)) {
    removeCookie("dark");
    setCookie("darkcache", "cached", 0.4);
}
setTimeout(function() {
    checkDarkModeCookie();
}, 100);

function mobile_dark_light() {
    if ($("body").hasClass("dark")) {
        $("html").css("background", "unset");
        $("body").removeClass("dark");
        $("#moblieDarkLight").html('<i class="fa fa-moon-o" aria-hidden="true"></i>');
        setCookie("dark", "0", 0.33);
    } else {
        $("html").css("background", "#31363b");
        $("#moblieDarkLight").html('<i class="fa fa-sun-o" aria-hidden="true"></i>');
        $("body").addClass("dark");
        setCookie("dark", "1", 0.33);
    }
}

function no_right_click() {
    $('.post-thumb img').bind('contextmenu', function (e) {
        return false;
    });
}
no_right_click();
$(document).ready(function () {
    function checkskin_bg(a) {
        return a == "none" ? "" : a
    }
    function changeBG() {
        var cached = $(".menu-list");
        cached.find("li").each(function () {
            var tagid = this.id;
            cached.on("click", "#" + tagid, function () {
                if (tagid == "white-bg" || tagid == "dark-bg") {
                    fioritura_global.variables.skinSecter = true;
                    checkskinSecter();
                } else {
                    // 2G-06B: only enter the narrow skin-bg layout when a REAL background is configured.
                    // With sakura_skin_bg=none (the test config) the bg resolves empty -> stay WIDE so the
                    // original empty-bg "narrow blank column" residual (the bug ww-theme-switch masked)
                    // can never appear. If real skin_bg URLs are configured later, original behavior returns.
                    var _bgmap = {
                        "sakura-bg": fioritura_option.skin_bg1, "gribs-bg": fioritura_option.skin_bg2,
                        "pixiv-bg": fioritura_option.skin_bg3, "KAdots-bg": fioritura_option.skin_bg4,
                        "totem-bg": fioritura_option.skin_bg5, "bing-bg": fioritura_option.skin_bg6
                    };
                    var _bg = checkskin_bg(_bgmap[tagid] || "");
                    fioritura_global.variables.skinSecter = (_bg === "");
                    checkskinSecter();
                }
                if (tagid == "dark-bg") {
                    addComment.I("content").classList.add('notransition');
                    addComment.I("content").style.backgroundColor = "#fff";
                    addComment.I("content").offsetHeight;
                    addComment.I("content").classList.remove('notransition');
                    $("html").css("background", "#31363b");
                    $("body").addClass("dark");
                    setCookie("dark", "1", 0.33);
                } else{
                    $("html").css("background", "unset");
                    $("body").removeClass("dark");
                    setCookie("dark", "0", 0.33);
                    setCookie("bgImgSetting", tagid, 30);
                    setTimeout(function () {
                        addComment.I("content").style.backgroundColor = "rgba(255, 255, 255, 0.8)";
                    }, 1000);
                }
                switch (tagid) {
                    case "white-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg0) + ")");
                        break;
                    case "sakura-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg1) + ")");
                        break;
                    case "gribs-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg2) + ")");
                        break;
                    case "pixiv-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg3) + ")");
                        break;
                    case "KAdots-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg4) + ")");
                        break;
                    case "totem-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg5) + ")");
                        break;
                    case "bing-bg":
                        $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg6) + ")");
                        break;
                    // case "dark-bg":
                    //     $("body").css("background-image", "url(" + checkskin_bg(fioritura_option.skin_bg7) + ")");
                    //     break;
                }
                closeSkinMenu();
            });
        });
    }
    changeBG();

    function closeSkinMenu() {
        $(".skin-menu").removeClass('show');
        setTimeout(function () {
            $(".changeSkin-gear").css("visibility", "visible");
        }, 300);
    }
    $(".changeSkin-gear").click(function () {
        $(".skin-menu").toggleClass('show');
    })
    $(".skin-menu #close-skinMenu").click(function () {
        closeSkinMenu();
    });
    add_upload_tips();
});
/* 首页封面切换:原「‹ ›」箭头机制(bgn / nextBG / preBG + #bg-next / #bg-pre 绑定)已从根上移除。
   改由导航上的骰子触发 —— 见 assets/js/bg-dice.js(自带切换逻辑,同样走 fioritura_option.cover_api 本地随机封面接口)。 */

function topFunction() {
    $('body,html').animate({
        scrollTop: 0
    })
}

function timeSeriesReload(flag) {
    var cached = $('#archives');
    if (flag == true) {
        cached.find('span.al_mon').click(function () {
            $(this).next().slideToggle(400);
            return false;
        });
        lazyload();
    } else {
        (function () {
            $('#al_expand_collapse,#archives span.al_mon').css({
                cursor: "s-resize"
            });
            cached.find('span.al_mon').each(function () {
                var num = $(this).next().children('li').length;
                $(this).children('#post-num').text(num);
            });
            var $al_post_list = cached.find('ul.al_post_list'),
                $al_post_list_f = cached.find('ul.al_post_list:first');
            $al_post_list.hide(1, function () {
                $al_post_list_f.show();
            });
            cached.find('span.al_mon').click(function () {
                $(this).next().slideToggle(400);
                return false;
            });
            if (document.body.clientWidth > 860) {
                cached.find('li.al_li').mouseover(function () {
                    $(this).children('.al_post_list').show(400);
                    return false;
                });
            }
            var al_expand_collapse_click = 0;
            $('#al_expand_collapse').click(function () {
                if (al_expand_collapse_click == 0) {
                    $al_post_list.each(function(index){
                        var $this = $(this),
                        s = setTimeout(function() {
                            $this.show(400);
                        }, 50 * index);
                    });
                    al_expand_collapse_click++;
                } else if (al_expand_collapse_click == 1) {
                    $al_post_list.each(function(index){
                        var $this = $(this),
                        h = setTimeout(function() {
                            $this.hide(400);
                        }, 50 * index);
                    });
                    al_expand_collapse_click--;
                }
            });
        })();
    }
}
timeSeriesReload();

/*视频feature*/
function coverVideo() {
    var video = addComment.I("coverVideo");
    var btn = addComment.I("coverVideo-btn");

    if (video.paused) {
        video.play();
        try {
            btn.innerHTML = '<i class="fa fa-pause" aria-hidden="true"></i>';
        } catch (e) {};
        //console.info('play:coverVideo()');
    } else {
        video.pause();
        try {
            btn.innerHTML = '<i class="fa fa-play" aria-hidden="true"></i>';
        } catch (e) {};
        //console.info('pause:coverVideo()');
    }
}

function loadHls(){
    var video = addComment.I('coverVideo');
    var video_src = $('#coverVideo').attr('data-src');
    if (Hls.isSupported()) {
        var hls = new Hls();
        hls.loadSource(video_src);
        hls.attachMedia(video);
        hls.on(Hls.Events.MANIFEST_PARSED, function () {
            video.play();
        });
    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
        video.src = video_src;
        video.addEventListener('loadedmetadata', function () {
            video.play();
        });
    }
}

function coverVideoIni() {
    // 2G-06B: remote HLS loader removed (no jsdelivr 16.hls.js, no remote fetch). HLS video is not
    // used on this site; if a local HLS lib is bundled later, call loadHls() when has_hls is set.
    if ($('video').hasClass('hls') && fioritura_global.variables.has_hls) {
        loadHls();
    }
}

function copy_code_block() {
    $('pre code').each(function (i, block) {
        $(block).attr({
            id: 'hljs-' + i
        });
        $(this).after('<a class="copy-code" href="javascript:" data-clipboard-target="#hljs-' + i + '" title="拷贝代码"><i class="fa fa-clipboard" aria-hidden="true"></i></a>');
    });
    var clipboard = new ClipboardJS('.copy-code');
}

function tableOfContentScroll(flag) {
    if (document.body.clientWidth <= 1200) {
        return;
    } else if ($("div").hasClass("have-toc") == false && $("div").hasClass("has-toc") == false) {
        $(".toc-container").remove();
    } else {
        if (flag) {
            var id = 1,
                heading_fix = fioritura_option.entry_content_theme == "sakura" ? $("article").hasClass("type-post") ? $("div").hasClass("pattern-attachment-img") ? -75 : 200 : 375 : window.innerHeight / 2;
            $(".entry-content , .links").children("h1,h2,h3,h4,h5").each(function () {
                var hyphenated = "toc-head-" + id;
                this.id = hyphenated;
                id++;
            });
            tocbot.init({
                tocSelector: '.toc',
                contentSelector: ['.entry-content', '.links'],
                headingSelector: 'h1, h2, h3, h4, h5',
                headingsOffset: heading_fix - window.innerHeight / 2,
            });
        }
    }
}
tableOfContentScroll(flag = true);
var pjaxInit = function () {
    add_upload_tips();
    no_right_click();
    original_emoji_click();
    fioritura_global.font_control.ini();
    $("p").remove(".head-copyright");
    try {
        code_highlight_style();
    } catch (e) {};
    try {
        getqqinfo();
    } catch (e) {};
    lazyload();
    // 2G-06B: APlayer/Meting loader removed from the PJAX init chain (no reloadHermit/aplayerF, no netease).
    $('.iconflat').css('width', '50px').css('height', '50px');
    $('.openNav').css('height', '50px');
    smileBoxToggle();
    timeSeriesReload();
    add_copyright();
    tableOfContentScroll(flag = true);
}
$(document).on("click", ".sm", function () {
    var msg = "您真的要设为私密吗？";
    if (confirm(msg) == true) {
        $(this).commentPrivate();
    } else {
        alert("已取消");
    }
});
$.fn.commentPrivate = function () {
    if ($(this).hasClass('private_now')) {
        alert('您之前已设过私密评论');
        return false;
    } else {
        $(this).addClass('private_now');
        var idp = $(this).data('idp'),
            actionp = $(this).data('actionp'),
            rateHolderp = $(this).children('.has_set_private');
        var ajax_data = {
            action: "siren_private",
            p_id: idp,
            p_action: actionp
        };
        $.post("/wp-admin/admin-ajax.php", ajax_data, function (data) {
            $(rateHolderp).html(data);
        });
        return false;
    }
};

POWERMODE.colorful = true;
POWERMODE.shake = false;
document.body.addEventListener('input', POWERMODE);

$('.comt-addsmilies').click(function () {
    $('.comt-smilies').toggle();
})
$('.comt-smilies a').click(function () {
    $(this).parent().hide();
})

function smileBoxToggle() {
    $(document).ready(function () {
        $("#emotion-toggle").click(function () {
            $(".emotion-toggle-off").toggle(0);
            $(".emotion-toggle-on").toggle(0);
            $(".emotion-box").toggle(160);
        });
    });
}
smileBoxToggle();

function grin(tag, type, before, after) {
    var myField;
    if (type == "custom") {
        tag = before + tag + after;
    } else if (type == "Img") {
        tag = '[img]' + tag + '[/img]';
    } else if (type == "Math") {
        tag = ' {{' + tag + '}} ';
    } else {
        tag = ' :' + tag + ': ';
    }
    if (addComment.I('comment') && addComment.I('comment').type == 'textarea') {
        myField = addComment.I('comment');
    } else {
        return false;
    }
    if (document.selection) {
        myField.focus();
        sel = document.selection.createRange();
        sel.text = tag;
        myField.focus();
    } else if (myField.selectionStart || myField.selectionStart == '0') {
        var startPos = myField.selectionStart;
        var endPos = myField.selectionEnd;
        var cursorPos = endPos;
        myField.value = myField.value.substring(0, startPos) + tag + myField.value.substring(endPos, myField.value.length);
        cursorPos += tag.length;
        myField.focus();
        myField.selectionStart = cursorPos;
        myField.selectionEnd = cursorPos;
    } else {
        myField.value += tag;
        myField.focus();
    }
}

function add_copyright() {
    document.body.addEventListener("copy", function (e) {
        if (window.getSelection().toString().length > 30 && fioritura_option.clipboardCopyright) {
            setClipboardText(e);
        }
        addComment.createButterbar("复制成功！<br>Copied to clipboard successfully!", 1000);
    });

    function setClipboardText(event) {
        event.preventDefault();
        var htmlData = "# 商业转载请联系作者获得授权，非商业转载请注明出处。<br>" + "# For commercial use, please contact the author for authorization. For non-commercial use, please indicate the source.<br>" + "# 协议(License)：署名-非商业性使用-相同方式共享 4.0 国际 (CC BY-NC-SA 4.0)<br>" + "# 作者(Author)：" + fioritura_option.author_name + "<br>" + "# 链接(URL)：" + window.location.href + "<br>" + "# 来源(Source)：" + fioritura_option.site_name + "<br><br>" + window.getSelection().toString().replace(/\r\n/g, "<br>");;
        var textData = "# 商业转载请联系作者获得授权，非商业转载请注明出处。\n" + "# For commercial use, please contact the author for authorization. For non-commercial use, please indicate the source.\n" + "# 协议(License)：署名-非商业性使用-相同方式共享 4.0 国际 (CC BY-NC-SA 4.0)\n" + "# 作者(Author)：" + fioritura_option.author_name + "\n" + "# 链接(URL)：" + window.location.href + "\n" + "# 来源(Source)：" + fioritura_option.site_name + "\n\n" + window.getSelection().toString().replace(/\r\n/g, "\n");
        if (event.clipboardData) {
            event.clipboardData.setData("text/html", htmlData);
            event.clipboardData.setData("text/plain", textData);
        } else if (window.clipboardData) {
            return window.clipboardData.setData("text", textData);
        }
    }
}
add_copyright();
$(function () {
    getqqinfo();
});

/* 2G-06B: APlayer/Meting client chain removed entirely (no aplayerF, no loadMeting, no
   new APlayer, no meting_api_url/netease XHR, no DOMContentLoaded loadMeting). Not option-gated. */
function getqqinfo() {
    // 2G-04H SOURCE-CUT: the original getqqinfo() called get_gravatar() (-> s3/gravatar/d41d8 .jpg)
    // and an $.ajax to the qqinfo REST route. Both REMOVED. QQ qlogo preview + author/email blur are
    // owned by link-qq-avatar.js; here we only do a harmless LOCAL-only cookie prefill and restore a
    // QQ qlogo from the user_qq cookie. NO get_gravatar, NO qqinfo ajax, NO s3/gravatar/d41d8, NO
    // user_avatar cookie restore (it may hold a stale gravatar URL).
    try {
        if (typeof $ === 'undefined') { return; }
        var cached = $('input');
        var DEF = ((window.wwAvatar && wwAvatar.base) ? wwAvatar.base
                   : '/wp-content/themes/Fioritura/assets/avatars/')
                + ((window.wwAvatar && wwAvatar.def) ? wwAvatar.def : 'avatar-default.svg');
        if (getCookie('user_author')) { cached.filter('#author').val(getCookie('user_author')); }
        if (getCookie('user_email')) { cached.filter('#email').val(getCookie('user_email')); }
        if (getCookie('user_url')) { cached.filter('#url').val(getCookie('user_url')); }
        var uq = getCookie('user_qq');
        if (uq && /^[1-9]\d{4,9}$/.test(uq)) {
            cached.filter('#qq').val(uq);
            cached.filter('#email').val(uq + '@qq.com');   // QQ commenter: email ALWAYS follows the current QQ (fresh user_qq cookie), overriding any stale user_email
            var url = 'https://q1.qlogo.cn/g?b=qq&nk=' + uq + '&s=100';
            var im = new Image();
            im.onload = function () { $('div.comment-user-avatar img').attr('src', url); };
            im.onerror = function () { $('div.comment-user-avatar img').attr('src', DEF); };
            im.src = url;
            $('.qq-check').css('display', 'block');
            $('.gravatar-check').css('display', 'none');
        }
    } catch (e) { if (window.console) { console.warn('ww getqqinfo clean skip', e); } }
}

function mail_me() {
    var mail = "mailto:" + fioritura_option.email_name + "@" + fioritura_option.email_domain;
    window.open(mail);
}

function activate_widget(){
    if (document.body.clientWidth > 860) {
        $('.show-hide').on('click', function() {
            $("#secondary").toggleClass("active")
        });
    }else{
        $("#secondary").remove();
    }
}
setTimeout(function () {
    activate_widget();
}, 100);

function load_bangumi() {
    if ($("section").hasClass("bangumi")) {
        $('body').on('click', '#bangumi-pagination a', function () {
            $("#bangumi-pagination a").addClass("loading").text("");
            var xhr = new XMLHttpRequest();
            xhr.open('POST', this.href + "&_wpnonce=" + Poi.nonce, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 ) {
                    if(xhr.status == 200){
                        var html = JSON.parse(xhr.responseText);
                        $("#bangumi-pagination").remove();
                        $(".row").append(html);
                    }else{
                        $("#bangumi-pagination a").removeClass("loading").html('<i class="fa fa-exclamation-triangle" aria-hidden="true"></i> ERROR ');
                    }
                }
            };
            xhr.send();
            return false;
        });
    }
}

fioritura_global.ini.normalize();
loadCSS(fioritura_option.jsdelivr_css_src);        // 2G-06B-regfix: LOCAL cdn/css/lib.css (FontAwesome + faa- animation + dark/skin CSS). jsdelivr-guarded -> LOCAL while jsdelivr_cdn_test=1. NOT remote.
loadCSS(fioritura_option.entry_content_theme_src); // 2G-06B-regfix: LOCAL cdn/theme/github.css (code highlight). NOT remote.
loadCSS("https://at.alicdn.com/t/font_679578_qyt5qzzavdo39pb9.css");
/* 2G-06B removed remote loadCSS: jsdelivr APlayer.min.css */
/* 2G-06B removed remote loadCSS: google fonts */
(function webpackUniversalModuleDefinition(b, a) {
    if (typeof exports === "object" && typeof module === "object") {
        module.exports = a()
    } else {
        if (typeof define === "function" && define.amd) {
            define([], a)
        } else {
            if (typeof exports === "object") {
                exports.POWERMODE = a()
            } else {
                b.POWERMODE = a()
            }
        }
    }
})(this, function () {
    return (function (c) {
        var b = {};

        function a(e) {
            if (b[e]) {
                return b[e].exports
            }
            var d = b[e] = {
                exports: {},
                id: e,
                loaded: false
            };
            c[e].call(d.exports, d, d.exports, a);
            d.loaded = true;
            return d.exports
        }
        a.m = c;
        a.c = b;
        a.p = "";
        return a(0)
    })([function (j, e, a) {
        var b = document.createElement("canvas");
        b.width = window.innerWidth;
        b.height = window.innerHeight;
        b.style.cssText = "position:fixed;top:0;left:0;pointer-events:none;z-index:999999";
        window.addEventListener("resize", function () {
            b.width = window.innerWidth;
            b.height = window.innerHeight
        });
        document.body.appendChild(b);
        var c = b.getContext("2d");
        var l = [];
        var k = 0;
        m.shake = true;

        function h(o, n) {
            return Math.random() * (n - o) + o
        }

        function g(n) {
            if (m.colorful) {
                var o = h(0, 360);
                return "hsla(" + h(o - 10, o + 10) + ", 100%, " + h(50, 80) + "%, " + 1 + ")"
            } else {
                return window.getComputedStyle(n).color
            }
        }

        function f() {
            var o = document.activeElement;
            var n;
            if (o.tagName === "TEXTAREA" || (o.tagName === "INPUT" && o.getAttribute("type") === "text")) {
                var p = a(1)(o, o.selectionStart);
                n = o.getBoundingClientRect();
                return {
                    x: p.left + n.left,
                    y: p.top + n.top,
                    color: g(o)
                }
            }
            var r = window.getSelection();
            if (r.rangeCount) {
                var q = r.getRangeAt(0);
                var s = q.startContainer;
                if (s.nodeType === document.TEXT_NODE) {
                    s = s.parentNode
                }
                n = q.getBoundingClientRect();
                return {
                    x: n.left,
                    y: n.top,
                    color: g(s)
                }
            }
            return {
                x: 0,
                y: 0,
                color: "transparent"
            }
        }

        function d(o, p, n) {
            return {
                x: o,
                y: p,
                alpha: 1,
                color: n,
                velocity: {
                    x: -1 + Math.random() * 2,
                    y: -3.5 + Math.random() * 2
                }
            }
        }

        function m() {
            var n = f();
            var p = 5 + Math.round(Math.random() * 10);
            while (p--) {
                l[k] = d(n.x, n.y, n.color);
                k = (k + 1) % 500
            }
            if (m.shake) {
                var o = 1 + 2 * Math.random();
                var q = o * (Math.random() > 0.5 ? -1 : 1);
                var r = o * (Math.random() > 0.5 ? -1 : 1);
                document.body.style.marginLeft = q + "px";
                document.body.style.marginTop = r + "px";
                setTimeout(function () {
                    document.body.style.marginLeft = "";
                    document.body.style.marginTop = ""
                }, 75)
            }
        }
        m.colorful = false;

        function i() {
            requestAnimationFrame(i);
            c.clearRect(0, 0, b.width, b.height);
            for (var n = 0; n < l.length; ++n) {
                var o = l[n];
                if (o.alpha <= 0.1) {
                    continue
                }
                o.velocity.y += 0.075;
                o.x += o.velocity.x;
                o.y += o.velocity.y;
                o.alpha *= 0.96;
                c.globalAlpha = o.alpha;
                c.fillStyle = o.color;
                c.fillRect(Math.round(o.x - 1.5), Math.round(o.y - 1.5), 3, 3)
            }
        }
        requestAnimationFrame(i);
        j.exports = m
    }, function (b, a) {
        (function () {
            var e = ["direction", "boxSizing", "width", "height", "overflowX", "overflowY", "borderTopWidth", "borderRightWidth", "borderBottomWidth", "borderLeftWidth", "borderStyle", "paddingTop", "paddingRight", "paddingBottom", "paddingLeft", "fontStyle", "fontVariant", "fontWeight", "fontStretch", "fontSize", "fontSizeAdjust", "lineHeight", "fontFamily", "textAlign", "textTransform", "textIndent", "textDecoration", "letterSpacing", "wordSpacing", "tabSize", "MozTabSize"];
            var d = window.mozInnerScreenX != null;

            function c(k, m, l) {
                var h = l && l.debug || false;
                if (h) {
                    var j = document.querySelector("#input-textarea-caret-position-mirror-div");
                    if (j) {
                        j.parentNode.removeChild(j)
                    }
                }
                var i = document.createElement("div");
                i.id = "input-textarea-caret-position-mirror-div";
                document.body.appendChild(i);
                var o = i.style;
                var f = window.getComputedStyle ? getComputedStyle(k) : k.currentStyle;
                o.whiteSpace = "pre-wrap";
                if (k.nodeName !== "INPUT") {
                    o.wordWrap = "break-word"
                }
                o.position = "absolute";
                if (!h) {
                    o.visibility = "hidden"
                }
                e.forEach(function (p) {
                    o[p] = f[p]
                });
                if (d) {
                    if (k.scrollHeight > parseInt(f.height)) {
                        o.overflowY = "scroll"
                    }
                } else {
                    o.overflow = "hidden"
                }
                i.textContent = k.value.substring(0, m);
                if (k.nodeName === "INPUT") {
                    i.textContent = i.textContent.replace(/\s/g, "\u00a0")
                }
                var n = document.createElement("span");
                n.textContent = k.value.substring(m) || ".";
                i.appendChild(n);
                var g = {
                    top: n.offsetTop + parseInt(f.borderTopWidth),
                    left: n.offsetLeft + parseInt(f.borderLeftWidth)
                };
                if (h) {
                    n.style.backgroundColor = "#aaa"
                } else {
                    document.body.removeChild(i)
                }
                return g
            }
            if (typeof b != "undefined" && typeof b.exports != "undefined") {
                b.exports = c
            } else {
                window.getCaretCoordinates = c
            }
        }())
    }])
});

var home = location.href,
    s = $('#bgvideo')[0],
    Siren = {
        MN: function () {
            $('.iconflat').on('click', function () {
                $('body').toggleClass('navOpen');
                $('#main-container,#mo-nav,.openNav').toggleClass('open');
            });
        },
        MNH: function () {
            if ($('body').hasClass('navOpen')) {
                $('body').toggleClass('navOpen');
                $('#main-container,#mo-nav,.openNav').toggleClass('open');
            }
        },
        splay: function () {
            $('#video-btn').addClass('video-pause').removeClass('video-play').show();
            $('.video-stu').css({
                "bottom": "-100px"
            });
            $('.focusinfo').css({
                "top": "-999px"
            });
            s.play();
        },
        spause: function () {
            $('#video-btn').addClass('video-play').removeClass('video-pause');
            $('.focusinfo').css({
                "top": "49.3%"
            });
            s.pause();
        },
        liveplay: function () {
            if (s.oncanplay != undefined && $('.haslive').length > 0) {
                if ($('.videolive').length > 0) {
                    Siren.splay();
                }
            }
        },
        livepause: function () {
            if (s.oncanplay != undefined && $('.haslive').length > 0) {
                Siren.spause();
                $('.video-stu').css({
                    "bottom": "0px"
                }).html('已暂停 ...');
            }
        },
        addsource: function () {
            $('.video-stu').html('正在载入视频 ...').css({
                "bottom": "0px"
            });
            var t = Poi.movies.name.split(","),
                _t = t[Math.floor(Math.random() * t.length)];
            $('#bgvideo').attr('src', Poi.movies.url + '/' + _t + '.mp4');
            $('#bgvideo').attr('video-name', _t);
        },
        LV: function () {
            var _btn = $('#video-btn');
            _btn.on('click', function () {
                if ($(this).hasClass('loadvideo')) {
                    $(this).addClass('video-pause').removeClass('loadvideo').hide();
                    Siren.addsource();
                    s.oncanplay = function () {
                        Siren.splay();
                        $('#video-add').show();
                        _btn.addClass('videolive').addClass('haslive');
                    }
                } else {
                    if ($(this).hasClass('video-pause')) {
                        Siren.spause();
                        _btn.removeClass('videolive');
                        $('.video-stu').css({
                            "bottom": "0px"
                        }).html('已暂停 ...');
                    } else {
                        Siren.splay();
                        _btn.addClass('videolive');
                    }
                }
                s.onended = function () {
                    $('#bgvideo').attr('src', '');
                    $('#video-add').hide();
                    _btn.addClass('loadvideo').removeClass('video-pause').removeClass('videolive').removeClass('haslive');
                    $('.focusinfo').css({
                        "top": "49.3%"
                    });
                }
            });
            $('#video-add').on('click', function () {
                Siren.addsource();
            });
        },
        AH: function () {
            if (Poi.windowheight == 'auto' && fioritura_option.windowheight == 'auto') {
                if ($('h1.main-title').length > 0) {
                    var _height = $(window).height() + "px";
                    $('#centerbg').css({
                        'height': '100vh'
                    });
                    $('#bgvideo').css({
                        'min-height': '100vh'
                    });
                }
            } else {
                $('.headertop').addClass('headertop-bar');
            }
        },
        PE: function () {
            if ($('.headertop').length > 0) {
                if ($('h1.main-title').length > 0) {
                    $('.blank').css({
                        "padding-top": "0px"
                    });
                    $('.headertop').css({
                        "height": "auto"
                    }).show();
                    if (Poi.movies.live == 'open') Siren.liveplay();
                } else {
                    $('.blank').css({
                        "padding-top": "75px"
                    });
                    $('.headertop').css({
                        "height": "0px"
                    }).hide();
                    Siren.livepause();
                }
            }
        },
        CE: function () {
            $('.comments-hidden').show();
            $('.comments-main').hide();
            $('.comments-hidden').click(function () {
                $('.comments-main').slideDown(500);
                $('.comments-hidden').hide();
            });
            $('.archives').hide();
            $('.archives:first').show();
            $('#archives-temp h3').click(function () {
                $(this).next().slideToggle('fast');
                return false;
            });
            if (fioritura_option.baguetteBoxON) {
                baguetteBox.run('.entry-content', {
                    captions: function (element) {
                        return element.getElementsByTagName('img')[0].alt;
                    },
                    ignoreClass: 'fancybox',
                });
            }
            $('.js-toggle-search').on('click', function () {
                $('.js-toggle-search').toggleClass('is-active');
                $('.js-search').toggleClass('is-visible');
                $('html').css('overflow-y', 'hidden');
                if (fioritura_option.live_search) {
                    var QueryStorage = [];
                    search_a(Poi.api + "fioritura/v1/cache_search/json?_wpnonce=" + Poi.nonce);

                    var otxt = addComment.I("search-input"),
                        list = addComment.I("PostlistBox"),
                        Record = list.innerHTML,
                        searchFlag = null;
                    otxt.oninput = function () {
                        if (searchFlag = null) {
                            clearTimeout(searchFlag);
                        }
                        searchFlag = setTimeout(function () {
                            query(QueryStorage, otxt.value, Record);
                            div_href();
                        }, 250);
                    };

                    function search_a(val) {
                        if (sessionStorage.getItem('search') != null) {
                            QueryStorage = JSON.parse(sessionStorage.getItem('search'));
                            query(QueryStorage, $("#search-input").val(), Record);
                            div_href();
                        } else {
                            var _xhr = new XMLHttpRequest();
                            _xhr.open("GET", val, true)
                            _xhr.send();
                            _xhr.onreadystatechange = function () {
                                if (_xhr.readyState == 4 && _xhr.status == 200) {
                                    json = _xhr.responseText;
                                    if (json != "") {
                                        sessionStorage.setItem('search', json);
                                        QueryStorage = JSON.parse(json);
                                        query(QueryStorage, otxt.value, Record);
                                        div_href();
                                    }
                                }
                            }
                        }
                    }
                    if (!Object.values) Object.values = function (obj) {
                        if (obj !== Object(obj))
                            throw new TypeError('Object.values called on a non-object');
                        var val = [],
                            key;
                        for (key in obj) {
                            if (Object.prototype.hasOwnProperty.call(obj, key)) {
                                val.push(obj[key]);
                            }
                        }
                        return val;
                    }

                    function Cx(arr, q) {
                        q = q.replace(q, "^(?=.*?" + q + ").+$").replace(/\s/g, ")(?=.*?");
                        i = arr.filter(
                            v => Object.values(v).some(
                                v => new RegExp(q + '').test(v)
                            )
                        );
                        return i;
                    }

                    function div_href() {
                        $(".ins-selectable").each(function () {
                            $(this).click(function () {
                                $("#Ty").attr('href', $(this).attr('href'));
                                $("#Ty").click();
                                $(".search_close").click();
                            });
                        });
                    }

                    function search_result(keyword, link, fa, title, iconfont, comments, text) {
                        if (keyword) {
                            var s = keyword.trim().split(" "),
                                a = title.indexOf(s[s.length - 1]),
                                b = text.indexOf(s[s.length - 1]);
                            title = a < 60 ? title.slice(0, 80) : title.slice(a - 30, a + 30);
                            title = title.replace(s[s.length - 1], '<mark class="search-keyword"> ' + s[s.length - 1].toUpperCase() + ' </mark>');
                            text = b < 60 ? text.slice(0, 80) : text.slice(b - 30, b + 30);
                            text = text.replace(s[s.length - 1], '<mark class="search-keyword"> ' + s[s.length - 1].toUpperCase() + ' </mark>');
                        }
                        return '<div class="ins-selectable ins-search-item" href="' + link + '"><header><i class="fa fa-' + fa + '" aria-hidden="true"></i>' + title + '<i class="iconfont icon-' + iconfont + '"> ' + comments + '</i>' + '</header><p class="ins-search-preview">' + text + '</p></div>';
                    }

                    function query(B, A, z) {
                        var x, v, s, y = "",
                            w = "",
                            u = "",
                            r = "",
                            p = "",
                            F = "",
                            H = "",
                            G = '<section class="ins-section"><header class="ins-section-header">',
                            D = "</section>",
                            E = "</header>",
                            C = Cx(B, A.trim());
                        for (x = 0; x < Object.keys(C).length; x++) {
                            H = C[x];
                            switch (v = H.type) {
                                case "post":
                                    w = w + search_result(A, H.link, "file", H.title, "mark", H.comments, H.text);
                                    break;
                                case "tag":
                                    p = p + search_result("", H.link, "tag", H.title, "none", "", "");
                                    break;
                                case "category":
                                    r = r + search_result("", H.link, "folder", H.title, "none", "", "");
                                    break;
                                case "page":
                                    u = u + search_result(A, H.link, "file", H.title, "mark", H.comments, H.text);
                                    break;
                                case "comment":
                                    F = F + search_result(A, H.link, "comment", H.title, "none", "", H.text);
                                    break
                            }
                        }
                        w && (y = y + G + "文章" + E + w + D), u && (y = y + G + "页面" + E + u + D), r && (y = y + G + "分类" + E + r + D), p && (y = y + G + "标签" + E + p + D), F && (y = y + G + "评论" + E + F + D), s = addComment.I("PostlistBox"), s.innerHTML = y
                    }
                }
            });
            $('.search_close').on('click', function () {
                if ($('.js-search').hasClass('is-visible')) {
                    $('.js-toggle-search').toggleClass('is-active');
                    $('.js-search').toggleClass('is-visible');
                    $('html').css('overflow-y', 'unset');
                }
            });
            $('#show-nav').on('click', function () {
                if ($('#show-nav').hasClass('showNav')) {
                    $('#show-nav').removeClass('showNav').addClass('hideNav');
                    $('.site-top .lower nav').addClass('navbar');
                } else {
                    $('#show-nav').removeClass('hideNav').addClass('showNav');
                    $('.site-top .lower nav').removeClass('navbar');
                }
            });
        },
        NH: function () {
            if(document.body.clientWidth > 860){
                var h1 = 0;
                $(window).scroll(function () {
                    var s = $(document).scrollTop(),
                        cached = $('.site-header');
                    if (s == h1) {
                        cached.removeClass('yya');
                    }
                    if (s > h1) {
                        cached.addClass('yya');
                    }
            });
            }
        },
        XLS: function () {
            $body = (window.opera) ? (document.compatMode == "CSS1Compat" ? $('html') : $('body')) : $('html,body');
            var load_post_timer;
            var intersectionObserver = new IntersectionObserver(function (entries) {
                if (entries[0].intersectionRatio <= 0) return;
                var page_next = $('#pagination a').attr("href");
                var load_key = addComment.I("add_post_time");
                if (page_next != undefined && load_key) {
                    var load_time = addComment.I("add_post_time").title;
                    if (load_time != "233") {
                        console.log("%c 自动加载时倒计时 %c", "background:#9a9da2; color:#ffffff; border-radius:4px;", "", "", load_time);
                        load_post_timer = setTimeout(function () {
                            load_post();
                        }, load_time * 1000);
                    }
                }
            });
            intersectionObserver.observe(
                document.querySelector('.footer-device')
            );
            $('body').on('click', '#pagination a', function () {
                clearTimeout(load_post_timer);
                load_post();
                return false;
            });

            function load_post() {
                $('#pagination a').addClass("loading").text("");
                $.ajax({
                    type: "POST",
                    url: $('#pagination a').attr("href") + "#main",
                    success: function (data) {
                        result = $(data).find("#main .post");
                        nextHref = $(data).find("#pagination a").attr("href");
                        $("#main").append(result.fadeIn(500));
                        $("#pagination a").removeClass("loading").text("Previous");
                        $('#add_post span').removeClass("loading").text("");
                        lazyload();
                        post_list_show_animation();
                        if (nextHref != undefined) {
                            $("#pagination a").attr("href", nextHref);
                            //加载完成上滑
                            var tempScrollTop = $(window).scrollTop();
                            $(window).scrollTop(tempScrollTop);
                            $body.animate({
                                scrollTop: tempScrollTop + 100
                            }, 666)
                        } else {
                            $("#pagination").html("<span>很高兴你翻到这里，但是真的没有了...</span>");
                        }
                    }
                });
                return false;
            }
        },
        XCS: function () {
            var __cancel = jQuery('#cancel-comment-reply-link'),
                __cancel_text = __cancel.text(),
                __list = 'commentwrap';
            jQuery(document).on("submit", "#commentform", function () {
                jQuery.ajax({
                    url: Poi.ajaxurl,
                    data: jQuery(this).serialize() + "&action=ajax_comment",
                    type: jQuery(this).attr('method'),
                    beforeSend: addComment.createButterbar("提交中(Commiting)...."),
                    error: function (request) {
                        var t = addComment;
                        t.createButterbar(request.responseText);
                    },
                    success: function (data) {
                        jQuery('textarea').each(function () {
                            this.value = ''
                        });
                        // comment posted -> drop the saved draft (see message-board-ui.js)
                        try { var _wwp = document.getElementById('comment_post_ID'); localStorage.removeItem('ww_cmt_draft_' + (_wwp && _wwp.value ? _wwp.value : ((document.body.className.match(/page-id-(\d+)/) || [])[1] || 'x'))); } catch (e) {}
                        var t = addComment,
                            cancel = t.I('cancel-comment-reply-link'),
                            temp = t.I('wp-temp-form-div'),
                            respond = t.I(t.respondId),
                            post = t.I('comment_post_ID').value,
                            parent = t.I('comment_parent').value;
                        var $wwInserted = null;
                        if (parent != '0') {
                            // ROOT: 把回复插进父评论自己的 children 列表(没有就建一个),
                            // 而不是在 #respond 前丢一个兄弟 <ol class="children"> —— 这样回复
                            // 才有真正的引导线、thread.js 也能识别、任意深度都正确嵌套。
                            var $wwP = jQuery('#comment-' + parent);
                            var $wwKids = $wwP.children('ul.children, ol.children').first();
                            if (!$wwKids.length) { $wwKids = jQuery('<ul class="children"></ul>').appendTo($wwP); }
                            $wwInserted = jQuery(data);
                            $wwKids.append($wwInserted);
                        } else if (!jQuery('.' + __list).length) {
                            var $wwOl = jQuery('<ol class="' + __list + '"></ol>');
                            if (Poi.formpostion == 'bottom') { $wwOl.insertBefore('#respond'); } else { $wwOl.insertAfter('#respond'); }
                            $wwInserted = jQuery(data);
                            $wwOl.append($wwInserted);
                        } else {
                            $wwInserted = jQuery(data);
                            if (Poi.order == 'asc') { jQuery('.' + __list).append($wwInserted); } else { jQuery('.' + __list).prepend($wwInserted); }
                        }
                        t.createButterbar("提交成功(Succeed)");
                        lazyload();
                        // A just-posted comment is inserted via AJAX; the lazyload observer can miss these
                        // fresh nodes, leaving the image stuck on the blurry placeholder. Force any still-
                        // placeholdered images in the comment list to their real src right now.
                        jQuery('.commentwrap img.lazyload, .children img.lazyload').each(function () {
                            var ds = this.getAttribute('data-src');
                            if (ds && ds !== this.src) { this.src = ds; }
                            jQuery(this).removeClass('lazyload').addClass('lazyloaded');
                        });
                        // 刚发布的评论/回复:飞入动画 + 滚动到它(否则新节点在视图外,动画白播、也看不到发成功)
                        try {
                            var $wwNew = ($wwInserted && $wwInserted.hasClass && $wwInserted.hasClass('ww-fl-c')) ? $wwInserted
                                       : ($wwInserted && $wwInserted.find ? $wwInserted.find('.ww-fl-c').first() : null);
                            if (!$wwNew || !$wwNew.length) {
                                $wwNew = (Poi.order == 'asc') ? jQuery('.commentwrap > .ww-fl-c-main').last() : jQuery('.commentwrap > .ww-fl-c-main').first();
                            }
                            if ($wwNew && $wwNew.length) {
                                $wwNew.removeClass('ww-just-posted');
                                void $wwNew[0].offsetWidth;   // reflow so re-add re-triggers
                                $wwNew.addClass('ww-just-posted');
                                setTimeout(function () { $wwNew.removeClass('ww-just-posted'); }, 1600);
                                jQuery('html,body').stop().animate({ scrollTop: $wwNew.offset().top - 110 }, 500);
                            }
                        } catch (e) {}
                        // 每条评论/回复都要重新验证:提交成功的确切时刻把学生卡 pill 打回未验证(顶层/回复通用)
                        try { if (window.wwResetVerifyPill) { window.wwResetVerifyPill(); } } catch (e) {}
                        // QQ 头像:发送后保持表单已拉取的 qlogo 预览不消失,并让刚发布的这条评论也用 qlogo(onerror 回落本地,只用 qlogo 不碰 s3/gravatar)
                        try {
                            var _qraw = (jQuery('#qq').val() || '').toString().replace(/\s/g, '');
                            var _eraw = (jQuery('#email').val() || '').toString().replace(/\s/g, '');
                            var _em = _eraw.match(/^([1-9]\d{4,9})@qq\.com$/i);
                            var _qq = /^[1-9]\d{4,9}$/.test(_qraw) ? _qraw : (_em ? _em[1] : '');
                            if (_qq) {
                                var _ql = 'https://q1.qlogo.cn/g?b=qq&nk=' + _qq + '&s=100';
                                var _def = ((window.wwAvatar && wwAvatar.base) ? wwAvatar.base : '/wp-content/themes/Fioritura/assets/avatars/') + ((window.wwAvatar && wwAvatar.def) ? wwAvatar.def : 'avatar-default.svg');
                                if ($wwInserted && $wwInserted.find) {
                                    var _ci = $wwInserted.find('.ww-fl-c-ava img').first();
                                    if (_ci.length && !/qlogo\.cn/.test(_ci.attr('src') || '')) {
                                        _ci.attr('onerror', "this.onerror=null;this.src='" + _def + "'").attr('src', _ql);
                                    }
                                }
                                setTimeout(function () { jQuery('#comments div.comment-user-avatar img').attr('src', _ql); }, 20);
                            }
                        } catch (e) {}
                        code_highlight_style();
                        clean_upload_images();
                        cancel.style.display = 'none';
                        cancel.onclick = null;
                        t.I('comment_parent').value = '0';
                        if (temp && respond) {
                            temp.parentNode.insertBefore(respond, temp);
                            temp.parentNode.removeChild(temp)
                        }
                    }
                });
                return false;
            });
            addComment = {
                moveForm: function (commId, parentId, respondId) {
                    var t = this,
                        div, comm = t.I(commId),
                        respond = t.I(respondId),
                        cancel = t.I('cancel-comment-reply-link'),
                        parent = t.I('comment_parent'),
                        post = t.I('comment_post_ID');
                    __cancel.text(__cancel_text);
                    t.respondId = respondId;
                    if (!t.I('wp-temp-form-div')) {
                        div = document.createElement('div');
                        div.id = 'wp-temp-form-div';
                        div.style.display = 'none';
                        respond.parentNode.insertBefore(div, respond)
                    }!comm ? (temp = t.I('wp-temp-form-div'), t.I('comment_parent').value = '0', temp.parentNode.insertBefore(respond, temp), temp.parentNode.removeChild(temp)) : comm.parentNode.insertBefore(respond, comm.nextSibling);
                    jQuery("body").animate({
                        scrollTop: jQuery('#respond').offset().top - 180
                    }, 400);
                    parent.value = parentId;
                    cancel.style.display = '';
                    cancel.onclick = function () {
                        var t = addComment,
                            temp = t.I('wp-temp-form-div'),
                            respond = t.I(t.respondId);
                        t.I('comment_parent').value = '0';
                        if (temp && respond) {
                            temp.parentNode.insertBefore(respond, temp);
                            temp.parentNode.removeChild(temp);
                        }
                        this.style.display = 'none';
                        this.onclick = null;
                        return false;
                    };
                    try {
                        t.I('comment').focus();
                    } catch (e) {}
                    return false;
                },
                I: function (e) {
                    return document.getElementById(e);
                },
                clearButterbar: function (e) {
                    if (jQuery(".butterBar").length > 0) {
                        jQuery(".butterBar").remove();
                    }
                },
                createButterbar: function (message, showtime) {
                    var t = this;
                    t.clearButterbar();
                    jQuery("body").append('<div class="butterBar butterBar--center"><p class="butterBar-message">' + message + '</p></div>');
                    if (showtime > 0) {
                        setTimeout("jQuery('.butterBar').remove()", showtime);
                    } else {
                        setTimeout("jQuery('.butterBar').remove()", 6000);
                    }
                }
            };
        },
        XCP: function () {
            $body = (window.opera) ? (document.compatMode == "CSS1Compat" ? $('html') : $('body')) : $('html,body');
            $('body').on('click', '#comments-navi a', function (e) {
                e.preventDefault();
                var path = $(this)[0].pathname;
                $.ajax({
                    type: "GET",
                    url: $(this).attr('href'),
                    beforeSend: function () {
                        $('#comments-navi').remove();
                        $('ul.commentwrap').remove();
                        $('#loading-comments').slideDown();
                        $body.animate({
                            scrollTop: $('#comments-list-title').offset().top - 65
                        }, 800);
                    },
                    dataType: "html",
                    success: function (out) {
                        result = $(out).find('ul.commentwrap');
                        nextlink = $(out).find('#comments-navi');
                        $('#loading-comments').slideUp('fast');
                        $('#loading-comments').after(result.fadeIn(500));
                        $('ul.commentwrap').after(nextlink);
                        lazyload();
                        if (window.gtag) {
                            gtag('config', Poi.google_analytics_id, {
                                'page_path': path
                            });
                        }
                        code_highlight_style();
                    }
                });
            });
        },
        IA: function () {
            POWERMODE.colorful = true;
            POWERMODE.shake = false;
            document.body.addEventListener('input', POWERMODE)
        },
        GT: function () {
            var pc_to_top = document.querySelector(".cd-top"),
                mb_to_top = document.querySelector("#moblieGoTop"),
                mb_dark_light = document.querySelector("#moblieDarkLight"),
                changeskin = document.querySelector(".changeSkin-gear");

            // 2G-06B go-top resize fix: recompute the viewport size on EVERY call (was captured once at
            // GT() init -> stale on window resize) and re-apply the .cd-top position. Bound to scroll AND
            // resize (+ once on init) so the hanging-cat button follows the window and can never strand
            // off-screen / become unclickable when the window is shrunk.
            function ww_update_gt() {
                if (!pc_to_top) { return; }
                var cwidth = document.body.clientWidth,
                    cheight = window.innerHeight,
                    st = $(window).scrollTop();
                if (cwidth <= 860) {
                    if (mb_to_top) { mb_to_top.style.transform = (st > 20) ? "scale(1)" : "scale(0)"; }
                    if (mb_dark_light) { mb_dark_light.style.transform = (st > 20) ? "scale(1)" : "scale(0)"; }
                } else {
                    // back on desktop width: make sure the mobile buttons are not left scaled-in
                    if (mb_to_top) { mb_to_top.style.transform = "scale(0)"; }
                    if (mb_dark_light) { mb_dark_light.style.transform = "scale(0)"; }
                    if (st > 100) {
                        pc_to_top.classList.add("cd-is-visible");
                        if (changeskin) { changeskin.style.bottom = "0"; }
                        if (cheight > 1000) {
                            pc_to_top.style.top = "0";
                        } else {
                            pc_to_top.style.top = cheight - 1000  /* 2G-06B: raise cat ~100px to clear palette+drawer */ + "px";
                        }
                    } else {
                        if (changeskin) { changeskin.style.bottom = "-999px"; }
                        pc_to_top.style.top = "-999px";
                        pc_to_top.classList.remove("cd-fade-out", "cd-is-visible");
                    }
                    if (st > 1200) { pc_to_top.classList.add("cd-fade-out"); }
                    else { pc_to_top.classList.remove("cd-fade-out"); }
                }
            }
            $(window).scroll(ww_update_gt);
            $(window).resize(ww_update_gt);
            ww_update_gt();

            //smooth scroll to top
            pc_to_top.onclick = function() {
                topFunction();
            }
            mb_to_top.onclick = function() {
                topFunction();
            }
            mb_dark_light.onclick = function() {
                mobile_dark_light();
            }
        }
    }
$(function () {
    Siren.AH();
    Siren.PE();
    Siren.NH();
    Siren.GT();
    Siren.XLS();
    Siren.XCS();
    Siren.XCP();
    Siren.CE();
    Siren.MN();
    Siren.IA();
    Siren.LV();
    if (Poi.pjax) {
        $(document).pjax('a[target!=_top]', '#page', {
            fragment: '#page',
            timeout: 8000,
        }).on('pjax:beforeSend', () => { //离开页面停止播放
            $('.normal-cover-video').each(function () {
                this.pause();
                this.src = '';
                this.load = '';
            });
        }).on('pjax:send', function () {
            if (fioritura_option.NProgressON) NProgress.start();
            Siren.MNH();
        }).on('pjax:complete', function () {
            Siren.AH();
            Siren.PE();
            Siren.CE();
            if (fioritura_option.NProgressON) NProgress.done();
            fioritura_global.ini.pjax();
            if (Poi.codelamp == 'open') {
                self.Prism.highlightAll(event)
            };
        }).on('pjax:end', function() {
            if (window.gtag){
                gtag('config', Poi.google_analytics_id, {
                    'page_path': window.location.pathname
                });
            }
        }).on('submit', '.search-form,.s-search', function (event) {
            event.preventDefault();
            $.pjax.submit(event, '#page', {
                fragment: '#page',
                timeout: 8000,
            });
            if ($('.js-search.is-visible').length > 0) {
                $('.js-toggle-search').toggleClass('is-active');
                $('.js-search').toggleClass('is-visible');
                $('html').css('overflow-y', 'unset');
            }
        });
        window.addEventListener('popstate', function (e) {
            Siren.AH();
            Siren.PE();
            Siren.CE();
            timeSeriesReload(true);
            post_list_show_animation();
        }, false);
    }
    $.fn.postLike = function () {
        if ($(this).hasClass('done')) {
            return false;
        } else {
            $(this).addClass('done');
            var id = $(this).data("id"),
                action = $(this).data('action'),
                rateHolder = $(this).children('.count');
            var ajax_data = {
                action: "specs_zan",
                um_id: id,
                um_action: action
            };
            $.post(Poi.ajaxurl, ajax_data, function (data) {
                $(rateHolder).html(data);
            });
            return false;
        }
    };
    $(document).on("click", ".specsZan", function () {
        $(this).postLike();
    });
});
var isWebkit = navigator.userAgent.toLowerCase().indexOf('webkit') > -1,
    isOpera = navigator.userAgent.toLowerCase().indexOf('opera') > -1,
    isIe = navigator.userAgent.toLowerCase().indexOf('msie') > -1;
if ((isWebkit || isOpera || isIe) && document.getElementById && window.addEventListener) {
    window.addEventListener('hashchange', function () {
        var id = location.hash.substring(1),
            element;
        if (!(/^[A-z0-9_-]+$/.test(id))) {
            return;
        }
        element = addComment.I(id);
        if (element) {
            if (!(/^(?:a|select|input|button|textarea)$/i.test(element.tagName))) {
                element.tabIndex = -1;
            }
            element.focus();
        }
    }, false);
}
