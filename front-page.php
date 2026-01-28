<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();
?>

<main>
  <section class="hero" id="top">
    <div class="container hero__grid">
      <div>
        <p class="kicker"><?php echo esc_html( wh_t('hero_kicker') ); ?></p>
        <h1><?php echo esc_html( wh_t('hero_title') ); ?></h1>
        <p class="lead"><?php echo esc_html( wh_t('hero_subtitle') ); ?></p>

        <div class="hero__actions">
          <a class="btn" href="#kontakt"><?php echo esc_html( wh_t('hero_primary') ); ?></a>
          <a class="btn btn--ghost" href="#uslugi"><?php echo esc_html( wh_t('hero_secondary') ); ?></a>
        </div>

        <div class="stats">
          <div class="stat">
            <div class="stat__num"><?php echo esc_html( wh_t('stat_1_value') ); ?></div>
            <div class="stat__label"><?php echo esc_html( wh_t('stat_1_label') ); ?></div>
          </div>
          <div class="stat">
            <div class="stat__num"><?php echo esc_html( wh_t('stat_2_value') ); ?></div>
            <div class="stat__label"><?php echo esc_html( wh_t('stat_2_label') ); ?></div>
          </div>
          <div class="stat">
            <div class="stat__num"><?php echo esc_html( wh_t('stat_3_value') ); ?></div>
            <div class="stat__label"><?php echo esc_html( wh_t('stat_3_label') ); ?></div>
          </div>
        </div>
      </div>

      <div class="hero__card">
        <h3><?php echo esc_html( wh_t('hero_card_title') ); ?></h3>
        <ul class="list">
          <li><?php echo esc_html( wh_t('hero_card_item1') ); ?></li>
          <li><?php echo esc_html( wh_t('hero_card_item2') ); ?></li>
          <li><?php echo esc_html( wh_t('hero_card_item3') ); ?></li>
          <li><?php echo esc_html( wh_t('hero_card_item4') ); ?></li>
        </ul>
        <div class="divider"></div>
        <p class="muted"><?php echo esc_html( wh_t('hero_card_text') ); ?></p>
        <a class="btn btn--full" href="#kontakt"><?php echo esc_html( wh_t('hero_card_btn') ); ?></a>
      </div>
    </div>
  </section>

  <section id="o-nas" class="section">
    <div class="container">
      <h2><?php echo esc_html( wh_t('about_title') ); ?></h2>
      <p class="text"><?php echo esc_html( wh_t('about_text') ); ?></p>

      <div class="grid3">
        <div class="card">
          <h3><?php echo esc_html( wh_t('about_b1_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('about_b1_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('about_b2_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('about_b2_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('about_b3_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('about_b3_text') ); ?></p>
        </div>
      </div>
    </div>
  </section>

  <section id="uslugi" class="section section--alt">
    <div class="container">
      <h2><?php echo esc_html( wh_t('services_title') ); ?></h2>

      <div class="grid2">
        <div class="card">
          <h3><?php echo esc_html( wh_t('srv1_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('srv1_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('srv2_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('srv2_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('srv3_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('srv3_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('srv4_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('srv4_text') ); ?></p>
        </div>
      </div>
    </div>
  </section>

  <section id="dlaczego" class="section">
    <div class="container">
      <h2><?php echo esc_html( wh_t('why_title') ); ?></h2>

      <div class="grid3">
        <div class="card">
          <h3><?php echo esc_html( wh_t('why_1_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('why_1_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('why_2_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('why_2_text') ); ?></p>
        </div>
        <div class="card">
          <h3><?php echo esc_html( wh_t('why_3_title') ); ?></h3>
          <p><?php echo esc_html( wh_t('why_3_text') ); ?></p>
        </div>
      </div>
    </div>
  </section>
	
	<section id="instytucje" class="section">
  <div class="container">
    <h2><?php echo esc_html( wh_t('inst_title') ); ?></h2>
    <p class="text"><?php echo esc_html( wh_t('inst_text') ); ?></p>

    <div class="inst-grid">
      <!-- LEFT -->
      <div class="inst-card">
        <h3><?php echo esc_html( wh_t('inst_col1_title') ); ?></h3>

        <a class="inst-link" href="https://www.gov.pl/web/gov" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_gov') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_gov_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.gov.pl/web/uw-mazowiecki" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_uw') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_uw_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.podatki.gov.pl/" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_tax') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_tax_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.zus.pl/" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_zus') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_zus_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.biznes.gov.pl/pl/portal/ceidg" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_ceidg') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_ceidg_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://stat.gov.pl/" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_gus') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_gus_sub') ); ?></span>
        </a>
      </div>

      <!-- RIGHT -->
      <div class="inst-card">
        <h3><?php echo esc_html( wh_t('inst_col2_title') ); ?></h3>

        <a class="inst-link" href="https://www.nfz.gov.pl/" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_nfz') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_nfz_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.gov.pl/web/rodzina" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_social') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_social_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.gov.pl/web/sprawiedliwosc" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_court') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_court_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.gov.pl/web/mswia" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_mswia') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_mswia_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.bankier.pl/" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_banks') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_banks_sub') ); ?></span>
        </a>

        <a class="inst-link" href="https://www.gov.pl/web/edukacja" target="_blank" rel="noopener">
          <span class="inst-name"><?php echo esc_html( wh_t('inst_edu') ); ?></span>
          <span class="inst-sub"><?php echo esc_html( wh_t('inst_edu_sub') ); ?></span>
        </a>
      </div>
    </div>
  </div>
</section>

  <section id="kontakt" class="section section--alt">
    <div class="container">
      <h2><?php echo esc_html( wh_t('contact_title') ); ?></h2>
      <p class="text"><?php echo esc_html( wh_t('contact_lead') ); ?></p>

      <div class="contact">
        <!-- LEFT CARD -->
        <div class="card">
          <h3><?php echo esc_html( wh_t('contact_card_left') ); ?></h3>

          <p class="muted"><?php echo esc_html( wh_t('contact_email_label') ); ?></p>
          <p><a href="mailto:<?php echo esc_attr( wh_t('contact_email') ); ?>"><?php echo esc_html( wh_t('contact_email') ); ?></a></p>

          <p class="muted"><?php echo esc_html( wh_t('contact_phone_label') ); ?></p>
          <p><a href="tel:<?php echo esc_attr( wh_t('contact_phone_tel') ); ?>"><?php echo esc_html( wh_t('contact_phone') ); ?></a></p>

          <p class="muted"><?php echo esc_html( wh_t('contact_location_label') ); ?></p>
          <p><?php echo esc_html( wh_t('contact_city') ); ?></p>
        </div>

        
        <!-- RIGHT CARD -->
<!-- RIGHT CARD -->
        <div class="card">
          <h3><?php echo esc_html( wh_t('contact_card_right') ); ?></h3>
          <p class="muted"><?php echo esc_html( wh_t('contact_right_text') ); ?></p>

          <button class="btn btn--full" id="openContactModal" type="button">
            <?php echo esc_html( wh_t('contact_btn') ); ?>
          </button>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>