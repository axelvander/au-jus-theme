<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * Child theme copy of the parent's 404.php with the poop icon, the "oops!" line and the
 * decorative shapes removed.
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package pixy-theme-child
 */

get_header();
?>

<?php

$stylish_ui = get_field( 'stylish_ui', 'options' );

?>

<!-- hero -->
<?php if ( $stylish_ui ) : ?>
	<div class="mil-hero-4 mil-up" id="top">
	<div id="scene" class="mil-hero-scene">
		<div class="mil-anim-frame" data-depth="0.25">
			<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/shapes/6.png" alt="shapes" class="mil-hero-animation" data-depth="0.25">
		</div>
		<div class="mil-pad-frame" data-depth="0.35">
			<div class="mil-shape-pad"></div>
		</div>
	</div>
	<div class="mil-overlay"></div>
	<div class="container mil-hero-main mil-relative">
		<div class="mil-hero-text">
			<h1 class="mil-display1 mil-rubber mil-mb30"><?php
					if ( get_field( 'p404_title_accent', 'options' ) ) :
						echo wp_kses_post( get_field( 'p404_title_accent', 'options' ) );
					else :
						echo esc_html__( '404', 'pixy-theme' );
					endif;
				?></h1>
			<h1 class="mil-head2 mil-a1 mil-rubber"><?php
					if ( get_field( 'p404_content', 'options' ) ) :
						echo wp_kses_post( get_field( 'p404_content', 'options' ) );
					else :
						echo esc_html__( 'Looks like you got lost', 'pixy-theme' );
					endif;
				?></h1>
			<div class="mil-circle-text-frame">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mil-circle-text mil-c-gone">
					<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 300 300" enable-background="new 0 0 300 300" xml:space="preserve" data-value="360" class="mil-rotate">
						<defs>
							<path id="circlePath" d="M 150, 150 m -60, 0 a 60,60 0 0,1 120,0 a 60,60 0 0,1 -120,0 " />
						</defs>
						<circle cx="150" cy="100" r="75" fill="none" />
						<g>
							<use xlink:href="#circlePath" fill="none" />
							<text style="letter-spacing: 1.7px">
								<!-- circle text -->
								<textPath xlink:href="#circlePath"><?php echo esc_html__( 'back to home - back to home - back to home - ', 'pixy-theme' ); ?></textPath>
							</text>
						</g>
					</svg>
					<span class="mil-arrow">
						<i class="fas fa-arrow-down" style="transform: rotate(90deg)"></i>
					</span>
				</a>
			</div>
		</div>
	</div>
</div>
<?php else : ?>
<div class="mil-hero-1 mil-up" id="top">
	<div class="container mil-hero-main mil-relative mil-aic">
		<div class="mil-hero-text mil-scale-img" data-value-1="1.3" data-value-2="0.95">
			<div class="mil-text-pad"></div>
			<div class="mil-word-frame mil-mb30">
				<h1 class="mil-display2 mil-rubber"><?php
						if ( get_field( 'p404_title', 'options' ) ) :
							echo wp_kses_post( get_field( 'p404_title', 'options' ) );
						else :
							echo esc_html__( 'Error', 'pixy-theme' );
						endif;
					?> <span class="mil-a2"><?php
							if ( get_field( 'p404_title_accent', 'options' ) ) :
								echo wp_kses_post( get_field( 'p404_title_accent', 'options' ) );
							else :
								echo esc_html__( '404', 'pixy-theme' );
							endif;
						?></span></h1>
			</div>
			<h2 class="mil-head2 mil-m3 mil-rubber mil-mb50"><?php
					if ( get_field( 'p404_content', 'options' ) ) :
						echo wp_kses_post( get_field( 'p404_content', 'options' ) );
					else :
						echo esc_html__( 'Oops! Something went wrong :(', 'pixy-theme' );
					endif;
				?></h2>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mil-btn mil-btn-border mil-c-gone"><?php echo esc_html__( 'Back to homepage', 'pixy-theme' ); ?></a>
		</div>
	</div>
</div>
<?php endif; ?>
<!-- hero end -->

<?php
get_footer();
