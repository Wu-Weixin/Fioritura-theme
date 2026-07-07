<?php
/**
 * Template Name: biography
 *
 * 2G-06B: BotUI biography chat RESTORED. Vue + BotUI + init + your dialogue are LOCAL
 * (assets/botui/, enqueued via functions.php on this template only). No remote loads, no
 * dependency on the old dirty Sakura-child theme, fontawesome:false (the 1.2MB FA never loads).
 * botui-init.js auto-starts bot_ui_ini() on #hello-mashiro. Structure mirrors the original page.
 */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main" role="main">

            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                    <header class="entry-header ww-name-art">
                        <img class="lazyload" data-src="/wp-content/themes/Fioritura/assets/img/name-art.png" onerror="imgError(this)" alt="站长 YOUR NAME" draggable="false" oncontextmenu="return false">
                    </header>

                    <style>.poptitle { width: 100% !important; background: rgba(242, 242, 242, 0.5); } .ww-botui-title{margin:0;line-height:1.45} .ww-botui-title .bt-zh,.ww-botui-title .bt-en{display:block} .ww-botui-title .bt-en{font-size:.7em;font-weight:400;opacity:.6;margin-top:3px}</style>
                    <div class="moe-botui">
                        <div class="poptitle" id="poptitle">
                            <div class="popcontainer" id="hello-mashiro">
                                <center><h3 class="ww-botui-title"><span class="bt-zh">正在与 站长 对话中…</span><span class="bt-en">Chatting with Your Name…</span></h3></center>
                                <bot-ui></bot-ui>
                            </div>
                        </div>
                    </div>

                    <div class="entry-content">
                        <?php
                        the_content();
                        wp_link_pages(array('before' => '<div class="page-links">' . esc_html__('Pages:', 'akina'), 'after' => '</div>'));
                        ?>
                    </div><!-- .entry-content -->

                </article>
            <?php endwhile; ?>

        </main><!-- #main -->
    </div><!-- #primary -->

<?php get_footer();
