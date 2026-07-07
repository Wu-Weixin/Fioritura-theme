<?php
/**
 * Front page template — Sakura-child (Clean Rebase), Stage 2F-HOME-ONLY.
 *
 * PURPOSE: the site front page ('/') is a PURE WELCOME/COVER page, NOT the blog
 * index. WordPress template hierarchy uses front-page.php for is_front_page()
 * regardless of show_on_front, so this file makes '/' skip parent index.php's
 * blog loop entirely — the "Discovery" <h1 class="main-title">, recent-post list,
 * and pagination are NEVER queried or output (template-level removal, NOT CSS).
 *
 * The cover/hero (HI MUSICIAN + glitch/typing + name + social + bg) is emitted by
 * get_header() (parent header.php -> layouts/imgbox), so we do NOT repeat it here.
 * get_footer() is kept so wp_footer() and all scripts (incl. scroll-lock) still
 * load. The visual footer (#colophon) sits below the locked one-screen fold.
 *
 * Scope: this template applies ONLY to is_front_page(). Single posts, pages,
 * categories, archives, search, /blog/ etc. use their own templates and are
 * COMPLETELY UNAFFECTED. The parent index.php and its loop are untouched.
 */
if (!defined('ABSPATH')) { exit; }

get_header();
/* intentionally NO loop, NO Discovery title, NO pagination, NO post query. */
get_footer('front'); // 2F-HOME-ONLY-REPAIR-C: home-only footer (no visual #colophon -> no blank below the one-screen cover)
