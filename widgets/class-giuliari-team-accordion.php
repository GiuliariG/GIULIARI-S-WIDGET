<?php
/**
 * Widget: Interactive Team Accordion
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

	]);
});

// 2. Inyectar Vanilla JS en el Footer (Compatible con Editor de Elementor)
add_action( 'wp_footer', function() {
	?>
	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const initAccordion = () => {
				const accordions = document.querySelectorAll('.g-team-accordion');
				accordions.forEach(acc => {
					const items = acc.querySelectorAll('.g-accordion-item');
					items.forEach(item => {
						item.addEventListener('click', (e) => {
							// Evitar cerrar si se interactÃºa con enlaces o botones internos
							if (e.target.closest('a')) return;

							if (item.classList.contains('is-active')) return;
							items.forEach(el => el.classList.remove('is-active'));
							item.classList.add('is-active');
						});
					});
				});
			};
			initAccordion();
			
			// Re-iniciar cuando Elementor recargue la vista previa en el editor
			if (window.elementorFrontend) {
				elementorFrontend.hooks.addAction('frontend/element_ready/giuliari-team-accordion.default', initAccordion);
			}
		});
	</script>
	<?php
});


if ( ! class_exists( 'Elementor_Interactive_Team_Accordion' ) ) {
	class Elementor_Interactive_Team_Accordion extends \Elementor\Widget_Base {

		public function get_name() { return 'giuliari-team-accordion'; }
		public function get_title() { return 'Interactive Team Accordion'; }
		public function get_icon() { return 'eicon-accordion'; }
		public function get_categories() { return [ 'giuliari-widgets' ]; }

		public function get_style_depends() {
			return [ 'elementor-icons' ];
		}

		protected function register_controls() {
			
			// ==========================================
			// SECCIÃ“N CONTENIDO: MIEMBROS
			// ==========================================
			$this->start_controls_section('content_section', [
				'label' => 'Miembros del Equipo',
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]);

			$repeater = new \Elementor\Repeater();

			$repeater->add_control('member_name', [
				'label' => 'Nombre',
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'Nombre del Miembro',
			]);

			$repeater->add_control('member_title', [
				'label' => 'Cargo / TÃ­tulo',
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'Job Title',
			]);

			$repeater->add_control('member_bio', [
				'label' => 'BiografÃ­a',
				'type' => \Elementor\Controls_Manager::WYSIWYG,
				'default' => 'Escribe una breve biografÃ­a sobre este miembro del equipo...',
			]);

			$repeater->add_control('member_image', [
				'label' => 'Imagen de Fondo',
				'type' => \Elementor\Controls_Manager::MEDIA,
			]);

			// Redes sociales
			$repeater->add_control('social_heading', [
				'label' => 'Redes Sociales',
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]);

			$repeater->add_control('social_icon_1', [
				'label' => 'Icono Social 1',
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-facebook-f',
					'library' => 'fa-brands',
				],
			]);
			$repeater->add_control('social_link_1', [
				'label' => 'Enlace 1',
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://facebook.com',
			]);

			$repeater->add_control('social_icon_2', [
				'label' => 'Icono Social 2',
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-twitter',
					'library' => 'fa-brands',
				],
			]);
			$repeater->add_control('social_link_2', [
				'label' => 'Enlace 2',
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://twitter.com',
			]);

			$repeater->add_control('social_icon_3', [
				'label' => 'Icono Social 3',
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-linkedin-in',
					'library' => 'fa-brands',
				],
			]);
			$repeater->add_control('social_link_3', [
				'label' => 'Enlace 3',
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://linkedin.com',
			]);

			$this->add_control('team_members', [
				'label' => 'Lista de Miembros',
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{{ member_name }}}',
			]);

			$this->end_controls_section();


			// ==========================================
			// PESTAÃ‘A ESTILO: CONTENEDOR Y TIRAS
			// ==========================================
			$this->start_controls_section('style_container_section', [
				'label' => 'Contenedor y Tiras Verticales',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]);

			$this->add_responsive_control('accordion_height', [
				'label' => 'Altura del AcordeÃ³n',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range' => [
					'px' => [ 'min' => 300, 'max' => 1000 ],
					'vh' => [ 'min' => 30, 'max' => 100 ],
				],
				'selectors' => ['{{WRAPPER}} .g-team-accordion' => 'height: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 500, 'unit' => 'px'],
			]);

			$this->add_responsive_control('item_gap', [
				'label' => 'Espaciado entre Ã­tems',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
				'selectors' => ['{{WRAPPER}} .g-team-accordion' => 'gap: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 15, 'unit' => 'px'],
			]);

			$this->add_control('item_border_radius', [
				'label' => 'Radio de Borde de Tiras',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => ['{{WRAPPER}} .g-accordion-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
				'default' => [ 'top' => '20', 'right' => '20', 'bottom' => '20', 'left' => '20', 'unit' => 'px' ],
			]);

			$this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
				'name' => 'item_box_shadow',
				'label' => 'Sombra de Tiras',
				'selector' => '{{WRAPPER}} .g-accordion-item',
			]);

			$this->add_control('grayscale_inactive', [
				'label' => 'Grayscale Inactivo (%)',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [ '%' => [ 'min' => 0, 'max' => 100 ] ],
				'default' => [ 'size' => 100, 'unit' => '%' ],
				'selectors' => ['{{WRAPPER}} .g-accordion-item:not(.is-active) .g-item-image' => 'filter: grayscale({{SIZE}}%);'],
			]);

			$this->end_controls_section();


			// ==========================================
			// PESTAÃ‘A ESTILO: TARJETA DE CONTENIDO (OVERLAY & POSICIÃ“N)
			// ==========================================
			$this->start_controls_section('style_card_section', [
				'label' => 'Tarjeta de Contenido (Superpuesta)',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]);

			// --- CONTROLES DE POSICIONAMIENTO Y ALINEACIÃ“N ---
			$this->add_control('card_position_heading', [
				'label' => 'PosiciÃ³n sobre la Imagen',
				'type' => \Elementor\Controls_Manager::HEADING,
			]);

			$this->add_responsive_control('card_vertical_alignment', [
				'label' => 'AlineaciÃ³n Vertical',
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => 'Arriba',
						'icon' => 'eicon-v-align-top',
					],
					'center' => [
						'title' => 'Centro',
						'icon' => 'eicon-v-align-middle',
					],
					'flex-end' => [
						'title' => 'Abajo',
						'icon' => 'eicon-v-align-bottom',
					],
				],
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .g-item-content-wrapper' => 'align-items: {{VALUE}};',
				],
			]);

			$this->add_responsive_control('card_horizontal_alignment', [
				'label' => 'AlineaciÃ³n Horizontal',
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => 'Izquierda',
						'icon' => 'eicon-h-align-left',
					],
					'center' => [
						'title' => 'Centro',
						'icon' => 'eicon-h-align-center',
					],
					'flex-end' => [
						'title' => 'Derecha',
						'icon' => 'eicon-h-align-right',
					],
				],
				'default' => 'flex-start',
				'selectors' => [
					'{{WRAPPER}} .g-item-content-wrapper' => 'justify-content: {{VALUE}};',
				],
			]);

			$this->add_responsive_control('card_offset_x', [
				'label' => 'Desplazamiento Horizontal (Offset X)',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => -200, 'max' => 200 ],
					'%' => [ 'min' => -50, 'max' => 50 ],
				],
				'default' => [ 'size' => 0, 'unit' => 'px' ],
				'selectors' => [
					'{{WRAPPER}} .g-content-card' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
			]);

			$this->add_responsive_control('card_offset_y', [
				'label' => 'Desplazamiento Vertical (Offset Y)',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vh' ],
				'range' => [
					'px' => [ 'min' => -200, 'max' => 200 ],
					'%' => [ 'min' => -50, 'max' => 50 ],
				],
				'default' => [ 'size' => 0, 'unit' => 'px' ],
				'selectors' => [
					'{{WRAPPER}} .g-content-card' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]);

			// --- CONTROLES DE DISEÃ‘O DE LA TARJETA ---
			$this->add_control('card_design_heading', [
				'label' => 'DiseÃ±o de la Tarjeta',
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]);

			$this->add_responsive_control('card_max_width', [
				'label' => 'Ancho MÃ¡ximo de Tarjeta',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range' => [ 'px' => [ 'min' => 200, 'max' => 700 ] ],
				'selectors' => ['{{WRAPPER}} .g-content-card' => 'max-width: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 380, 'unit' => 'px'],
			]);

			$this->add_control('card_bg_color', [
				'label' => 'Color de Fondo',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .g-content-card' => 'background-color: {{VALUE}};'],
				'default' => '#ffffff',
			]);

			$this->add_responsive_control('card_padding', [
				'label' => 'Padding Interior',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => ['{{WRAPPER}} .g-content-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
				'default' => [ 'top' => '30', 'right' => '30', 'bottom' => '30', 'left' => '30', 'unit' => 'px' ],
			]);

			$this->add_responsive_control('wrapper_padding', [
				'label' => 'Margen / Distancia del Borde Externo',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => ['{{WRAPPER}} .g-item-content-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
				'default' => [ 'top' => '30', 'right' => '30', 'bottom' => '30', 'left' => '30', 'unit' => 'px' ],
			]);

			$this->add_control('card_border_radius', [
				'label' => 'Radio de Borde',
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => ['{{WRAPPER}} .g-content-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
				'default' => [ 'top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'unit' => 'px' ],
			]);

			$this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
				'name' => 'card_box_shadow',
				'label' => 'Sombra de Tarjeta',
				'selector' => '{{WRAPPER}} .g-content-card',
			]);

			$this->end_controls_section();


			// ==========================================
			// PESTAÃ‘A ESTILO: REDES SOCIALES
			// ==========================================
			$this->start_controls_section('style_social_section', [
				'label' => 'Redes Sociales',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]);

			$this->add_responsive_control('social_box_size', [
				'label' => 'TamaÃ±o de la Caja / CÃ­rculo',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => ['{{WRAPPER}} .g-social-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 38, 'unit' => 'px'],
			]);

			$this->add_responsive_control('social_icon_size', [
				'label' => 'TamaÃ±o del Icono',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => ['{{WRAPPER}} .g-social-icon i, {{WRAPPER}} .g-social-icon svg' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 16, 'unit' => 'px'],
			]);

			$this->add_responsive_control('social_gap', [
				'label' => 'Espaciado entre Iconos',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => ['{{WRAPPER}} .g-socials' => 'gap: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 10, 'unit' => 'px'],
			]);

			$this->start_controls_tabs('tabs_social_style');

			// Estado Normal
			$this->start_controls_tab('tab_social_normal', ['label' => 'Normal']);
			$this->add_control('social_color', [
				'label' => 'Color del Icono',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .g-social-icon' => 'color: {{VALUE}}; fill: {{VALUE}};'],
				'default' => '#ffffff',
			]);
			$this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
				'name' => 'social_bg',
				'label' => 'Fondo',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .g-social-icon',
			]);
			$this->end_controls_tab();

			// Estado Hover
			$this->start_controls_tab('tab_social_hover', ['label' => 'Hover']);
			$this->add_control('social_color_hover', [
				'label' => 'Color del Icono (Hover)',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .g-social-icon:hover' => 'color: {{VALUE}}; fill: {{VALUE}};'],
			]);
			$this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
				'name' => 'social_bg_hover',
				'label' => 'Fondo (Hover)',
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .g-social-icon:hover',
			]);
			$this->end_controls_tab();

			$this->end_controls_tabs();

			$this->add_control('social_border_radius', [
				'label' => 'Radio de Borde',
				'type' => \Elementor\Controls_Manager::SLIDER,
				'separator' => 'before',
				'selectors' => ['{{WRAPPER}} .g-social-icon' => 'border-radius: {{SIZE}}{{UNIT}};'],
				'default' => ['size' => 50, 'unit' => '%'],
			]);

			$this->end_controls_section();


			// ==========================================
			// PESTAÃ‘A ESTILO: TIPOGRAFÃAS
			// ==========================================
			$this->start_controls_section('style_typography_section', [
				'label' => 'TipografÃ­a y Colores de Texto',
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]);

			// Nombre
			$this->add_control('heading_name_style', [
				'label' => 'Nombre',
				'type' => \Elementor\Controls_Manager::HEADING,
			]);
			$this->add_control('name_color', [
				'label' => 'Color del Nombre',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .g-name' => 'color: {{VALUE}};'],
				'default' => '#222222',
			]);
			$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
				'name' => 'name_typography',
				'selector' => '{{WRAPPER}} .g-name',
			]);

			// Cargo
			$this->add_control('heading_title_style', [
				'label' => 'Cargo / TÃ­tulo',
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]);
			$this->add_control('title_color', [
				'label' => 'Color del Cargo',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .g-title' => 'color: {{VALUE}};'],
				'default' => '#777777',
			]);
			$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .g-title',
			]);

			// BiografÃ­a
			$this->add_control('heading_bio_style', [
				'label' => 'BiografÃ­a',
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]);
			$this->add_control('bio_color', [
				'label' => 'Color de BiografÃ­a',
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .g-bio' => 'color: {{VALUE}};'],
				'default' => '#555555',
			]);
			$this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
				'name' => 'bio_typography',
				'selector' => '{{WRAPPER}} .g-bio',
			]);

			$this->end_controls_section();
		}

		protected function render() {
			$settings = $this->get_settings_for_display();

			// Estilos base de la maquetaciÃ³n flex
			echo '<style>
				.g-team-accordion { 
					display: flex; 
					width: 100%; 
					overflow: hidden; 
					align-items: stretch; 
					position: relative;
				}
				.g-accordion-item { 
					position: relative; 
					display: flex; 
					flex-grow: 1; 
					flex-basis: 0; 
					height: 100%;
					transition: flex-grow 0.6s cubic-bezier(0.25, 1, 0.5, 1); 
					cursor: pointer; 
					overflow: hidden; 
					background-color: #f0f0f0;
				}
				.g-accordion-item.is-active { 
					flex-grow: 7; 
					cursor: default; 
				}
				
				/* Imagen del miembro ocupa todo el espacio */
				.g-item-image {
					position: absolute; 
					top: 0; 
					left: 0; 
					width: 100%; 
					height: 100%;
					background-size: cover; 
					background-position: center top;
					transition: filter 0.6s ease; 
					z-index: 1;
				}
				.g-accordion-item.is-active .g-item-image { 
					filter: grayscale(0%); 
				}
				
				/* Envoltorio Flex para la posiciÃ³n de la Tarjeta */
				.g-item-content-wrapper {
					position: relative;
					z-index: 2;
					width: 100%;
					height: 100%;
					display: flex;
					align-items: center;
					justify-content: flex-start;
					opacity: 0;
					transform: translateX(-30px);
					transition: opacity 0.4s ease, transform 0.4s ease;
					pointer-events: none;
					box-sizing: border-box;
				}
				.g-accordion-item.is-active .g-item-content-wrapper { 
					opacity: 1; 
					transform: translateX(0); 
					transition-delay: 0.25s; 
					pointer-events: auto; 
				}
				
				/* Tarjeta de Contenido */
				.g-content-card { 
					width: 100%; 
					display: flex; 
					flex-direction: column; 
					gap: 12px; 
					box-sizing: border-box;
					transition: margin 0.3s ease;
				}
				.g-name { margin: 0; line-height: 1.2; }
				.g-title { margin: 0; line-height: 1.3; font-weight: 500; }
				.g-bio { margin-top: 4px; }
				
				.g-socials { 
					display: flex; 
					align-items: center; 
					flex-wrap: wrap; 
				}
				.g-social-icon { 
					display: inline-flex; 
					align-items: center; 
					justify-content: center; 
					text-decoration: none; 
					transition: all 0.3s ease;
					background-color: #ce94c4;
				}
				.g-social-icon svg { fill: currentColor; }

				/* ADAPTACIÃ“N MOBILES (100% RESPONSIVE) */
				@media (max-width: 768px) {
					.g-team-accordion { 
						flex-direction: column; 
						height: auto !important; 
					}
					.g-accordion-item { 
						height: 90px; 
						flex-grow: 0; 
						width: 100%; 
						transition: height 0.5s ease;
					}
					.g-accordion-item.is-active { 
						height: auto; 
						min-height: 520px; 
					}
					.g-item-content-wrapper { 
						padding: 20px !important; 
					}
					.g-content-card { 
						max-width: 100% !important; 
						margin: 0 !important;
					}
				}
			</style>';

			if ( ! empty( $settings['team_members'] ) ) {
				echo '<div class="g-team-accordion">';
				foreach ( $settings['team_members'] as $index => $item ) {
					$active_class = $index === 0 ? ' is-active' : '';
					$img_url = !empty($item['member_image']['url']) ? $item['member_image']['url'] : '';

					echo '<div class="g-accordion-item' . esc_attr($active_class) . '">';
					
					// Imagen de Fondo
					echo '<div class="g-item-image" style="background-image: url(' . esc_url($img_url) . ');"></div>';

					// Envoltorio Posicionable
					echo '<div class="g-item-content-wrapper">';
					
					// Tarjeta de Contenido
					echo '<div class="g-content-card">';
					
					if ( ! empty( $item['member_name'] ) ) {
						echo '<h3 class="g-name">' . esc_html( $item['member_name'] ) . '</h3>';
					}

					if ( ! empty( $item['member_title'] ) ) {
						echo '<h4 class="g-title">' . esc_html( $item['member_title'] ) . '</h4>';
					}

					// Redes Sociales
					echo '<div class="g-socials">';
					for ( $i = 1; $i <= 3; $i++ ) {
						$icon_key = 'social_icon_' . $i;
						$link_key = 'social_link_' . $i;

						if ( ! empty( $item[$icon_key]['value'] ) ) {
							$url = ! empty( $item[$link_key]['url'] ) ? $item[$link_key]['url'] : '#';
							$target = ! empty( $item[$link_key]['is_external'] ) ? ' target="_blank"' : '';
							$nofollow = ! empty( $item[$link_key]['nofollow'] ) ? ' rel="nofollow"' : '';

							echo '<a href="' . esc_url($url) . '" class="g-social-icon"' . $target . $nofollow . '>';
							\Elementor\Icons_Manager::render_icon( $item[$icon_key], [ 'aria-hidden' => 'true' ] );
							echo '</a>';
						}
					}
					echo '</div>'; // Fin g-socials

					if ( ! empty( $item['member_bio'] ) ) {
						echo '<div class="g-bio">' . wp_kses_post( $item['member_bio'] ) . '</div>';
					}

					echo '</div>'; // Fin g-content-card
					echo '</div>'; // Fin g-item-content-wrapper

					echo '</div>'; // Fin g-accordion-item
				}
				echo '</div>'; // Fin g-team-accordion
			}
		}
}
