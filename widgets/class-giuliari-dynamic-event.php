<?php
/**
 * Widget: Dynamic Event List
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Dynamic_Event_Widget' ) ) {
	class Giuliari_Dynamic_Event_Widget extends \Elementor\Widget_Base {

		public function get_name() {
			return 'giuliari_dynamic_event_list';
		}

		public function get_title() {
			return esc_html__( 'Dynamic Event List', 'textdomain' );
		}

		public function get_icon() {
			return 'eicon-post-list';
		}

		public function get_categories() {
			return [ 'giuliari-widgets' ];
		}

		// Helper para obtener los Post Types disponibles
		private function get_public_post_types() {
			$post_types = get_post_types( [ 'public' => true ], 'objects' );
			$options = [];
			foreach ( $post_types as $post_type ) {
				$options[ $post_type->name ] = $post_type->labels->name;
			}
			return $options;
		}

		protected function register_controls() {

			// ==========================================
			// SECCIÃ“N: DATA SOURCE (TIPO DE ORIGEN)
			// ==========================================
			$this->start_controls_section(
				'section_data_source',
				[
					'label' => esc_html__( 'Data Source', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);

			$this->add_control(
				'data_source',
				[
					'label' => esc_html__( 'Choose Source', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'dynamic',
					'options' => [
						'dynamic' => esc_html__( 'Dynamic (Post Types/ACF)', 'textdomain' ),
						'manual'  => esc_html__( 'Manual (Custom Items)', 'textdomain' ),
					],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ITEMS MANUALES (REPEATER)
			// ==========================================
			$this->start_controls_section(
				'section_manual_items',
				[
					'label' => esc_html__( 'Manual Events', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					'condition' => [
						'data_source' => 'manual', // Solo visible si Source es "Manual"
					],
				]
			);

			$repeater = new \Elementor\Repeater();
			
			$repeater->add_control( 'm_title', [ 'label' => esc_html__( 'Event Title', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'vs. Opponent' ] );
			$repeater->add_control( 'm_type', [ 'label' => esc_html__( 'Event Type (Home/Away)', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'HOME' ] );
			$repeater->add_control( 'm_month', [ 'label' => esc_html__( 'Month', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'SEP' ] );
			$repeater->add_control( 'm_day', [ 'label' => esc_html__( 'Day', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '26' ] );
			$repeater->add_control( 'm_time', [ 'label' => esc_html__( 'Time', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '3:00 PM - 5:00 PM' ] );
			$repeater->add_control( 'm_location', [ 'label' => esc_html__( 'Location', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Stadium Name' ] );
			$repeater->add_control( 'm_image', [ 'label' => esc_html__( 'Logo / Image', 'textdomain' ), 'type' => \Elementor\Controls_Manager::MEDIA ] );
			$repeater->add_control( 'm_link', [ 'label' => esc_html__( 'Ticket Link', 'textdomain' ), 'type' => \Elementor\Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'placeholder' => 'https://tu-sitio.com' ] );
			$repeater->add_control( 'm_description', [ 'label' => esc_html__( 'Short Description (Optional)', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'dynamic' => [ 'active' => true ], 'rows' => 2, 'placeholder' => esc_html__( 'A short line describing the event', 'textdomain' ) ] );
			$repeater->add_control( 'm_button_text', [ 'label' => esc_html__( 'Button Text (Optional)', 'textdomain' ), 'type' => \Elementor\Controls_Manager::TEXT, 'dynamic' => [ 'active' => true ], 'placeholder' => esc_html__( 'Use default text', 'textdomain' ) ] );
			$repeater->add_control( 'm_bg_color', [ 'label' => esc_html__( 'Custom Card Color', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR ] );

			$this->add_control(
				'manual_events',
				[
					'label' => esc_html__( 'Events List', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'title_field' => '{{{ m_title }}}',
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: QUERY (CONSULTA DE DATOS)
			// ==========================================
			$this->start_controls_section(
				'section_query',
				[
					'label' => esc_html__( 'Query (Data Source)', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					'condition' => [
						'data_source' => 'dynamic', // Solo visible si Source es "Dynamic"
					],
				]
			);

			$this->add_control(
				'order',
				[
					'label' => esc_html__( 'Order', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'DESC',
					'options' => [
						'ASC' => esc_html__( 'Ascending', 'textdomain' ),
						'DESC' => esc_html__( 'Descending', 'textdomain' ),
					],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: MAPEO DE CUSTOM FIELDS (ACF)
			// ==========================================
			$this->start_controls_section(
				'section_mapping',
				[
					'label' => esc_html__( 'Custom Fields Mapping', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
					'description' => esc_html__( 'Enter the ACF or Custom Field "Meta Keys" (e.g., event_date) to pull data dynamically.', 'textdomain' ),
					'condition' => [
						'data_source' => 'dynamic',
					],
				]
			);

			$this->add_control(
				'meta_month',
				[
					'label' => esc_html__( 'Month Meta Key', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_month',
					'placeholder' => 'event_month',
				]
			);

			$this->add_control(
				'meta_day',
				[
					'label' => esc_html__( 'Day Meta Key', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_day',
					'placeholder' => 'event_day',
				]
			);

			$this->add_control(
				'meta_time',
				[
					'label' => esc_html__( 'Time Meta Key', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_time',
					'placeholder' => 'event_time',
				]
			);

			$this->add_control(
				'meta_location',
				[
					'label' => esc_html__( 'Location Meta Key', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_location',
				]
			);

			$this->add_control(
				'meta_type',
				[
					'label' => esc_html__( 'Event Type (Home/Away) Key', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_type',
				]
			);

			$this->add_control(
				'meta_bg_color',
				[
					'label' => esc_html__( 'Custom Bg Color Key (Optional)', 'textdomain' ),
					'description' => esc_html__( 'Field returning a HEX color code.', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_color',
				]
			);

			$this->add_control(
				'meta_link',
				[
					'label' => esc_html__( 'Button Link Meta Key (Optional)', 'textdomain' ),
					'description' => esc_html__( 'Leave empty to use the post permalink. If this field has a value (e.g. a custom URL), it will be used instead.', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => '',
					'placeholder' => 'event_link',
					'separator' => 'before',
				]
			);

			$this->add_control(
				'meta_button_text',
				[
					'label' => esc_html__( 'Button Text Meta Key (Optional)', 'textdomain' ),
					'description' => esc_html__( 'Leave empty to use the Default Button Text below.', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => '',
					'placeholder' => 'event_button_text',
				]
			);

			$this->add_control(
				'description_source',
				[
					'label' => esc_html__( 'Short Description Source', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'none',
					'separator' => 'before',
					'options' => [
						'none'    => esc_html__( 'None (hide description)', 'textdomain' ),
						'meta'    => esc_html__( 'Custom Field', 'textdomain' ),
						'excerpt' => esc_html__( 'Post Excerpt', 'textdomain' ),
					],
				]
			);

			$this->add_control(
				'meta_description',
				[
					'label' => esc_html__( 'Description Meta Key', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => 'event_description',
					'placeholder' => 'event_description',
					'condition' => [ 'description_source' => 'meta' ],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: AJUSTES GLOBALES
			// ==========================================
			$this->start_controls_section(
				'section_global_settings',
				[
					'label' => esc_html__( 'Layout Defaults', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);

			$this->add_control(
				'default_button_text',
				[
					'label' => esc_html__( 'Default Button Text', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::TEXT,
					'default' => esc_html__( 'Get Tickets', 'textdomain' ),
				]
			);

			$this->add_control(
				'fallback_image',
				[
					'label' => esc_html__( 'Fallback Logo/Image', 'textdomain' ),
					'description' => esc_html__( 'Shown if the post has no Featured Image.', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ANIMACIÃ“N DE ENTRADA
			// ==========================================
			$this->start_controls_section(
				'section_entrance_animation',
				[
					'label' => esc_html__( 'Entrance Animation', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);

			$this->add_control(
				'animate_enable',
				[
					'label' => esc_html__( 'Animate Cards on Scroll', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SWITCHER,
					'label_on' => esc_html__( 'Yes', 'textdomain' ),
					'label_off' => esc_html__( 'No', 'textdomain' ),
					'return_value' => 'yes',
					'default' => 'yes',
				]
			);

			$this->add_control(
				'animate_type',
				[
					'label' => esc_html__( 'Animation Type', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'default' => 'fade-up',
					'options' => [
						'fade-up'    => esc_html__( 'Fade Up', 'textdomain' ),
						'fade'       => esc_html__( 'Fade Only', 'textdomain' ),
						'slide-left' => esc_html__( 'Slide from Left', 'textdomain' ),
						'slide-right'=> esc_html__( 'Slide from Right', 'textdomain' ),
						'zoom'       => esc_html__( 'Zoom In', 'textdomain' ),
					],
					'condition' => [ 'animate_enable' => 'yes' ],
				]
			);

			$this->add_control(
				'animate_duration',
				[
					'label' => esc_html__( 'Duration (ms)', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 100,
					'max' => 3000,
					'step' => 50,
					'default' => 600,
					'condition' => [ 'animate_enable' => 'yes' ],
				]
			);

			$this->add_control(
				'animate_stagger',
				[
					'label' => esc_html__( 'Delay Between Cards (ms)', 'textdomain' ),
					'description' => esc_html__( 'Each card appears this many milliseconds after the previous one.', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 0,
					'max' => 1000,
					'step' => 25,
					'default' => 150,
					'condition' => [ 'animate_enable' => 'yes' ],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ESTILOS -> CARD (CONTENEDOR)
			// ==========================================
			$this->start_controls_section(
				'style_card_section',
				[
					'label' => esc_html__( 'Card Settings', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'list_gap',
				[
					'label' => esc_html__( 'Space Between Cards', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', 'em', 'rem' ],
					'range' => [
						'px' => [ 'min' => 0, 'max' => 100 ],
					],
					'default' => [ 'unit' => 'px', 'size' => 15 ],
					'selectors' => [
						'{{WRAPPER}} .g-event-list' => 'gap: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'card_padding',
				[
					'label' => esc_html__( 'Card Padding', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'rem' ],
					'selectors' => [
						'{{WRAPPER}} .g-event-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'global_card_bg',
				[
					'label' => esc_html__( 'Global Background Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .g-event-card' => 'background-color: {{VALUE}}',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'card_border',
					'selector' => '{{WRAPPER}} .g-event-card',
				]
			);

			$this->add_control(
				'card_border_radius',
				[
					'label' => esc_html__( 'Border Radius', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em' ],
					'selectors' => [
						'{{WRAPPER}} .g-event-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name' => 'card_box_shadow',
					'selector' => '{{WRAPPER}} .g-event-card',
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ESTILOS -> FECHA (MES / DÃA)
			// ==========================================
			$this->start_controls_section(
				'style_date_section',
				[
					'label' => esc_html__( 'Date Styles', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control( 'heading_month_style', [ 'label' => esc_html__( 'Month', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING ] );
			$this->add_control(
				'month_color',
				[
					'label' => esc_html__( 'Month Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-month' => 'color: {{VALUE}}' ],
				]
			);
			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'month_typography', 'selector' => '{{WRAPPER}} .g-event-month' ] );

			$this->add_control( 'heading_day_style', [ 'label' => esc_html__( 'Day', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
			$this->add_control(
				'day_color',
				[
					'label' => esc_html__( 'Day Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-day' => 'color: {{VALUE}}' ],
				]
			);
			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'day_typography', 'selector' => '{{WRAPPER}} .g-event-day' ] );

			$this->add_control( 'heading_date_box', [ 'label' => esc_html__( 'Date Container', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
			$this->add_control(
				'date_box_bg',
				[
					'label' => esc_html__( 'Background Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-date' => 'background-color: {{VALUE}}' ],
				]
			);
			$this->add_control(
				'date_padding',
				[
					'label' => esc_html__( 'Padding', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-date' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'date_radius',
				[
					'label' => esc_html__( 'Border Radius', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-date' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ESTILOS -> LOGOTIPO
			// ==========================================
			$this->start_controls_section(
				'style_logo_section',
				[
					'label' => esc_html__( 'Logo / Image', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_responsive_control(
				'logo_size',
				[
					'label' => esc_html__( 'Size', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'range' => [ 'px' => [ 'min' => 20, 'max' => 150 ] ],
					'selectors' => [
						'{{WRAPPER}} .g-event-logo' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'logo_bg',
				[
					'label' => esc_html__( 'Background Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-logo' => 'background-color: {{VALUE}}' ],
				]
			);

			$this->add_control(
				'logo_padding',
				[
					'label' => esc_html__( 'Padding', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-logo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);

			$this->add_control(
				'logo_radius',
				[
					'label' => esc_html__( 'Border Radius', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-logo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);
			
			$this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [ 'name' => 'logo_shadow', 'selector' => '{{WRAPPER}} .g-event-logo' ] );

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ESTILOS -> CONTENIDO (TIPO, TÃTULO, META)
			// ==========================================
			$this->start_controls_section(
				'style_content_section',
				[
					'label' => esc_html__( 'Content Typography', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			// TÃ­tulo
			$this->add_control( 'heading_title_style', [ 'label' => esc_html__( 'Event Title', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING ] );
			$this->add_control(
				'title_color',
				[
					'label' => esc_html__( 'Title Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-title' => 'color: {{VALUE}}' ],
				]
			);
			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .g-event-title' ] );

			// Short Description
			$this->add_control( 'heading_description_style', [ 'label' => esc_html__( 'Short Description', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
			$this->add_control(
				'description_color',
				[
					'label' => esc_html__( 'Text Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-description' => 'color: {{VALUE}}' ],
				]
			);
			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'description_typography', 'selector' => '{{WRAPPER}} .g-event-description' ] );
			$this->add_control(
				'description_spacing',
				[
					'label' => esc_html__( 'Spacing (Top)', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', 'em' ],
					'range' => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
					'selectors' => [ '{{WRAPPER}} .g-event-description' => 'margin-top: {{SIZE}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'description_max_lines',
				[
					'label' => esc_html__( 'Max Lines (0 = unlimited)', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::NUMBER,
					'min' => 0,
					'max' => 10,
					'default' => 0,
					'selectors' => [
						'{{WRAPPER}} .g-event-description[data-clamp="1"]' => 'display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; -webkit-line-clamp: {{VALUE}};',
					],
				]
			);

			// Event Type (Home/Away)
			$this->add_control( 'heading_type_style', [ 'label' => esc_html__( 'Event Type (Home/Away)', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
			$this->add_control(
				'type_color',
				[
					'label' => esc_html__( 'Text Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-type' => 'color: {{VALUE}}' ],
				]
			);
			$this->add_control(
				'type_bg',
				[
					'label' => esc_html__( 'Background Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-type' => 'background-color: {{VALUE}}' ],
				]
			);
			$this->add_control(
				'type_radius',
				[
					'label' => esc_html__( 'Border Radius', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-type' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'type_padding',
				[
					'label' => esc_html__( 'Padding', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-type' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);
			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'type_typography', 'selector' => '{{WRAPPER}} .g-event-type' ] );

			// Meta (Lugar y Hora)
			$this->add_control( 'heading_meta_style', [ 'label' => esc_html__( 'Time & Location (Meta)', 'textdomain' ), 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ] );
			$this->add_control(
				'meta_color',
				[
					'label' => esc_html__( 'Text Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-meta' => 'color: {{VALUE}}' ],
				]
			);
			$this->add_control(
				'meta_icon_color',
				[
					'label' => esc_html__( 'Icon Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-meta svg' => 'stroke: {{VALUE}}' ],
				]
			);
			$this->add_control(
				'meta_bg_color',
				[
					'label' => esc_html__( 'Background Color', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [ '{{WRAPPER}} .g-event-time, {{WRAPPER}} .g-event-location' => 'background-color: {{VALUE}}' ],
				]
			);
			$this->add_control(
				'meta_radius',
				[
					'label' => esc_html__( 'Border Radius', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-time, {{WRAPPER}} .g-event-location' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'meta_padding',
				[
					'label' => esc_html__( 'Padding', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'selectors' => [ '{{WRAPPER}} .g-event-time, {{WRAPPER}} .g-event-location' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);
			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'meta_typography', 'selector' => '{{WRAPPER}} .g-event-meta' ] );

			$this->end_controls_section();

			// ==========================================
			// SECCIÃ“N: ESTILOS -> BOTÃ“N
			// ==========================================
			$this->start_controls_section(
				'style_button_section',
				[
					'label' => esc_html__( 'Button', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [ 'name' => 'btn_typography', 'selector' => '{{WRAPPER}} .g-event-btn' ] );

			$this->start_controls_tabs( 'button_tabs' );
				$this->start_controls_tab( 'button_normal_tab', [ 'label' => esc_html__( 'Normal', 'textdomain' ) ] );
					$this->add_control( 'btn_bg', [ 'label' => esc_html__( 'Background', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .g-event-btn' => 'background-color: {{VALUE}}' ] ] );
					$this->add_control( 'btn_color', [ 'label' => esc_html__( 'Text Color', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .g-event-btn' => 'color: {{VALUE}}' ] ] );
				$this->end_controls_tab();

				$this->start_controls_tab( 'button_hover_tab', [ 'label' => esc_html__( 'Hover', 'textdomain' ) ] );
					$this->add_control( 'btn_bg_hover', [ 'label' => esc_html__( 'Background', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .g-event-btn:hover' => 'background-color: {{VALUE}}' ] ] );
					$this->add_control( 'btn_color_hover', [ 'label' => esc_html__( 'Text Color', 'textdomain' ), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .g-event-btn:hover' => 'color: {{VALUE}}' ] ] );
				$this->end_controls_tab();
			$this->end_controls_tabs();

			$this->add_control(
				'btn_border_radius',
				[
					'label' => esc_html__( 'Border Radius', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em' ],
					'selectors' => [ '{{WRAPPER}} .g-event-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
					'separator' => 'before',
				]
			);
			
			$this->add_control(
				'btn_padding',
				[
					'label' => esc_html__( 'Padding', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em' ],
					'selectors' => [ '{{WRAPPER}} .g-event-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				]
			);

			$this->end_controls_section();
		}

		// ==========================================
		// RENDER: HTML + PHP QUERY LOOP
		// ==========================================
		protected function render() {
			$settings = $this->get_settings_for_display();
			$source = $settings['data_source'] ?? 'dynamic';
			
			// Unificaremos los datos (ya sean de ACF o del Repeater manual) en este arreglo
			$events_data = [];

			if ( 'manual' === $source ) {
				// 1A. MODO MANUAL: Extraer datos del repetidor
				if ( ! empty( $settings['manual_events'] ) ) {
					foreach ( $settings['manual_events'] as $item ) {
						$events_data[] = [
							'title'       => $item['m_title'],
							'permalink'   => ! empty( $item['m_link']['url'] ) ? $item['m_link']['url'] : '#',
							'link_attrs'  => $item['m_link'],
							'button_text' => ! empty( $item['m_button_text'] ) ? $item['m_button_text'] : $settings['default_button_text'],
							'image_url'   => ! empty( $item['m_image']['url'] ) ? $item['m_image']['url'] : ( $settings['fallback_image']['url'] ?? '' ),
							'c_month'     => $item['m_month'],
							'c_day'       => $item['m_day'],
							'c_time'      => $item['m_time'],
							'c_location'  => $item['m_location'],
							'c_type'      => $item['m_type'],
							'c_bg_color'  => $item['m_bg_color'],
						'description' => isset( $item['m_description'] ) ? $item['m_description'] : '',
						];
					}
				}
			} else {
				// 1B. MODO DINÃMICO: Configurar y ejecutar WP_Query
				$args = [
					'post_type'      => $settings['post_type'],
					'posts_per_page' => $settings['posts_per_page'],
					'orderby'        => $settings['orderby'],
					'order'          => $settings['order'],
					'post_status'    => 'publish',
				];

				$query = new \WP_Query( $args );

				if ( $query->have_posts() ) {
					while ( $query->have_posts() ) {
						$query->the_post();
						$post_id = get_the_ID();

						$img_url = has_post_thumbnail() ? get_the_post_thumbnail_url( $post_id, 'medium' ) : ( $settings['fallback_image']['url'] ?? '' );

						// Link: usa el custom field mapeado si tiene valor, si no, el permalink del post.
						$custom_link = ! empty( $settings['meta_link'] ) ? get_post_meta( $post_id, $settings['meta_link'], true ) : '';
						$permalink   = ! empty( $custom_link ) ? $custom_link : get_permalink();

						// Texto del botÃ³n: usa el custom field mapeado si tiene valor, si no, el texto por defecto.
						$custom_btn_text = ! empty( $settings['meta_button_text'] ) ? get_post_meta( $post_id, $settings['meta_button_text'], true ) : '';
						$button_text     = ! empty( $custom_btn_text ) ? $custom_btn_text : $settings['default_button_text'];

						// DescripciÃ³n corta: desde un custom field o desde el extracto del post.
						$description_source = ! empty( $settings['description_source'] ) ? $settings['description_source'] : 'none';
						$description = '';
						if ( 'meta' === $description_source && ! empty( $settings['meta_description'] ) ) {
							$description = get_post_meta( $post_id, $settings['meta_description'], true );
						} elseif ( 'excerpt' === $description_source ) {
							$description = get_the_excerpt();
						}

						$events_data[] = [
							'title'       => get_the_title(),
							'permalink'   => $permalink,
							'link_attrs'  => null,
							'button_text' => $button_text,
							'image_url'   => $img_url,
							'description' => $description,
							'c_month'     => get_post_meta( $post_id, $settings['meta_month'], true ),
							'c_day'       => get_post_meta( $post_id, $settings['meta_day'], true ),
							'c_time'      => get_post_meta( $post_id, $settings['meta_time'], true ),
							'c_location'  => get_post_meta( $post_id, $settings['meta_location'], true ),
							'c_type'      => get_post_meta( $post_id, $settings['meta_type'], true ),
							'c_bg_color'  => get_post_meta( $post_id, $settings['meta_bg_color'], true ),
						];
					}
					wp_reset_postdata();
				}
			}

			// Validar si hay eventos para mostrar
			if ( empty( $events_data ) ) {
				echo '<p>' . esc_html__( 'No events found.', 'textdomain' ) . '</p>';
				return;
			}
			
			// 2. CSS Inline Avanzado
			// Modificado para usar los controles de Elementor mientras mantiene fallbacks estructurales
			echo '<style>
				.g-event-list { display: flex; flex-direction: column; gap: 15px; } /* Gap controlable vÃ­a Elementor */
				.g-event-card { position: relative; display: flex; align-items: center; padding: 20px 30px; border-radius: 20px; font-family: sans-serif; transition: all 0.3s ease; overflow: hidden; background-size: cover; background-position: center; color: #333; background-color: #f4f4f4;}
				.g-event-card.is-dark { color: #fff; }
				
				.g-event-content { position: relative; z-index: 2; display: flex; align-items: center; gap: 30px; flex-wrap: wrap; width: 100%; }
				
				.g-event-date { display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.1; min-width: 50px; }
				.g-event-month { font-size: 14px; text-transform: uppercase; font-weight: bold; color: #e31837; }
				.g-event-day { font-size: 28px; font-weight: bold; }
				
				.g-event-logo { width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 5px; flex-shrink: 0; overflow: hidden; transition: all 0.3s ease;}
				.g-event-logo img { width: 100%; height: 100%; object-fit: contain; }
				
				.g-event-info { flex-grow: 1; display: flex; flex-direction: column; gap: 8px; min-width: 250px;}
				.g-event-header { display: flex; flex-direction: column; gap: 2px; align-items: flex-start;}
				.g-event-type { font-size: 12px; text-transform: uppercase; opacity: 0.8; letter-spacing: 0.5px; display: inline-block;}
				.g-event-title { font-size: 22px; font-weight: 800; margin: 0; color: inherit;}
				.g-event-description { margin: 6px 0 0; font-size: 14px; line-height: 1.5; opacity: 0.85; color: inherit; max-width: 60ch; }
				
				.g-event-meta { display: flex; gap: 15px; font-size: 13px; align-items: center; flex-wrap: wrap; }
				.g-event-time, .g-event-location { display: inline-flex; align-items: center; gap: 5px; background: rgba(0,0,0,0.05); padding: 6px 15px; border-radius: 20px; transition: all 0.3s ease;}
				.g-event-card.is-dark .g-event-time, .g-event-card.is-dark .g-event-location { background: rgba(255,255,255,0.15); }
				.g-event-meta svg { stroke: currentColor; flex-shrink: 0; }
				
				.g-event-action { margin-left: auto; }
				.g-event-btn { padding: 12px 30px; border-radius: 30px; background-color: #e31837; color: #fff; text-decoration: none; font-weight: bold; font-size: 16px; transition: all 0.3s ease; display: inline-block; border: none; cursor: pointer; white-space: nowrap;}
				.g-event-btn:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1);}
				
				@media (max-width: 768px) {
					.g-event-content { flex-direction: column; align-items: flex-start; gap: 15px; }
					.g-event-date { flex-direction: row; gap: 5px; align-items: baseline;}
					.g-event-action, .g-event-btn { width: 100%; text-align: center; }
				}

				/* AnimaciÃ³n de entrada escalonada */
				.g-event-animate { opacity: 0; transition: opacity var(--g-event-duration,600ms) ease var(--g-event-delay,0ms), transform var(--g-event-duration,600ms) ease var(--g-event-delay,0ms); }
				.g-event-animate[data-animate-type="fade-up"] { transform: translateY(24px); }
				.g-event-animate[data-animate-type="fade"] { transform: none; }
				.g-event-animate[data-animate-type="slide-left"] { transform: translateX(-40px); }
				.g-event-animate[data-animate-type="slide-right"] { transform: translateX(40px); }
				.g-event-animate[data-animate-type="zoom"] { transform: scale(0.92); }
				.g-event-animate.is-g-visible { opacity: 1; transform: none; }
				@media (prefers-reduced-motion: reduce) {
					.g-event-animate { transition: none; opacity: 1; transform: none; }
				}
			</style>';

			echo '<script>
			(function(){
				function revealCard(el){
					if(el.classList.contains("is-g-visible")){return;}
					el.classList.add("is-g-visible");
				}
				function initList(list){
					var cards = list.querySelectorAll(".g-event-animate:not([data-g-bound])");
					if(!cards.length){return;}
					if(!("IntersectionObserver" in window)){
						cards.forEach(function(el){ el.setAttribute("data-g-bound","1"); revealCard(el); });
						return;
					}
					var io = new IntersectionObserver(function(entries, obs){
						entries.forEach(function(entry){
							if(entry.isIntersecting){
								revealCard(entry.target);
								obs.unobserve(entry.target);
							}
						});
					}, { threshold: 0.15 });
					cards.forEach(function(el){
						el.setAttribute("data-g-bound","1");
						io.observe(el);
					});
				}
				function initAll(){
					document.querySelectorAll(".g-event-list").forEach(initList);
				}
				// Se ejecuta siempre que este bloque se inserta: tanto en la carga inicial
				// como en cada actualizaciÃ³n en vivo del editor de Elementor.
				initAll();
				if(document.readyState==="loading"){
					document.addEventListener("DOMContentLoaded", initAll);
				}
				window.addEventListener("load", initAll);
			})();
			</script>';

			// Ajustes de animaciÃ³n de entrada
			$animate_on  = ( 'yes' === ( $settings['animate_enable'] ?? 'yes' ) );
			$animate_type = ! empty( $settings['animate_type'] ) ? $settings['animate_type'] : 'fade-up';
			$animate_duration = ! empty( $settings['animate_duration'] ) ? absint( $settings['animate_duration'] ) : 600;
			$animate_stagger  = isset( $settings['animate_stagger'] ) ? absint( $settings['animate_stagger'] ) : 150;

			echo '<div class="g-event-list">';

			// 3. Renderizar el HTML (Usando el arreglo unificado, cÃ³digo DRY)
			$card_index = 0;
			foreach ( $events_data as $event ) {
				
				$card_style = '';
				$card_classes = 'g-event-card';

				// LÃ³gica de color de fondo y modo oscuro automÃ¡tico
				if ( ! empty( $event['c_bg_color'] ) ) {
					$card_style .= 'background-color: ' . esc_attr( $event['c_bg_color'] ) . ';';
					if ( strpos( $event['c_bg_color'], '#0' ) !== false || strpos( $event['c_bg_color'], '#1' ) !== false || strpos( $event['c_bg_color'], 'black' ) !== false ) {
						$card_classes .= ' is-dark';
					}
				}

				$animate_attrs = '';
				if ( $animate_on ) {
					$card_classes .= ' g-event-animate';
					$delay = $card_index * $animate_stagger;
					$animate_attrs = ' data-animate-type="' . esc_attr( $animate_type ) . '" style="' . $card_style . '--g-event-duration:' . (int) $animate_duration . 'ms;--g-event-delay:' . (int) $delay . 'ms"';
				} else {
					$animate_attrs = ' style="' . $card_style . '"';
				}
				$card_index++;

				echo '<div class="' . esc_attr( $card_classes ) . '"' . $animate_attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '<div class="g-event-content">';
						
						echo '<div class="g-event-date">';
							if ( $event['c_month'] ) echo '<span class="g-event-month">' . esc_html( $event['c_month'] ) . '</span>';
							if ( $event['c_day'] )   echo '<span class="g-event-day">' . esc_html( $event['c_day'] ) . '</span>';
						echo '</div>';

						echo '<div class="g-event-logo">';
							if ( $event['image_url'] ) {
								echo '<img src="' . esc_url( $event['image_url'] ) . '" alt="' . esc_attr( $event['title'] ) . ' logo">';
							}
						echo '</div>';

						echo '<div class="g-event-info">';
							echo '<div class="g-event-header">';
								if ( $event['c_type'] ) echo '<span class="g-event-type">' . esc_html( $event['c_type'] ) . '</span>';
								echo '<h3 class="g-event-title">' . esc_html( $event['title'] ) . '</h3>';
							echo '</div>';

							if ( ! empty( $event['description'] ) ) {
								$clamp_lines = isset( $settings['description_max_lines'] ) ? absint( $settings['description_max_lines'] ) : 0;
								$clamp_attr  = $clamp_lines > 0 ? ' data-clamp="1"' : '';
								echo '<p class="g-event-description"' . $clamp_attr . '>' . esc_html( $event['description'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
							}
							
							echo '<div class="g-event-meta">';
								if ( $event['c_time'] ) {
									echo '<span class="g-event-time"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> ' . esc_html( $event['c_time'] ) . '</span>';
								}
								if ( $event['c_location'] ) {
									echo '<span class="g-event-location"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> ' . esc_html( $event['c_location'] ) . '</span>';
								}
							echo '</div>';
						echo '</div>'; 

						echo '<div class="g-event-action">';
							$extra_attrs = '';
						if ( ! empty( $event['link_attrs'] ) && is_array( $event['link_attrs'] ) ) {
							if ( ! empty( $event['link_attrs']['is_external'] ) ) {
								$extra_attrs .= ' target="_blank"';
							}
							if ( ! empty( $event['link_attrs']['nofollow'] ) ) {
								$extra_attrs .= ' rel="nofollow"';
							}
						}
						echo '<a href="' . esc_url( $event['permalink'] ) . '" class="g-event-btn"' . $extra_attrs . '>' . esc_html( $event['button_text'] ) . '</a>';
						echo '</div>';

					echo '</div>';
				echo '</div>'; 
			}

			echo '</div>';
		}
	}
}
