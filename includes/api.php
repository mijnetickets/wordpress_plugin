<?php

defined( 'ABSPATH' ) || die();

define( 'MIJNETICKETS_API', 'https://api.mijnetickets.nl/shop' );
define( 'MIJNETICKETS_SHOP', 'https://shop.mijnetickets.nl' );

/**
 * Taal waarin de shop API moet antwoorden, afgeleid van de WordPress taal.
 * De API ondersteunt alleen deze talen; al het andere valt terug op nl.
 */
function mijnetickets_locale() {
	$supported = array( 'nl', 'en', 'de', 'es', 'fr' );
	$language  = strtolower( substr( get_locale(), 0, 2 ) );

	return in_array( $language, $supported, true ) ? $language : 'nl';
}

/**
 * Meertalige velden komen terug als object ({"nl": "...", "en": "..."}) en
 * moeten altijd hier langs. Rechtstreeks echoën van zo'n veld is een fatal
 * error ("Object of class stdClass could not be converted to string").
 */
function mijnetickets_text( $value, $locale = null ) {
	if ( is_string( $value ) ) {
		return $value;
	}

	if ( is_object( $value ) ) {
		$value = (array) $value;
	}

	if ( ! is_array( $value ) || ! $value ) {
		return '';
	}

	foreach ( array( $locale ? : mijnetickets_locale(), 'nl', 'en' ) as $key ) {
		if ( isset( $value[ $key ] ) && is_string( $value[ $key ] ) && '' !== $value[ $key ] ) {
			return $value[ $key ];
		}
	}

	// Geen van de voorkeurstalen gevuld: neem de eerste taal die wél iets heeft.
	foreach ( $value as $candidate ) {
		if ( is_string( $candidate ) && '' !== $candidate ) {
			return $candidate;
		}
	}

	return '';
}

/**
 * Haalt de shopgegevens van een organisatie op. Antwoorden worden kort
 * gecachet zodat het openen van de instellingenpagina niet elke keer een
 * API-call kost; fouten worden niet gecachet zodat opnieuw proberen direct werkt.
 *
 * @return object|WP_Error
 */
function mijnetickets_get_shop( $slug, $force = false ) {
	$slug = trim( (string) $slug );

	if ( '' === $slug ) {
		return new WP_Error( 'no_slug', 'Er is nog geen organisatie slug ingevuld.' );
	}

	$cache_key = 'mijnetickets_shop_' . md5( $slug . '|' . mijnetickets_locale() );

	if ( ! $force ) {
		$cached = get_transient( $cache_key );

		if ( is_object( $cached ) ) {
			return $cached;
		}
	}

	$url = MIJNETICKETS_API . '/' . rawurlencode( $slug ) . '?locale=' . mijnetickets_locale();

	$response = wp_remote_get( $url, array( 'timeout' => 10 ) );

	if ( is_wp_error( $response ) ) {
		return new WP_Error(
			'unreachable',
			'Geen verbinding met mijnetickets.nl: ' . $response->get_error_message()
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = json_decode( wp_remote_retrieve_body( $response ) );

	if ( 404 === $code ) {
		return new WP_Error( 'invalid_slug', 'Je hebt geen geldige slug ingevuld.' );
	}

	if ( 200 !== $code || ! is_object( $body ) || empty( $body->organisation->name ) ) {
		return new WP_Error(
			'bad_response',
			sprintf( 'Onverwacht antwoord van mijnetickets.nl (HTTP %d).', $code )
		);
	}

	set_transient( $cache_key, $body, 5 * MINUTE_IN_SECONDS );

	return $body;
}

/**
 * De evenementen uit een shopantwoord als shop_id => naam.
 */
function mijnetickets_events( $shop ) {
	$events = array();

	if ( ! is_object( $shop ) || empty( $shop->events ) || ! is_array( $shop->events ) ) {
		return $events;
	}

	foreach ( $shop->events as $event ) {
		if ( empty( $event->shop_id ) ) {
			continue;
		}

		$events[ (string) $event->shop_id ] = mijnetickets_text( isset( $event->name ) ? $event->name : null );
	}

	return $events;
}
