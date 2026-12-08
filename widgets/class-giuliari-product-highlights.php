<?php
/**
 * Widget: Product Highlights
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Product_Highlights_Widget' ) ) {
		class Giuliari_Product_Highlights_Widget extends \Elementor\Widget_Base {

			public function get_name() {
				return 'giuliari-product-highlights';
			}

			public function get_title() {
				return 'Destacados de producto';
			}

			public function get_icon() {
				return 'eicon-image-hotspot';
			}

			public function get_categories() {
				return [ 'giuliari-widgets' ];
			}

			public function get_keywords() {
				return [ 'producto', 'destacados', 'highlights', 'caracteristicas', 'features', 'imagen', 'giuliari' ];
			}

			/* ---------------------------------------------------------
			 * Controles
			 * ------------------------------------------------------- */

			protected function register_controls() {

				/* ===================== CONTENIDO: IMAGEN ===================== */
				$this->start_controls_section( 'section_image', [
					'label' => 'Imagen central',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'image', [
					'label'   => 'Imagen',
					'type'    => \Elementor\Controls_Manager::MEDIA,
					'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
					'dynamic' => [ 'active' => true ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Image_Size::get_type(), [
					'name'    => 'image',
					'default' => 'large',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: DESTACADOS ===================== */
				$this->start_controls_section( 'section_items', [
					'label' => 'Destacados',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'items_hint', [
					'type'            => \Elementor\Controls_Manager::RAW_HTML,
					'raw'             => 'Cada elemento es una <b>fila</b>. Deja vacÃ­o un lado si en esa fila solo quieres destacado en el otro.',
					'content_classes' => 'elementor-descriptor',
				] );

				$items = new \Elementor\Repeater();

				$items->add_control( 'left_heading', [
					'label' => 'Lado izquierdo',
					'type'  => \Elementor\Controls_Manager::HEADING,
				] );

				$items->add_control( 'left_title', [
					'label'   => 'TÃ­tulo',
					'type'    => \Elementor\Controls_Manager::TEXT,
					'dynamic' => [ 'active' => true ],
				] );

				$items->add_control( 'left_content', [
					'label'   => 'Contenido',
					'type'    => \Elementor\Controls_Manager::TEXTAREA,
					'rows'    => 3,
					'dynamic' => [ 'active' => true ],
				] );

				$items->add_control( 'right_heading', [
					'label'     => 'Lado derecho',
					'type'      => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				] );

				$items->add_control( 'right_title', [
					'label'   => 'TÃ­tulo',
					'type'    => \Elementor\Controls_Manager::TEXT,
					'dynamic' => [ 'active' => true ],
				] );

				$items->add_control( 'right_content', [
					'label'   => 'Contenido',
					'type'    => \Elementor\Controls_Manager::TEXTAREA,
					'rows'    => 3,
					'dynamic' => [ 'active' => true ],
				] );

				$this->add_control( 'items', [
					'label'       => 'Filas',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $items->get_controls(),
					'default'     => [
						[
							'left_title'    => 'Sonido envolvente',
							'left_content'  => 'Audio de alta fidelidad con graves profundos y agudos nÃ­tidos.',
							'right_title'   => 'CancelaciÃ³n de ruido',
							'right_content' => 'AÃ­slate del entorno con la cancelaciÃ³n activa adaptativa.',
						],
						[
							'left_title'    => 'BaterÃ­a de 40 horas',
							'left_content'  => 'AutonomÃ­a para semanas de uso con una sola carga.',
							'right_title'   => 'Carga rÃ¡pida',
							'right_content' => '10 minutos de carga equivalen a 5 horas de reproducciÃ³n.',
						],
						[
							'left_title'    => 'DiseÃ±o ligero',
							'left_content'  => 'Materiales premium y almohadillas ergonÃ³micas.',
							'right_title'   => 'ConexiÃ³n estable',
							'right_content' => 'Bluetooth de Ãºltima generaciÃ³n y emparejamiento mÃºltiple.',
						],
					],
					'title_field' => '{{{ left_title || right_title }}}',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: AJUSTES ===================== */
				$this->start_controls_section( 'section_settings', [
					'label' => 'Ajustes',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'direction', [
					'label'   => 'DirecciÃ³n del contenido',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'ltr' => 'Izquierda a derecha (LTR)',
						'rtl' => 'Derecha a izquierda (RTL)',
					],
					'default' => 'ltr',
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
					'default' => 'h4',
				] );

				$this->add_control( 'stack_breakpoint', [
					'label'     => 'Apilar en pantallas de hasta',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'none' => 'No apilar',
						'767'  => 'MÃ³vil (767px)',
						'1024' => 'Tablet (1024px)',
					],
					'default'   => '767',
					'separator' => 'before',
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: DISEÃ‘O ===================== */
				$this->start_controls_section( 'style_layout', [
					'label' => 'DiseÃ±o',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'image_col_width', [
					'label'      => 'Ancho de la columna de imagen',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%', 'vw' ],
					'range'      => [
						'px' => [ 'min' => 100, 'max' => 1200 ],
						'%'  => [ 'min' => 10, 'max' => 80 ],
						'vw' => [ 'min' => 10, 'max' => 80 ],
					],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph' => 'grid-template-columns: minmax(0,1fr) {{SIZE}}{{UNIT}} minmax(0,1fr);',
					],
				] );

				$this->add_responsive_control( 'column_gap', [
					'label'      => 'SeparaciÃ³n horizontal',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph' => 'column-gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'row_gap', [
					'label'      => 'SeparaciÃ³n entre filas',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 160 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph' => 'row-gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'block_valign', [
					'label'     => 'AlineaciÃ³n vertical de cada bloque',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'start'  => 'Arriba',
						'center' => 'Centro',
						'end'    => 'Abajo',
					],
					'default'   => 'center',
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__block' => 'align-self: {{VALUE}};',
					],
				] );

				$this->add_control( 'image_valign', [
					'label'     => 'AlineaciÃ³n vertical de la imagen',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'start'   => 'Arriba',
						'center'  => 'Centro',
						'end'     => 'Abajo',
						'stretch' => 'Estirar',
					],
					'default'   => 'center',
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__img' => 'align-self: {{VALUE}};',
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
					'selector' => '{{WRAPPER}} .giuliari-ph__title',
				] );

				$this->add_control( 'title_color', [
					'label'     => 'Color',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__title' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'title_color_hover', [
					'label'     => 'Color al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__block:hover .giuliari-ph__title' => 'color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'title_spacing', [
					'label'      => 'Espacio inferior',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: CONTENIDO ===================== */
				$this->start_controls_section( 'style_content', [
					'label' => 'Contenido',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'content_typography',
					'selector' => '{{WRAPPER}} .giuliari-ph__content',
				] );

				$this->add_control( 'content_color', [
					'label'     => 'Color',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__content' => 'color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: PUNTO Y LÃNEA ===================== */
				$this->start_controls_section( 'style_mark', [
					'label' => 'Punto y lÃ­nea',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'dot_size', [
					'label'      => 'TamaÃ±o del punto',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__mark'          => 'height: {{SIZE}}{{UNIT}};',
						'{{WRAPPER}} .giuliari-ph__mark::after'   => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'dot_color', [
					'label'     => 'Color del punto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__mark::after' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'dot_color_hover', [
					'label'     => 'Color del punto (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__block:hover .giuliari-ph__mark::after' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'dot_radius', [
					'label'      => 'Redondeo del punto',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ '%' ],
					'range'      => [ '%' => [ 'min' => 0, 'max' => 50 ] ],
					'default'    => [ 'unit' => '%', 'size' => 50 ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__mark::after' => 'border-radius: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'line_width', [
					'label'      => 'Grosor de la lÃ­nea',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 12 ] ],
					'separator'  => 'before',
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__mark::before' => 'height: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'line_color', [
					'label'     => 'Color de la lÃ­nea',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__mark::before' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'line_color_hover', [
					'label'     => 'Color de la lÃ­nea (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__block:hover .giuliari-ph__mark::before' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'line_length', [
					'label'      => 'Longitud de la lÃ­nea',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%' ],
					'range'      => [
						'px' => [ 'min' => 0, 'max' => 400 ],
						'%'  => [ 'min' => 0, 'max' => 100 ],
					],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__mark' => 'width: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'mark_gap', [
					'label'      => 'SeparaciÃ³n entre texto y lÃ­nea',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__block' => 'gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'mark_valign', [
					'label'     => 'PosiciÃ³n vertical del punto respecto al texto',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'flex-start' => 'Arriba',
						'center'     => 'Centro',
						'flex-end'   => 'Abajo',
					],
					'default'   => 'center',
					'selectors' => [
						'{{WRAPPER}} .giuliari-ph__block' => 'align-items: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: IMAGEN ===================== */
				$this->start_controls_section( 'style_image', [
					'label' => 'Imagen',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'image_width', [
					'label'      => 'Ancho de la imagen',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ '%', 'px' ],
					'range'      => [
						'%'  => [ 'min' => 10, 'max' => 100 ],
						'px' => [ 'min' => 50, 'max' => 1200 ],
					],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__img img' => 'width: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'image_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-ph__img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
					'name'     => 'image_shadow',
					'selector' => '{{WRAPPER}} .giuliari-ph__img img',
				] );

				$this->end_controls_section();
			}

			/* ---------------------------------------------------------
			 * Render
			 * ------------------------------------------------------- */

			private function print_base_css() {
				static $printed = false;
				if ( $printed ) {
					return;
				}
				$printed = true;
				?>
				<style>
					.giuliari-ph{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr) minmax(0,1fr);column-gap:24px;row-gap:32px;align-items:center;width:100%}
					.giuliari-ph__img{grid-column:2;text-align:center;align-self:center;min-width:0}
					.giuliari-ph__img img{max-width:100%;height:auto;display:inline-block;vertical-align:middle}
					.giuliari-ph__block{display:flex;align-items:center;align-self:center;gap:12px;min-width:0}
					.giuliari-ph__block--start{grid-column:1;text-align:end}
					.giuliari-ph__block--end{grid-column:3;text-align:start}
					.giuliari-ph__text{flex:1 1 auto;min-width:0}
					.giuliari-ph__title{margin:0 0 6px;font-size:1.1rem;font-weight:600;line-height:1.3;transition:color .25s ease}
					.giuliari-ph__content{margin:0;font-size:.95rem;line-height:1.5}
					.giuliari-ph__content p{margin:0}
					.giuliari-ph__mark{position:relative;flex:0 0 auto;width:60px;height:10px}
					.giuliari-ph__mark::before{content:"";position:absolute;top:50%;inset-inline-start:0;inset-inline-end:0;height:1px;background:#111827;transform:translateY(-50%);transition:background-color .25s ease}
					.giuliari-ph__mark::after{content:"";position:absolute;top:50%;width:10px;height:10px;border-radius:50%;background:#111827;transform:translateY(-50%);transition:background-color .25s ease}
					.giuliari-ph__block--start .giuliari-ph__mark::after{inset-inline-end:0}
					.giuliari-ph__block--end .giuliari-ph__mark::after{inset-inline-start:0}
				</style>
				<?php
			}

			private function print_stack_css( $breakpoint ) {
				if ( ! in_array( (string) $breakpoint, [ '767', '1024' ], true ) ) {
					return;
				}
				$bp  = (int) $breakpoint;
				$sel = '.elementor-element-' . $this->get_id() . ' .giuliari-ph';
				?>
				<style>
					@media (max-width:<?php echo (int) $bp; ?>px){
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?>{grid-template-columns:minmax(0,1fr)!important}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-ph__img{grid-column:1!important;grid-row:auto!important;order:-1}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-ph__block{grid-column:1!important;grid-row:auto!important;text-align:start!important}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-ph__mark{display:none}
					}
				</style>
				<?php
			}

			private function render_block( $side, $row, $title, $content, $tag ) {
				if ( '' === trim( (string) $title ) && '' === trim( (string) $content ) ) {
					return;
				}

				$mark = '<span class="giuliari-ph__mark" aria-hidden="true"></span>';

				echo '<div class="giuliari-ph__block giuliari-ph__block--' . esc_attr( $side ) . '" style="grid-row:' . (int) $row . '">';

				if ( 'end' === $side ) {
					echo $mark; // phpcs:ignore WordPress.Security.EscapeOutput
				}

				echo '<div class="giuliari-ph__text">';
				if ( '' !== trim( (string) $title ) ) {
					echo '<' . tag_escape( $tag ) . ' class="giuliari-ph__title">' . esc_html( $title ) . '</' . tag_escape( $tag ) . '>';
				}
				if ( '' !== trim( (string) $content ) ) {
					echo '<div class="giuliari-ph__content">' . nl2br( wp_kses_post( $content ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</div>';

				if ( 'start' === $side ) {
					echo $mark; // phpcs:ignore WordPress.Security.EscapeOutput
				}

				echo '</div>';
			}

			protected function render() {
				$s     = $this->get_settings_for_display();
				$items = ! empty( $s['items'] ) ? $s['items'] : [];
				$count = max( 1, count( $items ) );
				$dir   = ( ! empty( $s['direction'] ) && 'rtl' === $s['direction'] ) ? 'rtl' : 'ltr';
				$tag   = \Elementor\Utils::validate_html_tag( $s['title_tag'] );

				$this->print_base_css();
				$this->print_stack_css( isset( $s['stack_breakpoint'] ) ? $s['stack_breakpoint'] : '767' );

				echo '<div class="giuliari-ph" dir="' . esc_attr( $dir ) . '">';

				// Imagen central (ocupa todas las filas).
				echo '<div class="giuliari-ph__img" style="grid-row:1 / span ' . (int) $count . '">';
				if ( ! empty( $s['image']['url'] ) ) {
					echo \Elementor\Group_Control_Image_Size::get_attachment_image_html( $s, 'image' ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</div>';

				// Destacados: lado inicio (izquierda en LTR) y lado final (derecha en LTR).
				$row = 1;
				foreach ( $items as $item ) {
					$this->render_block( 'start', $row, $item['left_title'], $item['left_content'], $tag );
					$this->render_block( 'end', $row, $item['right_title'], $item['right_content'], $tag );
					$row++;
				}

				echo '</div>';
			}
		}
}
