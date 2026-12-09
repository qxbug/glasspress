<?php if (!defined('ABSPATH')) { exit; } ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="bg-blobs" aria-hidden="true"><span class="blob"></span></div>

<header class="site-header">
  <div class="bar glass">
    <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { bloginfo('name'); } ?>
    </a>
    <nav class="main-nav" aria-label="主导航">
      <?php
      wp_nav_menu(array(
          'theme_location' => 'primary',
          'container'      => false,
          'fallback_cb'    => 'glasspress_fallback_menu',
          'depth'          => 1,
      ));
      ?>
    </nav>
  </div>
</header>

<main class="wrap">
