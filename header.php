<?php
/**
 * Page head, top bar and site header.
 *
 * @package bmch-alipur
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'bmch-alipur' ); ?></a>

<!-- Top bar -->
<div class="topbar">
  <div class="wrap">
    <span><strong>Emergency, 24 hours:</strong> [EMERGENCY NUMBER]</span>
    <span><strong>Outpatients (OPD):</strong> [OPD DAYS AND HOURS]</span>
  </div>
</div>

<!-- Header -->
<header class="site-header">
  <div class="wrap header-row">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/branding/logo.svg' ) ); ?>" alt="BMCH logo" class="logo">
      <span>
        <span class="brand-name">Burrows Memorial Christian Hospital</span>
        <span class="brand-sub">Alipur, Cachar, Assam · A unit of the Emmanuel Hospital Association</span>
      </span>
    </a>
    <button type="button" class="menu-toggle" aria-expanded="false" aria-controls="main-nav">
      <span class="menu-toggle-icon" aria-hidden="true"></span>
      <?php esc_html_e( 'Menu', 'bmch-alipur' ); ?>
    </button>
    <a href="<?php echo esc_url( home_url( '/#support' ) ); ?>" class="btn btn-accent">Support us</a>
  </div>
  <nav id="main-nav" aria-label="<?php esc_attr_e( 'Main', 'bmch-alipur' ); ?>" class="wrap main-nav">
    <?php
    wp_nav_menu(
    	array(
    		'theme_location' => 'primary',
    		'container'      => false,
    		'menu_class'     => 'nav-list',
    		'depth'          => 2,
    		'fallback_cb'    => 'bmch_primary_menu_fallback',
    	)
    );
    ?>
  </nav>
</header>
