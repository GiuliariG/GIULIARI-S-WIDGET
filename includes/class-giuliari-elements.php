<?php
/**
 * Core Plugin Class for Giuliari Elements
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Giuliari_Elements {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		$this->includes();
		$this->init_hooks();
	}

	private function includes() {
		// Cargar Administrador
		require_once GIULIARI_ELEMENTS_PATH . 'includes/class-giuliari-admin.php';
		Giuliari_Admin::instance();

		// Cargar Módulo Cursor Effects
		if ( file_exists( GIULIARI_ELEMENTS_PATH . 'modules/cursor-effects/class-cursor-effects.php' ) ) {
			require_once GIULIARI_ELEMENTS_PATH . 'modules/cursor-effects/class-cursor-effects.php';
		}
	}

	private function init_hooks() {
		// Registrar Categoría de Elementor
		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );

		// Registrar Widgets en Elementor
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
	}

	public function register_category( $elements_manager ) {
		$categories = $elements_manager->get_categories();
		if ( ! isset( $categories['giuliari-widgets'] ) ) {
			$elements_manager->add_category(
				'giuliari-widgets',
				[
					'title' => esc_html__( 'Giuliari Widgets', 'giuliari-elements' ),
					'icon'  => 'fa fa-plug',
				]
			);
		}
	}

	public function register_widgets( $widgets_manager ) {
		$admin     = Giuliari_Admin::instance();
		$available = $admin->get_available_widgets();
		$active    = get_option( 'giuliari_elements_active_widgets', $admin->get_default_widgets() );

		foreach ( $available as $slug => $data ) {
			// Si el widget no está activo en los ajustes, no se carga
			if ( empty( $active[ $slug ] ) ) {
				continue;
			}

			$file_path = GIULIARI_ELEMENTS_PATH . 'widgets/' . $data['file'];
			if ( file_exists( $file_path ) ) {
				require_once $file_path;

				$class_name = $data['class'];
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}
}
