<?php
/**
 * Plugin Name: LBG - Garde-fou erreurs checkout
 * Description: Convertit les erreurs non categorisees du checkout Store API (woocommerce_rest_unknown_server_error, HTTP 500) en erreur HTTP 400 avec le message d'origine, au lieu d'un 500 generique. Ne modifie aucune logique de validation : seule la categorisation HTTP de l'erreur change.
 * Author: Les Bonnets Gris
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		add_filter(
			'rest_request_after_callbacks',
			function ( $response, $handler, $request ) {
				if ( ! is_wp_error( $response ) ) {
					return $response;
				}

				if ( '/wc/store/v1/checkout' !== $request->get_route() ) {
					return $response;
				}

				if ( ! in_array( 'woocommerce_rest_unknown_server_error', $response->get_error_codes(), true ) ) {
					return $response;
				}

				$message = $response->get_error_message( 'woocommerce_rest_unknown_server_error' );
				$data    = $response->get_error_data( 'woocommerce_rest_unknown_server_error' );

				if ( ! is_array( $data ) ) {
					$data = array();
				}

				// On ne force 400 que si un vrai message utilisateur existe (pas un message technique vide).
				if ( empty( $message ) ) {
					return $response;
				}

				$data['status'] = 400;

				$new_response = new WP_Error( 'lbg_checkout_validation_error', $message, $data );

				error_log(
					sprintf(
						'[LBG checkout guard] Reclassified 500 as 400 for /wc/store/v1/checkout. Message: %s',
						$message
					)
				);

				return $new_response;
			},
			10,
			3
		);
	},
	20
);
