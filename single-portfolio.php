<?php
/**
 * Single template for Portfolio items that aren't Elementor-built (e.g. the Video
 * category posts). Elementor-built items (VanMoof, etc.) use an explicit page
 * template ("Layout builder"), which always takes precedence over this file.
 *
 * @package pixy-theme-child
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

	<?php get_template_part( 'template-parts/intro', 'portfolio' ); ?>

	<?php $videos = get_field( 'portfolio_videos' ); ?>

	<!-- publication -->
	<div class="mil-p-0-160">
		<div class="container">
			<div class="row mil-jcc mil-aic">
				<?php if ( has_post_thumbnail() && ! $videos ) : $image = get_the_post_thumbnail_url( get_the_ID(), 'pixy_1920xAuto' ); ?>
				<div class="col-lg-12">
					<div class="mil-project-img mil-land mil-up">
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="mil-scale-img" data-value-1="1.15" data-value-2="1">
					</div>
				</div>
				<?php endif; ?>
				<div class="col-lg-8">
					<div class="single-post-text">
						<?php
						// Body Copy ACF field (Video items); fall back to the post content for any
						// other non-Elementor portfolio item that lands on this template.
						$body_copy = get_field( 'body_copy' );
						if ( $body_copy ) {
							echo $body_copy;
						} else {
							the_content();
						}
						?>
					</div>

					<?php if ( $videos ) : ?>
					<div class="pixy-single-video-list">
						<?php foreach ( $videos as $video_row ) :
							$ratio = pixy_child_embed_aspect_ratio( $video_row['video'] ?? '' );
						?>
						<div class="pixy-single-video-item">
							<?php if ( ! empty( $video_row['video'] ) ) : ?>
							<div class="pixy-single-video-embed"<?php echo $ratio ? ' style="aspect-ratio: ' . esc_attr( $ratio ) . ';"' : ''; ?>><?php echo $video_row['video']; ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $video_row['title'] ) ) : ?>
							<h3 class="pixy-single-video-title"><?php echo esc_html( $video_row['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $video_row['description'] ) ) : ?>
							<p class="pixy-single-video-description"><?php echo nl2br( esc_html( $video_row['description'] ) ); ?></p>
							<?php endif; ?>
						</div>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	<!-- publication end -->

<?php endwhile; ?>

<?php get_footer(); ?>
