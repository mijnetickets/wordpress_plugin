<?php

defined( 'ABSPATH' ) || die();

add_shortcode( 'mijnetickets', 'mijnetickets_shortcode' );

function mijnetickets_shortcode( $atts ) {
	static $embedded = false;

	$slug = (string) get_option( 'mijnetickets_organisation_slug', '' );

	if ( '' === $slug ) {
		return 'mijnetickets.nl - Je hebt nog geen organisatie gekoppeld.';
	}

	$atts = shortcode_atts( array( 'shop_id' => '' ), $atts, 'mijnetickets' );

	$html = '<div id="mijnetickets_shop" data-slug="' . esc_attr( $slug ) . '"';

	if ( '' !== $atts['shop_id'] ) {
		$html .= ' data-shop_id="' . esc_attr( $atts['shop_id'] ) . '"';
	}

	$html .= '></div>';

	// Het embed script hoort direct na de div, maar hoeft maar één keer op de
	// pagina te staan als de shortcode meerdere keren wordt gebruikt.
	if ( ! $embedded ) {
		$embedded = true;
		$html    .= '<script src="' . esc_url( MIJNETICKETS_SHOP . '/embed-v2.js' ) . '"></script>';
	}

	return $html;
}
