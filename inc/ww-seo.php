<?php
/**
 * 2G-06V — 全站 SEO 增强(隔离模块)。补 Open Graph + Twitter Card + JSON-LD 结构化数据。
 * 核心:站点级 Person(作曲家)结构化数据,alternateName 覆盖 简体站长 / 繁体站长 / Your Name,
 * 让中文简繁 + 英文搜名字都能命中同一实体。
 * 不改主题原有 <title>/description(header.php 已输出),避免重复。
 */
if (!defined('ABSPATH')) { exit; }

/* 作曲家身份 —— 全站复用 */
function ww_seo_identity() {
    static $I = null;
    if ($I !== null) { return $I; }
    $home = home_url('/');
    $I = array(
        'name'    => '站长 Your Name',
        'alt'     => array('站长', '站长', 'Your Name', 'Your Name', '站长 作曲家', '站长 音乐学家', 'Your Name Composer', 'Your Name Musicologist', '站长 Compositore'),
        'jobs'    => array('作曲家', '音乐学家', 'Composer', 'Musicologist', 'Compositore', 'Musicologo', 'Musicista'),
        'desc_zh' => '作曲家、音乐学家站长(简体:站长;Your Name / Compositore),从事音乐创作与音乐学研究,分享原创音乐作品、乐谱、影像、学术论文与音乐随笔。',
        'desc_en' => 'Your Name (站长 / 站长) — composer & musicologist. Music creation and musicological research: original works, scores, films, papers and essays.',
        'url'     => $home,
        'image'   => get_stylesheet_directory_uri() . '/images/logo.png',
        'sameAs'  => array(),
    );
    return $I;
}

/* 当前页 OG/Twitter 数据 */
function ww_seo_current() {
    $I = ww_seo_identity();
    $type = 'website'; $url = home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? ''));
    $title = wp_get_document_title();
    $desc = $I['desc_zh'] . ' ' . $I['desc_en'];
    $image = $I['image'];
    if (is_singular()) {
        $url = get_permalink();
        if (is_singular('post')) { $type = 'article'; }
        $pid = get_queried_object_id();
        $t = get_post_field('post_content', $pid);
        // 优先专属摘要,其次列表摘要,其次正文
        $ex = get_post_meta($pid, 'ww_excerpt', true);
        if (!$ex) { $ex = get_post_meta($pid, 'ww_list_excerpt', true); }
        if (!$ex) { $ex = has_excerpt($pid) ? get_the_excerpt($pid) : $t; }
        $ex = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags((string)$ex)));
        if ($ex !== '') { $desc = mb_substr($ex, 0, 200); }
        $th = get_the_post_thumbnail_url($pid, 'full');
        if ($th) { $image = $th; }
    } elseif (is_home() || is_front_page()) {
        $url = home_url('/'); $type = 'website';
    } elseif (is_archive()) {
        $url = home_url(add_query_arg(array(), $GLOBALS['wp']->request));
        $desc = wp_strip_all_tags(get_the_archive_description()) ?: $desc;
    }
    return array('type'=>$type, 'url'=>$url, 'title'=>$title, 'desc'=>$desc, 'image'=>$image);
}

/* 1) Open Graph + Twitter */
add_action('wp_head', function () {
    $c = ww_seo_current(); $I = ww_seo_identity();
    $o  = "\n<!-- ww-seo: Open Graph + Twitter -->\n";
    $o .= '<meta property="og:type" content="' . esc_attr($c['type']) . '" />' . "\n";
    $o .= '<meta property="og:title" content="' . esc_attr($c['title']) . '" />' . "\n";
    $o .= '<meta property="og:description" content="' . esc_attr($c['desc']) . '" />' . "\n";
    $o .= '<meta property="og:url" content="' . esc_url($c['url']) . '" />' . "\n";
    $o .= '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '" />' . "\n";
    $o .= '<meta property="og:image" content="' . esc_url($c['image']) . '" />' . "\n";
    $o .= '<meta property="og:locale" content="zh_CN" />' . "\n";
    $o .= '<meta property="og:locale:alternate" content="zh_TW" />' . "\n";
    $o .= '<meta property="og:locale:alternate" content="en_US" />' . "\n";
    if ($c['type'] === 'article') {
        $pid = get_queried_object_id();
        $o .= '<meta property="article:published_time" content="' . esc_attr(get_the_date('c', $pid)) . '" />' . "\n";
        $o .= '<meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c', $pid)) . '" />' . "\n";
        $o .= '<meta property="article:author" content="' . esc_attr($I['name']) . '" />' . "\n";
    }
    $o .= '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    $o .= '<meta name="twitter:title" content="' . esc_attr($c['title']) . '" />' . "\n";
    $o .= '<meta name="twitter:description" content="' . esc_attr(mb_substr($c['desc'], 0, 180)) . '" />' . "\n";
    $o .= '<meta name="twitter:image" content="' . esc_url($c['image']) . '" />' . "\n";
    echo $o;
}, 5);

/* 2) JSON-LD:Person(作曲家,简繁英 alternateName)+ WebSite,全站;Article 仅单篇 */
add_action('wp_head', function () {
    $I = ww_seo_identity();
    $person = array(
        '@type' => 'Person',
        '@id' => $I['url'] . '#person',
        'name' => $I['name'],
        'alternateName' => $I['alt'],
        'jobTitle' => $I['jobs'],
        'description' => $I['desc_zh'] . ' / ' . $I['desc_en'],
        'url' => $I['url'],
        'image' => $I['image'],
        'sameAs' => $I['sameAs'],
        'knowsLanguage' => array('zh-Hans', 'zh-Hant', 'en', 'it'),
        'knowsAbout' => array('Music composition', '作曲', 'Musicology', '音乐学', 'Musicological research', 'Musicologia', 'Contemporary classical music'),
    );
    $website = array(
        '@type' => 'WebSite',
        '@id' => $I['url'] . '#website',
        'name' => $I['name'],
        'alternateName' => $I['alt'],
        'url' => $I['url'],
        'inLanguage' => array('zh-Hans', 'zh-Hant', 'en'),
        'description' => $I['desc_zh'] . ' / ' . $I['desc_en'],
        'author' => array('@id' => $I['url'] . '#person'),
        'publisher' => array('@id' => $I['url'] . '#person'),
        'potentialAction' => array(
            '@type' => 'SearchAction',
            'target' => array('@type' => 'EntryPoint', 'urlTemplate' => $I['url'] . '?s={search_term_string}'),
            'query-input' => 'required name=search_term_string',
        ),
    );
    $graph = array($person, $website);
    if (is_singular('post')) {
        $pid = get_queried_object_id();
        $th = get_the_post_thumbnail_url($pid, 'full') ?: $I['image'];
        $graph[] = array(
            '@type' => 'BlogPosting',
            '@id' => get_permalink($pid) . '#article',
            'headline' => get_the_title($pid),
            'mainEntityOfPage' => get_permalink($pid),
            'datePublished' => get_the_date('c', $pid),
            'dateModified' => get_the_modified_date('c', $pid),
            'author' => array('@id' => $I['url'] . '#person'),
            'publisher' => array('@id' => $I['url'] . '#person'),
            'image' => $th,
            'inLanguage' => 'zh-Hans',
        );
    }
    $ld = array('@context' => 'https://schema.org', '@graph' => $graph);
    echo "\n<!-- ww-seo: JSON-LD -->\n<script type=\"application/ld+json\">" . wp_json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
}, 6);


/* Sitemap 由 WP 核心(wp-sitemap.xml)自动写入 robots.txt,无需重复 */
