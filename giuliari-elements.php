<?php
/**
 * Plugin Name: Giuliari Elements
 * Plugin URI:  https://giuliari.com
 * Description: Suite profesional de widgets interactivos y componentes avanzados para Elementor (Bento Grid, Tablas dinámicas, Cartas 3D, Acordeones con scroll, Gráficos SVG, Efectos de cursor y partículas canvas).
 * Version:     1.0.0
 * Author:      Giuliari
 * Author URI:  https://giuliari.com
 * Text Domain: giuliari-elements
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GIULIARI_ELEMENTS_VERSION', '1.0.0' );
define( 'GIULIARI_ELEMENTS_FILE', __FILE__ );
define( 'GIULIARI_ELEMENTS_PATH', plugin_dir_path( __FILE__ ) );
define( 'GIULIARI_ELEMENTS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Verificación de dependencias y carga principal
 */
function giuliari_elements_init() {

	// Cargar clase central del plugin
	require_once GIULIARI_ELEMENTS_PATH . 'includes/class-giuliari-elements.php';

	// Inicializar núcleo
	Giuliari_Elements::instance();

	// Aviso si Elementor no está activo
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'giuliari_elements_missing_elementor_notice' );
	}
}
add_action( 'plugins_loaded', 'giuliari_elements_init' );

/**
 * Aviso de administrador si Elementor no está presente
 */
function giuliari_elements_missing_elementor_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( isset( $screen->parent_file ) && 'plugins.php' === $screen->parent_file && 'update' === $screen->id ) {
		return;
	}

	$elementor_url = wp_nonce_url(
		self_admin_url( 'plugin-install.php?tab=plugin-information&plugin=elementor' ),
		'install-plugin_elementor'
	);

	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor link */
		esc_html__( '%1$s requiere que %2$s esté instalado y activado para habilitar sus widgets.', 'giuliari-elements' ),
		'<strong>Giuliari Elements</strong>',
		'<a href="' . esc_url( $elementor_url ) . '">Elementor</a>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', $message ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Activación del plugin: inicializar valores predeterminados
 */
register_activation_hook( __FILE__, function () {
	if ( ! get_option( 'giuliari_elements_active_widgets' ) ) {
		$defaults = [
			'bento_grid'         => 1,
			'bullet_list'        => 1,
			'dynamic_event'      => 1,
			'pie_chart'          => 1,
			'product_highlights' => 1,
			'scroll_accordion'   => 1,
			'table'              => 1,
			'team_accordion'     => 1,
			'playing_cards'      => 1,
			'floating_petals'    => 1,
		];
		update_option( 'giuliari_elements_active_widgets', $defaults );
	}
} );
