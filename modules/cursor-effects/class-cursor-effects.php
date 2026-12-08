<?php
/**
 * Snippet: "Cursor Effects" v2.0 (Giuliari) para WordPress / Elementor
 *
 * Efectos de cursor para TODO el sitio (independiente de Elementor), con pÃ¡gina de ajustes en el admin.
 *
 * EFECTOS:
 *  - circle    : cÃ­rculo que sigue al cursor (el original, mejorado)
 *  - dot_ring  : punto exacto + anillo que lo persigue
 *  - spotlight : foco de luz / linterna sobre fondo oscurecido
 *  - trail     : estela de partÃ­culas
 *  - custom    : emoji, texto o imagen como cursor
 *
 * EXTRAS:
 *  - Crece al pasar sobre enlaces/botones (selector configurable) y puede mostrar un texto ("Ver", "Play"...)
 *  - Texto por elemento con el atributo  data-cursor-text="Ver"  (Elementor: Avanzado > Atributos)
 *  - Efecto al hacer clic: encoger u ondas
 *  - Ocultar el cursor nativo, zonas excluidas (iframes, vÃ­deos, inputs...) y pÃ¡ginas excluidas por ID
 *  - No se carga en el editor de Elementor, ni en tÃ¡ctiles; respeta "reducir movimiento"
 *  - El bucle de animaciÃ³n se detiene solo cuando el cursor estÃ¡ quieto (casi 0 % CPU en reposo)
 *
 * INSTALACIÃ“N: reemplaza el cÃ³digo del snippet anterior por este (misma opciÃ³n guardada: se conservan tus ajustes).
 * Si lo instalas como snippet nuevo, desactiva antes el antiguo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
 * 1) DefiniciÃ³n de campos (una sola fuente de verdad)
 * ===================================================================== */
function gce2_sections() {
	return [
		'general'  => 'Efecto',
		'look'     => 'Apariencia',
		'motion'   => 'Movimiento',
		'interact' => 'Interacciones',
		'scope'    => 'Alcance',
	];
}

function gce2_fields() {
	$blend = [
		'difference'  => 'Difference (invierte los colores)',
		'exclusion'   => 'Exclusion (inversiÃ³n mÃ¡s suave)',
		'normal'      => 'Normal (sin mezcla)',
		'multiply'    => 'Multiply',
		'screen'      => 'Screen',
		'overlay'     => 'Overlay',
		'darken'      => 'Darken',
		'lighten'     => 'Lighten',
		'color-dodge' => 'Color Dodge',
		'color-burn'  => 'Color Burn',
		'hard-light'  => 'Hard Light',
		'soft-light'  => 'Soft Light',
		'hue'         => 'Hue',
		'saturation'  => 'Saturation',
		'color'       => 'Color',
		'luminosity'  => 'Luminosity',
	];

	return [
		'enabled'          => [ 'sec' => 'general', 'label' => 'Activar efecto', 'type' => 'checkbox', 'text' => 'Mostrar el cursor personalizado en el sitio', 'default' => '1' ],
		'effect'           => [ 'sec' => 'general', 'label' => 'Efecto', 'type' => 'select', 'default' => 'circle', 'options' => [
			'circle'    => 'CÃ­rculo que sigue al cursor',
			'dot_ring'  => 'Punto + anillo',
			'spotlight' => 'Foco de luz (linterna)',
			'trail'     => 'Estela de partÃ­culas',
			'custom'    => 'Emoji, texto o imagen',
		] ],

		'size'             => [ 'sec' => 'look', 'label' => 'TamaÃ±o (px)', 'type' => 'range', 'min' => 10, 'max' => 300, 'default' => 50, 'desc' => 'En "Foco de luz" el radio de la luz es 4 veces este valor.' ],
		'color'            => [ 'sec' => 'look', 'label' => 'Color principal', 'type' => 'color', 'default' => '#ffffff', 'desc' => 'Acepta #hex, rgb(), rgba(), hsl(), nombres o var(--e-global-color-primary).' ],
		'color2'           => [ 'sec' => 'look', 'label' => 'Color del punto central', 'type' => 'color', 'default' => '#ffffff', 'desc' => 'Solo para "Punto + anillo".' ],
		'label_color'      => [ 'sec' => 'look', 'label' => 'Color del texto al pasar sobre un enlace', 'type' => 'color', 'default' => '#000000' ],
		'spot_color'       => [ 'sec' => 'look', 'label' => 'Color de la oscuridad', 'type' => 'color', 'default' => 'rgba(0,0,0,0.75)', 'desc' => 'Solo para "Foco de luz". Usa rgba() para controlar lo oscuro que queda el resto de la pantalla.' ],
		'blend_mode'       => [ 'sec' => 'look', 'label' => 'Modo de mezcla', 'type' => 'select', 'default' => 'difference', 'options' => $blend ],
		'opacity'          => [ 'sec' => 'look', 'label' => 'Opacidad (%)', 'type' => 'range', 'min' => 10, 'max' => 100, 'default' => 100 ],
		'fill_mode'        => [ 'sec' => 'look', 'label' => 'Relleno', 'type' => 'select', 'default' => 'filled', 'options' => [ 'filled' => 'CÃ­rculo relleno', 'outline' => 'Solo contorno (anillo)' ] ],
		'border_width'     => [ 'sec' => 'look', 'label' => 'Grosor del borde (px)', 'type' => 'number', 'min' => 0, 'max' => 20, 'default' => 0, 'desc' => '0 = sin borde.' ],
		'border_style'     => [ 'sec' => 'look', 'label' => 'Estilo del borde', 'type' => 'select', 'default' => 'solid', 'options' => [ 'solid' => 'SÃ³lido', 'dashed' => 'Discontinuo', 'dotted' => 'Punteado' ] ],
		'custom_content'   => [ 'sec' => 'look', 'label' => 'Contenido (efecto personalizado)', 'type' => 'text', 'default' => 'âœ¨', 'desc' => 'Un emoji, un texto corto o la URL de una imagen (PNG, SVG, WebP, GIF).' ],

		'ease'             => [ 'sec' => 'motion', 'label' => 'Suavizado', 'type' => 'range', 'min' => 1, 'max' => 100, 'default' => 15, 'desc' => 'Bajo = mÃ¡s "arrastre" detrÃ¡s del cursor. Alto = lo sigue casi al instante.' ],
		'trail_length'     => [ 'sec' => 'motion', 'label' => 'Largo de la estela', 'type' => 'number', 'min' => 5, 'max' => 40, 'default' => 18, 'desc' => 'Solo para "Estela de partÃ­culas".' ],
		'hide_native'      => [ 'sec' => 'motion', 'label' => 'Cursor nativo', 'type' => 'checkbox', 'text' => 'Ocultar el cursor normal del navegador', 'default' => '' ],

		'hover_selector'   => [ 'sec' => 'interact', 'label' => 'Elementos "interactivos"', 'type' => 'selector', 'default' => 'a, button, [role="button"], input[type="submit"], .elementor-button, .elementor-clickable', 'desc' => 'Selectores CSS separados por comas. Sobre ellos el cursor crece.' ],
		'hover_scale'      => [ 'sec' => 'interact', 'label' => 'Crecimiento al pasar (%)', 'type' => 'range', 'min' => 100, 'max' => 500, 'default' => 150, 'desc' => '100 = no crece.' ],
		'hover_text'       => [ 'sec' => 'interact', 'label' => 'Texto al pasar', 'type' => 'text', 'default' => '', 'desc' => 'Opcional (ej. "Ver"). Para un texto distinto por elemento, aÃ±Ã¡dele el atributo data-cursor-text="Play".' ],
		'click_effect'     => [ 'sec' => 'interact', 'label' => 'Efecto al hacer clic', 'type' => 'select', 'default' => 'none', 'options' => [ 'none' => 'Ninguno', 'shrink' => 'Encoger', 'ripple' => 'Onda expansiva' ] ],
		'exclude_selector' => [ 'sec' => 'interact', 'label' => 'Zonas sin cursor personalizado', 'type' => 'selector', 'default' => 'iframe, video, input, textarea, select, .gce-ignore', 'desc' => 'AhÃ­ se muestra el cursor normal. AÃ±ade la clase gce-ignore a cualquier secciÃ³n para excluirla.' ],

		'exclude_pages'    => [ 'sec' => 'scope', 'label' => 'PÃ¡ginas excluidas (IDs)', 'type' => 'ids', 'default' => '', 'desc' => 'IDs de pÃ¡gina/entrada separados por comas donde NO se mostrarÃ¡ el efecto.' ],
	];
}

function gce2_defaults() {
	$out = [];
	foreach ( gce2_fields() as $key => $f ) {
		$out[ $key ] = $f['default'];
	}
	return $out;
}

function gce2_get_options() {
	$saved = get_option( 'giuliari_cursor_effect_settings', [] );
	if ( ! is_array( $saved ) ) {
		$saved = [];
	}
	$o = wp_parse_args( $saved, gce2_defaults() );
	// Compatibilidad: el snippet anterior guardaba "Luminosity" con mayÃºscula como valor por defecto.
	$o['blend_mode'] = strtolower( (string) $o['blend_mode'] );
	if ( ! array_key_exists( $o['blend_mode'], gce2_fields()['blend_mode']['options'] ) ) {
		$o['blend_mode'] = 'difference';
	}
	return $o;
}

/* =====================================================================
 * 2) SanitizaciÃ³n
 * ===================================================================== */
function gce2_clean_color( $v, $fallback ) {
	$v = trim( (string) $v );
	if ( preg_match( '/^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $v ) ) {
		return $v;
	}
	if ( preg_match( '/^(rgb|rgba|hsl|hsla)\(\s*[0-9.,%\s\/-]+\)$/i', $v ) ) {
		return $v;
	}
	if ( preg_match( '/^var\(\s*--[a-z0-9_-]+\s*\)$/i', $v ) ) {
		return $v;
	}
	if ( preg_match( '/^[a-z]{3,20}$/i', $v ) ) {
		return $v;
	}
	return $fallback;
}

function gce2_clean_selector( $v ) {
	// Solo caracteres vÃ¡lidos en un selector CSS; sin llaves, punto y coma, ni etiquetas.
	$v = (string) $v;
	$v = preg_replace( '/[^a-zA-Z0-9\s,.#:\[\]=_\-"\'*>+~()^$|]/', '', $v );
	return trim( $v );
}

function gce2_sanitize( $input ) {
	$input = is_array( $input ) ? $input : [];
	$out   = [];

	foreach ( gce2_fields() as $key => $f ) {
		$raw = isset( $input[ $key ] ) ? $input[ $key ] : null;

		switch ( $f['type'] ) {
			case 'checkbox':
				$out[ $key ] = empty( $raw ) ? '' : '1';
				break;
			case 'select':
				$raw         = is_scalar( $raw ) ? (string) $raw : '';
				$out[ $key ] = array_key_exists( $raw, $f['options'] ) ? $raw : $f['default'];
				break;
			case 'range':
			case 'number':
				$n           = is_scalar( $raw ) ? absint( $raw ) : $f['default'];
				$out[ $key ] = max( $f['min'], min( $f['max'], $n ) );
				break;
			case 'color':
				$out[ $key ] = gce2_clean_color( $raw, $f['default'] );
				break;
			case 'selector':
				$out[ $key ] = gce2_clean_selector( $raw );
				break;
			case 'ids':
				$ids         = preg_split( '/[\s,]+/', is_scalar( $raw ) ? (string) $raw : '' );
				$out[ $key ] = implode( ',', array_filter( array_map( 'absint', $ids ) ) );
				break;
			default:
				$out[ $key ] = sanitize_text_field( is_scalar( $raw ) ? (string) $raw : '' );
		}
	}

	return $out;
}

/* =====================================================================
 * 3) PÃ¡gina de ajustes (Settings API)
 * ===================================================================== */
function gce2_boot() {

	add_action( 'admin_init', function () {

		register_setting( 'giuliari_cursor_effect_group', 'giuliari_cursor_effect_settings', [
			'type'              => 'array',
			'sanitize_callback' => 'gce2_sanitize',
			'default'           => gce2_defaults(),
		] );

		foreach ( gce2_sections() as $sec_id => $sec_title ) {
			add_settings_section( 'gce2_' . $sec_id, $sec_title, '__return_false', 'giuliari-cursor-effects' );
		}

		foreach ( gce2_fields() as $key => $f ) {
			add_settings_field(
				'gce2_field_' . $key,
				$f['label'],
				'gce2_render_field',
				'giuliari-cursor-effects',
				'gce2_' . $f['sec'],
				[ 'key' => $key, 'field' => $f, 'label_for' => 'gce2_' . $key ]
			);
		}
	} );

	add_action( 'admin_menu', function () {
		// Menu registered via Giuliari_Admin submenu
	} );

	add_action( 'admin_enqueue_scripts', function ( $hook ) {
		if ( strpos( $hook, 'giuliari-cursor-effects' ) === false ) {
			return;
		}
		wp_register_script( 'gce2-admin', false, [], '2.0.0', true );
		wp_enqueue_script( 'gce2-admin' );
		wp_add_inline_script( 'gce2-admin', "
			document.addEventListener('DOMContentLoaded',function(){
				document.querySelectorAll('.gce2-color').forEach(function(w){
					var t=w.querySelector('input[type=text]'), p=w.querySelector('input[type=color]');
					p.addEventListener('input',function(){ t.value=p.value; });
					t.addEventListener('input',function(){ if(/^#[0-9a-f]{6}$/i.test(t.value)){ p.value=t.value; } });
				});
			});
		" );
	} );

	add_action( 'wp_enqueue_scripts', 'gce2_front' );
}

// Evita conflictos si el snippet antiguo sigue activo.
if ( function_exists( 'giuliari_cursor_effect_defaults' ) ) {
	add_action( 'admin_notices', function () {
		echo '<div class="notice notice-warning"><p><strong>Cursor Effects v2:</strong> el snippet antiguo sigue activo. DesactÃ­valo (o reemplaza su cÃ³digo por el nuevo) para evitar efectos duplicados.</p></div>';
	} );
} else {
	gce2_boot();
}

function gce2_render_field( $args ) {
	$key  = $args['key'];
	$f    = $args['field'];
	$o    = gce2_get_options();
	$v    = $o[ $key ];
	$name = 'giuliari_cursor_effect_settings[' . $key . ']';
	$id   = 'gce2_' . $key;

	switch ( $f['type'] ) {

		case 'checkbox':
			echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( $v, '1', false ) . '> ' . esc_html( $f['text'] ) . '</label>';
			break;

		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $f['options'] as $val => $label ) {
				echo '<option value="' . esc_attr( $val ) . '" ' . selected( $v, $val, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
			break;

		case 'range':
			echo '<input type="range" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" min="' . (int) $f['min'] . '" max="' . (int) $f['max'] . '" step="1" value="' . esc_attr( $v ) . '" oninput="this.nextElementSibling.value=this.value" style="vertical-align:middle;width:260px"> ';
			echo '<output>' . esc_html( $v ) . '</output>';
			break;

		case 'number':
			echo '<input type="number" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" min="' . (int) $f['min'] . '" max="' . (int) $f['max'] . '" value="' . esc_attr( $v ) . '" style="width:80px">';
			break;

		case 'color':
			$hex = preg_match( '/^#[0-9a-f]{6}$/i', $v ) ? $v : '#ffffff';
			echo '<span class="gce2-color">';
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text" style="max-width:260px"> ';
			echo '<input type="color" value="' . esc_attr( $hex ) . '" aria-label="Selector de color" style="vertical-align:middle">';
			echo '</span>';
			break;

		default: // text, selector, ids
			echo '<input type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="large-text">';
	}

	if ( ! empty( $f['desc'] ) ) {
		echo '<p class="description">' . esc_html( $f['desc'] ) . '</p>';
	}
}

function gce2_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Cursor Effects</h1>
		<p>Configura el efecto de cursor del sitio. Se desactiva solo en el editor de Elementor y en dispositivos tÃ¡ctiles.</p>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'giuliari_cursor_effect_group' );
			do_settings_sections( 'giuliari-cursor-effects' );
			submit_button( 'Guardar cambios' );
			?>
		</form>
		<hr>
		<h2>Trucos</h2>
		<ul style="list-style:disc;margin-left:20px">
			<li>Texto distinto por elemento: en Elementor, <em>Avanzado &gt; Atributos</em> y escribe <code>data-cursor-text|Ver</code>.</li>
			<li>Excluir una secciÃ³n: en Elementor, <em>Avanzado &gt; Clases CSS</em> y escribe <code>gce-ignore</code>.</li>
		</ul>
	</div>
	<?php
}

/* =====================================================================
 * 4) Frontend
 * ===================================================================== */
function gce2_front() {

	$o = gce2_get_options();

	if ( '1' !== $o['enabled'] ) {
		return;
	}

	// No cargar en el editor / vista previa de Elementor ni en el personalizador.
	if ( isset( $_GET['elementor-preview'] ) || is_customize_preview() ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
		return;
	}

	// PÃ¡ginas excluidas.
	$excluded = array_filter( array_map( 'absint', explode( ',', (string) $o['exclude_pages'] ) ) );
	if ( $excluded && in_array( (int) get_queried_object_id(), $excluded, true ) ) {
		return;
	}

	$size  = (int) $o['size'];
	$color = $o['color'];
	$bw    = (int) $o['border_width'];
	$bg    = ( 'filled' === $o['fill_mode'] ) ? $color : 'transparent';
	$bd    = $bw > 0 ? $bw . 'px ' . $o['border_style'] . ' ' . $color : 'none';

	/* ---------- CSS ---------- */
	$vars = ':root{'
		. '--gce-size:' . $size . 'px;'
		. '--gce-color:' . $color . ';'
		. '--gce-color2:' . $o['color2'] . ';'
		. '--gce-label:' . $o['label_color'] . ';'
		. '--gce-spot:' . $o['spot_color'] . ';'
		. '--gce-blend:' . $o['blend_mode'] . ';'
		. '--gce-opacity:' . number_format( (int) $o['opacity'] / 100, 2, '.', '' ) . ';'
		. '--gce-bg:' . $bg . ';'
		. '--gce-border:' . $bd . ';'
		. '--gce-ringbw:' . max( 2, $bw ) . 'px;'
		. '--gce-bs:' . $o['border_style'] . ';'
		. '--gce-dot:' . max( 4, (int) round( $size / 6 ) ) . 'px;'
		. '--gce-hs:' . number_format( (int) $o['hover_scale'] / 100, 2, '.', '' ) . ';'
		. '}';

	$css = <<<'CSS'
.gce-el{position:fixed;left:0;top:0;pointer-events:none;z-index:2147483647;opacity:0;transition:opacity .25s ease}
html.gce-live .gce-el{opacity:var(--gce-opacity,1)}
html.gce-live.gce-excluded .gce-el{opacity:0}
.gce{width:var(--gce-size);height:var(--gce-size);margin:calc(var(--gce-size)/-2) 0 0 calc(var(--gce-size)/-2);mix-blend-mode:var(--gce-blend);will-change:transform}
.gce-in{width:100%;height:100%;box-sizing:border-box;border-radius:50%;background:var(--gce-bg);border:var(--gce-border);transform:scale(1);transition:transform .3s cubic-bezier(.2,.8,.2,1)}
html.gce-hover .gce-in{transform:scale(var(--gce-hs))}
html.gce-down .gce-in{transform:scale(.75)}
.gce-lbl{position:absolute;left:0;top:0;width:100%;height:100%;display:flex;align-items:center;justify-content:center;font:600 12px/1.1 system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--gce-label);text-align:center;white-space:nowrap;opacity:0;transition:opacity .2s ease}
html.gce-label .gce-lbl{opacity:1}
html.gce-fx-dot_ring .gce-in{background:transparent;border:var(--gce-ringbw) var(--gce-bs) var(--gce-color)}
.gce-dot{width:var(--gce-dot);height:var(--gce-dot);margin:calc(var(--gce-dot)/-2) 0 0 calc(var(--gce-dot)/-2);border-radius:50%;background:var(--gce-color2);mix-blend-mode:var(--gce-blend);will-change:transform}
html.gce-fx-custom .gce-in{background:transparent;border:0;border-radius:0;display:flex;align-items:center;justify-content:center;font-size:var(--gce-size);line-height:1;white-space:nowrap}
html.gce-fx-custom .gce-in img{width:100%;height:100%;object-fit:contain;display:block}
.gce-spot{right:0;bottom:0;background:radial-gradient(circle var(--gce-r,200px) at var(--gce-x,-999px) var(--gce-y,-999px),transparent 0,transparent 30%,var(--gce-spot) 100%)}
.gce-cv{width:100vw;height:100vh;mix-blend-mode:var(--gce-blend)}
.gce-ripple{position:fixed;pointer-events:none;z-index:2147483647;width:var(--gce-size);height:var(--gce-size);margin:calc(var(--gce-size)/-2) 0 0 calc(var(--gce-size)/-2);border:2px solid var(--gce-color);border-radius:50%;box-sizing:border-box;mix-blend-mode:var(--gce-blend);animation:gce-rip .6s ease-out forwards}
@keyframes gce-rip{from{transform:scale(.2);opacity:.9}to{transform:scale(1.6);opacity:0}}
html.gce-hide-native:not(.gce-excluded),html.gce-hide-native:not(.gce-excluded) *{cursor:none!important}
@media (hover:none),(pointer:coarse){.gce-el,.gce-ripple{display:none!important}}
@media (prefers-reduced-motion:reduce){.gce-in,.gce-lbl{transition:none}.gce-ripple{display:none}}
CSS;

	wp_register_style( 'giuliari-cursor-effect', false, [], '2.0.0' );
	wp_enqueue_style( 'giuliari-cursor-effect' );
	wp_add_inline_style( 'giuliari-cursor-effect', $vars . $css );

	/* ---------- Config para JS ---------- */
	$custom = trim( (string) $o['custom_content'] );
	$is_img = (bool) preg_match( '#^https?://#i', $custom );
	if ( '' === $custom ) {
		$custom = 'âœ¨';
	}

	$cfg = [
		'effect'     => $o['effect'],
		'size'       => $size,
		'ease'       => max( 0.01, min( 1, (int) $o['ease'] / 100 ) ),
		'color'      => $color,
		'trail'      => (int) $o['trail_length'],
		'hoverSel'   => $o['hover_selector'],
		'excludeSel' => $o['exclude_selector'],
		'hoverScale' => (int) $o['hover_scale'] / 100,
		'hoverText'  => $o['hover_text'],
		'click'      => $o['click_effect'],
		'hideNative' => ( '1' === $o['hide_native'] ),
		'custom'     => $is_img ? esc_url_raw( $custom ) : $custom,
		'isImg'      => $is_img,
	];

	$js = <<<'JS'
(function(){
	'use strict';
	var cfg = window.GiuliariCursorCfg;
	if (!cfg || !window.matchMedia) { return; }
	// Sin cursor real en tÃ¡ctiles.
	if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) { return; }

	var doc = document, html = doc.documentElement;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var fx = cfg.effect;
	if (reduce && fx === 'trail') { fx = 'circle'; }
	var ease = reduce ? 1 : cfg.ease;

	function safeSel(s){
		if (!s) { return ''; }
		try { doc.createElement('i').matches(s); return s; } catch (e) { return ''; }
	}
	var hoverSel = safeSel(cfg.hoverSel), excSel = safeSel(cfg.excludeSel);

	var tx = -200, ty = -200, cx = -200, cy = -200;
	var sc = 1, ts = 1, raf = 0, started = false, isHover = false, isDown = false;
	var el, inner, lbl, dot, cv, ctx, spot, pts = [], W = 0, H = 0, rgb = '#fff';

	function mk(tag, cls, parent){
		var n = doc.createElement(tag);
		n.className = cls;
		(parent || doc.body).appendChild(n);
		return n;
	}

	function resolveColor(c){
		var s = mk('span', '');
		s.style.cssText = 'position:absolute;width:0;height:0;visibility:hidden';
		s.style.color = c;
		var v = window.getComputedStyle(s).color;
		s.parentNode.removeChild(s);
		return v || c;
	}

	function resize(){
		var dpr = window.devicePixelRatio || 1;
		W = window.innerWidth; H = window.innerHeight;
		cv.width = W * dpr; cv.height = H * dpr;
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
	}

	function drawTrail(){
		ctx.clearRect(0, 0, W, H);
		var n = pts.length, r0 = cfg.size / 2 * sc;
		ctx.fillStyle = rgb;
		for (var i = n - 1; i >= 0; i--) {
			var k = 1 - i / n;
			ctx.globalAlpha = k * k;
			ctx.beginPath();
			ctx.arc(pts[i].x, pts[i].y, Math.max(0.5, r0 * k), 0, 6.2832);
			ctx.fill();
		}
		ctx.globalAlpha = 1;
	}

	function render(){
		if (el) {
			el.style.transform = 'translate3d(' + cx + 'px,' + cy + 'px,0)';
		} else if (spot) {
			spot.style.setProperty('--gce-x', cx + 'px');
			spot.style.setProperty('--gce-y', cy + 'px');
			spot.style.setProperty('--gce-r', (cfg.size * 4 * sc) + 'px');
		} else if (cv) {
			drawTrail();
		}
	}

	function tick(){
		raf = 0;
		var moving = false, i;

		if (fx === 'trail') {
			var head = pts[0], f = Math.max(ease, 0.3);
			head.x += (tx - head.x) * f;
			head.y += (ty - head.y) * f;
			if (Math.abs(tx - head.x) > 0.1 || Math.abs(ty - head.y) > 0.1) { moving = true; }
			for (i = 1; i < pts.length; i++) {
				var a = pts[i - 1], b = pts[i];
				b.x += (a.x - b.x) * 0.35;
				b.y += (a.y - b.y) * 0.35;
				if (Math.abs(a.x - b.x) > 0.1 || Math.abs(a.y - b.y) > 0.1) { moving = true; }
			}
		} else {
			cx += (tx - cx) * ease;
			cy += (ty - cy) * ease;
			if (Math.abs(tx - cx) > 0.1 || Math.abs(ty - cy) > 0.1) { moving = true; }
		}

		if (Math.abs(ts - sc) > 0.005) { sc += (ts - sc) * 0.18; moving = true; } else { sc = ts; }

		render();
		// Se detiene solo cuando todo estÃ¡ en reposo.
		if (moving) { kick(); }
	}

	function kick(){
		if (!raf) { raf = window.requestAnimationFrame(tick); }
	}

	function updateScale(){
		ts = (isDown && cfg.click === 'shrink') ? 0.75 : (isHover ? cfg.hoverScale : 1);
		kick();
	}

	function onMove(e){
		tx = e.clientX; ty = e.clientY;
		if (!started) {
			started = true;
			cx = tx; cy = ty;
			for (var i = 0; i < pts.length; i++) { pts[i].x = tx; pts[i].y = ty; }
			html.classList.add('gce-live');
			if (cfg.hideNative) { html.classList.add('gce-hide-native'); }
		}
		if (dot) { dot.style.transform = 'translate3d(' + tx + 'px,' + ty + 'px,0)'; }
		kick();
	}

	function onOver(e){
		var t = e.target;
		if (!t || !t.closest) { return; }
		var ex = excSel ? t.closest(excSel) : null;
		html.classList.toggle('gce-excluded', !!ex);

		var h = null, txt = '';
		if (!ex) {
			var d = t.closest('[data-cursor-text]');
			if (d) { h = d; txt = d.getAttribute('data-cursor-text') || ''; }
			else if (hoverSel) { h = t.closest(hoverSel); if (h) { txt = cfg.hoverText || ''; } }
		}
		isHover = !!h;
		html.classList.toggle('gce-hover', isHover);
		if (lbl) {
			lbl.textContent = txt;
			html.classList.toggle('gce-label', !!(h && txt));
		}
		updateScale();
	}

	function ripple(x, y){
		var r = mk('div', 'gce-ripple');
		r.style.left = x + 'px';
		r.style.top = y + 'px';
		r.addEventListener('animationend', function(){ if (r.parentNode) { r.parentNode.removeChild(r); } });
	}

	function init(){
		html.classList.add('gce-fx-' + fx);

		if (fx === 'circle' || fx === 'dot_ring' || fx === 'custom') {
			el = mk('div', 'gce gce-el');
			inner = mk('div', 'gce-in', el);
			lbl = mk('span', 'gce-lbl', el);
			if (fx === 'custom') {
				if (cfg.isImg) {
					var im = doc.createElement('img');
					im.src = cfg.custom; im.alt = '';
					inner.appendChild(im);
				} else {
					inner.textContent = cfg.custom;
				}
			}
			if (fx === 'dot_ring') { dot = mk('div', 'gce-dot gce-el'); }
		} else if (fx === 'spotlight') {
			spot = mk('div', 'gce-spot gce-el');
		} else if (fx === 'trail') {
			cv = mk('canvas', 'gce-cv gce-el');
			ctx = cv.getContext('2d');
			rgb = resolveColor(cfg.color);
			for (var i = 0; i < cfg.trail; i++) { pts.push({ x: -200, y: -200 }); }
			resize();
			window.addEventListener('resize', resize);
		}

		doc.addEventListener('mousemove', onMove, { passive: true });
		doc.addEventListener('mouseover', onOver, { passive: true });
		doc.addEventListener('mousedown', function(e){
			isDown = true;
			if (cfg.click === 'shrink') { html.classList.add('gce-down'); updateScale(); }
			if (cfg.click === 'ripple' && !html.classList.contains('gce-excluded')) { ripple(e.clientX, e.clientY); }
		}, { passive: true });
		doc.addEventListener('mouseup', function(){
			isDown = false;
			html.classList.remove('gce-down');
			updateScale();
		}, { passive: true });
		html.addEventListener('mouseleave', function(){ html.classList.remove('gce-live'); });
		html.addEventListener('mouseenter', function(){ if (started) { html.classList.add('gce-live'); } });
	}

	if (doc.readyState === 'loading') {
		doc.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
JS;

	wp_register_script( 'giuliari-cursor-effect', false, [], '2.0.0', true );
	wp_enqueue_script( 'giuliari-cursor-effect' );
	wp_add_inline_script(
		'giuliari-cursor-effect',
		'window.GiuliariCursorCfg=' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . ';' . $js
	);
}

