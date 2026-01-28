<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <?php wp_head(); ?>
  <style>
    /* Мини-стили для языкового дропдауна, чтобы не ломать main.css */
    .lang { position: relative; }
    .lang__btn { display:inline-flex; align-items:center; gap:.5rem; }
    .lang__menu {
      position:absolute; right:0; top:calc(100% + 8px);
      background: rgba(12,16,22,.92);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: 14px;
      padding: 8px;
      min-width: 170px;
      box-shadow: 0 18px 50px rgba(0,0,0,.45);
      z-index: 9999;
    }
    .lang__menu a{
      display:flex; justify-content:space-between; align-items:center;
      padding: 10px 12px;
      border-radius: 12px;
      text-decoration:none;
      color: inherit;
      opacity:.95;
    }
    .lang__menu a:hover{ background: rgba(255,255,255,.06); }
    .lang__badge{ opacity:.7; font-size:.9em; }
  </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
  <div class="container header__inner">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
  <span class="logo__w">Worldwide</span>
  <span class="logo__h">Holding</span>
</a>

    <nav class="nav" aria-label="Main navigation">
      <a href="#o-nas">0 nas</a>
      <a href="#uslugi"><?php echo esc_html( wh_t('nav_services') ); ?></a>
      <a href="#dlaczego"><?php echo esc_html( wh_t('nav_why') ); ?></a>
      <a href="#kontakt" class="btn btn--small"><?php echo esc_html( wh_t('nav_contact') ); ?></a>
    </nav>

    <!-- Language dropdown -->
    <div class="lang">
      <button class="btn btn--small lang__btn" id="langBtn" type="button" aria-expanded="false">
        <?php echo esc_html( wh_lang_label(wh_get_lang()) ); ?> <span aria-hidden="true">▾</span>
      </button>

      <div class="lang__menu" id="langMenu" hidden>
        <a href="?lang=ru"><span>Русский</span><span class="lang__badge">RU</span></a>
        <a href="?lang=pl"><span>Polski</span><span class="lang__badge">PL</span></a>
        <a href="?lang=en"><span>English</span><span class="lang__badge">EN</span></a>
        <a href="?lang=uk"><span>Українська</span><span class="lang__badge">UK</span></a>
      </div>
    </div>

    <button class="burger" aria-label="Open menu" aria-expanded="false" type="button">
      <span></span><span></span><span></span>
    </button>
  </div>

  <div class="mobile-nav" hidden>
    <a href="#o-nas"><?php echo esc_html( wh_t('nav_about') ); ?></a>
    <a href="#uslugi"><?php echo esc_html( wh_t('nav_services') ); ?></a>
    <a href="#dlaczego"><?php echo esc_html( wh_t('nav_why') ); ?></a>
    <a href="#kontakt"><?php echo esc_html( wh_t('nav_contact') ); ?></a>

    <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
      <a class="btn btn--small" href="?lang=ru">RU</a>
      <a class="btn btn--small" href="?lang=pl">PL</a>
      <a class="btn btn--small" href="?lang=en">EN</a>
      <a class="btn btn--small" href="?lang=uk">UK</a>
    </div>
  </div>
</header>
