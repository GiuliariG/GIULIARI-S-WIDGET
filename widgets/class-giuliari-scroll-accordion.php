<?php
/**
 * Widget: Scroll Accordion
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Scroll_Accordion_Widget' ) ) {
		class Giuliari_Scroll_Accordion_Widget extends \Elementor\Widget_Base {

			public function get_name() {
				return 'giuliari-scroll-accordion';
			}

			public function get_title() {
				return 'AcordeÃ³n con scroll';
			}

			public function get_icon() {
				return 'eicon-accordion';
			}

			public function get_categories() {
				return [ 'giuliari-widgets' ];
			}

			public function get_keywords() {
				return [ 'acordeon', 'accordion', 'scroll', 'faq', 'preguntas', 'sticky', 'giuliari' ];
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

			/* ---------------------------------------------------------
			 * Controles
			 * ------------------------------------------------------- */

			protected function register_controls() {

				/* ===================== CONTENIDO: ORIGEN ===================== */
				$this->start_controls_section( 'section_source', [
					'label' => 'Origen del contenido',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'source', [
					'label'   => 'Origen',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'manual' => 'Manual',
						'posts'  => 'Entradas / CPT / Productos',
					],
					'default' => 'manual',
				] );

				$this->add_control( 'post_type', [
					'label'     => 'Tipo de contenido',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => $this->get_post_type_options(),
					'default'   => 'post',
					'condition' => [ 'source' => 'posts' ],
				] );

				$this->add_control( 'posts_count', [
					'label'     => 'Cantidad',
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'min'       => 2,
					'max'       => 12,
					'default'   => 4,
					'condition' => [ 'source' => 'posts' ],
				] );

				$this->add_control( 'posts_orderby', [
					'label'     => 'Ordenar por',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'date'       => 'Fecha',
						'title'      => 'TÃ­tulo',
						'menu_order' => 'Orden de menÃº',
						'rand'       => 'Aleatorio',
					],
					'default'   => 'date',
					'condition' => [ 'source' => 'posts' ],
				] );

				$this->add_control( 'posts_order', [
					'label'     => 'Orden',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'DESC' => 'Descendente',
						'ASC'  => 'Ascendente',
					],
					'default'   => 'DESC',
					'condition' => [ 'source' => 'posts' ],
				] );

				$this->add_control( 'excerpt_words', [
					'label'     => 'Palabras del extracto',
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'min'       => 5,
					'max'       => 100,
					'default'   => 25,
					'condition' => [ 'source' => 'posts' ],
				] );

				$this->add_control( 'posts_button_text', [
					'label'     => 'Texto del botÃ³n',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Leer mÃ¡s',
					'condition' => [ 'source' => 'posts' ],
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: PANELES ===================== */
				$this->start_controls_section( 'section_items', [
					'label'     => 'Paneles',
					'tab'       => \Elementor\Controls_Manager::TAB_CONTENT,
					'condition' => [ 'source' => 'manual' ],
				] );

				$items = new \Elementor\Repeater();

				$items->add_control( 'title', [
					'label'   => 'TÃ­tulo',
					'type'    => \Elementor\Controls_Manager::TEXT,
					'default' => 'TÃ­tulo del panel',
					'dynamic' => [ 'active' => true ],
				] );

				$items->add_control( 'content', [
					'label'   => 'Contenido',
					'type'    => \Elementor\Controls_Manager::WYSIWYG,
					'dynamic' => [ 'active' => true ],
				] );

				$items->add_control( 'button_text', [
					'label' => 'Texto del botÃ³n (opcional)',
					'type'  => \Elementor\Controls_Manager::TEXT,
				] );

				$items->add_control( 'link', [
					'label'   => 'Enlace del botÃ³n',
					'type'    => \Elementor\Controls_Manager::URL,
					'dynamic' => [ 'active' => true ],
				] );

				$items->add_control( 'image', [
					'label'     => 'Imagen de fondo',
					'type'      => \Elementor\Controls_Manager::MEDIA,
					'dynamic'   => [ 'active' => true ],
					'separator' => 'before',
				] );

				$items->add_control( 'bg_color', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__panel{{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'panels', [
					'label'       => 'Paneles',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $items->get_controls(),
					'default'     => [
						[
							'title'    => 'Â¿CÃ³mo funciona?',
							'content'  => '<p>Explica aquÃ­ el primer punto. El contenido aparece con una animaciÃ³n suave cuando el panel se abre.</p>',
							'bg_color' => '#1f2937',
						],
						[
							'title'    => 'Â¿QuÃ© incluye?',
							'content'  => '<p>Detalla todo lo que incluye tu producto o servicio en este segundo panel.</p>',
							'bg_color' => '#374151',
						],
						[
							'title'    => 'Â¿CuÃ¡nto tarda?',
							'content'  => '<p>Indica los plazos habituales y quÃ© factores pueden modificarlos.</p>',
							'bg_color' => '#4b5563',
						],
						[
							'title'    => 'Â¿CÃ³mo empiezo?',
							'content'  => '<p>Describe los pasos para comenzar y cÃ³mo contactar contigo.</p>',
							'bg_color' => '#111827',
						],
					],
					'title_field' => '{{{ title }}}',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: COMPORTAMIENTO ===================== */
				$this->start_controls_section( 'section_behavior', [
					'label' => 'Comportamiento',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'scroll_enabled', [
					'label'        => 'Abrir paneles con el scroll',
					'description'  => 'Si lo desactivas funciona como un acordeÃ³n normal (solo clic).',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'scroll_hint', [
					'type'            => \Elementor\Controls_Manager::RAW_HTML,
					'raw'             => 'El efecto usa <code>position: sticky</code>. Si no se queda fijo, comprueba que ningÃºn contenedor superior tenga <code>overflow</code> hidden/auto.',
					'content_classes' => 'elementor-descriptor',
					'condition'       => [ 'scroll_enabled' => 'yes' ],
				] );

				$this->add_control( 'click_enabled', [
					'label'        => 'Abrir tambiÃ©n con clic / teclado',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'show_number', [
					'label'        => 'Mostrar numeraciÃ³n',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'direction', [
					'label'     => 'DirecciÃ³n del contenido',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'ltr' => 'Izquierda a derecha (LTR)',
						'rtl' => 'Derecha a izquierda (RTL)',
					],
					'default'   => 'ltr',
					'separator' => 'before',
				] );

				$this->add_control( 'title_tag', [
					'label'   => 'Etiqueta del tÃ­tulo',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'h2'   => 'H2',
						'h3'   => 'H3',
						'h4'   => 'H4',
						'h5'   => 'H5',
						'h6'   => 'H6',
						'div'  => 'div',
						'span' => 'span',
						'p'    => 'p',
					],
					'default' => 'h3',
				] );

				$this->add_control( 'schema_faq', [
					'label'        => 'Datos estructurados FAQ (SEO)',
					'description'  => 'AÃ±ade JSON-LD FAQPage con los paneles manuales (tÃ­tulo = pregunta, contenido = respuesta). ActÃ­valo solo una vez por pÃ¡gina.',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
					'separator'    => 'before',
					'condition'    => [ 'source' => 'manual' ],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: DISEÃ‘O ===================== */
				$this->start_controls_section( 'style_layout', [
					'label' => 'DiseÃ±o y scroll',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'orientation', [
					'label'         => 'OrientaciÃ³n',
					'type'          => \Elementor\Controls_Manager::SELECT,
					'options'       => [
						'row'    => 'Horizontal',
						'column' => 'Vertical',
					],
					'default'       => 'row',
					'mobile_default' => 'column',
					'selectors'     => [
						'{{WRAPPER}} .giuliari-sa__list' => 'flex-direction: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'sticky_height', [
					'label'          => 'Altura del acordeÃ³n',
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'size_units'     => [ 'vh', 'px' ],
					'range'          => [
						'vh' => [ 'min' => 30, 'max' => 100 ],
						'px' => [ 'min' => 250, 'max' => 1200 ],
					],
					'default'        => [ 'size' => 80, 'unit' => 'vh' ],
					'mobile_default' => [ 'size' => 75, 'unit' => 'vh' ],
					'selectors'      => [
						'{{WRAPPER}} .giuliari-sa' => '--gsa-h: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'scroll_step', [
					'label'          => 'Scroll por panel',
					'description'    => 'Distancia de scroll necesaria para pasar al siguiente panel.',
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'size_units'     => [ 'vh', 'px' ],
					'range'          => [
						'vh' => [ 'min' => 20, 'max' => 150 ],
						'px' => [ 'min' => 150, 'max' => 1500 ],
					],
					'default'        => [ 'size' => 60, 'unit' => 'vh' ],
					'mobile_default' => [ 'size' => 50, 'unit' => 'vh' ],
					'selectors'      => [
						'{{WRAPPER}} .giuliari-sa' => '--gsa-step: {{SIZE}}{{UNIT}};',
					],
					'condition'      => [ 'scroll_enabled' => 'yes' ],
				] );

				$this->add_control( 'auto_header_offset', [
					'label'       => 'Detectar header fijo automÃ¡ticamente',
					'description' => 'Mide con JavaScript la altura real de tu header (fixed o sticky) y empuja el widget esa misma distancia, incluso si el header cambia de altura al hacer scroll. Recomendado.',
					'type'        => \Elementor\Controls_Manager::SWITCHER,
					'label_on'    => 'SÃ­',
					'label_off'   => 'No',
					'return_value'=> 'yes',
					'default'     => 'yes',
					'separator'   => 'before',
				] );

				$this->add_responsive_control( 'sticky_top', [
					'label'       => 'Espacio adicional',
					'description' => 'Se suma a la altura del header detectado automÃ¡ticamente. Si desactivas la detecciÃ³n automÃ¡tica, este valor se usa tal cual como Ãºnico espacio.',
					'type'        => \Elementor\Controls_Manager::SLIDER,
					'size_units'  => [ 'px' ],
					'range'       => [ 'px' => [ 'min' => 0, 'max' => 300 ] ],
					'default'     => [ 'size' => 0, 'unit' => 'px' ],
					'selectors'   => [
						'{{WRAPPER}} .giuliari-sa' => '--gsa-top: {{SIZE}}{{UNIT}}; margin-top: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'collapsed_size', [
					'label'          => 'TamaÃ±o del panel cerrado',
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'size_units'     => [ 'px' ],
					'range'          => [ 'px' => [ 'min' => 40, 'max' => 300 ] ],
					'default'        => [ 'size' => 90, 'unit' => 'px' ],
					'mobile_default' => [ 'size' => 64, 'unit' => 'px' ],
					'selectors'      => [
						'{{WRAPPER}} .giuliari-sa__panel:not(.is-active)' => 'flex-basis: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'panel_gap', [
					'label'      => 'SeparaciÃ³n entre paneles',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__list' => 'gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'transition_duration', [
					'label'      => 'DuraciÃ³n de la animaciÃ³n (ms)',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 100, 'max' => 2000, 'step' => 50 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__panel' => 'transition-duration: {{SIZE}}ms;',
					],
				] );

				$this->add_responsive_control( 'title_mode', [
					'label'                => 'TÃ­tulo del panel cerrado',
					'type'                 => \Elementor\Controls_Manager::SELECT,
					'options'              => [
						'vertical'   => 'Vertical',
						'horizontal' => 'Horizontal',
					],
					'default'              => 'vertical',
					'mobile_default'       => 'horizontal',
					'selectors_dictionary' => [
						'vertical'   => 'vertical-rl',
						'horizontal' => 'horizontal-tb',
					],
					'selectors'            => [
						'{{WRAPPER}} .giuliari-sa__panel:not(.is-active) .giuliari-sa__title' => 'writing-mode: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: PANELES ===================== */
				$this->start_controls_section( 'style_panel', [
					'label' => 'Paneles',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_control( 'panel_bg', [
					'label'     => 'Color de fondo (por defecto)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__panel' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'overlay_color', [
					'label'     => 'Capa sobre la imagen (cerrado)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__overlay' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'overlay_color_active', [
					'label'     => 'Capa sobre la imagen (abierto)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__panel.is-active .giuliari-sa__overlay' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'panel_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'panel_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
					'name'     => 'panel_border',
					'selector' => '{{WRAPPER}} .giuliari-sa__panel',
				] );

				$this->add_control( 'panel_valign', [
					'label'     => 'PosiciÃ³n vertical del contenido',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'flex-start' => 'Arriba',
						'center'     => 'Centro',
						'flex-end'   => 'Abajo',
					],
					'default'   => 'flex-end',
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__panel' => 'justify-content: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'panel_align', [
					'label'     => 'AlineaciÃ³n del texto',
					'type'      => \Elementor\Controls_Manager::CHOOSE,
					'options'   => [
						'start'  => [ 'title' => 'Inicio', 'icon' => 'eicon-text-align-left' ],
						'center' => [ 'title' => 'Centro', 'icon' => 'eicon-text-align-center' ],
						'end'    => [ 'title' => 'Final', 'icon' => 'eicon-text-align-right' ],
					],
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__panel' => 'text-align: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: TÃTULO Y NÃšMERO ===================== */
				$this->start_controls_section( 'style_title', [
					'label' => 'TÃ­tulo y numeraciÃ³n',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'title_typography',
					'selector' => '{{WRAPPER}} .giuliari-sa__title',
				] );

				$this->add_control( 'title_color', [
					'label'     => 'Color del tÃ­tulo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__title' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'title_color_active', [
					'label'     => 'Color del tÃ­tulo (abierto)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__panel.is-active .giuliari-sa__title' => 'color: {{VALUE}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'      => 'number_typography',
					'label'     => 'TipografÃ­a de la numeraciÃ³n',
					'selector'  => '{{WRAPPER}} .giuliari-sa__num',
					'condition' => [ 'show_number' => 'yes' ],
				] );

				$this->add_control( 'number_color', [
					'label'     => 'Color de la numeraciÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__num' => 'color: {{VALUE}};',
					],
					'condition' => [ 'show_number' => 'yes' ],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: CONTENIDO ===================== */
				$this->start_controls_section( 'style_content', [
					'label' => 'Contenido',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'content_typography',
					'selector' => '{{WRAPPER}} .giuliari-sa__content',
				] );

				$this->add_control( 'content_color', [
					'label'     => 'Color',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__content' => 'color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'content_max_width', [
					'label'      => 'Ancho mÃ¡ximo del contenido',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%' ],
					'range'      => [
						'px' => [ 'min' => 200, 'max' => 900 ],
						'%'  => [ 'min' => 20, 'max' => 100 ],
					],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__content' => 'max-width: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: BOTÃ“N ===================== */
				$this->start_controls_section( 'style_button', [
					'label' => 'BotÃ³n',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'btn_typography',
					'selector' => '{{WRAPPER}} .giuliari-sa__btn',
				] );

				$this->add_control( 'btn_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__btn' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'btn_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__btn' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'btn_color_hover', [
					'label'     => 'Color de texto (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__btn:hover' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'btn_bg_hover', [
					'label'     => 'Color de fondo (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sa__btn:hover' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'btn_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'btn_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-sa__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					.giuliari-sa{--gsa-n:3;--gsa-h:80vh;--gsa-step:60vh;--gsa-top:0px;position:relative;width:100%}
					.giuliari-sa[data-scroll="yes"]{height:calc(var(--gsa-h) + (var(--gsa-n) - 1) * var(--gsa-step))}
					.giuliari-sa__sticky{height:var(--gsa-h)}
					.giuliari-sa[data-scroll="yes"] .giuliari-sa__sticky{position:sticky;top:var(--gsa-top)}
					.giuliari-sa__list{display:flex;flex-direction:row;gap:12px;height:100%}
					.giuliari-sa__panel{position:relative;display:flex;flex-direction:column;justify-content:flex-end;flex:0 0 90px;min-width:0;min-height:0;box-sizing:border-box;overflow:hidden;padding:24px;background-color:#1f2937;background-size:cover;background-position:center;color:#fff;border-radius:12px;cursor:pointer;transition:flex .6s cubic-bezier(.4,0,.2,1)}
					.giuliari-sa__panel.is-active{flex:1 1 0px;cursor:default}
					.giuliari-sa__overlay{position:absolute;top:0;right:0;bottom:0;left:0;background-color:rgba(0,0,0,.35);pointer-events:none;transition:background-color .4s ease}
					.giuliari-sa__label{position:relative;z-index:1;display:flex;flex-direction:column;align-items:flex-start;gap:8px;outline-offset:4px}
					.giuliari-sa__num{font-size:.9rem;font-weight:600;opacity:.85}
					.giuliari-sa__title{margin:0;font-size:1.4rem;line-height:1.2;color:inherit;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
					.giuliari-sa__panel:not(.is-active) .giuliari-sa__title{writing-mode:vertical-rl}
					.giuliari-sa__panel.is-active .giuliari-sa__title{white-space:normal;min-width:min(240px,100%);overflow:visible}
					.giuliari-sa__body{position:relative;z-index:1;min-width:min(280px,100%);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transform:translateY(14px);transition:opacity .35s ease,transform .35s ease,visibility 0s linear .35s,max-height 0s linear .35s}
					.giuliari-sa__panel.is-active .giuliari-sa__body{max-height:2000px;opacity:1;visibility:visible;transform:none;transition:opacity .5s ease .25s,transform .5s ease .25s,visibility 0s,max-height 0s}
					.giuliari-sa__content{margin-top:12px;font-size:1rem;line-height:1.6}
					.giuliari-sa__content>*:first-child{margin-top:0}
					.giuliari-sa__content>*:last-child{margin-bottom:0}
					.giuliari-sa__btn{display:inline-block;margin-top:16px;padding:10px 20px;background:#fff;color:#111827;border-radius:999px;text-decoration:none;font-weight:600;line-height:1.2;transition:background-color .25s ease,color .25s ease}
					@media (prefers-reduced-motion:reduce){.giuliari-sa__panel,.giuliari-sa__body,.giuliari-sa__overlay{transition:none!important}}
				</style>
				<script>
				(function(){
					function findStickyHeader(){
						var selectors=['[data-elementor-type="header"]','header','#masthead','.site-header','.elementor-location-header'];
						for(var s=0;s<selectors.length;s++){
							var list=document.querySelectorAll(selectors[s]);
							for(var i=0;i<list.length;i++){
								var el=list[i];
								var rect=el.getBoundingClientRect();
								if(rect.height<=0){continue;}
								var pos=window.getComputedStyle(el).position;
								if((pos==='fixed'||pos==='sticky')&&rect.top<=1){
									return el;
								}
							}
						}
						return null;
					}

					function updateHeaderOffset(root){
						if(root.getAttribute('data-auto-header')!=='yes'){return;}
						// Quitamos nuestro propio valor inline para leer el que viene de Elementor (el slider
						// manual "Espacio adicional"), incluido el valor correcto para el breakpoint actual.
						root.style.removeProperty('--gsa-top');
						var baseExtra=parseFloat(window.getComputedStyle(root).getPropertyValue('--gsa-top'))||0;
						var header=findStickyHeader();
						var headerHeight=header?header.getBoundingClientRect().height:0;
						var total=headerHeight+baseExtra;
						root.style.setProperty('--gsa-top',total+'px');
						root.style.marginTop=total+'px';
					}

					function updateAllHeaderOffsets(){
						document.querySelectorAll('.giuliari-sa').forEach(function(root){
							updateHeaderOffset(root);
						});
					}

					function setActive(root,idx){
						var panels=root.querySelectorAll('.giuliari-sa__panel');
						for(var i=0;i<panels.length;i++){
							var on=(i===idx);
							panels[i].classList.toggle('is-active',on);
							var l=panels[i].querySelector('.giuliari-sa__label');
							if(l){l.setAttribute('aria-expanded',on?'true':'false');}
						}
					}

					function panelIndex(panel){
						return Array.prototype.indexOf.call(panel.parentNode.children,panel);
					}

					function update(){
						var roots=document.querySelectorAll('.giuliari-sa[data-scroll="yes"]');
						for(var r=0;r<roots.length;r++){
							var root=roots[r];
							var sticky=root.querySelector('.giuliari-sa__sticky');
							var n=root.querySelectorAll('.giuliari-sa__panel').length;
							if(!sticky||n<2){continue;}
							var total=root.offsetHeight-sticky.offsetHeight;
							if(total<=0){continue;}
							var top=parseFloat(window.getComputedStyle(sticky).top)||0;
							var progress=(top-root.getBoundingClientRect().top)/total;
							progress=Math.max(0,Math.min(1,progress));
							var idx=Math.min(n-1,Math.floor(progress*n));
							if(root._gsaLast!==idx){
								root._gsaLast=idx;
								setActive(root,idx);
							}
						}
					}

					var ticking=false;
					function onScroll(){
						if(ticking){return;}
						ticking=true;
						window.requestAnimationFrame(function(){
							ticking=false;
							update();
							updateAllHeaderOffsets();
						});
					}

					window.addEventListener('scroll',onScroll,{passive:true});
					window.addEventListener('resize',onScroll);
					window.addEventListener('load',function(){update();updateAllHeaderOffsets();});
					document.addEventListener('DOMContentLoaded',function(){update();updateAllHeaderOffsets();});

					// Primera pasada inmediata (no espera a un evento de scroll/resize/load).
					update();
					updateAllHeaderOffsets();
					// PequeÃ±o reintento por si el header tarda en pintarse (fuentes web, imÃ¡genes del logo, etc.).
					setTimeout(updateAllHeaderOffsets,400);
					setTimeout(updateAllHeaderOffsets,1200);

					document.addEventListener('click',function(e){
						var t=e.target;
						if(!t.closest){return;}
						var panel=t.closest('.giuliari-sa__panel');
						if(!panel||t.closest('a')){return;}
						var root=panel.closest('.giuliari-sa');
						if(!root||root.getAttribute('data-click')!=='yes'){return;}
						setActive(root,panelIndex(panel));
					});

					document.addEventListener('keydown',function(e){
						if(e.key!=='Enter'&&e.key!==' '){return;}
						var t=e.target;
						if(!t.classList||!t.classList.contains('giuliari-sa__label')){return;}
						var panel=t.closest('.giuliari-sa__panel');
						var root=panel&&panel.closest('.giuliari-sa');
						if(!root||root.getAttribute('data-click')!=='yes'){return;}
						e.preventDefault();
						setActive(root,panelIndex(panel));
					});

					window.giuliariSA={update:update,updateHeaderOffsets:updateAllHeaderOffsets};
				})();
				</script>
				<?php
			}

			/**
			 * Devuelve la lista normalizada de paneles segÃºn el origen elegido.
			 */
			private function get_panels( $s ) {
				$panels = [];

				if ( 'posts' === $s['source'] ) {
					$post_type = post_type_exists( $s['post_type'] ) ? $s['post_type'] : 'post';
					$orderby   = in_array( $s['posts_orderby'], [ 'date', 'title', 'menu_order', 'rand' ], true ) ? $s['posts_orderby'] : 'date';
					$order     = ( 'ASC' === $s['posts_order'] ) ? 'ASC' : 'DESC';
					$words     = max( 5, absint( $s['excerpt_words'] ) );

					$posts = get_posts( [
						'post_type'           => $post_type,
						'post_status'         => 'publish',
						'posts_per_page'      => max( 2, min( 12, absint( $s['posts_count'] ) ) ),
						'orderby'             => $orderby,
						'order'               => $order,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					] );

					foreach ( $posts as $p ) {
						$raw     = ! empty( $p->post_excerpt ) ? $p->post_excerpt : strip_shortcodes( $p->post_content );
						$panels[] = [
							'id'          => 'p' . $p->ID,
							'title'       => get_the_title( $p ),
							'content'     => '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( $raw ), $words ) ) . '</p>',
							'image'       => get_the_post_thumbnail_url( $p, 'large' ),
							'button_text' => $s['posts_button_text'],
							'link_url'    => get_permalink( $p ),
							'link_attrs'  => '',
						];
					}

					return $panels;
				}

				$items = ! empty( $s['panels'] ) ? $s['panels'] : [];
				foreach ( $items as $item ) {
					$link_attrs = '';
					$link_url   = '';
					if ( ! empty( $item['link']['url'] ) ) {
						$key = 'sa_link_' . $item['_id'];
						$this->add_link_attributes( $key, $item['link'] );
						$link_attrs = $this->get_render_attribute_string( $key );
						$link_url   = $item['link']['url'];
					}

					$panels[] = [
						'id'          => 'm' . $item['_id'],
						'class'       => 'elementor-repeater-item-' . $item['_id'],
						'title'       => $item['title'],
						'content'     => $this->parse_text_editor( $item['content'] ),
						'image'       => ! empty( $item['image']['url'] ) ? $item['image']['url'] : '',
						'button_text' => $item['button_text'],
						'link_url'    => $link_url,
						'link_attrs'  => $link_attrs,
					];
				}

				return $panels;
			}

			private function render_faq_schema( $panels ) {
				$entities = [];
				foreach ( $panels as $p ) {
					$q = trim( wp_strip_all_tags( $p['title'] ) );
					$a = trim( wp_strip_all_tags( $p['content'] ) );
					if ( '' === $q || '' === $a ) {
						continue;
					}
					$entities[] = [
						'@type'          => 'Question',
						'name'           => $q,
						'acceptedAnswer' => [
							'@type' => 'Answer',
							'text'  => $a,
						],
					];
				}

				if ( ! $entities ) {
					return;
				}

				$data = [
					'@context'   => 'https://schema.org',
					'@type'      => 'FAQPage',
					'mainEntity' => $entities,
				];

				echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}

			protected function render() {
				$s      = $this->get_settings_for_display();
				$panels = $this->get_panels( $s );

				if ( ! $panels ) {
					return;
				}

				$this->print_base_assets();

				$n           = count( $panels );
				$scroll      = ( 'yes' === $s['scroll_enabled'] ) ? 'yes' : 'no';
				$click       = ( 'yes' === $s['click_enabled'] ) ? 'yes' : 'no';
				$dir         = ( ! empty( $s['direction'] ) && 'rtl' === $s['direction'] ) ? 'rtl' : 'ltr';
				$tag         = tag_escape( \Elementor\Utils::validate_html_tag( $s['title_tag'] ) );
				$uid         = 'gsa-' . $this->get_id();
				$auto_header = ( 'yes' === ( $s['auto_header_offset'] ?? 'yes' ) ) ? 'yes' : 'no';

				echo '<div class="giuliari-sa" dir="' . esc_attr( $dir ) . '" data-scroll="' . esc_attr( $scroll ) . '" data-click="' . esc_attr( $click ) . '" data-auto-header="' . esc_attr( $auto_header ) . '" style="--gsa-n:' . (int) $n . '">';
				echo '<div class="giuliari-sa__sticky"><div class="giuliari-sa__list">';

				foreach ( $panels as $i => $p ) {
					$active  = ( 0 === $i );
					$classes = 'giuliari-sa__panel' . ( $active ? ' is-active' : '' ) . ( ! empty( $p['class'] ) ? ' ' . $p['class'] : '' );
					$style   = '';
					if ( ! empty( $p['image'] ) ) {
						$safe  = str_replace( [ '(', ')' ], [ '%28', '%29' ], esc_url( $p['image'] ) );
						$style = ' style="background-image:url(' . $safe . ')"';
					}
					$body_id = $uid . '-' . $p['id'];

					echo '<div class="' . esc_attr( $classes ) . '"' . $style . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '<span class="giuliari-sa__overlay" aria-hidden="true"></span>';

					echo '<div class="giuliari-sa__label" role="button" tabindex="0" aria-expanded="' . ( $active ? 'true' : 'false' ) . '" aria-controls="' . esc_attr( $body_id ) . '">';
					if ( 'yes' === $s['show_number'] ) {
						echo '<span class="giuliari-sa__num">' . esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ) . '</span>';
					}
					echo '<' . $tag . ' class="giuliari-sa__title">' . esc_html( $p['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '</div>';

					echo '<div class="giuliari-sa__body" id="' . esc_attr( $body_id ) . '">';
					if ( '' !== trim( wp_strip_all_tags( $p['content'] ) ) ) {
						echo '<div class="giuliari-sa__content">' . $p['content'] . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
					}
					if ( ! empty( $p['button_text'] ) && ! empty( $p['link_url'] ) ) {
						if ( ! empty( $p['link_attrs'] ) ) {
							echo '<a class="giuliari-sa__btn" ' . $p['link_attrs'] . '>' . esc_html( $p['button_text'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
						} else {
							echo '<a class="giuliari-sa__btn" href="' . esc_url( $p['link_url'] ) . '">' . esc_html( $p['button_text'] ) . '</a>';
						}
					}
					echo '</div>';

					echo '</div>';
				}

				echo '</div></div></div>';

				if ( 'manual' === $s['source'] && 'yes' === $s['schema_faq'] ) {
					$this->render_faq_schema( $panels );
				}
			}
		}
}
