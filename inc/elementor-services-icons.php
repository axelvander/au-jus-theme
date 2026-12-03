<?php
/**
 * Adds an "Icon" choice to each item of the Pixy "Services" Elementor widget (used for the
 * "Flavor enhancers" list on the homepage), showing one of the animated service icons from
 * assets/images/services/ to the left of the item.
 *
 * The widget lives in the pixy-plugin, so instead of editing it this registers a child-theme copy
 * under the same name ("pixy-services"), which replaces the plugin's version. Everything else about
 * the widget (settings, styles, markup) is inherited or copied unchanged.
 *
 * @package pixy-theme-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The service icons available in the dropdown: file name (without .svg) => label.
 */
function pixy_child_service_icons() {
	return array(
		''                => esc_html__( 'None', 'pixy-theme-child' ),
		'video'           => esc_html__( 'Video', 'pixy-theme-child' ),
		'photography'     => esc_html__( 'Photography', 'pixy-theme-child' ),
		'animation'       => esc_html__( 'Animation', 'pixy-theme-child' ),
		'brand-strategy'  => esc_html__( 'Brand Strategy', 'pixy-theme-child' ),
		'web-development' => esc_html__( 'Web Development', 'pixy-theme-child' ),
		'seo-aeo'         => esc_html__( 'SEO & AEO', 'pixy-theme-child' ),
		'email-marketing' => esc_html__( 'Email Marketing', 'pixy-theme-child' ),
		'3d-graphics'     => esc_html__( '3D Graphics', 'pixy-theme-child' ),
	);
}

// Priority 20: after the plugin registers its own widgets at the default 10.
add_action( 'elementor/widgets/register', 'pixy_child_register_services_widget', 20 );

function pixy_child_register_services_widget( $widgets_manager ) {
	if ( ! class_exists( '\Elementor\Pixy_Services_Widget' ) ) {
		return;
	}

	if ( ! class_exists( 'Pixy_Child_Services_Widget' ) ) {

		class Pixy_Child_Services_Widget extends \Elementor\Pixy_Services_Widget {

			protected function register_controls() {
				parent::register_controls();

				// Add the "Icon" dropdown as the first field of each item.
				$repeater = new \Elementor\Repeater();
				$repeater->add_control(
					'icon',
					array(
						'label'   => esc_html__( 'Icon', 'pixy-theme-child' ),
						'type'    => \Elementor\Controls_Manager::SELECT,
						'options' => pixy_child_service_icons(),
						'default' => '',
					)
				);
				$icon_field = $repeater->get_controls();

				$items  = $this->get_controls( 'items' );
				$fields = array( 'icon' => $icon_field['icon'] ) + $items['fields'];
				$this->update_control( 'items', array( 'fields' => $fields ) );
			}

			/**
			 * The plugin's markup, plus the icon before each item's text.
			 */
			protected function render() {
				$settings = $this->get_settings_for_display();
				$icons    = pixy_child_service_icons();
				$icon_url = get_stylesheet_directory_uri() . '/assets/images/services/';

				if ( ! $settings['items'] ) {
					return;
				}
				?>

				<!-- services -->
				<ul class="mil-services-list mil-mb160">
					<?php foreach ( $settings['items'] as $index => $item ) :
						$item_title = $this->get_repeater_setting_key( 'title', 'items', $index );
						$this->add_inline_editing_attributes( $item_title, 'basic' );

						$item_text = $this->get_repeater_setting_key( 'text', 'items', $index );
						$this->add_inline_editing_attributes( $item_text, 'basic' );

						$item_button = $this->get_repeater_setting_key( 'button', 'items', $index );
						$this->add_inline_editing_attributes( $item_button, 'none' );

						$icon = ( ! empty( $item['icon'] ) && isset( $icons[ $item['icon'] ] ) ) ? $item['icon'] : '';
					?>
					<li class="mil-service-item<?php if ( count( $settings['items'] ) !== $index + 1 ) : ?> mil-768-mb60<?php endif; ?><?php if ( $icon ) : ?> has-icon<?php endif; ?> mil-up">
						<?php if ( $icon ) : ?>
						<div class="pixy-service-item-icon mil-up">
							<img src="<?php echo esc_url( $icon_url . $icon . '.svg' ); ?>" alt="" width="120" height="120">
						</div>
						<?php endif; ?>
						<div class="mil-item-text mil-mb30">
							<?php if ( $item['title'] ) : ?>
							<h3 class="mil-head3 mil-mb30 mil-up">
								<span <?php echo $this->get_render_attribute_string( $item_title ); ?>>
									<?php echo wp_kses_post( $item['title'] ); ?>
								</span>
							</h3>
							<?php endif; ?>
							<?php if ( $item['text'] ) : ?>
							<p class="mil-text-md mil-deco-text mil-max-3row-text<?php if ( $settings['shortened'] ) : ?> mil-shortened<?php endif; ?> mil-up">
								<span <?php echo $this->get_render_attribute_string( $item_text ); ?>>
									<?php echo wp_kses_post( $item['text'] ); ?>
								</span>
							</p>
							<?php endif; ?>
						</div>
						<?php if ( $item['button'] ) : ?>
						<div class="mil-mb30 mil-up">
							<a <?php if ( $item['link'] ) : if ( $item['link']['url'] ) : ?><?php if ( $item['link']['is_external'] ) : ?> target="_blank"<?php endif; ?><?php if ( $item['link']['nofollow'] ) : ?> rel="nofollow"<?php endif; ?> href="<?php echo esc_url( $item['link']['url'] ); ?>"<?php endif; endif; ?> class="mil-stylized-btn mil-c-gone">
								<i class="fas fa-arrow-up"></i>
								<span <?php echo $this->get_render_attribute_string( $item_button ); ?>>
									<?php echo wp_kses_post( $item['button'] ); ?>
								</span>
							</a>
						</div>
						<?php endif; ?>
					</li>
					<?php endforeach; ?>
				</ul>
				<!-- services end -->

				<?php
			}
		}
	}

	$widgets_manager->register( new Pixy_Child_Services_Widget() );
}
