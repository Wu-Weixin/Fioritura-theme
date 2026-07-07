<?php
/**
 * 2G-06U — Contact page: Mio酱 双语文案(正文)+ 自管信笺表单(正常字段标签,可爱的话由 Mio酱 JS 说)。
 * 本地 GD 图片验证码(inc/ww-contact.php)+ 蜜罐 + IP/邮箱限流 + Exmail SMTP。无 CF7、无第三方。隔离模板。
 */
get_header(); ?>
<div id="primary" class="content-area">
  <main id="main" class="site-main" role="main">
    <?php while ( have_posts() ) : the_post(); ?>
    <article <?php post_class('post-item'); ?>>
      <div class="entry-content ww-contact-copy" style="max-width:680px;margin:26px auto 6px;padding:8px 22px 6px;">
        <?php the_content(); ?>
      </div>

      <form class="ww-contact-form" id="wwContactForm" novalidate>
        <div class="ww-cf-mio" id="wwMio">
          <span class="ww-cf-mio-avatar" aria-hidden="true">
            <svg viewBox="0 0 48 48" width="40" height="40" fill="none"><path d="M12 10l6 6h12l6-6v10a14 12 0 0 1-24 0z" fill="#f6d7c4"/><path d="M12 10l6 6-2 4-6-2z" fill="#e7b89c"/><path d="M36 10l-6 6 2 4 6-2z" fill="#e7b89c"/><circle cx="19" cy="24" r="1.7" fill="#3a3e49"/><circle cx="29" cy="24" r="1.7" fill="#3a3e49"/><path d="M22 28q2 2 4 0" stroke="#3a3e49" stroke-width="1.4" stroke-linecap="round"/><path d="M24 25v2" stroke="#3a3e49" stroke-width="1.2" stroke-linecap="round"/></svg>
          </span>
          <span class="ww-cf-mio-say" id="wwMioSay" aria-live="polite"><span class="ww-cf-say-zh">嗨~ 我是 Mio酱，有什么想对主人说的？写给我，我帮你送到主人的信箱 📮</span><span class="ww-cf-say-en">Hi~ I'm Mio! Got something for my master? Write it here and I'll pop it into his mailbox 📮</span></span>
        </div>

        <div class="ww-cf-grid">
          <div class="ww-cf-row">
            <label for="wwName">姓名 · Name <em>*</em></label>
            <input type="text" id="wwName" name="name" maxlength="60" autocomplete="name" required>
          </div>
          <div class="ww-cf-row">
            <label for="wwEmail">邮箱 · Email <em>*</em></label>
            <input type="email" id="wwEmail" name="email" maxlength="120" autocomplete="email" required>
          </div>
        </div>
        <div class="ww-cf-row">
          <label for="wwSubject">主题 · Subject</label>
          <input type="text" id="wwSubject" name="subject" maxlength="120" autocomplete="off">
        </div>
        <div class="ww-cf-row">
          <label for="wwMessage">信息 · Message</label>
          <textarea id="wwMessage" name="message" rows="5" maxlength="5000"></textarea>
        </div>
        <div class="ww-cf-row ww-cf-captcha-row">
          <label>验证 · Verify</label>
          <div class="ww-cf-verify" id="wwVerify">
            <button type="button" class="ww-cf-verify-trigger" id="wwVerifyTrigger" aria-expanded="false">
              <span class="ww-cf-vt-ico">🧮</span><span class="ww-cf-vt-txt">点这里做个小验证 · Tap to verify</span>
            </button>
            <div class="ww-cf-captcha" id="wwCaptchaBox" hidden>
              <img id="wwCaptchaImg" class="ww-cf-captcha-img" alt="captcha" title="点击换一张 · tap to refresh">
              <input type="text" id="wwCaptcha" name="captcha" inputmode="numeric" maxlength="3" autocomplete="off" placeholder="答案 / answer">
            </div>
          </div>
        </div>

        <input type="text" name="ww_hp" class="ww-cf-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="captcha_id" id="wwCaptchaId">
        <input type="hidden" name="captcha_time" id="wwCaptchaTime">

        <button type="submit" class="ww-cf-send" id="wwSend">寄出去 · Send</button>
        <div class="ww-cf-status" id="wwStatus" role="status" aria-live="polite"></div>
      </form>
    </article>
    <?php endwhile; ?>
  </main>
</div>
<?php get_footer();
