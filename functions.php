<?php
/**
 * pixy-theme-child functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package pixy-theme-child
 */

/**
 * Load the parent style.css and child styles.css file
 */
function pixy_child_stylesheets() {
  // Dynamically get version number of the parent stylesheet
  $parent_style = 'pixy-style';
  $parent_dep = array( 'bootstrap', 'fontawesome', 'swiper', 'magnific-popup' );
  $child_style = 'pixy-child-style';
  $rtl_style = 'pixy-rtl';
  $version = wp_get_theme()->get('Version');
  // Bust caches automatically on every deploy: key the child stylesheet's version
  // to its own file modified time instead of the static theme header version,
  // which never changes and was causing browsers/server caches to serve a stale
  // style.css after deploys.
  $child_style_file = get_stylesheet_directory() . '/style.css';
  $child_style_version = file_exists( $child_style_file ) ? filemtime( $child_style_file ) : $version;

  // Load the main stylesheet
  wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css', $parent_dep );

  if ( is_rtl() ) {
	// Load the rtl stylesheet
	wp_enqueue_style( $rtl_style, get_template_directory_uri() . '/rtl.css', array( $parent_style ), $version );

	// Load the child stylesheet
	wp_enqueue_style( $child_style, get_stylesheet_directory_uri() . '/style.css', array( $parent_style, $rtl_style ), $child_style_version );
  } else {
	// Load the child stylesheet
	wp_enqueue_style( $child_style, get_stylesheet_directory_uri() . '/style.css', array( $parent_style ), $child_style_version );
  }
}
add_action( 'wp_enqueue_scripts', 'pixy_child_stylesheets' );

/**
 * Re-bind the portfolio grid's "open in lightbox" cards after the Scroll pagination
 * appends more of them via AJAX (portfolio-infinite-scroll-el.js never does this itself)
 */
function pixy_child_lightbox_infinite_scroll_fix() {
	$file = get_stylesheet_directory() . '/assets/js/lightbox-infinite-scroll-fix.js';
	$version = file_exists( $file ) ? filemtime( $file ) : wp_get_theme()->get( 'Version' );
	wp_enqueue_script( 'pixy-child-lightbox-infinite-scroll-fix', get_stylesheet_directory_uri() . '/assets/js/lightbox-infinite-scroll-fix.js', array( 'jquery', 'magnific-popup' ), $version, true );
}
add_action( 'wp_enqueue_scripts', 'pixy_child_lightbox_infinite_scroll_fix' );

/**
 * Smooth continuous scrolling for the client logo carousel (the Elementor Image Carousel with the
 * CSS class "client-logos"). The script does nothing on pages that don't have one.
 */
function pixy_child_client_logos_marquee() {
	$file    = get_stylesheet_directory() . '/assets/js/client-logos-marquee.js';
	$version = file_exists( $file ) ? filemtime( $file ) : wp_get_theme()->get( 'Version' );
	wp_enqueue_script( 'pixy-child-client-logos-marquee', get_stylesheet_directory_uri() . '/assets/js/client-logos-marquee.js', array( 'jquery' ), $version, true );
}
add_action( 'wp_enqueue_scripts', 'pixy_child_client_logos_marquee' );

/**
 * Vimeo reports sizes rounded to whole pixels (e.g. 426x240 = 1.775 rather than 16:9 = 1.7778).
 * That sub-pixel mismatch leaves a hairline of the lightbox's white showing around the player,
 * so treat anything within half a percent of 16:9 as exactly 16:9.
 */
function pixy_child_snap_ratio( $width, $height ) {
	if ( $height > 0 && abs( ( $width / $height ) - ( 16 / 9 ) ) / ( 16 / 9 ) < 0.005 ) {
		return '16 / 9';
	}
	return $width . ' / ' . $height;
}

/**
 * The real aspect ratio (as a CSS aspect-ratio value) of an ACF oEmbed field's rendered
 * <iframe> markup, read from the width/height oEmbed already put on it. Used to size video
 * containers to match instead of assuming every embed is 16:9.
 */
function pixy_child_embed_aspect_ratio( $embed_html ) {
	// Vimeo: WordPress's embed HTML sometimes carries a generic 400x300 size (4:3) that doesn't
	// match the video, which leaves empty bands above/below it in the container. Ask Vimeo for the
	// video's real dimensions instead, and cache the answer.
	if ( $embed_html && preg_match( '#player\.vimeo\.com/video/(\d+)(?:\?h=([a-f0-9]+))?#i', $embed_html, $v ) ) {
		$page_url  = 'https://vimeo.com/' . $v[1] . ( ! empty( $v[2] ) ? '/' . $v[2] : '' );
		$cache_key = 'pixy_vimeo_ratio_v2_' . md5( $page_url );
		$ratio     = get_transient( $cache_key );

		if ( false === $ratio ) {
			$ratio    = '';
			$response = wp_remote_get( 'https://vimeo.com/api/oembed.json?url=' . rawurlencode( $page_url ), array( 'timeout' => 5 ) );
			if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
				$data = json_decode( wp_remote_retrieve_body( $response ), true );
				if ( ! empty( $data['width'] ) && ! empty( $data['height'] ) ) {
					$ratio = pixy_child_snap_ratio( (int) $data['width'], (int) $data['height'] );
				}
			}
			// keep a good answer for a week; retry a failed lookup after an hour
			set_transient( $cache_key, $ratio, $ratio ? WEEK_IN_SECONDS : HOUR_IN_SECONDS );
		}

		if ( $ratio ) {
			return $ratio;
		}
	}

	// Anything else (YouTube, or if Vimeo couldn't be reached): the width/height oEmbed put on the iframe.
	if ( $embed_html && preg_match( '/width="(\d+)"/', $embed_html, $w ) && preg_match( '/height="(\d+)"/', $embed_html, $h ) && (int) $h[1] > 0 ) {
		return (int) $w[1] . ' / ' . (int) $h[1];
	}
	return '';
}

/**
 * [portfolio_filters] -- a row of category buttons for the Portfolio grid. Visitors can select
 * several categories at once; the grid shows items from any of them. The buttons are built from
 * the portfolio_categories taxonomy (empty categories are left out), and the script that filters
 * the grid with Isotope only loads on pages that use the shortcode.
 */
function pixy_child_portfolio_filters_shortcode() {
	$terms = get_terms( array(
		'taxonomy'   => 'portfolio_categories',
		'hide_empty' => true,
	) );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	$file    = get_stylesheet_directory() . '/assets/js/portfolio-filters.js';
	$version = file_exists( $file ) ? filemtime( $file ) : wp_get_theme()->get( 'Version' );
	wp_enqueue_script( 'pixy-child-portfolio-filters', get_stylesheet_directory_uri() . '/assets/js/portfolio-filters.js', array( 'jquery', 'isotope' ), $version, true );

	ob_start();
	?>
	<div class="pixy-filters" role="group" aria-label="<?php echo esc_attr__( 'Filter portfolio by category', 'pixy-theme-child' ); ?>">
		<button type="button" class="pixy-filter is-active" data-filter="*" aria-pressed="true"><?php echo esc_html__( 'All', 'pixy-theme-child' ); ?></button>
		<?php foreach ( $terms as $term ) : ?>
		<button type="button" class="pixy-filter" data-filter=".cat-<?php echo esc_attr( sanitize_html_class( $term->slug ) ); ?>" aria-pressed="false"><?php echo esc_html( $term->name ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'portfolio_filters', 'pixy_child_portfolio_filters_shortcode' );

// Icon choice for each item of the Pixy "Services" Elementor widget (homepage "Flavor enhancers")
require_once get_stylesheet_directory() . '/inc/elementor-services-icons.php';

// Register the [what_year_is_it] shortcode
function what_year_is_it_func() {
    return date('Y');
}
add_shortcode('what_year_is_it', 'what_year_is_it_func');
