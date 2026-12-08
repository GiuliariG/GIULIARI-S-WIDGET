<?php
/**
 * Widget: Table PRO
 *
 * @package Giuliari_Elements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Giuliari_Table_Widget' ) ) {
		class Giuliari_Table_Widget extends \Elementor\Widget_Base {

			public function get_name() {
				return 'giuliari-table';
			}

			public function get_title() {
				return 'Tabla';
			}

			public function get_icon() {
				return 'eicon-table';
			}

			public function get_categories() {
				return [ 'giuliari-widgets' ];
			}

			public function get_keywords() {
				return [ 'tabla', 'table', 'filas', 'columnas', 'ordenar', 'giuliari' ];
			}

			/* ---------------------------------------------------------
			 * Utilidades
			 * ------------------------------------------------------- */

			private function get_templates_options() {
				$options = [ '' => 'â€” Selecciona una plantilla â€”' ];
				$posts   = get_posts( [
					'post_type'   => 'elementor_library',
					'post_status' => 'publish',
					'numberposts' => 100,
					'orderby'     => 'title',
					'order'       => 'ASC',
				] );
				foreach ( $posts as $p ) {
					$options[ $p->ID ] = $p->post_title;
				}
				return $options;
			}

			private function align_control_options() {
				return [
					'left'   => [ 'title' => 'Izquierda', 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => 'Centro', 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => 'Derecha', 'icon' => 'eicon-text-align-right' ],
				];
			}

			/* ---------------------------------------------------------
			 * Controles
			 * ------------------------------------------------------- */

			protected function register_controls() {

				/* ===================== CONTENIDO: ENCABEZADO ===================== */
				$this->start_controls_section( 'section_header', [
					'label' => 'Encabezado',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$header = new \Elementor\Repeater();

				$header->add_control( 'text', [
					'label'   => 'Texto',
					'type'    => \Elementor\Controls_Manager::TEXT,
					'default' => 'Encabezado',
					'dynamic' => [ 'active' => true ],
				] );

				$header->add_control( 'icon', [
					'label' => 'Icono',
					'type'  => \Elementor\Controls_Manager::ICONS,
				] );

				$header->add_control( 'colspan', [
					'label'   => 'Combinar columnas (colspan)',
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'min'     => 1,
					'max'     => 20,
					'default' => 1,
				] );

				$header->add_control( 'sortable', [
					'label'        => 'Columna ordenable',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
					'separator'    => 'before',
				] );

				$header->add_control( 'sort_type', [
					'label'     => 'Tipo de ordenaciÃ³n',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'text'   => 'Texto (alfabÃ©tico)',
						'number' => 'NÃºmero',
					],
					'default'   => 'text',
					'condition' => [ 'sortable' => 'yes' ],
				] );

				$header->add_responsive_control( 'align', [
					'label'     => 'AlineaciÃ³n',
					'type'      => \Elementor\Controls_Manager::CHOOSE,
					'options'   => $this->align_control_options(),
					'separator' => 'before',
					'selectors' => [
						'{{WRAPPER}} .giuliari-table thead .giuliari-cell{{CURRENT_ITEM}}' => 'text-align: {{VALUE}};',
					],
				] );

				$header->add_control( 'bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table thead .giuliari-cell{{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
					],
				] );

				$header->add_control( 'color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table thead .giuliari-cell{{CURRENT_ITEM}}' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'header_cells', [
					'label'       => 'Celdas del encabezado',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $header->get_controls(),
					'default'     => [
						[ 'text' => 'Encabezado 1' ],
						[ 'text' => 'Encabezado 2' ],
						[ 'text' => 'Encabezado 3' ],
					],
					'title_field' => '{{{ text }}}',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: CUERPO ===================== */
				$this->start_controls_section( 'section_body', [
					'label' => 'Cuerpo',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'body_hint', [
					'type'            => \Elementor\Controls_Manager::RAW_HTML,
					'raw'             => 'AÃ±ade un elemento <b>Â«Nueva filaÂ»</b> para empezar cada fila y, a continuaciÃ³n, tantas <b>Â«CeldaÂ»</b> como necesites.',
					'content_classes' => 'elementor-descriptor',
				] );

				$body = new \Elementor\Repeater();

				$body->add_control( 'cell_type', [
					'label'   => 'Tipo de elemento',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'row_start' => 'Nueva fila',
						'cell'      => 'Celda',
					],
					'default' => 'cell',
				] );

				// --- Opciones de fila ---
				$body->add_control( 'row_bg', [
					'label'     => 'Color de fondo de la fila',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr.giuliari-row{{CURRENT_ITEM}} > *' => 'background-color: {{VALUE}};',
					],
					'condition' => [ 'cell_type' => 'row_start' ],
				] );

				$body->add_control( 'row_color', [
					'label'     => 'Color de texto de la fila',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr.giuliari-row{{CURRENT_ITEM}} > *' => 'color: {{VALUE}};',
					],
					'condition' => [ 'cell_type' => 'row_start' ],
				] );

				// --- Opciones de celda ---
				$body->add_control( 'content_type', [
					'label'     => 'Tipo de contenido',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'text'     => 'Texto',
						'editor'   => 'Editor de texto',
						'icon'     => 'Icono (+ texto opcional)',
						'image'    => 'Imagen',
						'button'   => 'BotÃ³n',
						'template' => 'Plantilla de Elementor',
					],
					'default'   => 'text',
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				$body->add_control( 'text', [
					'label'     => 'Texto',
					'type'      => \Elementor\Controls_Manager::TEXTAREA,
					'default'   => 'Celda',
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'text' ],
				] );

				$body->add_control( 'button_text', [
					'label'     => 'Texto del botÃ³n',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Ver mÃ¡s',
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'button' ],
				] );

				$body->add_control( 'link', [
					'label'     => 'Enlace',
					'type'      => \Elementor\Controls_Manager::URL,
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'cell_type' => 'cell', 'content_type' => [ 'text', 'icon', 'image', 'button' ] ],
				] );

				$body->add_control( 'editor', [
					'label'     => 'Contenido',
					'type'      => \Elementor\Controls_Manager::WYSIWYG,
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'editor' ],
				] );

				$body->add_control( 'icon', [
					'label'     => 'Icono',
					'type'      => \Elementor\Controls_Manager::ICONS,
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'icon' ],
				] );

				$body->add_control( 'icon_text', [
					'label'     => 'Texto junto al icono',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'icon' ],
				] );

				$body->add_control( 'image', [
					'label'     => 'Imagen',
					'type'      => \Elementor\Controls_Manager::MEDIA,
					'dynamic'   => [ 'active' => true ],
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'image' ],
				] );

				$body->add_control( 'template_id', [
					'label'     => 'Plantilla',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => $this->get_templates_options(),
					'default'   => '',
					'condition' => [ 'cell_type' => 'cell', 'content_type' => 'template' ],
				] );

				$body->add_control( 'colspan', [
					'label'     => 'Combinar columnas (colspan)',
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'min'       => 1,
					'max'       => 20,
					'default'   => 1,
					'separator' => 'before',
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				$body->add_control( 'rowspan', [
					'label'     => 'Combinar filas (rowspan)',
					'type'      => \Elementor\Controls_Manager::NUMBER,
					'min'       => 1,
					'max'       => 20,
					'default'   => 1,
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				$body->add_responsive_control( 'align', [
					'label'     => 'AlineaciÃ³n',
					'type'      => \Elementor\Controls_Manager::CHOOSE,
					'options'   => $this->align_control_options(),
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr > .giuliari-cell{{CURRENT_ITEM}}' => 'text-align: {{VALUE}};',
					],
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				$body->add_control( 'valign', [
					'label'     => 'AlineaciÃ³n vertical',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						''       => 'Por defecto',
						'top'    => 'Arriba',
						'middle' => 'Centro',
						'bottom' => 'Abajo',
					],
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr > .giuliari-cell{{CURRENT_ITEM}}' => 'vertical-align: {{VALUE}};',
					],
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				$body->add_control( 'bg', [
					'label'     => 'Color de fondo de la celda',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr > .giuliari-cell{{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
					],
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				$body->add_control( 'color', [
					'label'     => 'Color de texto de la celda',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr > .giuliari-cell{{CURRENT_ITEM}}, {{WRAPPER}} .giuliari-table tbody tr > .giuliari-cell{{CURRENT_ITEM}} a:not(.giuliari-table__btn)' => 'color: {{VALUE}};',
					],
					'condition' => [ 'cell_type' => 'cell' ],
				] );

				// Contenido de ejemplo: 3 filas x 3 columnas.
				$default_body = [];
				for ( $r = 1; $r <= 3; $r++ ) {
					$default_body[] = [ 'cell_type' => 'row_start' ];
					for ( $c = 1; $c <= 3; $c++ ) {
						$default_body[] = [
							'cell_type'    => 'cell',
							'content_type' => 'text',
							'text'         => "Fila $r - Col $c",
						];
					}
				}

				$this->add_control( 'body_cells', [
					'label'       => 'Filas y celdas',
					'type'        => \Elementor\Controls_Manager::REPEATER,
					'fields'      => $body->get_controls(),
					'default'     => $default_body,
					'title_field' => '{{{ cell_type === "row_start" ? "â€” NUEVA FILA â€”" : ( text || icon_text || button_text || content_type ) }}}',
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: HERRAMIENTAS ===================== */
				$this->start_controls_section( 'section_tools', [
					'label' => 'Buscador y herramientas',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'show_search', [
					'label'        => 'Mostrar buscador',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'search_placeholder', [
					'label'     => 'Texto del buscador',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Buscar...',
					'condition' => [ 'show_search' => 'yes' ],
				] );

				$this->add_control( 'show_copy', [
					'label'        => 'BotÃ³n copiar tabla',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
					'separator'    => 'before',
				] );

				$this->add_control( 'copy_label', [
					'label'     => 'Texto botÃ³n copiar',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Copiar',
					'condition' => [ 'show_copy' => 'yes' ],
				] );

				$this->add_control( 'show_csv', [
					'label'        => 'BotÃ³n descargar CSV',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'csv_label', [
					'label'     => 'Texto botÃ³n CSV',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Descargar CSV',
					'condition' => [ 'show_csv' => 'yes' ],
				] );

				$this->add_control( 'csv_filename', [
					'label'     => 'Nombre del archivo CSV',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'tabla',
					'condition' => [ 'show_csv' => 'yes' ],
				] );

				$this->add_control( 'show_print', [
					'label'        => 'BotÃ³n imprimir',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'print_label', [
					'label'     => 'Texto botÃ³n imprimir',
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 'Imprimir',
					'condition' => [ 'show_print' => 'yes' ],
				] );

				$this->end_controls_section();

				/* ===================== CONTENIDO: OPCIONES ===================== */
				$this->start_controls_section( 'section_options', [
					'label' => 'Opciones',
					'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
				] );

				$this->add_control( 'first_col_th', [
					'label'        => 'Primera columna como encabezado',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'sticky_header', [
					'label'        => 'Encabezado fijo (sticky)',
					'description'  => 'Requiere definir una altura mÃ¡xima en Estilo > Tabla.',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => '',
				] );

				$this->add_control( 'hover_rows', [
					'label'        => 'Resaltar fila al pasar el ratÃ³n',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'SÃ­',
					'label_off'    => 'No',
					'return_value' => 'yes',
					'default'      => 'yes',
				] );

				$this->add_control( 'responsive_mode', [
					'label'     => 'Comportamiento responsive',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'scroll'    => 'Scroll horizontal',
						'stack'     => 'Apilado (cada fila como tarjeta)',
						'accordion' => 'AcordeÃ³n (primera celda despliega el resto)',
					],
					'default'   => 'scroll',
					'separator' => 'before',
				] );

				$this->add_control( 'responsive_breakpoint', [
					'label'     => 'Aplicar en pantallas de hasta',
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => [
						'767'  => 'MÃ³vil (767px)',
						'1024' => 'Tablet (1024px)',
					],
					'default'   => '767',
					'condition' => [ 'responsive_mode!' => 'scroll' ],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: TABLA ===================== */
				$this->start_controls_section( 'style_table', [
					'label' => 'Tabla',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'table_min_width', [
					'label'      => 'Ancho mÃ­nimo (activa scroll horizontal)',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 1600 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table' => 'min-width: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'table_max_height', [
					'label'      => 'Altura mÃ¡xima (scroll vertical)',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', 'vh' ],
					'range'      => [
						'px' => [ 'min' => 100, 'max' => 1200 ],
						'vh' => [ 'min' => 10, 'max' => 100 ],
					],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table-wrap' => 'max-height: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
					'name'     => 'table_border',
					'selector' => '{{WRAPPER}} .giuliari-table-wrap',
				] );

				$this->add_responsive_control( 'table_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
					'name'     => 'table_shadow',
					'selector' => '{{WRAPPER}} .giuliari-table-wrap',
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: ENCABEZADO ===================== */
				$this->start_controls_section( 'style_header', [
					'label' => 'Encabezado',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'header_typography',
					'selector' => '{{WRAPPER}} .giuliari-table thead th',
				] );

				$this->add_control( 'header_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table thead th' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'header_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table thead th' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'header_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table thead th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
					'name'     => 'header_border',
					'selector' => '{{WRAPPER}} .giuliari-table thead th',
				] );

				$this->add_control( 'sort_icon_color', [
					'label'     => 'Color del indicador de orden',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-sort-icon' => 'color: {{VALUE}}; opacity: 1;',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: CUERPO ===================== */
				$this->start_controls_section( 'style_body', [
					'label' => 'Cuerpo',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'body_typography',
					'selector' => '{{WRAPPER}} .giuliari-table tbody td, {{WRAPPER}} .giuliari-table tbody th',
				] );

				$this->add_control( 'body_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody td, {{WRAPPER}} .giuliari-table tbody th, {{WRAPPER}} .giuliari-table tbody a:not(.giuliari-table__btn)' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'body_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody td, {{WRAPPER}} .giuliari-table tbody th' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'row_odd_bg', [
					'label'     => 'Fondo de filas impares',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr:nth-child(odd) > *' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'row_even_bg', [
					'label'     => 'Fondo de filas pares',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody tr:nth-child(even) > *' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'row_hover_bg', [
					'label'     => 'Fondo al pasar el ratÃ³n',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table--hover tbody tr:hover > *' => 'background-color: {{VALUE}};',
					],
					'condition' => [ 'hover_rows' => 'yes' ],
				] );

				$this->add_responsive_control( 'body_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table tbody td, {{WRAPPER}} .giuliari-table tbody th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
					'name'     => 'body_border',
					'selector' => '{{WRAPPER}} .giuliari-table tbody td, {{WRAPPER}} .giuliari-table tbody th',
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: PRIMERA COLUMNA ===================== */
				$this->start_controls_section( 'style_first_col', [
					'label'     => 'Primera columna',
					'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
					'condition' => [ 'first_col_th' => 'yes' ],
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'first_col_typography',
					'selector' => '{{WRAPPER}} .giuliari-table tbody th.giuliari-cell',
				] );

				$this->add_control( 'first_col_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody th.giuliari-cell' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'first_col_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody th.giuliari-cell' => 'background-color: {{VALUE}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: ICONOS E IMÃGENES ===================== */
				$this->start_controls_section( 'style_media', [
					'label' => 'Iconos e imÃ¡genes',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_responsive_control( 'icon_size', [
					'label'      => 'TamaÃ±o del icono',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', 'em' ],
					'range'      => [ 'px' => [ 'min' => 8, 'max' => 100 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table__icon' => 'font-size: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_control( 'icon_color', [
					'label'     => 'Color del icono',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table__icon' => 'color: {{VALUE}}; fill: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'icon_gap', [
					'label'      => 'SeparaciÃ³n icono-texto',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table__icon-wrap' => 'gap: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'image_width', [
					'label'      => 'Ancho de la imagen',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px', '%' ],
					'range'      => [
						'px' => [ 'min' => 10, 'max' => 600 ],
						'%'  => [ 'min' => 5, 'max' => 100 ],
					],
					'separator'  => 'before',
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table__img' => 'width: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'image_radius', [
					'label'      => 'Radio del borde de la imagen',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table__img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: BOTÃ“N DE CELDA ===================== */
				$this->start_controls_section( 'style_cell_button', [
					'label' => 'BotÃ³n de celda',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'cbtn_typography',
					'selector' => '{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn',
				] );

				$this->add_control( 'cbtn_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'cbtn_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'cbtn_color_hover', [
					'label'     => 'Color de texto (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn:hover' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'cbtn_bg_hover', [
					'label'     => 'Color de fondo (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn:hover' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'cbtn_padding', [
					'label'      => 'Relleno (padding)',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', 'em' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'cbtn_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table tbody .giuliari-table__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();

				/* ===================== ESTILO: BUSCADOR Y HERRAMIENTAS ===================== */
				$this->start_controls_section( 'style_tools', [
					'label' => 'Buscador y herramientas',
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				] );

				$this->add_control( 'tools_search_heading', [
					'label' => 'Buscador',
					'type'  => \Elementor\Controls_Manager::HEADING,
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'search_typography',
					'selector' => '{{WRAPPER}} .giuliari-table-search',
				] );

				$this->add_control( 'search_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table-search' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'search_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table-search' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_group_control( \Elementor\Group_Control_Border::get_type(), [
					'name'     => 'search_border',
					'selector' => '{{WRAPPER}} .giuliari-table-search',
				] );

				$this->add_responsive_control( 'search_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table-search' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_control( 'tools_btn_heading', [
					'label'     => 'Botones',
					'type'      => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
				] );

				$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
					'name'     => 'tbtn_typography',
					'selector' => '{{WRAPPER}} .giuliari-table-btn',
				] );

				$this->add_control( 'tbtn_color', [
					'label'     => 'Color de texto',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table-btn' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'tbtn_bg', [
					'label'     => 'Color de fondo',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table-btn' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_control( 'tbtn_color_hover', [
					'label'     => 'Color de texto (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table-btn:hover' => 'color: {{VALUE}};',
					],
				] );

				$this->add_control( 'tbtn_bg_hover', [
					'label'     => 'Color de fondo (hover)',
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}} .giuliari-table-btn:hover' => 'background-color: {{VALUE}};',
					],
				] );

				$this->add_responsive_control( 'tbtn_radius', [
					'label'      => 'Radio del borde',
					'type'       => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%' ],
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				] );

				$this->add_responsive_control( 'bar_gap', [
					'label'      => 'SeparaciÃ³n con la tabla',
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => [ 'px' ],
					'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
					'separator'  => 'before',
					'selectors'  => [
						'{{WRAPPER}} .giuliari-table-bar' => 'margin-bottom: {{SIZE}}{{UNIT}};',
					],
				] );

				$this->end_controls_section();
			}

			/* ---------------------------------------------------------
			 * Render
			 * ------------------------------------------------------- */

			private function render_cell_content( $item ) {
				$type     = isset( $item['content_type'] ) ? $item['content_type'] : 'text';
				$link_key = 'link_' . $item['_id'];
				$has_link = ! empty( $item['link']['url'] );

				if ( $has_link ) {
					$this->add_link_attributes( $link_key, $item['link'] );
				}

				$open  = $has_link ? '<a ' . $this->get_render_attribute_string( $link_key ) . '>' : '';
				$close = $has_link ? '</a>' : '';

				switch ( $type ) {

					case 'editor':
						echo '<div class="giuliari-table__editor">' . $this->parse_text_editor( $item['editor'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
						break;

					case 'icon':
						echo $open; // phpcs:ignore WordPress.Security.EscapeOutput
						echo '<span class="giuliari-table__icon-wrap">';
						if ( ! empty( $item['icon']['value'] ) ) {
							echo '<span class="giuliari-table__icon">';
							\Elementor\Icons_Manager::render_icon( $item['icon'], [ 'aria-hidden' => 'true' ] );
							echo '</span>';
						}
						if ( ! empty( $item['icon_text'] ) ) {
							echo '<span class="giuliari-table__text">' . esc_html( $item['icon_text'] ) . '</span>';
						}
						echo '</span>';
						echo $close; // phpcs:ignore WordPress.Security.EscapeOutput
						break;

					case 'image':
						if ( ! empty( $item['image']['url'] ) ) {
							echo $open; // phpcs:ignore WordPress.Security.EscapeOutput
							if ( ! empty( $item['image']['id'] ) ) {
								echo wp_get_attachment_image( $item['image']['id'], 'large', false, [ 'class' => 'giuliari-table__img' ] ); // phpcs:ignore WordPress.Security.EscapeOutput
							} else {
								echo '<img class="giuliari-table__img" src="' . esc_url( $item['image']['url'] ) . '" alt="" loading="lazy">';
							}
							echo $close; // phpcs:ignore WordPress.Security.EscapeOutput
						}
						break;

					case 'button':
						$label = isset( $item['button_text'] ) ? $item['button_text'] : '';
						if ( $has_link ) {
							echo '<a class="giuliari-table__btn" ' . $this->get_render_attribute_string( $link_key ) . '>' . esc_html( $label ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
						} else {
							echo '<span class="giuliari-table__btn">' . esc_html( $label ) . '</span>';
						}
						break;

					case 'template':
						$tpl_id = absint( $item['template_id'] );
						if ( $tpl_id && $tpl_id !== get_the_ID() ) {
							echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $tpl_id ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						break;

					case 'text':
					default:
						echo $open; // phpcs:ignore WordPress.Security.EscapeOutput
						echo nl2br( esc_html( isset( $item['text'] ) ? $item['text'] : '' ) );
						echo $close; // phpcs:ignore WordPress.Security.EscapeOutput
						break;
				}
			}

			/**
			 * CSS base + JS. Se imprime una sola vez por peticiÃ³n.
			 * El JS usa delegaciÃ³n de eventos, por lo que funciona tambiÃ©n en el editor.
			 */
			private function print_base_assets() {
				static $printed = false;
				if ( $printed ) {
					return;
				}
				$printed = true;
				?>
				<style>
					.giuliari-table-wrap{width:100%;overflow:auto;-webkit-overflow-scrolling:touch}
					.giuliari-table{width:100%;border-collapse:collapse;border-spacing:0}
					.giuliari-table th,.giuliari-table td{padding:12px 16px;text-align:left;vertical-align:middle;border:1px solid #e5e7eb}
					.giuliari-table thead th{background:#f3f4f6;font-weight:600}
					.giuliari-table--sticky thead th{position:sticky;top:0;z-index:2}
					.giuliari-table__icon-wrap{display:inline-flex;align-items:center;gap:8px}
					.giuliari-table__icon svg{width:1em;height:1em;fill:currentColor}
					.giuliari-table__img{max-width:100%;height:auto;display:inline-block;vertical-align:middle}
					.giuliari-table__editor>*:first-child{margin-top:0}
					.giuliari-table__editor>*:last-child{margin-bottom:0}
					.giuliari-table tbody a.giuliari-table__btn,.giuliari-table tbody span.giuliari-table__btn{display:inline-block;padding:8px 16px;background:#2563eb;color:#fff;border-radius:4px;text-decoration:none;line-height:1.2}
					.giuliari-table tbody a.giuliari-table__btn:hover{opacity:.9}
					.giuliari-sortable{cursor:pointer;user-select:none;-webkit-user-select:none}
					.giuliari-sort-icon{margin-left:6px;font-size:.75em;opacity:.55}
					.giuliari-sort-icon::after{content:"\21C5"}
					.giuliari-sortable[aria-sort="ascending"] .giuliari-sort-icon::after{content:"\25B2"}
					.giuliari-sortable[aria-sort="descending"] .giuliari-sort-icon::after{content:"\25BC"}
					.giuliari-sortable[aria-sort] .giuliari-sort-icon{opacity:1}
					.giuliari-table-bar{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:12px}
					.giuliari-table-tools{display:flex;flex-wrap:wrap;gap:8px;margin-left:auto}
					.giuliari-table-search{padding:8px 12px;border:1px solid #d1d5db;border-radius:4px;min-width:200px;max-width:100%;box-sizing:border-box}
					.giuliari-table-btn{padding:8px 14px;border:0;border-radius:4px;background:#111827;color:#fff;cursor:pointer;font-size:14px;line-height:1.2}
					.giuliari-hidden{display:none!important}
				</style>
				<script>
				(function(){
					if(window.giuliariTableReady){return;}
					window.giuliariTableReady=true;

					function txt(c){return c?c.textContent.replace(/\s+/g,' ').trim():'';}
					function colIndex(th){var i=0,p=th.previousElementSibling;while(p){i+=p.colSpan||1;p=p.previousElementSibling;}return i;}
					function num(s){s=s.replace(/[^\d.,\-]/g,'');if(s.indexOf(',')>-1){s=s.replace(/\./g,'').replace(',','.');}var n=parseFloat(s);return isNaN(n)?null:n;}

					function sortTable(th){
						var table=th.closest('table');
						var tbody=table&&table.tBodies[0];
						if(!tbody){return;}
						var idx=colIndex(th);
						var dir=th.getAttribute('aria-sort')==='ascending'?'descending':'ascending';
						var hs=table.querySelectorAll('thead th');
						for(var i=0;i<hs.length;i++){hs[i].removeAttribute('aria-sort');}
						th.setAttribute('aria-sort',dir);
						var type=th.getAttribute('data-sort-type')||'text';
						var m=dir==='ascending'?1:-1;
						var rows=Array.prototype.slice.call(tbody.rows);
						rows.sort(function(a,b){
							var x=txt(a.cells[idx]),y=txt(b.cells[idx]);
							if(type==='number'){
								var nx=num(x),ny=num(y);
								if(nx===null&&ny===null){return 0;}
								if(nx===null){return 1;}
								if(ny===null){return -1;}
								return (nx-ny)*m;
							}
							return x.localeCompare(y,undefined,{numeric:true,sensitivity:'base'})*m;
						});
						rows.forEach(function(r){tbody.appendChild(r);});
					}

					function filterTable(input){
						var root=input.closest('.giuliari-table-root');
						if(!root){return;}
						var q=input.value.toLowerCase().trim();
						var rows=root.querySelectorAll('tbody tr');
						for(var i=0;i<rows.length;i++){
							var hide=q!==''&&rows[i].textContent.toLowerCase().indexOf(q)===-1;
							rows[i].classList.toggle('giuliari-hidden',hide);
						}
					}

					function tableToArray(table){
						var out=[],trs=table.querySelectorAll('tr');
						for(var i=0;i<trs.length;i++){
							var tr=trs[i];
							if(tr.classList.contains('giuliari-hidden')){continue;}
							var row=[];
							for(var j=0;j<tr.cells.length;j++){
								row.push(txt(tr.cells[j]));
								var extra=(tr.cells[j].colSpan||1)-1;
								while(extra-->0){row.push('');}
							}
							out.push(row);
						}
						return out;
					}
					function toCSV(a){return a.map(function(r){return r.map(function(c){return '"'+c.replace(/"/g,'""')+'"';}).join(',');}).join('\r\n');}
					function toTSV(a){return a.map(function(r){return r.join('\t');}).join('\n');}

					function copyText(t,btn){
						function done(){
							var o=btn.textContent;
							btn.textContent=btn.getAttribute('data-done')||'OK';
							setTimeout(function(){btn.textContent=o;},1500);
						}
						if(navigator.clipboard&&window.isSecureContext){
							navigator.clipboard.writeText(t).then(done);
						}else{
							var ta=document.createElement('textarea');
							ta.value=t;ta.style.position='fixed';ta.style.opacity='0';
							document.body.appendChild(ta);ta.select();
							try{document.execCommand('copy');}catch(e){}
							document.body.removeChild(ta);done();
						}
					}

					function runAction(btn){
						var root=btn.closest('.giuliari-table-root');
						var table=root&&root.querySelector('table.giuliari-table');
						if(!table){return;}
						var a=btn.getAttribute('data-giuliari-action');
						if(a==='copy'){
							copyText(toTSV(tableToArray(table)),btn);
						}else if(a==='csv'){
							var blob=new Blob(['\ufeff'+toCSV(tableToArray(table))],{type:'text/csv;charset=utf-8;'});
							var url=URL.createObjectURL(blob);
							var l=document.createElement('a');
							l.href=url;l.download=(root.getAttribute('data-filename')||'tabla')+'.csv';
							document.body.appendChild(l);l.click();document.body.removeChild(l);
							setTimeout(function(){URL.revokeObjectURL(url);},1000);
						}else if(a==='print'){
							var w=window.open('','_blank');
							if(!w){return;}
							w.document.write('<html><head><title>'+document.title+'</title><style>body{font-family:sans-serif}table{border-collapse:collapse;width:100%}th,td{border:1px solid #999;padding:6px 10px;text-align:left}.giuliari-hidden{display:none}.giuliari-sort-icon{display:none}</style></head><body>'+table.outerHTML+'</body></html>');
							w.document.close();w.focus();
							setTimeout(function(){w.print();},250);
						}
					}

					document.addEventListener('click',function(e){
						var t=e.target;
						if(!t.closest){return;}
						var th=t.closest('th.giuliari-sortable');
						if(th){sortTable(th);return;}
						var b=t.closest('[data-giuliari-action]');
						if(b){runAction(b);return;}
						var c=t.closest('.giuliari-table--accordion tbody tr > *:first-child');
						if(c&&!t.closest('a')){c.parentNode.classList.toggle('is-open');}
					});
					document.addEventListener('keydown',function(e){
						if((e.key==='Enter'||e.key===' ')&&e.target.classList&&e.target.classList.contains('giuliari-sortable')){
							e.preventDefault();sortTable(e.target);
						}
					});
					document.addEventListener('input',function(e){
						if(e.target.classList&&e.target.classList.contains('giuliari-table-search')){filterTable(e.target);}
					});
				})();
				</script>
				<?php
			}

			/**
			 * CSS responsive especÃ­fico de esta instancia (apilado / acordeÃ³n).
			 */
			private function print_responsive_css( $mode, $breakpoint ) {
				if ( ! in_array( $mode, [ 'stack', 'accordion' ], true ) ) {
					return;
				}
				$bp  = absint( $breakpoint );
				$sel = '.elementor-element-' . $this->get_id();
				?>
				<style>
					@media (max-width:<?php echo (int) $bp; ?>px){
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table-wrap{overflow:visible;max-height:none}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table{min-width:0!important}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table thead{display:none}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table,
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody,
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr,
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody td,
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody th{display:block;width:100%;box-sizing:border-box}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr{margin-bottom:12px;border:1px solid #e5e7eb}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody td[data-label]::before,
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody th[data-label]::before{content:attr(data-label);display:block;font-weight:600;font-size:.8em;opacity:.7;margin-bottom:4px}
						<?php if ( 'accordion' === $mode ) : ?>
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr > *:first-child{cursor:pointer;position:relative;padding-right:2.5em;font-weight:600}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr > *:first-child::before{display:none!important}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr > *:first-child::after{content:"+";position:absolute;right:1em;top:50%;transform:translateY(-50%);font-size:1.2em}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr.is-open > *:first-child::after{content:"\2212"}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr > *:not(:first-child){display:none}
						<?php echo $sel; // phpcs:ignore WordPress.Security.EscapeOutput ?> .giuliari-table tbody tr.is-open > *:not(:first-child){display:block}
						<?php endif; ?>
					}
				</style>
				<?php
			}

			protected function render() {
				$s = $this->get_settings_for_display();

				$header_cells = ! empty( $s['header_cells'] ) ? $s['header_cells'] : [];
				$body_cells   = ! empty( $s['body_cells'] ) ? $s['body_cells'] : [];

				// Etiquetas por columna (para los modos apilado / acordeÃ³n).
				$labels = [];
				foreach ( $header_cells as $hc ) {
					$span = max( 1, absint( $hc['colspan'] ) );
					for ( $i = 0; $i < $span; $i++ ) {
						$labels[] = wp_strip_all_tags( $hc['text'] );
					}
				}

				$mode = ! empty( $s['responsive_mode'] ) ? $s['responsive_mode'] : 'scroll';

				$table_classes = [ 'giuliari-table' ];
				if ( 'yes' === $s['sticky_header'] ) {
					$table_classes[] = 'giuliari-table--sticky';
				}
				if ( 'yes' === $s['hover_rows'] ) {
					$table_classes[] = 'giuliari-table--hover';
				}
				if ( 'stack' === $mode ) {
					$table_classes[] = 'giuliari-table--stack';
				}
				if ( 'accordion' === $mode ) {
					$table_classes[] = 'giuliari-table--accordion';
				}

				$this->print_base_assets();
				$this->print_responsive_css( $mode, isset( $s['responsive_breakpoint'] ) ? $s['responsive_breakpoint'] : 767 );

				$filename = ! empty( $s['csv_filename'] ) ? sanitize_file_name( $s['csv_filename'] ) : 'tabla';

				echo '<div class="giuliari-table-root" data-filename="' . esc_attr( $filename ) . '">';

				/* ---- Barra: buscador + herramientas ---- */
				$show_search = 'yes' === $s['show_search'];
				$show_copy   = 'yes' === $s['show_copy'];
				$show_csv    = 'yes' === $s['show_csv'];
				$show_print  = 'yes' === $s['show_print'];

				if ( $show_search || $show_copy || $show_csv || $show_print ) {
					echo '<div class="giuliari-table-bar">';

					if ( $show_search ) {
						$ph = ! empty( $s['search_placeholder'] ) ? $s['search_placeholder'] : 'Buscar...';
						echo '<input type="search" class="giuliari-table-search" placeholder="' . esc_attr( $ph ) . '" aria-label="' . esc_attr( $ph ) . '">';
					}

					if ( $show_copy || $show_csv || $show_print ) {
						echo '<div class="giuliari-table-tools">';
						if ( $show_copy ) {
							echo '<button type="button" class="giuliari-table-btn" data-giuliari-action="copy" data-done="&#10003;">' . esc_html( $s['copy_label'] ) . '</button>';
						}
						if ( $show_csv ) {
							echo '<button type="button" class="giuliari-table-btn" data-giuliari-action="csv">' . esc_html( $s['csv_label'] ) . '</button>';
						}
						if ( $show_print ) {
							echo '<button type="button" class="giuliari-table-btn" data-giuliari-action="print">' . esc_html( $s['print_label'] ) . '</button>';
						}
						echo '</div>';
					}

					echo '</div>';
				}

				echo '<div class="giuliari-table-wrap">';
				echo '<table class="' . esc_attr( implode( ' ', $table_classes ) ) . '">';

				/* ---- Encabezado ---- */
				if ( $header_cells ) {
					echo '<thead><tr>';
					foreach ( $header_cells as $cell ) {
						$colspan  = max( 1, absint( $cell['colspan'] ) );
						$sortable = ( ! empty( $cell['sortable'] ) && 'yes' === $cell['sortable'] );
						$classes  = 'giuliari-cell elementor-repeater-item-' . $cell['_id'] . ( $sortable ? ' giuliari-sortable' : '' );

						echo '<th scope="col" class="' . esc_attr( $classes ) . '"';
						if ( $colspan > 1 ) {
							echo ' colspan="' . esc_attr( $colspan ) . '"';
						}
						if ( $sortable ) {
							$sort_type = ( ! empty( $cell['sort_type'] ) && 'number' === $cell['sort_type'] ) ? 'number' : 'text';
							echo ' tabindex="0" data-sort-type="' . esc_attr( $sort_type ) . '"';
						}
						echo '>';

						if ( ! empty( $cell['icon']['value'] ) ) {
							echo '<span class="giuliari-table__icon-wrap"><span class="giuliari-table__icon">';
							\Elementor\Icons_Manager::render_icon( $cell['icon'], [ 'aria-hidden' => 'true' ] );
							echo '</span><span class="giuliari-table__text">' . esc_html( $cell['text'] ) . '</span></span>';
						} else {
							echo esc_html( $cell['text'] );
						}

						if ( $sortable ) {
							echo '<span class="giuliari-sort-icon" aria-hidden="true"></span>';
						}

						echo '</th>';
					}
					echo '</tr></thead>';
				}

				/* ---- Cuerpo ---- */
				echo '<tbody>';
				$row_open  = false;
				$col_index = 0;

				foreach ( $body_cells as $item ) {

					if ( 'row_start' === $item['cell_type'] ) {
						if ( $row_open ) {
							echo '</tr>';
						}
						echo '<tr class="giuliari-row elementor-repeater-item-' . esc_attr( $item['_id'] ) . '">';
						$row_open  = true;
						$col_index = 0;
						continue;
					}

					if ( ! $row_open ) {
						echo '<tr class="giuliari-row">';
						$row_open = true;
					}

					$is_th   = ( 'yes' === $s['first_col_th'] && 0 === $col_index );
					$tag     = $is_th ? 'th' : 'td';
					$colspan = max( 1, absint( $item['colspan'] ) );
					$rowspan = max( 1, absint( $item['rowspan'] ) );
					$label   = isset( $labels[ $col_index ] ) ? $labels[ $col_index ] : '';

					echo '<' . $tag . ' class="giuliari-cell elementor-repeater-item-' . esc_attr( $item['_id'] ) . '"'; // phpcs:ignore WordPress.Security.EscapeOutput
					if ( $is_th ) {
						echo ' scope="row"';
					}
					if ( '' !== $label ) {
						echo ' data-label="' . esc_attr( $label ) . '"';
					}
					if ( $colspan > 1 ) {
						echo ' colspan="' . esc_attr( $colspan ) . '"';
					}
					if ( $rowspan > 1 ) {
						echo ' rowspan="' . esc_attr( $rowspan ) . '"';
					}
					echo '>';

					$this->render_cell_content( $item );

					echo '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput

					$col_index += $colspan;
				}

				if ( $row_open ) {
					echo '</tr>';
				}
				echo '</tbody></table></div></div>';
			}
		}
}
