<?php
/**
 * Widget: Pie Chart
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- 1. Assets (CSS + JS inline, sin archivos externos) ---------- */
if ( ! function_exists( 'giuliari_pc_register_assets' ) ) {
	function giuliari_pc_register_assets() {

		if ( ! wp_style_is( 'giuliari-pie-chart', 'registered' ) ) {
			wp_register_style( 'giuliari-pie-chart', false, [], '1.0.0' );
			wp_add_inline_style( 'giuliari-pie-chart', '
.gpc-wrap{display:flex;flex-direction:column;align-items:center;text-align:center;--gpc-bar:#6c63ff;--gpc-bar2:#ff6584;--gpc-track:#eeeeee}
.gpc-chart{position:relative;width:200px;max-width:100%;aspect-ratio:1/1}
.gpc-chart > svg{width:100%;height:100%;display:block;transform:rotate(-90deg);overflow:visible}
.gpc-track{fill:none;stroke:var(--gpc-track)}
.gpc-bar{fill:none}
.gpc-center{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;line-height:1}
.gpc-center i,.gpc-center svg{width:1em;height:1em;font-size:inherit}
.gpc-title{margin:18px 0 0}
.gpc-desc{margin:8px 0 0}
' );
		}

		if ( ! wp_script_is( 'giuliari-pie-chart', 'registered' ) ) {
			wp_register_script( 'giuliari-pie-chart', false, [ 'jquery', 'elementor-frontend' ], '1.0.0', true );
			wp_add_inline_script( 'giuliari-pie-chart', <<<'JS'
(function($){
	function initChart($scope){
		var el = $scope.find('.gpc-chart')[0];
		if(!el || el.dataset.gpcInit === '1') return;
		el.dataset.gpcInit = '1';

		var pct      = parseFloat(el.dataset.percent) || 0;
		var duration = parseInt(el.dataset.duration, 10) || 0;
		var bar      = el.querySelector('.gpc-bar');
		var num      = el.querySelector('.gpc-num');
		var mode     = el.dataset.center;
		var value    = parseFloat(el.dataset.value) || 0;
		var decimals = parseInt(el.dataset.decimals, 10) || 0;
		var isEditor = document.body.classList.contains('elementor-editor-active');

		bar.style.strokeDashoffset = 100;

		function ease(t){ return 1 - Math.pow(1 - t, 3); }

		function run(){
			var start = null;
			function step(ts){
				if(!start) start = ts;
				var p = duration > 0 ? Math.min((ts - start) / duration, 1) : 1;
				var e = ease(p);
				bar.style.strokeDashoffset = 100 - (pct * e);
				if(num){
					var target = (mode === 'value') ? value : pct;
					num.textContent = (target * e).toFixed(decimals);
				}
				if(p < 1) requestAnimationFrame(step);
			}
			requestAnimationFrame(step);
		}

		if(isEditor || !('IntersectionObserver' in window)){
			run();
		} else {
			var io = new IntersectionObserver(function(entries){
				entries.forEach(function(en){
					if(en.isIntersecting){ run(); io.disconnect(); }
				});
			}, { threshold: 0.3 });
			io.observe(el);
		}
	}

	$(window).on('elementor/frontend/init', function(){
		elementorFrontend.hooks.addAction('frontend/element_ready/giuliari_pie_chart.default', initChart);
	});
})(jQuery);
JS
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'giuliari_pc_register_assets', 5 );
add_action( 'elementor/frontend/after_register_styles', 'giuliari_pc_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'giuliari_pc_register_assets' );
add_action( 'elementor/editor/after_enqueue_scripts', 'giuliari_pc_register_assets' );

/* ---------- 2. Registro del widget ---------- */

if ( ! class_exists( 'Giuliari_Pie_Chart_Widget' ) ) {
		class Giuliari_Pie_Chart_Widget extends \Elementor\Widget_Base {

			public function get_name()       { return 'giuliari_pie_chart'; }
			public function get_title()      { return esc_html__( 'Pie Chart', 'giuliari' ); }
			public function get_icon()       { return 'eicon-chart-pie'; }
			public function get_categories() { return [ 'giuliari-widgets' ]; }
			public function get_keywords()   { return [ 'pie', 'chart', 'circular', 'progress', 'donut', 'grafico' ]; }
			public function get_style_depends()  { return [ 'giuliari-pie-chart' ]; }
			public function get_script_depends() { return [ 'giuliari-pie-chart' ]; }

			protected function register_controls() {
				$C = '\Elementor\Controls_Manager';

				/* ===== CONTENIDO: GrÃ¡fico ===== */
				$this->start_controls_section( 'sec_chart', [ 'label' => esc_html__( 'GrÃ¡fico', 'giuliari' ) ] );

				$this->add_control( 'chart_type', [
					'label'   => esc_html__( 'Tipo', 'giuliari' ),
					'type'    => $C::SELECT,
					'default' => 'donut',
					'options' => [
						'donut' => esc_html__( 'Donut (anillo)', 'giuliari' ),
						'pie'   => esc_html__( 'Pie (relleno)', 'giuliari' ),
					],
				] );

				$this->add_control( 'value', [
					'label'   => esc_html__( 'Valor', 'giuliari' ),
					'type'    => $C::NUMBER,
					'default' => 75,
					'min'     => 0,
					'step'    => 0.1,
				] );

				$this->add_control( 'max_value', [
					'label'   => esc_html__( 'Valor mÃ¡ximo', 'giuliari' ),
					'type'    => $C::NUMBER,
					'default' => 100,
					'min'     => 1,
				] );

				$this->add_control( 'duration', [
					'label'   => esc_html__( 'DuraciÃ³n animaciÃ³n (ms)', 'giuliari' ),
					'type'    => $C::NUMBER,
					'default' => 1500,
					'min'     => 0,
					'step'    => 100,
				] );

				$this->end_controls_section();

				/* ===== CONTENIDO: Centro ===== */
				$this->start_controls_section( 'sec_center', [ 'label' => esc_html__( 'Contenido central', 'giuliari' ) ] );

				$this->add_control( 'center_type', [
					'label'   => esc_html__( 'Mostrar', 'giuliari' ),
					'type'    => $C::SELECT,
					'default' => 'percent',
					'options' => [
						'percent' => esc_html__( 'Porcentaje', 'giuliari' ),
						'value'   => esc_html__( 'Valor', 'giuliari' ),
						'text'    => esc_html__( 'Texto personalizado', 'giuliari' ),
						'icon'    => esc_html__( 'Icono', 'giuliari' ),
						'none'    => esc_html__( 'Nada', 'giuliari' ),
					],
				] );

				$this->add_control( 'decimals', [
					'label'     => esc_html__( 'Decimales', 'giuliari' ),
					'type'      => $C::NUMBER,
					'default'   => 0,
					'min'       => 0,
					'max'       => 3,
					'condition' => [ 'center_type' => [ 'percent', 'value' ] ],
				] );

				$this->add_control( 'prefix', [
					'label'     => esc_html__( 'Prefijo', 'giuliari' ),
					'type'      => $C::TEXT,
					'condition' => [ 'center_type' => [ 'percent', 'value' ] ],
				] );

				$this->add_control( 'suffix', [
					'label'     => esc_html__( 'Sufijo', 'giuliari' ),
					'type'      => $C::TEXT,
					'default'   => '%',
					'condition' => [ 'center_type' => [ 'percent', 'value' ] ],
				] );

				$this->add_control( 'center_text', [
					'label'     => esc_html__( 'Texto', 'giuliari' ),
					'type'      => $C::TEXT,
					'default'   => '75',
					'condition' => [ 'center_type' => 'text' ],
				] );

				$this->add_control( 'center_icon', [
					'label'     => esc_html__( 'Icono', 'giuliari' ),
					'type'      => $C::ICONS,
					'default'   => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
					'condition' => [ 'center_type' => 'icon' ],
				] );

				$this->end_controls_section();

				/* ===== CONTENIDO: Textos ===== */
				$this->start_controls_section( 'sec_text', [ 'label' => esc_html__( 'TÃ­tulo y descripciÃ³n', 'giuliari' ) ] );

				$this->add_control( 'title', [
					'label'       => esc_html__( 'TÃ­tulo', 'giuliari' ),
					'type'        => $C::TEXT,
					'default'     => esc_html__( 'Mi habilidad', 'giuliari' ),
					'label_block' => true,
				] );

				$this->add_control( 'title_tag', [
					'label'   => esc_html__( 'Etiqueta HTML', 'giuliari' ),
					'type'    => $C::SELECT,
					'default' => 'h4',
					'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div', 'p' => 'p' ],
				] );

				$this->add_control( 'description', [
					'label'   => esc_html__( 'DescripciÃ³n', 'giuliari' ),
					'type'    => $C::TEXTAREA,
					'default' => '',
				] );

				$this->end_controls_section();

				/* ===== ESTILO: GrÃ¡fico ===== */
				$this->start_controls_section( 'st_chart', [
					'label' => esc_html__( 'GrÃ¡fico', 'giuliari' ),
					'tab'   => $C::TAB_STYLE,
				] );

				$this->add_responsive_control( 'size', [
					'label'      => esc_html__( 'TamaÃ±o', 'giuliari' ),
					'type'       => $C::SLIDER,
					'size_units' => [ 'px', '%' ],
					'range'      => [ 'px' => [ 'min' => 80, 'max' => 600 ], '%' => [ 'min' => 10, 'max' => 100 ] ],
					'default'    => [ 'size' => 200, 'unit' => 'px' ],
					'selectors'  => [ '{{WRAPPER}} .gpc-chart' => 'width:{{SIZE}}{{UNIT}};' ],
				] );

				$this->add_control( 'stroke_width', [
					'label'     => esc_html__( 'Grosor del anillo', 'giuliari' ),
					'type'      => $C::SLIDER,
					'range'     => [ 'px' => [ 'min' => 1, 'max' => 40 ] ],
					'default'   => [ 'size' => 10 ],
					'condition' => [ 'chart_type' => 'donut' ],
				] );

				$this->add_control( 'line_cap', [
					'label'     => esc_html__( 'Extremos', 'giuliari' ),
					'type'      => $C::SELECT,
					'default'   => 'round',
					'options'   => [
						'round' => esc_html__( 'Redondeados', 'giuliari' ),
						'butt'  => esc_html__( 'Rectos', 'giuliari' ),
					],
					'condition' => [ 'chart_type' => 'donut' ],
				] );

				$this->add_control( 'track_color', [
					'label'     => esc_html__( 'Color del fondo', 'giuliari' ),
					'type'      => $C::COLOR,
					'default'   => '#eeeeee',
					'selectors' => [ '{{WRAPPER}} .gpc-wrap' => '--gpc-track:{{VALUE}};' ],
				] );

				$this->add_control( 'use_gradient', [
					'label'        => esc_html__( 'Usar degradado', 'giuliari' ),
					'type'         => $C::SWITCHER,
					'return_value' => 'yes',
				] );

				$this->add_control( 'bar_color', [
					'label'     => esc_html__( 'Color de la barra', 'giuliari' ),
					'type'      => $C::COLOR,
					'default'   => '#6c63ff',
					'selectors' => [ '{{WRAPPER}} .gpc-wrap' => '--gpc-bar:{{VALUE}};' ],
				] );

				$this->add_control( 'bar_color2', [
					'label'     => esc_html__( 'Color final del degradado', 'giuliari' ),
					'type'      => $C::COLOR,
					'default'   => '#ff6584',
					'selectors' => [ '{{WRAPPER}} .gpc-wrap' => '--gpc-bar2:{{VALUE}};' ],
					'condition' => [ 'use_gradient' => 'yes' ],
				] );

				$this->end_controls_section();

				/* ===== ESTILO: Centro ===== */
				$this->start_controls_section( 'st_center', [
					'label' => esc_html__( 'Contenido central', 'giuliari' ),
					'tab'   => $C::TAB_STYLE,
				] );

				$this->add_control( 'center_color', [
					'label'     => esc_html__( 'Color', 'giuliari' ),
					'type'      => $C::COLOR,
					'selectors' => [ '{{WRAPPER}} .gpc-center' => 'color:{{VALUE}};' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'center_typo',
					'selector' => '{{WRAPPER}} .gpc-center',
				] );

				$this->end_controls_section();

				/* ===== ESTILO: TÃ­tulo ===== */
				$this->start_controls_section( 'st_title', [
					'label' => esc_html__( 'TÃ­tulo', 'giuliari' ),
					'tab'   => $C::TAB_STYLE,
				] );

				$this->add_control( 'title_color', [
					'label'     => esc_html__( 'Color', 'giuliari' ),
					'type'      => $C::COLOR,
					'selectors' => [ '{{WRAPPER}} .gpc-title' => 'color:{{VALUE}};' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'title_typo',
					'selector' => '{{WRAPPER}} .gpc-title',
				] );

				$this->add_responsive_control( 'title_space', [
					'label'     => esc_html__( 'Espacio superior', 'giuliari' ),
					'type'      => $C::SLIDER,
					'range'     => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
					'selectors' => [ '{{WRAPPER}} .gpc-title' => 'margin-top:{{SIZE}}{{UNIT}};' ],
				] );

				$this->end_controls_section();

				/* ===== ESTILO: DescripciÃ³n ===== */
				$this->start_controls_section( 'st_desc', [
					'label' => esc_html__( 'DescripciÃ³n', 'giuliari' ),
					'tab'   => $C::TAB_STYLE,
				] );

				$this->add_control( 'desc_color', [
					'label'     => esc_html__( 'Color', 'giuliari' ),
					'type'      => $C::COLOR,
					'selectors' => [ '{{WRAPPER}} .gpc-desc' => 'color:{{VALUE}};' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'desc_typo',
					'selector' => '{{WRAPPER}} .gpc-desc',
				] );

				$this->end_controls_section();
			}

			protected function render() {
				$s  = $this->get_settings_for_display();
				$id = 'gpc-' . $this->get_id();

				$max   = max( 1, floatval( $s['max_value'] ) );
				$value = max( 0, floatval( $s['value'] ) );
				$pct   = min( 100, ( $value / $max ) * 100 );

				$is_pie   = ( 'pie' === $s['chart_type'] );
				$sw       = $is_pie ? 50 : max( 1, floatval( $s['stroke_width']['size'] ?? 10 ) );
				$r        = $is_pie ? 25 : ( 50 - $sw / 2 );
				$cap      = $is_pie ? 'butt' : ( $s['line_cap'] ?: 'round' );
				$gradient = ( 'yes' === $s['use_gradient'] );
				$stroke   = $gradient ? "url(#{$id}-grad)" : 'var(--gpc-bar)';
				$decimals = intval( $s['decimals'] );
				$center   = $s['center_type'];
				$tag      = in_array( $s['title_tag'], [ 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p' ], true ) ? $s['title_tag'] : 'h4';
				?>
				<div class="gpc-wrap">
					<div class="gpc-chart"
						data-percent="<?php echo esc_attr( $pct ); ?>"
						data-value="<?php echo esc_attr( $value ); ?>"
						data-decimals="<?php echo esc_attr( $decimals ); ?>"
						data-duration="<?php echo esc_attr( intval( $s['duration'] ) ); ?>"
						data-center="<?php echo esc_attr( $center ); ?>">

						<svg viewBox="0 0 100 100" aria-hidden="true">
							<?php if ( $gradient ) : ?>
							<defs>
								<linearGradient id="<?php echo esc_attr( $id ); ?>-grad" x1="0%" y1="0%" x2="100%" y2="100%">
									<stop offset="0%"   style="stop-color:var(--gpc-bar)"/>
									<stop offset="100%" style="stop-color:var(--gpc-bar2)"/>
								</linearGradient>
							</defs>
							<?php endif; ?>
							<circle class="gpc-track" cx="50" cy="50" r="<?php echo esc_attr( $r ); ?>" stroke-width="<?php echo esc_attr( $sw ); ?>"/>
							<circle class="gpc-bar" cx="50" cy="50" r="<?php echo esc_attr( $r ); ?>"
								pathLength="100"
								stroke="<?php echo esc_attr( $stroke ); ?>"
								stroke-width="<?php echo esc_attr( $sw ); ?>"
								stroke-linecap="<?php echo esc_attr( $cap ); ?>"
								stroke-dasharray="100 100"
								stroke-dashoffset="100"/>
						</svg>

						<?php if ( 'none' !== $center ) : ?>
						<div class="gpc-center">
							<?php
							if ( in_array( $center, [ 'percent', 'value' ], true ) ) {
								echo '<span class="gpc-prefix">' . esc_html( $s['prefix'] ) . '</span>';
								echo '<span class="gpc-num">' . esc_html( number_format( 0, $decimals, '.', '' ) ) . '</span>';
								echo '<span class="gpc-suffix">' . esc_html( $s['suffix'] ) . '</span>';
							} elseif ( 'text' === $center ) {
								echo '<span>' . esc_html( $s['center_text'] ) . '</span>';
							} elseif ( 'icon' === $center && ! empty( $s['center_icon']['value'] ) ) {
								\Elementor\Icons_Manager::render_icon( $s['center_icon'], [ 'aria-hidden' => 'true' ] );
							}
							?>
						</div>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $s['title'] ) ) : ?>
						<<?php echo esc_attr( $tag ); ?> class="gpc-title"><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
					<?php endif; ?>

					<?php if ( ! empty( $s['description'] ) ) : ?>
						<p class="gpc-desc"><?php echo esc_html( $s['description'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php
			}
		}
	}
