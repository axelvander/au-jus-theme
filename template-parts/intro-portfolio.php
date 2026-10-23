<?php
/**
 * Title banner for single Portfolio items. A copy of the parent theme's
 * template-parts/intro.php without the decorative .mil-shapes block, so the shapes
 * are never output on these pages (rather than output and hidden with CSS).
 *
 * @package pixy-theme-child
 */

$stylish_ui = get_field( 'stylish_ui', 'options' );

?>

<!-- hero -->
<div class="mil-hero-1 mil-sm-hero<?php if ( $stylish_ui ) : ?> mil-stl<?php endif; ?> mil-up" id="top">
	<div class="container mil-hero-main mil-relative mil-aic">
		<div class="mil-hero-text mil-scale-img" data-value-1="1.3" data-value-2="0.95">
			<div class="mil-text-pad"></div>
			<?php if ( function_exists( 'pixy_breadcrumbs' ) ) : pixy_breadcrumbs( get_the_ID() ); endif; ?>
			<h1 class="mil-display3 mil-rubber"><?php echo wp_kses_post( get_the_title() ); ?></h1>
		</div>
	</div>
</div>
<!-- hero end -->
