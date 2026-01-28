<?php
if ( ! defined('ABSPATH') ) exit;

get_header();

if ( have_posts() ) {
  while ( have_posts() ) {
    the_post();
    the_content();
  }
} else {
  echo '<main class="section"><div class="container"><h2>Worldwide Holding</h2><p class="text">Strona w przygotowaniu.</p></div></main>';
}

get_footer();
