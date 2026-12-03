<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package pixy-theme-child
 */

?>

<?php

//taxonomy
$current_categories = get_the_terms( get_the_ID(), 'portfolio_categories' );
$categories = [];
$category_classes = '';
if ( $current_categories && ! is_wp_error( $current_categories ) ) {
	foreach ( $current_categories as $key => $value ) {
		$categories[] = $value->name;
		// one class per category (cat-video, cat-website, ...) for the Portfolio filter bar
		$category_classes .= ' cat-' . sanitize_html_class( $value->slug );
	}
}
$cat_string = implode( ',', $categories );

//content
if ( $index != 1 ) {
	$image = get_the_post_thumbnail_url( get_the_ID(), 'pixy_1920xAuto' );
} else {
	$image = get_the_post_thumbnail_url( get_the_ID(), 'pixy_1920xAuto' );
}
$image_full = get_the_post_thumbnail_url( get_the_ID(), 'pixy_1920xAuto' );

$preview_size = get_field( 'preview_size' );

if ( ! $preview_size ) {
	$preview_size = 'square';
}

//vars
$index = get_query_var( 'index' );
$carousel = get_query_var( 'carousel' );
$grid = get_query_var( 'grid' );
$columns = get_query_var( 'columns' );

if ( $columns == 'three' ) {
	$col_classes = 'col-md-4';
} elseif ( $columns == 'four' ) {
	$col_classes = 'col-md-3';
} else {
	$col_classes = 'col-md-6';
}

$stylish_ui = get_field( 'stylish_ui', 'options' );

//featured video (Video category items): the row marked "Featured Video", falling back to the first video
$featured_video = '';
$videos = get_field( 'portfolio_videos' );
if ( $videos ) {
	foreach ( $videos as $video_row ) {
		if ( ! empty( $video_row['is_featured'] ) && ! empty( $video_row['video'] ) ) {
			$featured_video = $video_row['video'];
			break;
		}
	}
	if ( ! $featured_video && ! empty( $videos[0]['video'] ) ) {
		$featured_video = $videos[0]['video'];
	}
}

// size the lightbox video container to the embed's real aspect ratio (from the width/height
// oEmbed already put on the <iframe>) instead of assuming every video is 16:9
$featured_video_ratio = pixy_child_embed_aspect_ratio( $featured_video );

//link behavior: some items open a lightbox with select fields instead of navigating to the single page
$open_in_lightbox = get_field( 'open_in_lightbox' );
$has_lightbox = $featured_video || $open_in_lightbox;
$link_href = $has_lightbox ? '#pixy-lightbox-' . get_the_ID() : get_permalink();
$link_attrs = $has_lightbox ? ' data-magnific-inline' : '';

//"Go to Project" link inside the lightbox: for video items, only when there's more than one video; always for other lightbox types
$show_goto_project = $featured_video ? count( $videos ) > 1 : $has_lightbox;

?>

<div class="portfolio-grid-item <?php echo esc_attr( $col_classes . $category_classes ); ?>">

	<div class="mil-work-card<?php if ( $stylish_ui ) : ?> mil-stl<?php endif; ?> mil-mb30">
		<div class="mil-cover mil-<?php echo esc_attr( $preview_size ); ?> mil-up">
			<div class="mil-hover-frame">
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="mil-scale-img" data-value-1="1.15" data-value-2="1">
			</div>
		</div>
		<div class="mil-hover-overlay">
			<a href="<?php echo esc_url( $link_href ); ?>" class="mil-descr"<?php echo $link_attrs; ?>>
				<div class="mil-text-frame">
					<h4 class="mil-head4 mil-max-1row-text<?php if ( $stylish_ui ) : ?> mil-m1<?php else : ?> mil-m4<?php endif; ?> mil-c-gone"><?php the_title(); ?></h4>
				</div>
				<div class="mil-768-gone mil-c-gone">
					<div class="mil-stylized-btn mil-a1">
						<i class="fas fa-arrow-up"></i>
						<span><?php echo esc_html__( 'Read more', 'pixy-theme' ); ?></span>
					</div>
				</div>
			</a>
		</div>
	</div>

</div>

<?php if ( $has_lightbox ) : ?>
<div id="pixy-lightbox-<?php the_ID(); ?>" class="mfp-hide pixy-lightbox-inline">
	<?php if ( $featured_video ) : ?>
	<div class="pixy-lightbox-inline-video"<?php echo $featured_video_ratio ? ' style="aspect-ratio: ' . esc_attr( $featured_video_ratio ) . ';"' : ''; ?>><?php echo $featured_video; ?></div>
	<?php elseif ( $image_full ) : ?>
	<img src="<?php echo esc_url( $image_full ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="pixy-lightbox-inline-image">
	<?php endif; ?>
	<div class="pixy-lightbox-inline-body">
		<h1 class="pixy-lightbox-inline-title"><?php the_title(); ?></h1>
		<?php
		// Body Copy is an ACF field (Video category items only). Reading it, rather than the
		// post content, keeps Elementor-built items like VanMoof from dumping their whole
		// page design into the lightbox.
		$body_copy = get_field( 'body_copy' );
		if ( $body_copy ) :
		?>
		<div class="pixy-lightbox-inline-content"><?php echo $body_copy; ?></div>
		<?php endif; ?>
		<?php if ( $show_goto_project ) : ?>
		<div class="pixy-lightbox-inline-cta">
			<a href="<?php echo esc_url( get_permalink() ); ?>" class="mil-btn mil-a2 mil-c-gone">
				<span><?php echo esc_html__( 'Go to Project', 'pixy-theme-child' ); ?></span>
			</a>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>
