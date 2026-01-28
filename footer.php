<?php if ( ! defined('ABSPATH') ) exit; ?>

<footer class="footer">
  <div class="container footer__inner">
    <div class="footer__left">
      © <?php echo date('Y'); ?> Worldwide Holding. <?php echo esc_html( wh_t('footer_rights') ); ?>
    </div>
    <div class="footer__right">
      <a href="#o-nas"><?php echo esc_html( wh_t('nav_about') ); ?></a>
      <a href="#kontakt"><?php echo esc_html( wh_t('nav_contact') ); ?></a>
    </div>
  </div>
</footer>

<!-- CONTACT MODAL -->
<div class="wh-modal" id="contactModal" aria-hidden="true" hidden>
  <div class="wh-modal__backdrop" data-close="1"></div>

  <div class="wh-modal__panel" role="dialog" aria-modal="true" aria-labelledby="whModalTitle">
    <button class="wh-modal__close" type="button" aria-label="Close" data-close="1">×</button>

    <h3 id="whModalTitle"><?php echo esc_html( function_exists('wh_t') ? wh_t('modal_title') : 'Contact' ); ?></h3>
    <p class="muted"><?php echo esc_html( function_exists('wh_t') ? wh_t('modal_sub') : '' ); ?></p>

    <div class="wh-modal__form">
      <?php
        $lang = function_exists('wh_get_lang') ? wh_get_lang() : 'ru';

        $forms = [
          'en' => '[contact-form-7 id="976b876" title="Contact EN"]',
          'pl' => '[contact-form-7 id="ee4a781" title="Contact PL"]',
          'ru' => '[contact-form-7 id="361828c" title="Contact RU"]',
          'uk' => '[contact-form-7 id="15328d9" title="Contact UK"]',
        ];

        echo do_shortcode( $forms[$lang] ?? $forms['ru'] );
      ?>
    </div>
  </div>
</div>



<style>
  /* Лёгкие стили модалки — обычно main.css уже содержит что-то подобное, но пусть будет страховка */
  .wh-modal[hidden]{ display:none; }
  .wh-modal{
    position:fixed; inset:0; z-index:99999;
    display:flex; align-items:center; justify-content:center;
  }
  .wh-modal__backdrop{
    position:absolute; inset:0;
    background: rgba(0,0,0,.55);
    backdrop-filter: blur(10px);
  }
  .wh-modal__panel{
    position:relative;
    width:min(860px, calc(100vw - 28px));
    max-height: calc(100vh - 28px);
    overflow:auto;
    border-radius: 22px;
    border: 1px solid rgba(255,255,255,.08);
    background: rgba(12,16,22,.92);
    box-shadow: 0 30px 80px rgba(0,0,0,.55);
    padding: 22px;
  }
  .wh-modal__close{
    position:absolute; top:14px; right:14px;
    width:44px; height:44px;
    border-radius:14px;
    border:1px solid rgba(255,255,255,.10);
    background: rgba(255,255,255,.06);
    color: inherit;
    font-size: 26px;
    line-height: 1;
    cursor:pointer;
  }
  .wh-modal__form input,
  .wh-modal__form textarea,
  .wh-modal__form select{
    width: 100%;
  }
</style>

<script>
(function(){
  // ---------- BURGER ----------
  const burger = document.querySelector('.burger');
  const mobileNav = document.querySelector('.mobile-nav');
  if (burger && mobileNav){
    burger.addEventListener('click', () => {
      const isOpen = burger.getAttribute('aria-expanded') === 'true';
      burger.setAttribute('aria-expanded', String(!isOpen));
      mobileNav.hidden = isOpen;
    });
  }

  // ---------- LANGUAGE DROPDOWN ----------
  const langBtn = document.getElementById('langBtn');
  const langMenu = document.getElementById('langMenu');

  function closeLangMenu(){
    if(!langMenu) return;
    langMenu.hidden = true;
    if(langBtn) langBtn.setAttribute('aria-expanded','false');
  }

  if(langBtn && langMenu){
    langBtn.addEventListener('click', () => {
      const isHidden = langMenu.hidden;
      langMenu.hidden = !isHidden;
      langBtn.setAttribute('aria-expanded', String(isHidden));
    });

    document.addEventListener('click', (e) => {
      if (!langMenu.hidden){
        const wrap = langBtn.closest('.lang');
        if (wrap && !wrap.contains(e.target)) closeLangMenu();
      }
    });

    // сохраняем якорь при смене языка (?lang=xx#kontakt)
    langMenu.querySelectorAll('a[href^="?lang="]').forEach(a => {
      a.addEventListener('click', (e) => {
        e.preventDefault();
        const url = new URL(a.getAttribute('href'), window.location.origin);
        if (window.location.hash) url.hash = window.location.hash;
        window.location.href = url.toString();
      });
    });
  }

  // ---------- CONTACT MODAL ----------
  const modal = document.getElementById('contactModal');
  const openBtn = document.getElementById('openContactModal');

  function openModal(){
    if(!modal) return;
    modal.hidden = false;
    modal.setAttribute('aria-hidden','false');
    document.documentElement.style.overflow = 'hidden';
    document.body.style.overflow = 'hidden';
  }

  function closeModal(){
    if(!modal) return;
    modal.hidden = true;
    modal.setAttribute('aria-hidden','true');
    document.documentElement.style.overflow = '';
    document.body.style.overflow = '';
  }

  if(openBtn){
    openBtn.addEventListener('click', openModal);
  }

  if(modal){
    modal.addEventListener('click', (e) => {
      if (e.target && e.target.dataset && e.target.dataset.close === "1") closeModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
    });
  }

  // CF7: закрываем модалку после успешной отправки + чистим форму
  document.addEventListener('wpcf7mailsent', function(event) {
    // даём чуть времени показать сообщение об успехе
    setTimeout(() => {
      // reset формы (если есть)
      const form = modal ? modal.querySelector('form.wpcf7-form') : null;
      if (form) form.reset();
      closeModal();
    }, 900);
  }, false);

})();
</script>


<?php wp_footer(); ?>
</body>
</html>
