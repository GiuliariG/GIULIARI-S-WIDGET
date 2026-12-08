<?php
/**
 * Widget: Floating Petals & Particles
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Floating_Petals_Widget' ) ) {

	class Giuliari_Floating_Petals_Widget extends \Elementor\Widget_Base {

		public function get_name() {
			return 'giuliari-floating-petals';
		}

		public function get_title() {
			return esc_html__( 'Pétalos y Partículas Flotantes', 'giuliari-elements' );
		}

		public function get_icon() {
			return 'eicon-sparkles';
		}

		public function get_categories() {
			return [ 'giuliari-widgets' ];
		}

		public function get_keywords() {
			return [ 'petalos', 'petals', 'sakura', 'particulas', 'canvas', 'nieve', 'confeti', 'efectos', 'giuliari' ];
		}

		protected function register_controls() {
			$c = '\Elementor\Controls_Manager';

			// ===== SECCIÓN: Formas y Colores =====
			$this->start_controls_section(
				'sec_particles',
				[
					'label' => esc_html__( 'Formas y Partículas', 'giuliari-elements' ),
				]
			);

			$this->add_control(
				'formas',
				[
					'label'       => esc_html__( 'Formas activas', 'giuliari-elements' ),
					'type'        => $c::SELECT2,
					'multiple'    => true,
					'options'     => [
						'petalo'  => esc_html__( 'Pétalos (Sakura)', 'giuliari-elements' ),
						'circulo' => esc_html__( 'Círculos / Burbujas', 'giuliari-elements' ),
						'corazon' => esc_html__( 'Corazones', 'giuliari-elements' ),
						'estrella'=> esc_html__( 'Estrellas', 'giuliari-elements' ),
						'copo'    => esc_html__( 'Copos de nieve', 'giuliari-elements' ),
						'confeti' => esc_html__( 'Confeti', 'giuliari-elements' ),
						'brillo'  => esc_html__( 'Destellos / Brillos', 'giuliari-elements' ),
					],
					'default'     => [ 'petalo', 'brillo' ],
					'label_block' => true,
				]
			);

			$this->add_control(
				'colores',
				[
					'label'       => esc_html__( 'Paleta de colores (HEX separados por coma)', 'giuliari-elements' ),
					'type'        => $c::TEXTAREA,
					'rows'        => 2,
					'default'     => '#f2c9cf, #e8b4bd, #f7dde1, #d9a0a8, #e7d3ac',
					'description' => esc_html__( 'Ej: #f2c9cf, #e8b4bd, #f7dde1 (Rosa/Oro) o #c0392b, #1e8449, #ffffff (Navidad)', 'giuliari-elements' ),
				]
			);

			$this->add_control(
				'cantidad',
				[
					'label'   => esc_html__( 'Cantidad en escritorio', 'giuliari-elements' ),
					'type'    => $c::SLIDER,
					'range'   => [
						'px' => [ 'min' => 5, 'max' => 150, 'step' => 1 ],
					],
					'default' => [ 'size' => 45 ],
				]
			);

			$this->add_control(
				'tamano_min',
				[
					'label'   => esc_html__( 'Tamaño mínimo (px)', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => 1,
					'max'     => 30,
					'default' => 4,
				]
			);

			$this->add_control(
				'tamano_max',
				[
					'label'   => esc_html__( 'Tamaño máximo (px)', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => 2,
					'max'     => 60,
					'default' => 12,
				]
			);

			$this->add_control(
				'opacidad_min',
				[
					'label'   => esc_html__( 'Opacidad mínima', 'giuliari-elements' ),
					'type'    => $c::SLIDER,
					'range'   => [
						'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.05 ],
					],
					'default' => [ 'size' => 0.45 ],
				]
			);

			$this->add_control(
				'opacidad_max',
				[
					'label'   => esc_html__( 'Opacidad máxima', 'giuliari-elements' ),
					'type'    => $c::SLIDER,
					'range'   => [
						'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.05 ],
					],
					'default' => [ 'size' => 0.9 ],
				]
			);

			$this->end_controls_section();

			// ===== SECCIÓN: Física y Movimiento =====
			$this->start_controls_section(
				'sec_physics',
				[
					'label' => esc_html__( 'Física y Movimiento', 'giuliari-elements' ),
				]
			);

			$this->add_control(
				'velocidad_min',
				[
					'label'   => esc_html__( 'Velocidad mín. caída', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => 0.1,
					'max'     => 5,
					'step'    => 0.1,
					'default' => 0.6,
				]
			);

			$this->add_control(
				'velocidad_max',
				[
					'label'   => esc_html__( 'Velocidad máx. caída', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => 0.2,
					'max'     => 10,
					'step'    => 0.1,
					'default' => 1.8,
				]
			);

			$this->add_control(
				'balanceo',
				[
					'label'   => esc_html__( 'Balanceo lateral', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => 0,
					'max'     => 4,
					'step'    => 0.1,
					'default' => 1,
					'description' => esc_html__( '0 = caen rectas, 1 = vaivén suave, 2+ = balanceo intenso.', 'giuliari-elements' ),
				]
			);

			$this->add_control(
				'viento',
				[
					'label'   => esc_html__( 'Viento horizontal', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => -3,
					'max'     => 3,
					'step'    => 0.1,
					'default' => 0.2,
					'description' => esc_html__( 'Negativo = viento hacia la izquierda, positivo = derecha.', 'giuliari-elements' ),
				]
			);

			$this->add_control(
				'respetar_movimiento',
				[
					'label'        => esc_html__( 'Respetar "reducir movimiento"', 'giuliari-elements' ),
					'type'         => $c::SWITCHER,
					'default'      => 'yes',
					'return_value' => 'yes',
				]
			);

			$this->end_controls_section();

			// ===== SECCIÓN: Interacción y Contenedor =====
			$this->start_controls_section(
				'sec_interaction',
				[
					'label' => esc_html__( 'Interacción y Alcance', 'giuliari-elements' ),
				]
			);

			$this->add_control(
				'rafaga_clic',
				[
					'label'        => esc_html__( 'Ráfaga de partículas al clic/toque', 'giuliari-elements' ),
					'type'         => $c::SWITCHER,
					'default'      => 'yes',
					'return_value' => 'yes',
				]
			);

			$this->add_control(
				'rafaga_cantidad',
				[
					'label'     => esc_html__( 'Cantidad de la ráfaga', 'giuliari-elements' ),
					'type'      => $c::NUMBER,
					'min'       => 5,
					'max'       => 50,
					'default'   => 15,
					'condition' => [ 'rafaga_clic' => 'yes' ],
				]
			);

			$this->add_control(
				'modo_alcance',
				[
					'label'   => esc_html__( 'Área de cobertura', 'giuliari-elements' ),
					'type'    => $c::SELECT,
					'options' => [
						'pantalla'  => esc_html__( 'Toda la pantalla (Fixed)', 'giuliari-elements' ),
						'padre'     => esc_html__( 'Sección / Contenedor padre', 'giuliari-elements' ),
						'selector'  => esc_html__( 'Selector CSS personalizado', 'giuliari-elements' ),
					],
					'default' => 'pantalla',
				]
			);

			$this->add_control(
				'selector_contenedor',
				[
					'label'       => esc_html__( 'Selector CSS', 'giuliari-elements' ),
					'type'        => $c::TEXT,
					'placeholder' => '.mi-seccion o #hero',
					'condition'   => [ 'modo_alcance' => 'selector' ],
				]
			);

			$this->add_control(
				'z_index',
				[
					'label'   => esc_html__( 'Z-Index del lienzo', 'giuliari-elements' ),
					'type'    => $c::NUMBER,
					'min'     => 0,
					'max'     => 99999,
					'default' => 9998,
				]
			);

			$this->end_controls_section();
		}

		protected function render() {
			$s = $this->get_settings_for_display();
			$uid = 'g-petalos-' . $this->get_id();

			$colores_raw = explode( ',', (string) $s['colores'] );
			$colores = [];
			foreach ( $colores_raw as $c ) {
				$c = trim( $c );
				if ( ! empty( $c ) ) {
					$colores[] = $c;
				}
			}
			if ( empty( $colores ) ) {
				$colores = [ '#f2c9cf', '#e8b4bd', '#f7dde1', '#d9a0a8', '#e7d3ac' ];
			}

			$formas = ! empty( $s['formas'] ) && is_array( $s['formas'] ) ? array_values( $s['formas'] ) : [ 'petalo', 'brillo' ];

			$config = [
				'colores'                    => $colores,
				'formas'                     => $formas,
				'cantidad'                   => ! empty( $s['cantidad']['size'] ) ? absint( $s['cantidad']['size'] ) : 45,
				'tamanoMin'                  => ! empty( $s['tamano_min'] ) ? (float) $s['tamano_min'] : 4,
				'tamanoMax'                  => ! empty( $s['tamano_max'] ) ? (float) $s['tamano_max'] : 12,
				'velocidadMin'               => ! empty( $s['velocidad_min'] ) ? (float) $s['velocidad_min'] : 0.6,
				'velocidadMax'               => ! empty( $s['velocidad_max'] ) ? (float) $s['velocidad_max'] : 1.8,
				'balanceo'                   => isset( $s['balanceo'] ) ? (float) $s['balanceo'] : 1.0,
				'viento'                     => isset( $s['viento'] ) ? (float) $s['viento'] : 0.2,
				'opacidadMin'                => ! empty( $s['opacidad_min']['size'] ) ? (float) $s['opacidad_min']['size'] : 0.45,
				'opacidadMax'                => ! empty( $s['opacidad_max']['size'] ) ? (float) $s['opacidad_max']['size'] : 0.9,
				'rafagaAlClic'               => ( 'yes' === $s['rafaga_clic'] ),
				'rafagaCantidad'             => ! empty( $s['rafaga_cantidad'] ) ? absint( $s['rafaga_cantidad'] ) : 15,
				'zIndex'                     => isset( $s['z_index'] ) ? (int) $s['z_index'] : 9998,
				'modoAlcance'                => $s['modo_alcance'],
				'selectorContenedor'         => ( 'selector' === $s['modo_alcance'] ) ? sanitize_text_field( $s['selector_contenedor'] ) : '',
				'respetarMovimientoReducido' => ( 'yes' === $s['respetar_movimiento'] ),
			];

			$json_config = wp_json_encode( $config );
			?>
			<div class="giuliari-petalos-wrapper" id="<?php echo esc_attr( $uid ); ?>" data-config="<?php echo esc_attr( $json_config ); ?>" style="display:none;"></div>
			<script>
			(function() {
				function initPetalos() {
					var wrap = document.getElementById("<?php echo esc_js( $uid ); ?>");
					if (!wrap) return;
					var cfg = {};
					try { cfg = JSON.parse(wrap.getAttribute("data-config")); } catch(e){}

					if (cfg.respetarMovimientoReducido && window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
						return;
					}

					var existing = document.getElementById("canvas-<?php echo esc_js( $uid ); ?>");
					if (existing) existing.remove();

					var canvas = document.createElement("canvas");
					canvas.id = "canvas-<?php echo esc_js( $uid ); ?>";
					canvas.className = "giuliari-canvas-petalos";
					canvas.style.pointerEvents = "none";
					canvas.style.display = "block";
					canvas.style.zIndex = cfg.zIndex;

					var contenedor = null;
					if (cfg.modoAlcance === "padre") {
						contenedor = wrap.closest(".elementor-section, .elementor-container, .e-con, .e-container") || wrap.parentElement;
					} else if (cfg.modoAlcance === "selector" && cfg.selectorContenedor) {
						contenedor = document.querySelector(cfg.selectorContenedor);
					}

					if (contenedor) {
						var pos = window.getComputedStyle(contenedor).position;
						if (pos === "static") contenedor.style.position = "relative";
						contenedor.appendChild(canvas);
						canvas.style.position = "absolute";
						canvas.style.top = "0";
						canvas.style.left = "0";
						canvas.style.width = "100%";
						canvas.style.height = "100%";
					} else {
						document.body.appendChild(canvas);
						canvas.style.position = "fixed";
						canvas.style.top = "0";
						canvas.style.left = "0";
						canvas.style.width = "100vw";
						canvas.style.height = "100vh";
					}

					var g = canvas.getContext("2d");
					if (!g) return;

					var ancho = 0, alto = 0, dpr = 1;
					var base = [], temporales = [];
					var rafId = null, running = true, tiempo = 0;

					function aleatorio(min, max) { return min + Math.random() * (max - min); }
					function objetivo() { return Math.round(ancho < 768 ? cfg.cantidad * 0.5 : cfg.cantidad); }

					function resize() {
						dpr = Math.min(window.devicePixelRatio || 1, 2);
						var rect = contenedor ? contenedor.getBoundingClientRect() : { width: window.innerWidth, height: window.innerHeight };
						ancho = Math.max(Math.round(rect.width), 1);
						alto = Math.max(Math.round(rect.height), 1);
						canvas.width = ancho * dpr;
						canvas.height = alto * dpr;
						g.setTransform(dpr, 0, 0, dpr, 0, 0);
					}

					var FORMAS = {
						petalo: function(c, r) {
							c.beginPath();
							c.ellipse(0, 0, r, r * 0.55, 0, 0, Math.PI * 2);
							c.fill();
						},
						circulo: function(c, r) {
							c.beginPath();
							c.arc(0, 0, r * 0.6, 0, Math.PI * 2);
							c.fill();
						},
						corazon: function(c, r) {
							c.beginPath();
							c.moveTo(0, r * 0.6);
							c.bezierCurveTo(-r, -r * 0.2, -r * 0.5, -r, 0, -r * 0.38);
							c.bezierCurveTo(r * 0.5, -r, r, -r * 0.2, 0, r * 0.6);
							c.closePath();
							c.fill();
						},
						estrella: function(c, r) {
							c.beginPath();
							for (var i = 0; i < 10; i++) {
								var rad = (i % 2 === 0) ? r : r * 0.45;
								var ang = -Math.PI / 2 + i * Math.PI / 5;
								var x = Math.cos(ang) * rad, y = Math.sin(ang) * rad;
								if (i === 0) c.moveTo(x, y); else c.lineTo(x, y);
							}
							c.closePath();
							c.fill();
						},
						copo: function(c, r) {
							c.beginPath();
							for (var i = 0; i < 3; i++) {
								var ang = i * Math.PI / 3;
								c.moveTo(-Math.cos(ang) * r, -Math.sin(ang) * r);
								c.lineTo(Math.cos(ang) * r, Math.sin(ang) * r);
							}
							c.stroke();
						},
						confeti: function(c, r) {
							c.fillRect(-r * 0.5, -r * 0.25, r, r * 0.5);
						},
						brillo: function(c, r) {
							c.beginPath();
							c.moveTo(0, -r);
							c.quadraticCurveTo(r * 0.15, -r * 0.15, r, 0);
							c.quadraticCurveTo(r * 0.15, r * 0.15, 0, r);
							c.quadraticCurveTo(-r * 0.15, r * 0.15, -r, 0);
							c.quadraticCurveTo(-r * 0.15, -r * 0.15, 0, -r);
							c.closePath();
							c.fill();
						}
					};

					function nuevaParticula(x, y, inicial) {
						var movil = ancho < 768;
						var forma = cfg.formas[Math.floor(Math.random() * cfg.formas.length)] || "petalo";
						return {
							x: (x !== undefined && x !== null) ? x : Math.random() * ancho,
							y: (y !== undefined && y !== null) ? y : (inicial ? Math.random() * alto : -20 - Math.random() * alto * 0.3),
							r: aleatorio(cfg.tamanoMin, cfg.tamanoMax) * (movil ? 0.8 : 1),
							rot: Math.random() * Math.PI * 2,
							vrot: aleatorio(-0.02, 0.02),
							vy: aleatorio(cfg.velocidadMin, cfg.velocidadMax),
							vx: aleatorio(-0.4, 0.4),
							fase: Math.random() * Math.PI * 2,
							vfase: aleatorio(0.008, 0.022),
							alfa: aleatorio(cfg.opacidadMin, cfg.opacidadMax),
							color: cfg.colores[Math.floor(Math.random() * cfg.colores.length)] || "#f2c9cf",
							forma: forma,
							gravedad: false
						};
					}

					function reiniciarParticula(p) {
						var np = nuevaParticula(null, null, false);
						for (var k in np) { if (Object.prototype.hasOwnProperty.call(np, k)) p[k] = np[k]; }
						p.y = -20 - Math.random() * 60;
					}

					function asegurarBase() {
						var n = objetivo();
						while (base.length < n) base.push(nuevaParticula(null, null, true));
						if (base.length > n) base.length = n;
					}

					function moverParticula(p) {
						p.fase += p.vfase;
						p.x += Math.sin(p.fase) * cfg.balanceo + cfg.viento + p.vx;
						p.y += p.vy;
						p.rot += p.vrot;
						if (p.gravedad) {
							p.vy = Math.min(p.vy + 0.03, cfg.velocidadMax * 2.5);
							p.vx *= 0.99;
						}
					}

					function dibujarParticula(p) {
						g.save();
						g.translate(p.x, p.y);
						g.rotate(p.rot);
						var a = p.alfa;
						if (p.forma === "brillo") a *= 0.55 + 0.45 * Math.sin(tiempo * 0.05 + p.fase * 7);
						g.globalAlpha = Math.max(0, Math.min(1, a));
						g.fillStyle = p.color;
						g.strokeStyle = p.color;
						g.lineWidth = Math.max(1, p.r * 0.18);
						(FORMAS[p.forma] || FORMAS.petalo)(g, p.r);
						g.restore();
					}

					function fueraDePantalla(p) {
						return p.y > alto + 30 || p.x < -60 || p.x > ancho + 60;
					}

					function loop() {
						if (!running) return;
						tiempo++;
						g.clearRect(0, 0, ancho, alto);
						asegurarBase();
						var i, p;
						for (i = 0; i < base.length; i++) {
							p = base[i];
							moverParticula(p);
							if (fueraDePantalla(p)) reiniciarParticula(p);
							dibujarParticula(p);
						}
						for (i = temporales.length - 1; i >= 0; i--) {
							p = temporales[i];
							moverParticula(p);
							if (fueraDePantalla(p)) { temporales.splice(i, 1); continue; }
							dibujarParticula(p);
						}
						rafId = window.requestAnimationFrame(loop);
					}

					function rafaga(cx, cy, n) {
						n = n || cfg.rafagaCantidad;
						for (var i = 0; i < n; i++) {
							var p = nuevaParticula(cx, cy, false);
							var ang = Math.random() * Math.PI * 2;
							p.vx = Math.cos(ang) * aleatorio(0.6, 2.6);
							p.vy = -Math.abs(Math.sin(ang)) * aleatorio(0.6, 2.2);
							p.gravedad = true;
							temporales.push(p);
						}
						if (temporales.length > 120) temporales.splice(0, temporales.length - 120);
					}

					function alClic(e) {
						if (!cfg.rafagaAlClic) return;
						var rect = canvas.getBoundingClientRect();
						if (contenedor && (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom)) return;
						var cx = e.clientX - rect.left;
						var cy = e.clientY - rect.top;
						rafaga(cx, cy, cfg.rafagaCantidad);
					}

					resize();
					window.addEventListener("resize", resize);
					window.addEventListener("pointerdown", alClic);
					loop();
				}

				if (document.readyState === "loading") {
					document.addEventListener("DOMContentLoaded", initPetalos);
				} else {
					initPetalos();
				}

				if (window.elementorFrontend) {
					elementorFrontend.hooks.addAction("frontend/element_ready/giuliari-floating-petals.default", initPetalos);
				}
			})();
			</script>
			<?php
		}
	}
}
