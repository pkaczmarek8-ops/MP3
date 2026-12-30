<?php
/**
 * Plugin Name: MF Hardening (Bud-Spec)
 * Description: Podstawowe utwardzenie: ukrycie znacznika generatora i ujednolicenie błędu logowania.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Usuń <meta name="generator"> z <head> i z kanałów RSS
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Jeden ogólny komunikat dla złego loginu i złego hasła
add_filter( 'login_errors', 'mf_generic_login_error' );
function mf_generic_login_error() {
	return esc_html__( 'Nieprawidłowe dane logowania.', 'mf-hardening' );
}

// Ograniczenie listy użytkowników w REST API tylko dla administratorów (L8 B1)
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! current_user_can( 'list_users' ) ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );
