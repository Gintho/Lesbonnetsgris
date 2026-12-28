<?php
/**
 * Plugin Name: LBG - Garde-fou checkout Chronopost
 * Description: Rejoue le controle de point relais deja fait par Chronopost
 * (includes/blocks/class-chronopost-checkout-blocks.php::validate_pickup_relay_selection,
 * meta _shipping_method_chronorelais, hook woocommerce_store_api_checkout_order_processed)
 * mais plus tot (priorite 5 au lieu de 10) et avec une vraie RouteException HTTP 400,
 * au lieu du 500 generique actuel (le plugin levait une Exception PHP brute). Ne modifie
 * aucun fichier du plugin Chronopost et ne change aucune logique de validation : seule la
 * categorisation HTTP de l'erreur change, et elle est levee plus tot.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'woocommerce_store_api_checkout_order_processed',
	function ( $order ) {
		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$pickup_relay_methods = array( 'chronorelais', 'chronorelaiseurope', 'chronorelaisdom', 'chronotoshopdirect', 'chronotoshopeurope' );

		foreach ( $order->get_items( 'shipping' ) as $shipping_item ) {
			if ( ! in_array( $shipping_item->get_method_id(), $pickup_relay_methods, true ) ) {
				continue;
			}

			// Relit les metas pour avoir les donnees a jour, comme le fait Chronopost.
			$order->read_meta_data( true );
			$pickup_relay_data = $order->get_meta( '_shipping_method_chronorelais', true );

			if ( empty( $pickup_relay_data ) ) {
				$message = __( 'Veuillez choisir un point de retrait pour votre livraison.', 'chronopost' );

				if ( class_exists( '\Automattic\WooCommerce\StoreApi\Exceptions\RouteException' ) ) {
					throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException(
						'lbg_missing_pickup_relay',
						$message,
						400
					);
				}

				// Filet de secours si la classe Store API n'est pas chargee pour une raison quelconque.
				throw new Exception( $message );
			}

			break;
		}
	},
	5,
	1
);
