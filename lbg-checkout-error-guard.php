<?php
/**
 * Plugin Name: LBG - Garde-fou erreurs checkout (desactive)
 * Description: Inoperant : WooCommerce 11.4.1 convertit le WP_Error en reponse avant
 * rest_request_after_callbacks (Checkout::get_route_response() appelle error_to_response()
 * en interne). Conserve pour historique ; ne fait plus rien. Voir diagnostic associe.
 */

defined( 'ABSPATH' ) || exit;
