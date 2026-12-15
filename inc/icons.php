<?php
/**
 * Inline SVG icon set (lightweight, no icon-font requests).
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon paths. All icons are drawn on a 24×24 grid.
 *
 * @return array
 */
function bt_icons_map() {
	$icons = array(
		'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'user'        => '<circle cx="12" cy="8" r="3.5"/><path d="M4.5 20c1.2-3.6 4-5.5 7.5-5.5s6.3 1.9 7.5 5.5"/>',
		'heart'       => '<path d="M12 20s-7.5-4.6-7.5-9.4A4.1 4.1 0 0 1 12 7.6a4.1 4.1 0 0 1 7.5 3C19.5 15.4 12 20 12 20Z"/>',
		'cart'        => '<path d="M3 4h2.2l2.3 10.4h9.9L19.5 6H6"/><circle cx="9" cy="19" r="1.6"/><circle cx="17" cy="19" r="1.6"/>',
		'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'       => '<path d="M6 6l12 12M18 6 6 18"/>',
		'phone'       => '<path d="M6.5 3.5h3l1.5 4-2 1.5a11 11 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4.5 5.7 2 2 0 0 1 6.5 3.5Z"/>',
		'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6 8.5 7 8.5-7"/>',
		'map-pin'     => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
		'clock'       => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'truck'       => '<path d="M3 7h10v9H3zM13 11h4.5L21 14v2h-8z"/><circle cx="7" cy="18" r="1.7"/><circle cx="17" cy="18" r="1.7"/>',
		'shield'      => '<path d="M12 3.5 5 6v6c0 4.2 3 7.4 7 8.5 4-1.1 7-4.3 7-8.5V6Z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
		'award'       => '<circle cx="12" cy="9" r="5"/><path d="m8.5 13.5-1.5 7 5-2.5 5 2.5-1.5-7"/>',
		'card'        => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3 10h18M6.5 15h3"/>',
		'support'     => '<path d="M5 13v-1a7 7 0 0 1 14 0v1"/><rect x="3" y="13" width="3.5" height="5" rx="1.5"/><rect x="17.5" y="13" width="3.5" height="5" rx="1.5"/><path d="M19 18c0 2-2 2.5-4 2.5"/>',
		'star'        => '<path d="m12 4 2.5 5 5.5.8-4 3.9 1 5.5-5-2.7-5 2.7 1-5.5-4-3.9 5.5-.8Z"/>',
		'chevron-down'=> '<path d="m6 9.5 6 6 6-6"/>',
		'chevron-left'=> '<path d="m14 6-6 6 6 6"/>',
		'chevron-right'=>'<path d="m10 6 6 6-6 6"/>',
		'arrow-left'  => '<path d="M20 12H5M11 6l-6 6 6 6"/>',
		'check'       => '<path d="m5 12.5 4.5 4.5L19 7"/>',
		'plus'        => '<path d="M12 5v14M5 12h14"/>',
		'minus'       => '<path d="M5 12h14"/>',
		'filter'      => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'grid'        => '<rect x="4" y="4" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1"/>',
		'list'        => '<path d="M8 7h12M8 12h12M8 17h12"/><circle cx="4.5" cy="7" r="1.2"/><circle cx="4.5" cy="12" r="1.2"/><circle cx="4.5" cy="17" r="1.2"/>',
		'home'        => '<path d="M4 11 12 4l8 7v9H4z"/><path d="M9.5 20v-5h5v5"/>',
		'percent'     => '<path d="M6 18 18 6"/><circle cx="7.5" cy="7.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/>',
		'tag'         => '<path d="M4 12.5V5h7.5l8 8-7 7z"/><circle cx="8" cy="8" r="1.4"/>',
		'trash'       => '<path d="M5 7h14M9.5 7V4.5h5V7M6.5 7l1 13h9l1-13"/>',
		'eye'         => '<path d="M2.5 12S6 6.5 12 6.5 21.5 12 21.5 12 18 17.5 12 17.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="2.8"/>',
		'box'         => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
		'drill'       => '<path d="M3 8h9v6H3z"/><path d="M12 9.5h5l4 1.5-4 1.5h-5"/><path d="M6 14v6"/>',
		'wrench'      => '<path d="M14.5 4a4.5 4.5 0 0 0-4 6.6L4 17l3 3 6.4-6.5A4.5 4.5 0 0 0 19.5 9l-2.8 2.8-2.5-.9-.9-2.5L16.5 5Z"/>',
		'battery'     => '<rect x="3" y="8" width="15" height="8" rx="2"/><path d="M21 11v2"/><path d="m11 9-2 3h3l-2 3"/>',
		'hammer'      => '<path d="M14 4l6 6-3 3-6-6z"/><path d="m11 10-7 7 3 3 7-7"/>',
		'helmet'      => '<path d="M4 15a8 8 0 0 1 16 0"/><path d="M3 15h18v2H3z"/><path d="M9.5 7.5V15M14.5 7.5V15"/>',
		'ruler'       => '<rect x="2.5" y="8" width="19" height="8" rx="1.5"/><path d="M7 8v3M11 8v4M15 8v3M19 8v4"/>',
		'bolt'        => '<path d="M13 3 6 13h4l-1 8 8-11h-4z"/>',
		'screw'       => '<path d="M9 4h6l-1 10h-4z"/><path d="m12 14v6M10 17h4"/>',
		'pipe'        => '<path d="M4 9h7a4 4 0 0 1 4 4v7"/><path d="M2.5 6.5h5v5h-5z"/><path d="M12.5 20.5h5v-5h-5z"/>',
		'leaf'        => '<path d="M20 4C10 4 5 8 5 14a6 6 0 0 0 6 6c6 0 9-6 9-16Z"/><path d="M5 20c2-6 6-9 11-11"/>',
		'layers'      => '<path d="m12 3 8 4.5-8 4.5-8-4.5z"/><path d="m4 12 8 4.5 8-4.5M4 16.5 12 21l8-4.5"/>',
		'building'    => '<path d="M4 20V6l7-3v17M11 20h9V9l-6-2.5"/><path d="M7 9v1M7 13v1M15 12v1M15 16v1"/>',
		'weld'        => '<path d="m3 20 8-8"/><path d="m11 12 6-6 4 4-6 6z"/><path d="M15 3l1.5 2M19.5 5.5l2 1.5"/>',
		'heart-filled'=> '<path d="M12 20s-7.5-4.6-7.5-9.4A4.1 4.1 0 0 1 12 7.6a4.1 4.1 0 0 1 7.5 3C19.5 15.4 12 20 12 20Z" fill="currentColor" stroke="none"/>',
		'instagram'   => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.6"/><circle cx="16.6" cy="7.4" r="1" fill="currentColor" stroke="none"/>',
		'telegram'    => '<path d="m21 5-3 14-6-4-3 3v-4l9-7-11 6-4-2z"/>',
		'whatsapp'    => '<path d="M20 12a8 8 0 0 1-11.8 7L4 20l1-4.1A8 8 0 1 1 20 12Z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5"/>',
		'youtube'     => '<rect x="3" y="6" width="18" height="12" rx="3.5"/><path d="m11 10 4 2-4 2z"/>',
		'aparat'      => '<circle cx="12" cy="12" r="8.5"/><path d="m10 9 6 3-6 3z"/>',
		'location'    => '<circle cx="12" cy="10" r="3"/><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/>',
		'gift'        => '<rect x="3.5" y="9" width="17" height="11" rx="2"/><path d="M3.5 13h17M12 9v11"/><path d="M12 9S10.5 4 8 5.5 9 9 12 9s4-1 4-3.5S12.2 4 12 9Z"/>',
		'headset'     => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="2.5" y="13" width="4" height="6" rx="2"/><rect x="17.5" y="13" width="4" height="6" rx="2"/>',
		'download'    => '<path d="M12 4v10m0 0 4-4m-4 4-4-4"/><path d="M5 19h14"/>',
		'chevron-up'  => '<path d="m6 14.5 6-6 6 6"/>',
	);

	/**
	 * Filter available icons.
	 *
	 * @param array $icons Icon markup map.
	 */
	return apply_filters( 'bt_icons', $icons );
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param array  $args  Optional args: class, size.
 * @return string
 */
function bt_get_icon( $name, $args = array() ) {
	$icons = bt_icons_map();

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$args = wp_parse_args(
		$args,
		array(
			'class' => '',
			'size'  => 20,
		)
	);

	return sprintf(
		'<svg class="bt-icon bt-icon--%1$s %2$s" width="%3$d" height="%3$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $name ),
		esc_attr( $args['class'] ),
		(int) $args['size'],
		$icons[ $name ]
	);
}

/**
 * Echo an inline SVG icon.
 *
 * @param string $name Icon name.
 * @param array  $args Args.
 * @return void
 */
function bt_icon( $name, $args = array() ) {
	echo bt_get_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup.
}
