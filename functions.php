<?php
/**
 * Theme setup.
 *
 * @package bmch-alipur
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme features and menu locations.
 */
function bmch_setup() {
	load_theme_textdomain( 'bmch-alipur', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Header menu', 'bmch-alipur' ),
			'footer'  => __( 'Footer quick links', 'bmch-alipur' ),
		)
	);
}
add_action( 'after_setup_theme', 'bmch_setup' );

/**
 * Widest size, in pixels, for embedded content such as videos.
 */
function bmch_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'bmch_content_width', 0 );

/**
 * Stylesheets and scripts.
 */
function bmch_assets() {
	// The file's modified time is the version, so browsers pick up edits straight away.
	$version = function ( $file ) {
		return (string) filemtime( get_theme_file_path( $file ) );
	};

	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- A version breaks Google Fonts URLs.
	wp_enqueue_style( 'bmch-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'bmch-style', get_theme_file_uri( 'style.css' ), array( 'bmch-fonts' ), $version( 'style.css' ) );
	wp_enqueue_style( 'bmch-theme', get_theme_file_uri( 'assets/css/theme.css' ), array( 'bmch-style' ), $version( 'assets/css/theme.css' ) );
	wp_enqueue_script( 'bmch-navigation', get_theme_file_uri( 'assets/js/navigation.js' ), array(), $version( 'assets/js/navigation.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bmch_assets' );

/**
 * Connect to the font servers early, so the fonts load faster.
 *
 * @param array  $urls          Resource URLs.
 * @param string $relation_type Type of hint.
 * @return array
 */
function bmch_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'bmch_resource_hints', 10, 2 );

/**
 * Give header menu links the same class as the original design.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu arguments.
 * @return array
 */
function bmch_nav_link_class( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$atts['class'] = 'navlink';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bmch_nav_link_class', 10, 3 );

/**
 * Print a menu from a list of homepage sections.
 *
 * @param array  $links      Section ID => link text.
 * @param string $list_class Class for the list.
 * @param string $link_class Class for each link.
 */
function bmch_section_links( $links, $list_class, $link_class = '' ) {
	echo '<ul class="' . esc_attr( $list_class ) . '">';
	foreach ( $links as $id => $label ) {
		printf(
			'<li><a%1$s href="%2$s">%3$s</a></li>',
			$link_class ? ' class="' . esc_attr( $link_class ) . '"' : '',
			esc_url( home_url( '/#' . $id ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Header links shown until a menu is assigned in Appearance > Menus.
 */
function bmch_primary_menu_fallback() {
	bmch_section_links(
		array(
			'top'         => __( 'Home', 'bmch-alipur' ),
			'about'       => __( 'About', 'bmch-alipur' ),
			'departments' => __( 'Departments', 'bmch-alipur' ),
			'nursing'     => __( 'School of Nursing', 'bmch-alipur' ),
			'community'   => __( 'Community Health', 'bmch-alipur' ),
			'visit'       => __( 'Patients and Visitors', 'bmch-alipur' ),
			'careers'     => __( 'Careers', 'bmch-alipur' ),
			'support'     => __( 'Support Us', 'bmch-alipur' ),
			'contact'     => __( 'Contact', 'bmch-alipur' ),
		),
		'nav-list',
		'navlink'
	);
}

/**
 * Footer links shown until a menu is assigned in Appearance > Menus.
 */
function bmch_footer_menu_fallback() {
	bmch_section_links(
		array(
			'departments' => __( 'Departments', 'bmch-alipur' ),
			'nursing'     => __( 'School of Nursing', 'bmch-alipur' ),
			'careers'     => __( 'Careers', 'bmch-alipur' ),
			'support'     => __( 'Support us', 'bmch-alipur' ),
		),
		'footer-links'
	);
}
