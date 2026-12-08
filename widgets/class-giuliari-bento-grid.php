<?php
/**
 * Widget: Bento Grid Posts
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Bento_Grid_Posts_Widget' ) ) {
		class Giuliari_Bento_Grid_Posts_Widget extends \Elementor\Widget_Base {

			public function get_name() {
				return 'giuliari-bento-grid-posts';
			}

			public function get_title() {
				return 'Bento Grid Posts';
			}

			public function get_icon() {
				return 'eicon-posts-grid';
			}

			public function get_categories() {
				return [ 'giuliari-widgets' ];
			}

			public function get_keywords() {
				return [ 'bento', 'grid', 'posts', 'blog', 'masonry', 'giuliari' ];
			}

			/* ---------------------------------------------------------
			 * Utilidades
			 * ------------------------------------------------------- */

			private function get_post_type_options() {
				$options = [];
				$types   = get_post_types( [ 'public' => true ], 'objects' );
				foreach ( $types as $slug => $obj ) {
					if ( in_array( $slug, [ 'attachment', 'elementor_library' ], true ) ) {
						continue;
					}
					$options[ $slug ] = $obj->labels->singular_name . ' (' . $slug . ')';
				}
				return $options;
			}

			private function get_category_options() {
				$options = [];
				$terms   = get_terms( [ 'taxonomy' => 'category', 'hide_empty' => false ] );
				if ( ! is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						$options[ $term->term_id ] = $term->name;
					}
				}
				return $options;
			}

			/* ---------------------------------------------------------
			 * Controles
			 * ------------------------------------------------------- */

			protected function register_controls() {

				/* ===================== CONTENIDO: CONSULTA ===================== */
				$this->start_controls_section( 'section_query', [
					'label' => 'Consulta de entradas',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'post_type', [
					'label'   => 'Tipo de contenido',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => $this->get_post_type_options(),
					'default' => 'post',
				] );

				$this->add_control( 'posts_count', [
					'label'   => 'Cantidad de entradas',
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'min'     => 2,
					'max'     => 24,
					'default' => 8,
				] );

				$this->add_control( 'categories', [
					'label'       => 'Limitar a categorÃ­as (opcional)',
					'type'        => \Elementor\Controls_Manager::SELECT2,
					'multiple'    => true,
					'options'     => $this->get_category_options(),
					'label_block' => true,
					'description' => 'DÃ©jalo vacÃ­o para traer entradas de todas las categorÃ­as.',
				] );

				$this->add_control( 'orderby', [
					'label'   => 'Ordenar por',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'date'          => 'Fecha',
						'title'         => 'TÃ­tulo',
						'comment_count' => 'NÃºmero de comentarios',
						'rand'          => 'Aleatorio',
					],
					'default' => 'date',
				] );

				$this->add_control( 'order', [
					'label'   => 'Orden',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'DESC' => 'Descendente',
						'ASC'  => 'Ascendente',
					],
					'default' => 'DESC',
				] );

				$this->add_control( 'fallback_image', [
					'label'       => 'Imagen por defecto (sin imagen destacada)',
					'type'        => \Elementor\Controls_Manager::MEDIA,
					'default'     => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'separator'   => 'before',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: PATRÃ“N DE TAMAÃ‘OS ===================== */
				$this->start_controls_section( 'section_pattern', [
					'label' => 'PatrÃ³n de tamaÃ±os',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'pattern_hint', [
					'type'            => \Elementor\Controls_Manager::RAW_HTML,
					'raw'             => 'Cada entrada que se traiga de la consulta toma un tamaÃ±o de esta lista, en orden. Si hay mÃ¡s entradas que tamaÃ±os, el patrÃ³n se repite desde el principio.',
					'content_classes' => 'elementor-descriptor',
				] );

				$pattern = new \Elementor\Repeater();

				$pattern->add_control( 'size', [
					'label'   => 'TamaÃ±o',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'1x1' => '1Ã—1 (normal)',
						'2x1' => '2Ã—1 (ancha)',
						'1x2' => '1Ã—2 (alta)',
						'2x2' => '2Ã—2 (grande)',
					],
					'default' => '1x1',
				] );

				$this->add_control( 'size_pattern', [
					'label'       => 'PatrÃ³n',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $pattern->get_controls(),
					'default'     => [
						[ 'size' => '2x2' ],
						[ 'size' => '1x1' ],
						[ 'size' => '1x2' ],
						[ 'size' => '1x1' ],
						[ 'size' => '2x1' ],
						[ 'size' => '1x1' ],
					],
					'title_field' => '{{{ size }}}',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: ELEMENTOS DE LA TARJETA ===================== */
				$this->start_controls_section( 'section_card_elements', [
					'label' => 'Elementos de la tarjeta',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'show_overlay', [
					'label'        => 'Overlay degradado',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'show_category', [
					'label'        => 'Etiqueta de categorÃ­a',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'show_author', [
					'label'        => 'Autor',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'show_date', [
					'label'        => 'Fecha',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'show_comments', [
					'label'        => 'NÃºmero de comentarios',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'show_excerpt', [
					'label'        => 'Extracto',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'excerpt_words', [
					'label'     => 'Palabras del extracto',
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'min'       => 5,
					'max'       => 60,
					'default'   => 18,
					'condition' => [ 'show_excerpt' => 'yes' ],
				] );

				$this->add_control( 'excerpt_min_size', [
					'label'       => 'Extracto solo en tarjetas',
					'type'        => \Elementor\Controls_Manager::SELECT,
					'options'     => [
						'all' => 'Todas',
						'big' => '2Ã—1, 1Ã—2 y 2Ã—2 (no en 1Ã—1)',
					],
					'default'     => 'big',
					'description' => 'En tarjetas pequeÃ±as el extracto suele no caber bien.',
					'condition'   => [ 'show_excerpt' => 'yes' ],
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: FILTRO DE CATEGORÃAS ===================== */
				$this->start_controls_section( 'section_filter', [
					'label' => 'Filtro de categorÃ­as',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'enable_filter', [
					'label'        => 'Mostrar filtro de categorÃ­as',
					'description'  => 'AÃ±ade una barra de botones para que el visitante filtre las tarjetas sin recargar la pÃ¡gina.',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'filter_all_text', [
					'label'     => 'Texto del botÃ³n "Todas"',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Todas',
					'condition' => [ 'enable_filter' => 'yes' ],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: CUADRÃCULA ===================== */
				$this->start_controls_section( 'style_grid', [
					'label' => 'CuadrÃ­cula',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'columns', [
					'label'          => 'Columnas',
					'type'           => \Elementor\Controls_Manager::SELECT,
					'options'        => [
						'2' => '2',
						'3' => '3',
						'4' => '4',
						'5' => '5',
						'6' => '6',
					],
					'default'        => '4',
					'tablet_default' => '2',
					'mobile_default' => '1',
					'selectors'      => [
						'{{WRAPPER}} .giuliari-bg' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
					],
				] );

				$this->add_responsive_control( 'row_unit', [
					'label'      => 'Altura base de la fila',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 60, 'max' => 400 ] ],
					'default'    => [ 'size' => 160, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bg' => 'grid-auto-rows: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'gap', [
					'label'      => 'SeparaciÃ³n',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
					'default'    => [ 'size' => 16, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bg' => 'gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'stack_breakpoint', [
					'label'       => 'Simplificar tamaÃ±os en pantallas de hasta',
					'description' => 'Por debajo de este ancho, todas las tarjetas pasan a ocupar 1Ã—1 para que la cuadrÃ­cula no se rompa.',
					'type'        => \Elementor\Controls_Manager::SELECT,
					'options'     => [
						'767'  => 'MÃ³vil (767px)',
						'1024' => 'Tablet (1024px)',
					],
					'default'     => '767',
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: TARJETA ===================== */
				$this->start_controls_section( 'style_card', [
					'label' => 'Tarjeta',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'card_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'default'    => [ 'top' => 16, 'right' => 16, 'bottom' => 16, 'left' => 16, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bg__card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
					'name'     => 'card_shadow',
					'selector' => '{{WRAPPER}} .giuliari-bg__card',
				] );

				$this->add_control( 'fallback_bg_color', [
					'label'     => 'Color de fondo (mientras carga la imagen)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#1f2937',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__card' => 'background-color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: OVERLAY ===================== */
				$this->start_controls_section( 'style_overlay', [
					'label'     => 'Overlay',
					'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
					'condition' => [ 'show_overlay' => 'yes' ],
				] );

				$this->add_control( 'overlay_start', [
					'label'     => 'Color inicial (abajo)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => 'rgba(0,0,0,0.85)',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__overlay' => 'background: linear-gradient(0deg, {{VALUE}} 0%, var(--giuliari-bg-overlay-end, rgba(0,0,0,0)) 100%);',
					],
				] );

				$this->add_control( 'overlay_end', [
					'label'     => 'Color final (arriba)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => 'rgba(0,0,0,0)',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg' => '--giuliari-bg-overlay-end: {{VALUE}};',
					],
				] );

				$this->add_control( 'overlay_opacity_hover', [
					'label'       => 'Oscurecer mÃ¡s al pasar el ratÃ³n',
					'type'        => \Elementor\Controls_Manager::SWITCHER,
					'label_on'    => 'SÃ­',
					'label_off'   => 'No',
					'return_value'=> 'yes',
					'default'     => 'yes',
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: CATEGORÃA ===================== */
				$this->start_controls_section( 'style_category', [
					'label'     => 'Etiqueta de categorÃ­a',
					'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
					'condition' => [ 'show_category' => 'yes' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'category_typography',
					'selector' => '{{WRAPPER}} .giuliari-bg__category',
				] );

				$this->add_control( 'category_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__category' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'category_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#6366f1',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__category' => 'background-color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: TÃTULO ===================== */
				$this->start_controls_section( 'style_title', [
					'label' => 'TÃ­tulo',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'title_typography',
					'selector' => '{{WRAPPER}} .giuliari-bg__title',
				] );

				$this->add_control( 'title_color', [
					'label'     => 'Color',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__title' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'title_color_hover', [
					'label'     => 'Color al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__card:hover .giuliari-bg__title' => 'color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: META (AUTOR, FECHA, COMENTARIOS) ===================== */
				$this->start_controls_section( 'style_meta', [
					'label' => 'Autor, fecha y comentarios',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'meta_typography',
					'selector' => '{{WRAPPER}} .giuliari-bg__meta',
				] );

				$this->add_control( 'meta_color', [
					'label'     => 'Color',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => 'rgba(255,255,255,0.75)',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__meta' => 'color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: EXTRACTO ===================== */
				$this->start_controls_section( 'style_excerpt', [
					'label'     => 'Extracto',
					'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
					'condition' => [ 'show_excerpt' => 'yes' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'excerpt_typography',
					'selector' => '{{WRAPPER}} .giuliari-bg__excerpt',
				] );

				$this->add_control( 'excerpt_color', [
					'label'     => 'Color',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => 'rgba(255,255,255,0.85)',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__excerpt' => 'color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: EFECTOS HOVER ===================== */
				$this->start_controls_section( 'style_hover', [
					'label' => 'Efectos al pasar el ratÃ³n',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_control( 'hover_zoom', [
					'label'        => 'Ampliar imagen',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'hover_lift', [
					'label'        => 'Levantar tarjeta',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'hover_duration', [
					'label'   => 'DuraciÃ³n (ms)',
					'type'    => \Elementor\Controls_Manager::SLIDER,
					'range'   => [ 'px' => [ 'min' => 100, 'max' => 1200, 'step' => 50 ] ],
					'default' => [ 'size' => 400, 'unit' => 'px' ],
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg__card, {{WRAPPER}} .giuliari-bg__image, {{WRAPPER}} .giuliari-bg__overlay' => 'transition-duration: {{SIZE}}ms;',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: FILTRO ===================== */
				$this->start_controls_section( 'style_filter', [
					'label'     => 'Filtro de categorÃ­as',
					'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
					'condition' => [ 'enable_filter' => 'yes' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'filter_typography',
					'selector' => '{{WRAPPER}} .giuliari-bg-filter__btn',
				] );

				$this->add_control( 'filter_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg-filter__btn' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'filter_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg-filter__btn' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'filter_color_active', [
					'label'     => 'Color de texto (activo)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg-filter__btn.is-active' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'filter_bg_active', [
					'label'     => 'Color de fondo (activo)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bg-filter__btn.is-active' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'filter_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bg-filter__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();
			}

			/* ---------------------------------------------------------
			 * Render
			 * ------------------------------------------------------- */

			private function print_base_assets() {
				static $printed = false;
				if ( $printed ) {
					return;
				}
				$printed = true;
				?>
				<style>
					.giuliari-bg-filter{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px}
					.giuliari-bg-filter__btn{padding:8px 18px;border:0;border-radius:999px;background:#f3f4f6;color:#111827;font-size:14px;line-height:1.2;cursor:pointer}
					.giuliari-bg-filter__btn.is-active{background:#111827;color:#fff}

					.giuliari-bg{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:160px;grid-auto-flow:dense;gap:16px;width:100%}

					.giuliari-bg__item{grid-column:span 1;grid-row:span 1}
					.giuliari-bg__item[data-size="2x1"]{grid-column:span 2;grid-row:span 1}
					.giuliari-bg__item[data-size="1x2"]{grid-column:span 1;grid-row:span 2}
					.giuliari-bg__item[data-size="2x2"]{grid-column:span 2;grid-row:span 2}
					.giuliari-bg__item.is-filtered-out{display:none}

					.giuliari-bg__card{position:relative;display:block;width:100%;height:100%;overflow:hidden;border-radius:16px;background-color:#1f2937;text-decoration:none;color:inherit}
					.giuliari-bg__image{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 400ms ease;display:block}
					.giuliari-bg__card--zoom:hover .giuliari-bg__image{transform:scale(1.08)}
					.giuliari-bg__card--lift{transition:transform 400ms ease,box-shadow 400ms ease}
					.giuliari-bg__card--lift:hover{transform:translateY(-6px)}
					.giuliari-bg__overlay{position:absolute;inset:0;pointer-events:none;transition:opacity 400ms ease;--giuliari-bg-overlay-end:rgba(0,0,0,0)}
					.giuliari-bg__card--bright-hover:hover .giuliari-bg__overlay{opacity:1.25;filter:brightness(1.15)}
					.giuliari-bg__content{position:relative;z-index:1;display:flex;flex-direction:column;justify-content:flex-end;height:100%;padding:18px;gap:6px}
					.giuliari-bg__category{align-self:flex-start;padding:4px 12px;border-radius:999px;background:#6366f1;color:#fff;font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;margin-bottom:4px}
					.giuliari-bg__title{margin:0;font-size:1.15rem;font-weight:700;line-height:1.3;color:#fff;transition:color 250ms ease}
					.giuliari-bg__item[data-size="2x2"] .giuliari-bg__title{font-size:1.5rem}
					.giuliari-bg__meta{display:flex;flex-wrap:wrap;gap:10px;font-size:.78rem;color:rgba(255,255,255,.75);align-items:center}
					.giuliari-bg__meta span{display:inline-flex;align-items:center;gap:4px}
					.giuliari-bg__excerpt{margin:4px 0 0;font-size:.88rem;line-height:1.5;color:rgba(255,255,255,.85);display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden}

					@media (max-width: 1024px){
						.giuliari-bg-stack-1024 .giuliari-bg__item{grid-column:span 1!important;grid-row:span 1!important}
					}
					@media (max-width: 767px){
						.giuliari-bg-stack-767 .giuliari-bg__item{grid-column:span 1!important;grid-row:span 1!important}
					}
				</style>
				<script>
				(function(){
					function initFilter(bar){
						if(bar._giuliariBound){return;}
						bar._giuliariBound=true;
						var grid=document.getElementById(bar.getAttribute('data-target'));
						if(!grid){return;}
						bar.addEventListener('click',function(e){
							var btn=e.target.closest('.giuliari-bg-filter__btn');
							if(!btn){return;}
							var cat=btn.getAttribute('data-filter');
							bar.querySelectorAll('.giuliari-bg-filter__btn').forEach(function(b){
								b.classList.toggle('is-active',b===btn);
							});
							grid.querySelectorAll('.giuliari-bg__item').forEach(function(item){
								if(cat==='all'){
									item.classList.remove('is-filtered-out');
									return;
								}
								var cats=(item.getAttribute('data-categories')||'').split(',');
								item.classList.toggle('is-filtered-out',cats.indexOf(cat)===-1);
							});
						});
					}
					function initAll(){
						document.querySelectorAll('.giuliari-bg-filter').forEach(initFilter);
					}
					initAll();
					if(document.readyState==='loading'){
						document.addEventListener('DOMContentLoaded',initAll);
					}
					window.addEventListener('load',initAll);
				})();
				</script>
				<?php
			}

			private function render_meta( $settings, $post_id ) {
				$parts = [];

				if ( 'yes' === $settings['show_author'] ) {
					$parts[] = '<span class="giuliari-bg__author">' . esc_html( get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ) ) . '</span>';
				}
				if ( 'yes' === $settings['show_date'] ) {
					$parts[] = '<span class="giuliari-bg__date">' . esc_html( get_the_date( '', $post_id ) ) . '</span>';
				}
				if ( 'yes' === $settings['show_comments'] ) {
					$count   = (int) get_comments_number( $post_id );
					$parts[] = '<span class="giuliari-bg__comments">' . esc_html( $count ) . ' ' . esc_html( _n( 'comentario', 'comentarios', $count, 'textdomain' ) ) . '</span>';
				}

				if ( ! $parts ) {
					return;
				}

				echo '<div class="giuliari-bg__meta">' . implode( '', $parts ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}

			protected function render() {
				$s = $this->get_settings_for_display();

				$post_type = post_type_exists( $s['post_type'] ) ? $s['post_type'] : 'post';
				$orderby   = in_array( $s['orderby'], [ 'date', 'title', 'comment_count', 'rand' ], true ) ? $s['orderby'] : 'date';
				$order     = ( 'ASC' === $s['order'] ) ? 'ASC' : 'DESC';
				$count     = max( 2, min( 24, absint( $s['posts_count'] ) ) );

				$args = [
					'post_type'           => $post_type,
					'post_status'         => 'publish',
					'posts_per_page'      => $count,
					'orderby'             => $orderby,
					'order'               => $order,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				];

				if ( ! empty( $s['categories'] ) && is_array( $s['categories'] ) ) {
					$args['category__in'] = array_map( 'absint', $s['categories'] );
				}

				$query = new \WP_Query( $args );

				if ( ! $query->have_posts() ) {
					return;
				}

				$this->print_base_assets();

				$pattern = ! empty( $s['size_pattern'] ) ? wp_list_pluck( $s['size_pattern'], 'size' ) : [ '1x1' ];
				$pattern_count = count( $pattern );

				$uid = 'giuliari-bg-' . $this->get_id();

				// Mapa de categorÃ­as presentes, para armar la barra de filtro.
				$filter_terms = [];

				echo '<div class="giuliari-bg-root">';

				if ( 'yes' === $s['enable_filter'] ) {
					// Placeholder; se rellena despuÃ©s de recorrer los posts, asÃ­ que
					// primero recolectamos categorÃ­as y luego imprimimos la barra.
					$posts_for_terms = $query->posts;
					foreach ( $posts_for_terms as $p ) {
						$terms = get_the_category( $p->ID );
						foreach ( $terms as $t ) {
							$filter_terms[ $t->term_id ] = $t->name;
						}
					}

					echo '<div class="giuliari-bg-filter" data-target="' . esc_attr( $uid ) . '">';
					echo '<button type="button" class="giuliari-bg-filter__btn is-active" data-filter="all">' . esc_html( $s['filter_all_text'] ) . '</button>';
					foreach ( $filter_terms as $term_id => $term_name ) {
						echo '<button type="button" class="giuliari-bg-filter__btn" data-filter="' . esc_attr( $term_id ) . '">' . esc_html( $term_name ) . '</button>';
					}
					echo '</div>';
				}

				$stack_class = 'giuliari-bg-stack-' . ( ! empty( $s['stack_breakpoint'] ) ? $s['stack_breakpoint'] : '767' );

				$card_classes = [ 'giuliari-bg__card' ];
				if ( 'yes' === $s['hover_zoom'] ) {
					$card_classes[] = 'giuliari-bg__card--zoom';
				}
				if ( 'yes' === $s['hover_lift'] ) {
					$card_classes[] = 'giuliari-bg__card--lift';
				}
				if ( 'yes' === $s['overlay_opacity_hover'] ) {
					$card_classes[] = 'giuliari-bg__card--bright-hover';
				}
				$card_class_str = implode( ' ', $card_classes );

				echo '<div class="giuliari-bg ' . esc_attr( $stack_class ) . '" id="' . esc_attr( $uid ) . '">';

				$i = 0;
				while ( $query->have_posts() ) {
					$query->the_post();
					$post_id = get_the_ID();

					$size = $pattern[ $i % $pattern_count ];
					$i++;

					$img_url = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'large' ) : ( ! empty( $s['fallback_image']['url'] ) ? $s['fallback_image']['url'] : '' );

					$cats     = get_the_category( $post_id );
					$cat_ids  = wp_list_pluck( $cats, 'term_id' );
					$cat_name = ! empty( $cats[0]->name ) ? $cats[0]->name : '';

					echo '<div class="giuliari-bg__item" data-size="' . esc_attr( $size ) . '" data-categories="' . esc_attr( implode( ',', $cat_ids ) ) . '">';

					echo '<a href="' . esc_url( get_permalink( $post_id ) ) . '" class="' . esc_attr( $card_class_str ) . '">';

					if ( $img_url ) {
						echo '<img class="giuliari-bg__image" src="' . esc_url( $img_url ) . '" alt="' . esc_attr( get_the_title( $post_id ) ) . '" loading="lazy">';
					}

					if ( 'yes' === $s['show_overlay'] ) {
						echo '<span class="giuliari-bg__overlay" aria-hidden="true"></span>';
					}

					echo '<div class="giuliari-bg__content">';

					if ( 'yes' === $s['show_category'] && $cat_name ) {
						echo '<span class="giuliari-bg__category">' . esc_html( $cat_name ) . '</span>';
					}

					echo '<h3 class="giuliari-bg__title">' . esc_html( get_the_title( $post_id ) ) . '</h3>';

					$this->render_meta( $s, $post_id );

					$show_excerpt_here = ( 'yes' === $s['show_excerpt'] ) && ( 'all' === $s['excerpt_min_size'] || '1x1' !== $size );
					if ( $show_excerpt_here ) {
						$words   = max( 5, absint( $s['excerpt_words'] ) );
						$excerpt = get_the_excerpt( $post_id );
						echo '<p class="giuliari-bg__excerpt">' . esc_html( wp_trim_words( wp_strip_all_tags( $excerpt ), $words ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
					}

					echo '</div>'; // .giuliari-bg__content
					echo '</a>';
					echo '</div>'; // .giuliari-bg__item
				}

				wp_reset_postdata();

				echo '</div>'; // .giuliari-bg
				echo '</div>'; // .giuliari-bg-root
			}
		}
}
