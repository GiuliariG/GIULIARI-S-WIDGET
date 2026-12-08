<?php
/**
 * Admin Manager for Giuliari Elements
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Giuliari_Admin {

	private static $instance = null;

	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'register_admin_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
		add_filter( 'plugin_action_links_' . plugin_basename( GIULIARI_ELEMENTS_FILE ), [ $this, 'add_plugin_action_links' ] );
	}

	public function add_plugin_action_links( $links ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=giuliari-elements' ) ) . '">' . esc_html__( 'Ajustes', 'giuliari-elements' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	public function register_admin_menu() {
		// Menú Principal
		add_menu_page(
			__( 'Giuliari Elements', 'giuliari-elements' ),
			__( 'Giuliari Elements', 'giuliari-elements' ),
			'manage_options',
			'giuliari-elements',
			[ $this, 'render_dashboard_page' ],
			'dashicons-screenoptions',
			58
		);

		// Submenú Widgets
		add_submenu_page(
			'giuliari-elements',
			__( 'Widgets', 'giuliari-elements' ),
			__( 'Widgets', 'giuliari-elements' ),
			'manage_options',
			'giuliari-elements',
			[ $this, 'render_dashboard_page' ]
		);

		// Submenú Cursor Effects
		add_submenu_page(
			'giuliari-elements',
			__( 'Efectos de Cursor', 'giuliari-elements' ),
			__( 'Efectos de Cursor', 'giuliari-elements' ),
			'manage_options',
			'giuliari-cursor-effects',
			'gce2_render_page'
		);
	}

	public function register_settings() {
		register_setting(
			'giuliari_elements_settings_group',
			'giuliari_elements_active_widgets',
			[
				'type'              => 'array',
				'sanitize_callback' => [ $this, 'sanitize_widgets_settings' ],
				'default'           => $this->get_default_widgets(),
			]
		);
	}

	public function sanitize_widgets_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return [];
		}
		$valid_keys = array_keys( $this->get_available_widgets() );
		$sanitized  = [];
		foreach ( $valid_keys as $key ) {
			$sanitized[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
		}
		return $sanitized;
	}

	public function get_default_widgets() {
		$widgets = $this->get_available_widgets();
		$defaults = [];
		foreach ( array_keys( $widgets ) as $key ) {
			$defaults[ $key ] = 1; // Activos por defecto
		}
		return $defaults;
	}

	public function get_available_widgets() {
		return [
			'bento_grid' => [
				'title'       => __( 'Bento Grid Posts', 'giuliari-elements' ),
				'desc'        => __( 'Cuadrícula asimétrica estilo Bento (1x1, 2x1, 2x2) para entradas con filtros.', 'giuliari-elements' ),
				'icon'        => 'dashicons-grid-view',
				'badge'       => 'Contenido / Blog',
				'class'       => 'Giuliari_Bento_Grid_Posts_Widget',
				'file'        => 'class-giuliari-bento-grid.php',
			],
			'bullet_list' => [
				'title'       => __( 'Lista con viñetas', 'giuliari-elements' ),
				'desc'        => __( 'Listas avanzadas con viñetas Lottie, iconos, imágenes, badges y hover deslizante.', 'giuliari-elements' ),
				'icon'        => 'dashicons-editor-ul',
				'badge'       => 'UI / Listas',
				'class'       => 'Giuliari_Bullet_List_Widget',
				'file'        => 'class-giuliari-bullet-list.php',
			],
			'dynamic_event' => [
				'title'       => __( 'Dynamic Event List', 'giuliari-elements' ),
				'desc'        => __( 'Lista de eventos con calendario, CPT, campos ACF/MetaBox y Schema SEO.', 'giuliari-elements' ),
				'icon'        => 'dashicons-calendar-alt',
				'badge'       => 'Dinámico / SEO',
				'class'       => 'Giuliari_Dynamic_Event_Widget',
				'file'        => 'class-giuliari-dynamic-event.php',
			],
			'pie_chart' => [
				'title'       => __( 'Pie Chart / Progreso', 'giuliari-elements' ),
				'desc'        => __( 'Gráfico circular y dona en SVG vectorial sin librerías pesadas externas.', 'giuliari-elements' ),
				'icon'        => 'dashicons-chart-pie',
				'badge'       => 'Datos / Métricas',
				'class'       => 'Giuliari_Pie_Chart_Widget',
				'file'        => 'class-giuliari-pie-chart.php',
			],
			'product_highlights' => [
				'title'       => __( 'Destacados de producto', 'giuliari-elements' ),
				'desc'        => __( 'Showcase con imagen central y líneas conectoras hacia las características.', 'giuliari-elements' ),
				'icon'        => 'dashicons-tag',
				'badge'       => 'E-Commerce / Vitrina',
				'class'       => 'Giuliari_Product_Highlights_Widget',
				'file'        => 'class-giuliari-product-highlights.php',
			],
			'scroll_accordion' => [
				'title'       => __( 'Acordeón con scroll', 'giuliari-elements' ),
				'desc'        => __( 'Acordeón horizontal/vertical con fijación sticky y revelación secuencial.', 'giuliari-elements' ),
				'icon'        => 'dashicons-list-view',
				'badge'       => 'Interactivo / Scroll',
				'class'       => 'Giuliari_Scroll_Accordion_Widget',
				'file'        => 'class-giuliari-scroll-accordion.php',
			],
			'table' => [
				'title'       => __( 'Tabla PRO', 'giuliari-elements' ),
				'desc'        => __( 'Tabla de datos con búsqueda en vivo, ordenación, descarga CSV e impresión.', 'giuliari-elements' ),
				'icon'        => 'dashicons-editor-table',
				'badge'       => 'Datos / Tabla',
				'class'       => 'Giuliari_Table_Widget',
				'file'        => 'class-giuliari-table.php',
			],
			'team_accordion' => [
				'title'       => __( 'Interactive Team Accordion', 'giuliari-elements' ),
				'desc'        => __( 'Presentación en acordeón horizontal de miembros de equipo con bio y redes.', 'giuliari-elements' ),
				'icon'        => 'dashicons-groups',
				'badge'       => 'Equipo / Perfiles',
				'class'       => 'Elementor_Interactive_Team_Accordion',
				'file'        => 'class-giuliari-team-accordion.php',
			],
			'playing_cards' => [
				'title'       => __( 'Interactive Playing Cards', 'giuliari-elements' ),
				'desc'        => __( 'Abanico interactivo de cartas con física 3D, dispersión y elevación al hover.', 'giuliari-elements' ),
				'icon'        => 'dashicons-images-alt2',
				'badge'       => '3D / Creativo',
				'class'       => 'Giuliari_Interactive_Playing_Cards_Widget',
				'file'        => 'class-giuliari-playing-cards.php',
			],
			'floating_petals' => [
				'title'       => __( 'Pétalos y Partículas Flotantes', 'giuliari-elements' ),
				'desc'        => __( 'Lienzo Canvas 2D de partículas (pétalos, destellos, corazones, nieve) flotantes.', 'giuliari-elements' ),
				'icon'        => 'dashicons-art',
				'badge'       => 'Canvas / Efectos',
				'class'       => 'Giuliari_Floating_Petals_Widget',
				'file'        => 'class-giuliari-floating-petals.php',
			],
		];
	}

	public function enqueue_admin_assets( $hook ) {
		if ( strpos( $hook, 'giuliari' ) === false ) {
			return;
		}

		wp_enqueue_style(
			'giuliari-admin-css',
			GIULIARI_ELEMENTS_URL . 'assets/css/admin.css',
			[],
			GIULIARI_ELEMENTS_VERSION
		);

		wp_enqueue_script(
			'giuliari-admin-js',
			GIULIARI_ELEMENTS_URL . 'assets/js/admin.js',
			[ 'jquery' ],
			GIULIARI_ELEMENTS_VERSION,
			true
		);
	}

	public function render_dashboard_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$widgets   = $this->get_available_widgets();
		$active    = get_option( 'giuliari_elements_active_widgets', $this->get_default_widgets() );
		$is_elem   = did_action( 'elementor/loaded' );
		?>
		<div class="wrap giuliari-admin-wrap">
			<div class="giuliari-header">
				<div class="giuliari-header-content">
					<div class="giuliari-logo-badge">
						<span class="dashicons dashicons-screenoptions"></span>
						<h1>Giuliari Elements</h1>
						<span class="giuliari-version-pill">v<?php echo esc_html( GIULIARI_ELEMENTS_VERSION ); ?></span>
					</div>
					<p class="giuliari-tagline"><?php esc_html_e( 'Panel central de control y configuración de widgets interactivos para Elementor.', 'giuliari-elements' ); ?></p>
				</div>
				<div class="giuliari-header-status">
					<?php if ( $is_elem ) : ?>
						<span class="giuliari-status-ok"><span class="dashicons dashicons-yes"></span> Elementor Activo</span>
					<?php else : ?>
						<span class="giuliari-status-warn"><span class="dashicons dashicons-warning"></span> Elementor no detectado</span>
					<?php endif; ?>
				</div>
			</div>

			<?php settings_errors(); ?>

			<form method="post" action="options.php" class="giuliari-form">
				<?php settings_fields( 'giuliari_elements_settings_group' ); ?>

				<div class="giuliari-toolbar">
					<div class="giuliari-toolbar-info">
						<strong><?php esc_html_e( 'Gestión de Widgets', 'giuliari-elements' ); ?></strong>
						<span><?php esc_html_e( 'Activa únicamente los componentes que utilices para optimizar el rendimiento del editor.', 'giuliari-elements' ); ?></span>
					</div>
					<div class="giuliari-toolbar-actions">
						<button type="button" class="button" id="giuliari-enable-all"><?php esc_html_e( 'Activar Todos', 'giuliari-elements' ); ?></button>
						<button type="button" class="button" id="giuliari-disable-all"><?php esc_html_e( 'Desactivar Todos', 'giuliari-elements' ); ?></button>
						<?php submit_button( __( 'Guardar Cambios', 'giuliari-elements' ), 'primary', 'submit', false ); ?>
					</div>
				</div>

				<div class="giuliari-grid">
					<?php foreach ( $widgets as $slug => $widget ) : 
						$is_checked = ! empty( $active[ $slug ] );
					?>
						<div class="giuliari-card <?php echo $is_checked ? 'is-active' : ''; ?>">
							<div class="giuliari-card-top">
								<div class="giuliari-card-icon">
									<span class="dashicons <?php echo esc_attr( $widget['icon'] ); ?>"></span>
								</div>
								<div class="giuliari-card-badge"><?php echo esc_html( $widget['badge'] ); ?></div>
							</div>
							<div class="giuliari-card-body">
								<h3 class="giuliari-card-title"><?php echo esc_html( $widget['title'] ); ?></h3>
								<p class="giuliari-card-desc"><?php echo esc_html( $widget['desc'] ); ?></p>
							</div>
							<div class="giuliari-card-footer">
								<span class="giuliari-card-status-text">
									<?php echo $is_checked ? esc_html__( 'Habilitado', 'giuliari-elements' ) : esc_html__( 'Deshabilitado', 'giuliari-elements' ); ?>
								</span>
								<label class="giuliari-switch">
									<input type="checkbox" name="giuliari_elements_active_widgets[<?php echo esc_attr( $slug ); ?>]" value="1" <?php checked( $is_checked, true ); ?> class="giuliari-widget-toggle">
									<span class="giuliari-slider"></span>
								</label>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="giuliari-bottom-bar">
					<?php submit_button( __( 'Guardar Cambios', 'giuliari-elements' ), 'primary large', 'submit', false ); ?>
				</div>
			</form>
		</div>
		<?php
	}
}
