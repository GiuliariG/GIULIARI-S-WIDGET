<?php
/**
 * Widget: Bullet List
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Bullet_List_Widget' ) ) {
		class Giuliari_Bullet_List_Widget extends \Elementor\Widget_Base {

			public function get_name() {
				return 'giuliari-bullet-list';
			}

			public function get_title() {
				return 'Lista con viÃ±etas';
			}

			public function get_icon() {
				return 'eicon-bullet-list';
			}

			public function get_categories() {
				return [ 'giuliari-widgets' ];
			}

			public function get_keywords() {
				return [ 'lista', 'bullet', 'viÃ±eta', 'lottie', 'icono', 'badge', 'giuliari' ];
			}

			public function get_script_depends() {
				return [ 'giuliari-lottie-player' ];
			}

			/**
			 * Registra el script en el momento que Elementor espera (antes de encolar
			 * las dependencias declaradas en get_script_depends). Si se registra dentro
			 * de render(), Elementor intenta encolarlo antes de que exista y WordPress
			 * dispara un aviso que puede romper visualmente el widget en el editor.
			 */
			protected function register_scripts() {
				wp_register_script(
					'giuliari-lottie-player',
					'https://cdnjs.cloudflare.com/ajax/libs/lottie-player/1.0.0/lottie-player.js',
					[],
					'1.0.0',
					true
				);
			}

			/* ---------------------------------------------------------
			 * Controles
			 * ------------------------------------------------------- */

			protected function register_controls() {

				/* ===================== CONTENIDO: ELEMENTOS ===================== */
				$this->start_controls_section( 'section_items', [
					'label' => 'Elementos de la lista',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$repeater = new \Elementor\Repeater();

				$repeater->add_control( 'bullet_type', [
					'label'   => 'Tipo de viÃ±eta',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'icon'  => 'Icono',
						'image' => 'Imagen',
						'lottie' => 'AnimaciÃ³n Lottie',
						'text'  => 'Texto',
					],
					'default' => 'icon',
				] );

				$repeater->add_control( 'selected_icon', [
					'label'     => 'Icono',
					'type'      => \Elementor\Controls_Manager::ICONS,
					'default'   => [ 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ],
					'condition' => [ 'bullet_type' => 'icon' ],
				] );

				$repeater->add_control( 'image', [
					'label'     => 'Imagen',
					'type'      => \Elementor\Controls_Manager::MEDIA,
					'condition' => [ 'bullet_type' => 'image' ],
				] );

				$repeater->add_control( 'lottie_url', [
					'label'       => 'URL del archivo Lottie (.json)',
					'type'        => \Elementor\Controls_Manager::TEXT,
					'placeholder' => 'https://ejemplo.com/animacion.json',
					'condition'   => [ 'bullet_type' => 'lottie' ],
				] );

				$repeater->add_control( 'lottie_loop', [
					'label'        => 'Repetir en bucle',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
					'condition'    => [ 'bullet_type' => 'lottie' ],
				] );

				$repeater->add_control( 'lottie_hover', [
					'label'        => 'Reproducir solo al pasar el ratÃ³n',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
					'condition'    => [ 'bullet_type' => 'lottie' ],
				] );

				$repeater->add_control( 'bullet_text', [
					'label'     => 'Texto de la viÃ±eta',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => '01',
					'condition' => [ 'bullet_type' => 'text' ],
				] );

				$repeater->add_control( 'title', [
					'label'     => 'TÃ­tulo',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Elemento de la lista',
					'dynamic'   => [ 'active' => true ],
					'separator' => 'before',
				] );

				$repeater->add_control( 'description', [
					'label'   => 'DescripciÃ³n',
					'type'    => \Elementor\Controls_Manager::TEXTAREA,
					'rows'    => 2,
					'dynamic' => [ 'active' => true ],
				] );

				$repeater->add_control( 'link', [
					'label'   => 'Enlace (opcional)',
					'type'    => \Elementor\Controls_Manager::URL,
					'dynamic' => [ 'active' => true ],
				] );

				$repeater->add_control( 'show_badge', [
					'label'        => 'Mostrar badge',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
					'separator'    => 'before',
				] );

				$repeater->add_control( 'badge_text', [
					'label'     => 'Texto del badge',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Nuevo',
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'show_badge' => 'yes' ],
				] );

				$repeater->add_control( 'badge_color', [
					'label'     => 'Color de fondo del badge',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} {{CURRENT_ITEM}} .giuliari-bl__badge' => 'background-color: {{VALUE}};',
					],
					'condition' => [ 'show_badge' => 'yes' ],
				] );

				$this->add_control( 'items', [
					'label'       => 'Elementos',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $repeater->get_controls(),
					'default'     => [
						[
							'title'       => 'DiseÃ±o responsivo',
							'description' => 'Se ve perfecto en cualquier dispositivo y tamaÃ±o de pantalla.',
						],
						[
							'title'       => 'Muchas opciones de personalizaciÃ³n',
							'description' => 'Ajusta colores, tipografÃ­as y espaciados a tu gusto.',
						],
						[
							'title'       => 'Animaciones Lottie',
							'description' => 'Usa animaciones ligeras en lugar de GIFs pesados.',
							'show_badge'  => 'yes',
							'badge_text'  => 'Nuevo',
						],
						[
							'title'       => 'Gratis para usar',
							'description' => 'Este widget no requiere ningÃºn plugin de pago.',
						],
					],
					'title_field' => '{{{ title }}}',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: DISEÃ‘O ===================== */
				$this->start_controls_section( 'section_layout', [
					'label' => 'DiseÃ±o',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_responsive_control( 'layout', [
					'label'                => 'DirecciÃ³n de la lista',
					'type'                 => \Elementor\Controls_Manager::SELECT,
					'options'              => [
						'vertical'   => 'Vertical',
						'horizontal' => 'Horizontal',
					],
					'default'              => 'vertical',
					'mobile_default'       => 'vertical',
					'selectors_dictionary' => [
						'vertical'   => 'column',
						'horizontal' => 'row',
					],
					'selectors'            => [
						'{{WRAPPER}} .giuliari-bl' => 'flex-direction: {{VALUE}};',
					],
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
					'default' => 'h5',
				] );

				$this->add_control( 'hover_effect', [
					'label'     => 'Efecto al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'none'      => 'Ninguno',
						'slide'     => 'Deslizar viÃ±eta',
						'zoom'      => 'Ampliar viÃ±eta',
						'bg'        => 'Cambiar fondo del elemento',
					],
					'default'   => 'slide',
					'separator' => 'before',
				] );

				$this->add_control( 'entrance_animation', [
					'label'        => 'AnimaciÃ³n de entrada al hacer scroll',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'stagger_delay', [
					'label'     => 'Retraso entre elementos (ms)',
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'min'       => 0,
					'max'       => 400,
					'default'   => 90,
					'condition' => [ 'entrance_animation' => 'yes' ],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: LISTA ===================== */
				$this->start_controls_section( 'style_list', [
					'label' => 'Lista',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'items_gap', [
					'label'      => 'SeparaciÃ³n entre elementos',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
					'default'    => [ 'size' => 20, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl' => 'gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'items_wrap', [
					'label'     => 'Permitir salto de lÃ­nea (horizontal)',
					'type'      => \Elementor\Controls_Manager::SWITCHER,
					'label_on'  => 'SÃ­',
					'label_off' => 'No',
					'return_value' => 'wrap',
					'default'   => 'wrap',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl' => 'flex-wrap: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: VIÃ‘ETA ===================== */
				$this->start_controls_section( 'style_bullet', [
					'label' => 'ViÃ±eta',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'bullet_size', [
					'label'      => 'TamaÃ±o',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 10, 'max' => 150 ] ],
					'default'    => [ 'size' => 36, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__bullet'     => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
						'{{WRAPPER}} .giuliari-bl__bullet svg' => 'width: 55%; height: 55%;',
					],
				] );

				$this->add_control( 'bullet_icon_color', [
					'label'     => 'Color del icono / texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__bullet' => 'color: {{VALUE}}; fill: {{VALUE}};',
					],
				] );

				$this->add_control( 'bullet_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#eef2ff',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__bullet' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'bullet_icon_color_hover', [
					'label'     => 'Color al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__item:hover .giuliari-bl__bullet' => 'color: {{VALUE}}; fill: {{VALUE}};',
					],
				] );

				$this->add_control( 'bullet_bg_hover', [
					'label'     => 'Color de fondo al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__item:hover .giuliari-bl__bullet' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'bullet_radius', [
					'label'      => 'Redondeo',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ '%', 'px' ],
					'range'      => [
						'%'  => [ 'min' => 0, 'max' => 50 ],
						'px' => [ 'min' => 0, 'max' => 60 ],
					],
					'default'    => [ 'unit' => '%', 'size' => 50 ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__bullet' => 'border-radius: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'bullet_gap', [
					'label'      => 'SeparaciÃ³n con el texto',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
					'default'    => [ 'size' => 14, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__item' => 'gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: TÃTULO Y DESCRIPCIÃ“N ===================== */
				$this->start_controls_section( 'style_text', [
					'label' => 'TÃ­tulo y descripciÃ³n',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'title_typography',
					'label'    => 'TipografÃ­a del tÃ­tulo',
					'selector' => '{{WRAPPER}} .giuliari-bl__title',
				] );

				$this->add_control( 'title_color', [
					'label'     => 'Color del tÃ­tulo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__title' => 'color: {{VALUE}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'      => 'desc_typography',
					'label'     => 'TipografÃ­a de la descripciÃ³n',
					'separator' => 'before',
					'selector'  => '{{WRAPPER}} .giuliari-bl__description',
				] );

				$this->add_control( 'desc_color', [
					'label'     => 'Color de la descripciÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__description' => 'color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: BADGE ===================== */
				$this->start_controls_section( 'style_badge', [
					'label' => 'Badge',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'badge_typography',
					'selector' => '{{WRAPPER}} .giuliari-bl__badge',
				] );

				$this->add_control( 'badge_text_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'default'   => '#ffffff',
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__badge' => 'color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'badge_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'badge_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'default'    => [ 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: ELEMENTO ===================== */
				$this->start_controls_section( 'style_item', [
					'label' => 'Elemento (contenedor)',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_control( 'item_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__item' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'item_bg_hover', [
					'label'     => 'Color de fondo al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-bl__item:hover' => 'background-color: {{VALUE}};',
					],
					'condition' => [ 'hover_effect' => 'bg' ],
				] );

				$this->add_responsive_control( 'item_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'item_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-bl__item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
					'name'     => 'item_border',
					'selector' => '{{WRAPPER}} .giuliari-bl__item',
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
					.giuliari-bl{display:flex;flex-direction:column;gap:20px;width:100%;list-style:none;margin:0;padding:0}
					.giuliari-bl__item{position:relative;display:flex;align-items:flex-start;gap:14px;text-decoration:none;color:inherit;transition:background-color .25s ease;opacity:1;transform:none}
					.giuliari-bl__item[data-animate="yes"]{opacity:0;transform:translateY(16px);transition:opacity .5s ease,transform .5s ease,background-color .25s ease}
					.giuliari-bl__item.is-visible{opacity:1;transform:none}
					a.giuliari-bl__item{cursor:pointer}
					.giuliari-bl__bullet{flex:0 0 auto;width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:#eef2ff;border-radius:50%;color:#4338ca;font-weight:700;font-size:.85rem;line-height:1;overflow:hidden;transition:transform .3s ease,background-color .3s ease,color .3s ease}
					.giuliari-bl__bullet img{width:100%;height:100%;object-fit:cover;border-radius:inherit}
					.giuliari-bl__bullet lottie-player{width:100%;height:100%}
					.giuliari-bl__item--slide:hover .giuliari-bl__bullet{transform:translateX(4px)}
					.giuliari-bl__item--zoom:hover .giuliari-bl__bullet{transform:scale(1.15)}
					.giuliari-bl__text{min-width:0;flex:1 1 auto}
					.giuliari-bl__title{margin:0 0 4px;font-size:1rem;font-weight:600;line-height:1.35}
					.giuliari-bl__description{margin:0;font-size:.9rem;line-height:1.5;opacity:.85}
					.giuliari-bl__badge{display:inline-block;margin-left:8px;padding:2px 10px;font-size:.7rem;font-weight:700;line-height:1.6;background:#ef4444;color:#fff;border-radius:20px;vertical-align:middle}
				</style>
				<script>
				(function(){
					function reveal(list){
						var items=list.querySelectorAll('.giuliari-bl__item[data-animate="yes"]:not([data-animate-bound])');
						if(!items.length){return;}
						if(!('IntersectionObserver' in window)){
							items.forEach(function(el){el.setAttribute('data-animate-bound','1');el.classList.add('is-visible');});
							return;
						}
						var io=new IntersectionObserver(function(entries,obs){
							entries.forEach(function(entry){
								if(entry.isIntersecting){
									var el=entry.target;
									var delay=parseInt(el.getAttribute('data-delay')||'0',10);
									setTimeout(function(){el.classList.add('is-visible');},delay);
									obs.unobserve(el);
								}
							});
						},{threshold:.15});
						items.forEach(function(el){el.setAttribute('data-animate-bound','1');io.observe(el);});
					}

					function initHoverLottie(list){
						var players=list.querySelectorAll('lottie-player[data-hover-only="yes"]');
						players.forEach(function(p){
							var item=p.closest('.giuliari-bl__item');
							if(!item||p._giuliariBound){return;}
							p._giuliariBound=true;
							item.addEventListener('mouseenter',function(){
								if(typeof p.play==='function'){p.play();}
							});
							item.addEventListener('mouseleave',function(){
								if(typeof p.stop==='function'){p.stop();}
							});
						});
					}

					function initAll(){
						document.querySelectorAll('.giuliari-bl').forEach(function(list){
							reveal(list);
							initHoverLottie(list);
						});
					}

					// Se ejecuta siempre que este bloque se inserta: tanto en la carga inicial
					// como en cada actualizaciÃ³n en vivo del editor de Elementor, que sustituye
					// el HTML del widget sin recargar la pÃ¡gina completa.
					initAll();
					if(document.readyState==='loading'){
						document.addEventListener('DOMContentLoaded',initAll);
					}
					window.addEventListener('load',initAll);
				})();
				</script>
				<?php
			}

			private function render_bullet( $item ) {
				$type = ! empty( $item['bullet_type'] ) ? $item['bullet_type'] : 'icon';

				switch ( $type ) {

					case 'image':
						if ( ! empty( $item['image']['url'] ) ) {
							echo '<img src="' . esc_url( $item['image']['url'] ) . '" alt="" loading="lazy">';
						}
						break;

					case 'lottie':
						if ( ! empty( $item['lottie_url'] ) ) {
							$loop  = ( ! empty( $item['lottie_loop'] ) && 'yes' === $item['lottie_loop'] ) ? ' loop' : '';
							$hover = ( ! empty( $item['lottie_hover'] ) && 'yes' === $item['lottie_hover'] );
							$auto  = $hover ? '' : ' autoplay';
							echo '<lottie-player src="' . esc_url( $item['lottie_url'] ) . '"' . $loop . $auto . ' data-hover-only="' . ( $hover ? 'yes' : 'no' ) . '"></lottie-player>'; // phpcs:ignore WordPress.Security.EscapeOutput
						}
						break;

					case 'text':
						echo esc_html( isset( $item['bullet_text'] ) ? (string) $item['bullet_text'] : '' );
						break;

					case 'icon':
					default:
						if ( ! empty( $item['selected_icon']['value'] ) ) {
							\Elementor\Icons_Manager::render_icon( $item['selected_icon'], [ 'aria-hidden' => 'true' ] );
						}
						break;
				}
			}

			protected function render() {
				$s     = $this->get_settings_for_display();
				$items = ! empty( $s['items'] ) ? $s['items'] : [];

				if ( ! $items ) {
					return;
				}

				$this->print_base_assets();

				$tag       = tag_escape( \Elementor\Utils::validate_html_tag( $s['title_tag'] ) );
				$hover_map = [
					'slide' => 'giuliari-bl__item--slide',
					'zoom'  => 'giuliari-bl__item--zoom',
					'bg'    => 'giuliari-bl__item--bg',
					'none'  => '',
				];
				$hover_class = isset( $hover_map[ $s['hover_effect'] ] ) ? $hover_map[ $s['hover_effect'] ] : '';
				$animate     = ( 'yes' === $s['entrance_animation'] );
				$delay_step  = max( 0, absint( $s['stagger_delay'] ) );

				echo '<ul class="giuliari-bl">';

				foreach ( $items as $i => $item ) {
					$classes = [ 'giuliari-bl__item', 'elementor-repeater-item-' . $item['_id'] ];
					if ( $hover_class ) {
						$classes[] = $hover_class;
					}

					$has_link = ! empty( $item['link']['url'] );
					$tag_el   = $has_link ? 'a' : 'div';
					$attrs    = '';

					if ( $has_link ) {
						$key = 'bl_link_' . $item['_id'];
						$this->add_link_attributes( $key, $item['link'] );
						$attrs = ' ' . $this->get_render_attribute_string( $key );
					}

					if ( $animate ) {
						$attrs .= ' data-animate="yes" data-delay="' . (int) ( $i * $delay_step ) . '"';
					}

					echo '<li>';
					echo '<' . $tag_el . ' class="' . esc_attr( implode( ' ', $classes ) ) . '"' . $attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

					echo '<span class="giuliari-bl__bullet">';
					$this->render_bullet( $item );
					echo '</span>';

					$item_title       = isset( $item['title'] ) ? (string) $item['title'] : '';
					$item_description = isset( $item['description'] ) ? (string) $item['description'] : '';
					$item_show_badge  = ! empty( $item['show_badge'] ) && 'yes' === $item['show_badge'];
					$item_badge_text  = isset( $item['badge_text'] ) ? (string) $item['badge_text'] : '';

					echo '<span class="giuliari-bl__text">';
					if ( '' !== trim( $item_title ) ) {
						echo '<' . $tag . ' class="giuliari-bl__title">' . esc_html( $item_title ); // phpcs:ignore WordPress.Security.EscapeOutput
						if ( $item_show_badge && '' !== trim( $item_badge_text ) ) {
							echo '<span class="giuliari-bl__badge">' . esc_html( $item_badge_text ) . '</span>';
						}
						echo '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					}
					if ( '' !== trim( $item_description ) ) {
						echo '<p class="giuliari-bl__description">' . nl2br( esc_html( $item_description ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
					}
					echo '</span>';

					echo '</' . $tag_el . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
					echo '</li>';
				}

				echo '</ul>';
			}
		}
}
