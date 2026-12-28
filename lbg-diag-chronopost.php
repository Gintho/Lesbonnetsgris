<?php
/**
 * Plugin Name: LBG - Diagnostic Chronopost (temporaire)
 * Description: Expose en lecture seule, via jeton secret, les passages du plugin Chronopost
 * lies a la validation du point relais. Lecture de fichiers uniquement, aucune ecriture.
 * A retirer une fois le diagnostic termine.
 */

defined( 'ABSPATH' ) || exit;

define( 'LBG_DIAG_TOKEN', '628436c7f7fbd7d666d4649143ea4d59f7906fd967c2661d' );

add_action( 'rest_api_init', function () {
	register_rest_route( 'lbg-diag/v1', '/dump', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $request ) {
			if ( ! hash_equals( LBG_DIAG_TOKEN, (string) $request->get_param( 'token' ) ) ) {
				return new WP_Error( 'forbidden', 'forbidden', array( 'status' => 403 ) );
			}

			$dir = WP_PLUGIN_DIR . '/chronopost';
			if ( ! is_dir( $dir ) ) {
				return array( 'error' => 'plugin dir not found', 'dir' => $dir );
			}

			$patterns = array(
				'point de retrait', 'point relais', 'relais', 'relay', 'pickup',
				'woocommerce_after_checkout_validation',
				'woocommerce_store_api_checkout_update_order_from_request',
				'woocommerce_checkout_process',
				'chosen_shipping_methods', 'RouteException', 'add_error',
			);

			$matches  = array();
			$iterator = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
			foreach ( $iterator as $file ) {
				if ( 'php' !== strtolower( $file->getExtension() ) ) {
					continue;
				}
				$relative = str_replace( $dir . '/', '', $file->getPathname() );
				$lines    = file( $file->getPathname() );
				foreach ( $lines as $i => $line ) {
					foreach ( $patterns as $p ) {
						if ( false !== stripos( $line, $p ) ) {
							$matches[] = array(
								'file'    => $relative,
								'line_no' => $i + 1,
								'line'    => trim( $line ),
							);
							break;
						}
					}
				}
			}

			return array( 'matches' => $matches, 'count' => count( $matches ) );
		},
	) );
} );
