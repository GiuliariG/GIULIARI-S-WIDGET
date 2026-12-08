<?php
/**
 * Widget: Interactive Playing Cards
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Retorna el CSS optimizado para el widget de cartas.
 */
function giuliari_playing_cards_get_css() {
	return '
	.g-playing-cards-stage {
		position: relative;
		width: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		overflow: visible;
		padding: 40px 20px;
		box-sizing: border-box;
		touch-action: manipulation;
	}
	.g-playing-card {
		position: absolute;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: space-between;
		text-align: center;
		background: #ffffff;
		box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
		cursor: pointer;
		user-select: none;
		-webkit-user-select: none;
		transform-origin: center bottom;
		transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease;
		will-change: transform;
		box-sizing: border-box;
		outline: none;
	}
	.g-playing-card:focus-visible {
		outline: 2px solid #3b82f6;
		outline-offset: 4px;
	}
	.g-playing-card.is-active {
		box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
		cursor: default;
	}
	.g-card-image-wrap {
		width: 100%;
		overflow: hidden;
		flex-shrink: 0;
		background: #f0f0f0;
	}
	.g-card-image-wrap img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		pointer-events: none;
	}
	.g-card-body {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		flex-grow: 1;
		width: 100%;
		padding-top: 12px;
		gap: 8px;
	}
	.g-card-title {
		margin: 0;
		font-size: 16px;
		font-weight: 700;
		line-height: 1.25;
	}
	.g-card-desc {
		margin: 0;
		font-size: 13px;
		line-height: 1.4;
	}
	.g-card-btn {
		display: inline-block;
		padding: 8px 18px;
		border-radius: 999px;
		font-size: 13px;
		font-weight: 600;
		text-decoration: none;
		transition: opacity 0.25s ease, transform 0.25s ease;
		margin-top: 4px;
	}
	.g-card-btn:hover {
		opacity: 0.85;
		transform: scale(1.03);
	}
	@media (max-width: 767px) {
		.g-playing-cards-stage {
			padding: 30px 10px;
		}
	}
	';
}

/**
 * Retorna el JS interactivo con soporte a11y, redimensiÃ³n y editor Elementor.
 */
function giuliari_playing_cards_get_js() {
	return '
	(function() {
		function getResponsiveVal(base, tablet, mobile) {
			var width = window.innerWidth;
			if (width <= 767 && mobile !== "" && !isNaN(mobile)) {
				return parseFloat(mobile);
			}
			if (width <= 1024 && tablet !== "" && !isNaN(tablet)) {
				return parseFloat(tablet);
			}
			return parseFloat(base) || 0;
		}

		function initPlayingCards(stage) {
			if (!stage || stage.dataset.initialized === "true") return;
			stage.dataset.initialized = "true";

			var cards = Array.from(stage.querySelectorAll(".g-playing-card"));
			var total = cards.length;
			if (total === 0) return;

			var activeIndex = Math.floor(total / 2);
			var hoveredIndex = null;

			function updatePositions() {
				var rotDiff = getResponsiveVal(stage.dataset.rot, stage.dataset.rotTablet, stage.dataset.rotMobile);
				var hSpread = getResponsiveVal(stage.dataset.hspread, stage.dataset.hspreadTablet, stage.dataset.hspreadMobile);
				var vSpread = getResponsiveVal(stage.dataset.vspread, stage.dataset.vspreadTablet, stage.dataset.vspreadMobile);
				var lift    = getResponsiveVal(stage.dataset.lift, stage.dataset.liftTablet, stage.dataset.liftMobile);

				var centerOffset = (total - 1) / 2;

				cards.forEach(function(card, i) {
					var offset = i - centerOffset;
					var isActive = (i === activeIndex);
					var isHovered = (i === hoveredIndex && !isActive);

					var translateX = offset * hSpread;
					var translateY = Math.abs(offset) * vSpread;
					var rotate = offset * rotDiff;
					var scale = 1;
					var zIndex = i + 1;

					if (isActive) {
						card.classList.add("is-active");
						card.setAttribute("aria-pressed", "true");
						translateY -= (lift * 0.6);
						rotate = 0;
						scale = 1.06;
						zIndex = total + 10;
					} else {
						card.classList.remove("is-active");
						card.setAttribute("aria-pressed", "false");
						if (isHovered) {
							translateY -= lift;
							zIndex = total + 5;
						}
					}

					card.style.zIndex = zIndex;
					card.style.transform = "translate3d(" + translateX + "px, " + translateY + "px, 0) rotate(" + rotate + "deg) scale(" + scale + ")";
				});
			}

			// Manejo de redimensiÃ³n eficiente
			var resizeTimer = null;
			function handleResize() {
				clearTimeout(resizeTimer);
				resizeTimer = setTimeout(updatePositions, 100);
			}
			window.addEventListener("resize", handleResize);

			cards.forEach(function(card, i) {
				// Eventos Hover
				card.addEventListener("mouseenter", function() {
					hoveredIndex = i;
					updatePositions();
				});

				card.addEventListener("mouseleave", function() {
					hoveredIndex = null;
					updatePositions();
				});

				// Evento Click
				card.addEventListener("click", function(e) {
					if (e.target.closest(".g-card-btn") && activeIndex === i) {
						return; // Permitir seguir el enlace del botÃ³n si la carta estÃ¡ activa
					}
					if (activeIndex !== i) {
						e.preventDefault();
						activeIndex = i;
						updatePositions();
					}
				});

				// Accesibilidad: NavegaciÃ³n por Teclado (Enter, Espacio y Flechas Izq/Der)
				card.addEventListener("keydown", function(e) {
					if (e.key === "Enter" || e.key === " ") {
						if (e.target.closest(".g-card-btn")) return;
						e.preventDefault();
						activeIndex = i;
						updatePositions();
					} else if (e.key === "ArrowRight" || e.key === "ArrowDown") {
						e.preventDefault();
						var next = (i + 1) % total;
						cards[next].focus();
						activeIndex = next;
						updatePositions();
					} else if (e.key === "ArrowLeft" || e.key === "ArrowUp") {
						e.preventDefault();
						var prev = (i - 1 + total) % total;
						cards[prev].focus();
						activeIndex = prev;
						updatePositions();
					}
				});
			});

			updatePositions();
		}

		function initAllStages(container) {
			var root = container || document;
			var stages = root.querySelectorAll(".g-playing-cards-stage");
			stages.forEach(function(st) {
				initPlayingCards(st);
			});
		}

		// EjecuciÃ³n inicial frontend
		if (document.readyState === "loading") {
			document.addEventListener("DOMContentLoaded", function() {
				initAllStages();
			});
		} else {
			initAllStages();
		}

		// Compatibilidad con el Editor en Vivo de Elementor
		if (window.elementorFrontend && window.elementorFrontend.hooks) {
			window.elementorFrontend.hooks.addAction("frontend/element_ready/giuliari-playing-cards.default", function($scope) {
				var el = $scope[0];
				if (!el) return;
				var editorStages = el.querySelectorAll(".g-playing-cards-stage");
				editorStages.forEach(function(st) {
					st.dataset.initialized = "false";
					initPlayingCards(st);
				});
			});
		}
	})();
	';
}

/**
 * Registro de Assets (CSS y JS) evitando duplicados en el DOM.
 */
function giuliari_playing_cards_register_assets() {
	if ( ! wp_style_is( 'giuliari-playing-cards', 'registered' ) ) {
		wp_register_style( 'giuliari-playing-cards', false );
		wp_add_inline_style( 'giuliari-playing-cards', giuliari_playing_cards_get_css() );
	}

	if ( ! wp_script_is( 'giuliari-playing-cards', 'registered' ) ) {
		wp_register_script( 'giuliari-playing-cards', false, [ 'elementor-frontend' ], '1.1.0', true );
		wp_add_inline_script( 'giuliari-playing-cards', giuliari_playing_cards_get_js() );
	}
}
add_action( 'wp_enqueue_scripts', 'giuliari_playing_cards_register_assets' );
add_action( 'elementor/frontend/after_register_styles', 'giuliari_playing_cards_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'giuliari_playing_cards_register_assets' );
add_action( 'elementor/editor/before_enqueue_scripts', 'giuliari_playing_cards_register_assets' );

// 1. Registrar la categorÃ­a personalizada 'giuliari-widgets'
add_action( 'elementor/elements/categories_registered', function( $elements_manager ) {
	$categories = $elements_manager->get_categories();
	if ( ! isset( $categories['giuliari-widgets'] ) ) {
		$elements_manager->add_category(
			'giuliari-widgets',
			[
				'title' => __( 'Giuliari Widgets', 'giuliari-cards' ),
				'icon'  => 'fa fa-plug',
			]
		);
	}
} );

if ( ! class_exists( 'Giuliari_Interactive_Playing_Cards_Widget' ) ) {
	class Giuliari_Interactive_Playing_Cards_Widget extends \Elementor\Widget_Base {

		public function get_name() {
			return 'giuliari-playing-cards';
		}

		public function get_title() {
			return __( 'Interactive Playing Cards', 'giuliari-cards' );
		}

		public function get_icon() {
			return 'eicon-gallery-group';
		}

		public function get_categories() {
			return [ 'giuliari-widgets' ];
		}

		public function get_style_depends() {
			return [ 'giuliari-playing-cards' ];
		}

		public function get_script_depends() {
			return [ 'giuliari-playing-cards' ];
		}

		protected function register_controls() {

			// ==========================================
			// PESTAÃ‘A CONTENIDO: MANAGE CARDS
			// ==========================================
			$this->start_controls_section(
				'section_manage_cards',
				[
					'label' => __( 'Manage Cards (Cartas)', 'giuliari-cards' ),
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);

			$repeater = new \Elementor\Repeater();

			$repeater->add_control(
				'card_image',
				[
					'label'   => __( 'Imagen de la Carta', 'giuliari-cards' ),
					'type'    => \Elementor\Controls_Manager::MEDIA,
					'default' => [
						'url' => \Elementor\Utils::get_placeholder_image_src(),
					],
				]
			);

			$repeater->add_control(
				'card_title',
				[
					'label'       => __( 'TÃ­tulo', 'giuliari-cards' ),
					'type'        => \Elementor\Controls_Manager::TEXT,
					'default'     => __( 'Add Your Heading Text Here', 'giuliari-cards' ),
					'label_block' => true,
				]
			);

			$repeater->add_control(
				'card_description',
				[
					'label'   => __( 'DescripciÃ³n (Opcional)', 'giuliari-cards' ),
					'type'    => \Elementor\Controls_Manager::TEXTAREA,
					'rows'    => 3,
					'default' => '',
				]
			);

			$repeater->add_control(
				'card_button_text',
				[
					'label'   => __( 'Texto del BotÃ³n (Opcional)', 'giuliari-cards' ),
					'type'    => \Elementor\Controls_Manager::TEXT,
					'default' => __( 'Click here', 'giuliari-cards' ),
				]
			);

			$repeater->add_control(
				'card_button_url',
				[
					'label'       => __( 'Enlace del BotÃ³n', 'giuliari-cards' ),
					'type'        => \Elementor\Controls_Manager::URL,
					'placeholder' => __( 'https://tu-sitio.com', 'giuliari-cards' ),
					'dynamic'     => [
						'active' => true,
					],
				]
			);

			$repeater->add_control(
				'card_custom_bg',
				[
					'label'     => __( 'Fondo Individual de Carta', 'giuliari-cards' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'cards_list',
				[
					'label'       => __( 'Mazo de Cartas', 'giuliari-cards' ),
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $repeater->get_controls(),
					'default'     => [
						[
							'card_title'       => 'DiseÃ±o Creativo',
							'card_button_text' => '',
						],
						[
							'card_title'       => 'Add Your Heading Text',
							'card_button_text' => 'Click here',
						],
						[
							'card_title'       => 'Portafolio Visual',
							'card_button_text' => '',
						],
					],
					'title_field' => '{{{ card_title }}}',
				]
			);

			$this->end_controls_section();

			// ==========================================
			// PESTAÃ‘A CONTENIDO: CARD DESIGN
			// ==========================================
			$this->start_controls_section(
				'section_card_design',
				[
					'label' => __( 'Card Design (Dimensiones)', 'giuliari-cards' ),
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);

			$this->add_responsive_control(
				'card_width',
				[
					'label'      => __( 'Ancho de Carta (Width)', 'giuliari-cards' ),
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [
						'px' => [
							'min' => 150,
							'max' => 500,
						],
					],
					'default'    => [
						'unit' => 'px',
						'size' => 260,
					],
					'selectors'  => [
						'{{WRAPPER}} .g-playing-card' => 'width: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->add_responsive_control(
				'card_height',
				[
					'label'      => __( 'Alto de Carta (Height)', 'giuliari-cards' ),
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [
						'px' => [
							'min' => 200,
							'max' => 650,
						],
					],
					'default'    => [
						'unit' => 'px',
						'size' => 340,
					],
					'selectors'  => [
						'{{WRAPPER}} .g-playing-card' => 'height: {{SIZE}}{{UNIT}};',
						'{{WRAPPER}} .g-playing-cards-stage' => 'min-height: calc({{SIZE}}{{UNIT}} + 100px);',
					],
				]
			);

			$this->add_responsive_control(
				'image_height',
				[
					'label'      => __( 'Alto de la Imagen', 'giuliari-cards' ),
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%' ],
					'range'      => [
						'px' => [ 'min' => 80, 'max' => 450 ],
						'%'  => [ 'min' => 20, 'max' => 100 ],
					],
					'default'    => [
						'unit' => 'px',
						'size' => 190,
					],
					'selectors'  => [
						'{{WRAPPER}} .g-card-image-wrap' => 'height: {{SIZE}}{{UNIT}};',
					],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// PESTAÃ‘A CONTENIDO: FAN PHYSICS (RESPONSIVO)
			// ==========================================
			$this->start_controls_section(
				'section_fan_physics',
				[
					'label' => __( 'Fan Physics (FÃ­sica del Abanico)', 'giuliari-cards' ),
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);

			$this->add_responsive_control(
				'rotation_diff',
				[
					'label'          => __( 'Rotation Difference (Grados)', 'giuliari-cards' ),
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'range'          => [
						'px' => [
							'min'  => 0,
							'max'  => 35,
							'step' => 1,
						],
					],
					'default'        => [
						'size' => 10,
					],
					'tablet_default' => [
						'size' => 8,
					],
					'mobile_default' => [
						'size' => 5,
					],
				]
			);

			$this->add_responsive_control(
				'horizontal_spread',
				[
					'label'          => __( 'Horizontal Spread (px)', 'giuliari-cards' ),
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'range'          => [
						'px' => [
							'min'  => -50,
							'max'  => 250,
							'step' => 1,
						],
					],
					'default'        => [
						'size' => 85,
					],
					'tablet_default' => [
						'size' => 55,
					],
					'mobile_default' => [
						'size' => 38,
					],
				]
			);

			$this->add_responsive_control(
				'vertical_spread',
				[
					'label'          => __( 'Vertical Spread (px)', 'giuliari-cards' ),
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'range'          => [
						'px' => [
							'min'  => -100,
							'max'  => 100,
							'step' => 1,
						],
					],
					'default'        => [
						'size' => 12,
					],
					'tablet_default' => [
						'size' => 8,
					],
					'mobile_default' => [
						'size' => 5,
					],
				]
			);

			$this->add_responsive_control(
				'hover_lift',
				[
					'label'          => __( 'Hover Lift (ElevaciÃ³n px)', 'giuliari-cards' ),
					'type'           => \Elementor\Controls_Manager::SLIDER,
					'range'          => [
						'px' => [
							'min'  => 0,
							'max'  => 100,
							'step' => 1,
						],
					],
					'default'        => [
						'size' => 28,
					],
					'tablet_default' => [
						'size' => 20,
					],
					'mobile_default' => [
						'size' => 16,
					],
				]
			);

			$this->end_controls_section();

			// ==========================================
			// PESTAÃ‘A ESTILO: APARIENCIA DE CARTA
			// ==========================================
			$this->start_controls_section(
				'section_style_card',
				[
					'label' => __( 'Estilo de las Cartas', 'giuliari-cards' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'card_bg_color',
				[
					'label'     => __( 'Color de Fondo General', 'giuliari-cards' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .g-playing-card' => 'background-color: {{VALUE}};',
					],
				]
			);

			$this->add_responsive_control(
				'card_padding',
				[
					'label'      => __( 'Relleno (Padding / Marco)', 'giuliari-cards' ),
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'default'    => [
						'top'    => 14,
						'right'  => 14,
						'bottom' => 18,
						'left'   => 14,
						'unit'   => 'px',
					],
					'selectors'  => [
						'{{WRAPPER}} .g-playing-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);

			$this->add_control(
				'card_border_radius',
				[
					'label'      => __( 'Radio de Borde', 'giuliari-cards' ),
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [
						'px' => [ 'min' => 0, 'max' => 50 ],
					],
					'default'    => [
						'unit' => 'px',
						'size' => 18,
					],
					'selectors'  => [
						'{{WRAPPER}} .g-playing-card' => 'border-radius: {{SIZE}}{{UNIT}};',
						'{{WRAPPER}} .g-card-image-wrap' => 'border-radius: calc({{SIZE}}{{UNIT}} - 6px);',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name'     => 'card_border',
					'selector' => '{{WRAPPER}} .g-playing-card',
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name'     => 'card_box_shadow',
					'selector' => '{{WRAPPER}} .g-playing-card',
				]
			);

			$this->end_controls_section();

			// ==========================================
			// PESTAÃ‘A ESTILO: TIPOGRAFÃA Y BOTÃ“N
			// ==========================================
			$this->start_controls_section(
				'section_style_content',
				[
					'label' => __( 'Textos y BotÃ³n', 'giuliari-cards' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				]
			);

			$this->add_control(
				'title_color',
				[
					'label'     => __( 'Color del TÃ­tulo', 'giuliari-cards' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#1a1a1a',
					'selectors' => [
						'{{WRAPPER}} .g-card-title' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				[
					'name'     => 'title_typography',
					'selector' => '{{WRAPPER}} .g-card-title',
				]
			);

			$this->add_control(
				'desc_color',
				[
					'label'     => __( 'Color de DescripciÃ³n', 'giuliari-cards' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#555555',
					'selectors' => [
						'{{WRAPPER}} .g-card-desc' => 'color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'btn_bg_color',
				[
					'label'     => __( 'Fondo del BotÃ³n', 'giuliari-cards' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#111111',
					'separator' => 'before',
					'selectors' => [
						'{{WRAPPER}} .g-card-btn' => 'background-color: {{VALUE}};',
					],
				]
			);

			$this->add_control(
				'btn_text_color',
				[
					'label'     => __( 'Texto del BotÃ³n', 'giuliari-cards' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .g-card-btn' => 'color: {{VALUE}};',
					],
				]
			);

			$this->end_controls_section();
		}

		protected function render() {
			$settings = $this->get_settings_for_display();
			$cards    = $settings['cards_list'];

			if ( empty( $cards ) ) {
				return;
			}

			// Aseguramos que los assets se carguen
			if ( ! wp_style_is( 'giuliari-playing-cards', 'enqueued' ) ) {
				wp_enqueue_style( 'giuliari-playing-cards' );
			}
			if ( ! wp_script_is( 'giuliari-playing-cards', 'enqueued' ) ) {
				wp_enqueue_script( 'giuliari-playing-cards' );
			}

			// ParÃ¡metros de fÃ­sica responsivos
			$rot_d = isset( $settings['rotation_diff']['size'] ) && '' !== $settings['rotation_diff']['size'] ? floatval( $settings['rotation_diff']['size'] ) : 10;
			$rot_t = isset( $settings['rotation_diff_tablet']['size'] ) && '' !== $settings['rotation_diff_tablet']['size'] ? floatval( $settings['rotation_diff_tablet']['size'] ) : '';
			$rot_m = isset( $settings['rotation_diff_mobile']['size'] ) && '' !== $settings['rotation_diff_mobile']['size'] ? floatval( $settings['rotation_diff_mobile']['size'] ) : '';

			$h_d   = isset( $settings['horizontal_spread']['size'] ) && '' !== $settings['horizontal_spread']['size'] ? floatval( $settings['horizontal_spread']['size'] ) : 85;
			$h_t   = isset( $settings['horizontal_spread_tablet']['size'] ) && '' !== $settings['horizontal_spread_tablet']['size'] ? floatval( $settings['horizontal_spread_tablet']['size'] ) : '';
			$h_m   = isset( $settings['horizontal_spread_mobile']['size'] ) && '' !== $settings['horizontal_spread_mobile']['size'] ? floatval( $settings['horizontal_spread_mobile']['size'] ) : '';

			$v_d   = isset( $settings['vertical_spread']['size'] ) && '' !== $settings['vertical_spread']['size'] ? floatval( $settings['vertical_spread']['size'] ) : 12;
			$v_t   = isset( $settings['vertical_spread_tablet']['size'] ) && '' !== $settings['vertical_spread_tablet']['size'] ? floatval( $settings['vertical_spread_tablet']['size'] ) : '';
			$v_m   = isset( $settings['vertical_spread_mobile']['size'] ) && '' !== $settings['vertical_spread_mobile']['size'] ? floatval( $settings['vertical_spread_mobile']['size'] ) : '';

			$l_d   = isset( $settings['hover_lift']['size'] ) && '' !== $settings['hover_lift']['size'] ? floatval( $settings['hover_lift']['size'] ) : 28;
			$l_t   = isset( $settings['hover_lift_tablet']['size'] ) && '' !== $settings['hover_lift_tablet']['size'] ? floatval( $settings['hover_lift_tablet']['size'] ) : '';
			$l_m   = isset( $settings['hover_lift_mobile']['size'] ) && '' !== $settings['hover_lift_mobile']['size'] ? floatval( $settings['hover_lift_mobile']['size'] ) : '';

			$widget_id = 'g-cards-' . $this->get_id();
			?>

			<div id="<?php echo esc_attr( $widget_id ); ?>"
				 class="g-playing-cards-stage"
				 data-rot="<?php echo esc_attr( $rot_d ); ?>"
				 data-rot-tablet="<?php echo esc_attr( $rot_t ); ?>"
				 data-rot-mobile="<?php echo esc_attr( $rot_m ); ?>"
				 data-hspread="<?php echo esc_attr( $h_d ); ?>"
				 data-hspread-tablet="<?php echo esc_attr( $h_t ); ?>"
				 data-hspread-mobile="<?php echo esc_attr( $h_m ); ?>"
				 data-vspread="<?php echo esc_attr( $v_d ); ?>"
				 data-vspread-tablet="<?php echo esc_attr( $v_t ); ?>"
				 data-vspread-mobile="<?php echo esc_attr( $v_m ); ?>"
				 data-lift="<?php echo esc_attr( $l_d ); ?>"
				 data-lift-tablet="<?php echo esc_attr( $l_t ); ?>"
				 data-lift-mobile="<?php echo esc_attr( $l_m ); ?>">

				<?php foreach ( $cards as $index => $card ) :
					$repeater_class = 'elementor-repeater-item-' . ( isset( $card['_id'] ) ? $card['_id'] : $index );
					$img_url        = ! empty( $card['card_image']['url'] ) ? $card['card_image']['url'] : '';
					$card_title     = ! empty( $card['card_title'] ) ? $card['card_title'] : '';
					$card_desc      = ! empty( $card['card_description'] ) ? $card['card_description'] : '';
					$btn_text       = ! empty( $card['card_button_text'] ) ? $card['card_button_text'] : '';
					$card_label     = $card_title ? $card_title : sprintf( __( 'Carta %d', 'giuliari-cards' ), $index + 1 );

					$btn_key = 'card_btn_' . $index;
					if ( $btn_text ) {
						$this->add_render_attribute( $btn_key, 'class', 'g-card-btn' );
						if ( ! empty( $card['card_button_url']['url'] ) ) {
							$this->add_link_attributes( $btn_key, $card['card_button_url'] );
						} else {
							$this->add_render_attribute( $btn_key, 'href', '#' );
						}
					}
					?>
					<div class="g-playing-card <?php echo esc_attr( $repeater_class ); ?>"
						 data-index="<?php echo esc_attr( $index ); ?>"
						 tabindex="0"
						 role="button"
						 aria-label="<?php echo esc_attr( $card_label ); ?>"
						 aria-pressed="false">

						<?php if ( $img_url ) : ?>
							<div class="g-card-image-wrap">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $card_label ); ?>" loading="lazy">
							</div>
						<?php endif; ?>

						<div class="g-card-body">
							<?php if ( $card_title ) : ?>
								<h4 class="g-card-title"><?php echo esc_html( $card_title ); ?></h4>
							<?php endif; ?>

							<?php if ( $card_desc ) : ?>
								<p class="g-card-desc"><?php echo esc_html( $card_desc ); ?></p>
							<?php endif; ?>

							<?php if ( $btn_text ) : ?>
								<a <?php $this->print_render_attribute_string( $btn_key ); ?>>
									<?php echo esc_html( $btn_text ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php
		}
}
	}
