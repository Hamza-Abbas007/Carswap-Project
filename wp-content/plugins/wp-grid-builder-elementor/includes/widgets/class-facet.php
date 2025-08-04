<?php
/**
 * Facet widget
 *
 * @package   WP Grid Builder - Elementor
 * @author    Loïc Blascos
 * @copyright 2019-2024 Loïc Blascos
 */

namespace WP_Grid_Builder_Elementor\Includes\Widgets;

use Elementor\Widget_Base;
use Elementor\Plugin as Elementor;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Facet widget
 *
 * @class WP_Grid_Builder_Elementor\Includes\Widgets\Facet
 * @since 1.0.0
 */
final class Facet extends Widget_Base {

	/**
	 * Widget name
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_name() {

		return 'wpgb-facet';

	}

	/**
	 * Widget title
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_title() {

		return __( 'Facet', 'wpgb-elementor' );

	}

	/**
	 * Widget icon
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_icon() {

		return 'wpgb-icon-facet';

	}

	/**
	 * Widget categories
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_categories() {

		return [ 'wp-grid-builder' ];

	}

	/**
	 * Get available facets
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array
	 */
	public function get_facets() {

		global $wpdb;

		// We only query from Editor ajax request.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! wp_doing_ajax() || empty( $_REQUEST['editor_post_id'] ) ) {
			return [];
		}

		$facets = $wpdb->get_results( "SELECT id, name, type FROM {$wpdb->prefix}wpgb_facets" );

		return array_column( $facets, 'name', 'id' );

	}

	/**
	 * Get available grids
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array
	 */
	public function get_grids() {

		global $wpdb;

		// We only query from Editor ajax request.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! wp_doing_ajax() || empty( $_REQUEST['editor_post_id'] ) ) {
			return [];
		}

		$grids = $wpdb->get_results( "SELECT id, name, type FROM {$wpdb->prefix}wpgb_grids" );

		return array_column( $grids, 'name', 'id' );

	}

	/**
	 * Get available styles
	 *
	 * @since 1.3.0
	 * @access public
	 *
	 * @return array
	 */
	public function get_styles() {

		global $wpdb;

		// We only query from Editor ajax request.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! function_exists( 'wpgb_print_facet_style' ) || ! wp_doing_ajax() || empty( $_REQUEST['editor_post_id'] ) ) {
			return [];
		}

		$styles = $wpdb->get_results( "SELECT id, name FROM {$wpdb->prefix}wpgb_styles" );

		return array_column( $styles, 'name', 'id' );

	}

	/**
	 * Widget controls
	 *
	 * @since 1.0.0
	 * @access public
	 */
	protected function register_controls() {

		include WPGB_ELEMENTOR_PATH . 'includes/controls/facet.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/title.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/list.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/choice.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/label.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/counter.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/select.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/radio.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/checkbox.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/rating.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/input.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/button.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/range.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/color.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/selection.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/pagination.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/result-count.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/map.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/geolocation.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/treeview.php';
		include WPGB_ELEMENTOR_PATH . 'includes/controls/toggle.php';

	}

	/**
	 * Whether it renders preview template (popup)
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return boolean
	 */
	public function is_render_mode() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return ! empty( $_GET['render_mode'] ) && 'template-preview' === $_GET['render_mode'];

	}

	/**
	 * Widget render
	 *
	 * @since 1.0.0
	 * @access public
	 */
	protected function render() {

		$settings = $this->get_settings_for_display();
		$grid_id  = $this->get_grid_id( $settings );

		if ( empty( $settings['facet'] ) || empty( $grid_id ) ) {
			return;
		}

		wpgb_render_facet(
			[
				'id'    => $settings['facet'],
				'grid'  => $grid_id,
				'style' => ! empty( $settings['style'] ) ? $settings['style'] : '',
			]
		);

		if ( ! function_exists( 'wpgb_print_facet_style' ) || ! Elementor::instance()->editor->is_edit_mode() || $this->is_render_mode() ) {
			return;
		}

		wpgb_print_facet_style();
		wpgb_print_facet_fonts();

	}

	/**
	 * Get grid ID
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array $settings Holds facet settings.
	 * @return array
	 */
	protected function get_grid_id( $settings ) {

		if ( empty( $settings['widget_id'] ) ) {
			return $settings['grid'];
		}

		if ( Elementor::instance()->editor->is_edit_mode() ) {
			return '_elementor_preview_template';
		}

		return 'elementor-element-' . $settings['widget_id'];

	}
}
