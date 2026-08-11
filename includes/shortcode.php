<?php

defined( 'ABSPATH' ) || die();

add_shortcode( 'mijnetickets', 'mijnetickets_shortcode' );

function mijnetickets_shortcode( $atts ) {
	static $rendered = false;

	$slug = (string) get_option( 'mijnetickets_organisation_slug', '' );

	if ( '' === $slug ) {
		return 'mijnetickets.nl - Je hebt nog geen organisatie gekoppeld.';
	}

	// embed-v2.js haalt zijn container op met getElementById('mijnetickets_shop'),
	// dus er kan er maar één per pagina zijn. Een tweede div zou een dubbel id
	// opleveren en toch niet gevuld worden. Alleen wie de pagina kan bewerken
	// krijgt uitleg te zien; bezoekers zien niets.
	if ( $rendered ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<p>mijnetickets.nl - Er kan maar één ticketshop per pagina staan. Deze extra shortcode wordt niet weergegeven.</p>';
		}

		return '';
	}

	$rendered = true;

	$atts = shortcode_atts( array( 'shop_id' => '' ), $atts, 'mijnetickets' );

	// In de footer, dus ná de div. wp_enqueue_script ontdubbelt zichzelf, zodat
	// meerdere shortcodes op één pagina het script niet vaker laden.
	//
	// Versie blijft bewust null: dit script staat bij mijnetickets.nl en wordt
	// daar versiebeheerd (embed-v2.js). Zouden we onze eigen pluginversie als
	// ?ver= meegeven, dan blijven browsers een oude embed cachen totdat deze
	// plugin een update krijgt. Plugin Check waarschuwt hierover; dat is hier
	// het gewenste gedrag.
	wp_enqueue_script(
		'mijnetickets-embed',
		MIJNETICKETS_SHOP . '/embed-v2.js',
		array(),
		null,
		true
	);

	$html = '<div id="mijnetickets_shop" data-slug="' . esc_attr( $slug ) . '"';

	if ( '' !== $atts['shop_id'] ) {
		$html .= ' data-shop_id="' . esc_attr( $atts['shop_id'] ) . '"';
	}

	return $html . '></div>';
}
