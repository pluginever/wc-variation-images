<?php

namespace PluginEver\VariationImages;

use PluginEver\VariationImages\B8\Component;

defined( 'ABSPATH' ) || exit;

/**
 * Class Actions.
 *
 * @since 1.0.0
 *
 * @package PluginEver\VariationImages
 */
class Actions extends Component {
	/**
	 * Actions constructor
	 *
	 * @since 1.0.0
	 */
	public function register(): void {
		add_action( 'wp_ajax_wc_variation_images_load_variation_images', array( $this, 'wc_variation_images_load_variation_images' ) );
		add_action( 'wp_ajax_nopriv_wc_variation_images_load_variation_images', array( $this, 'wc_variation_images_load_variation_images' ) );
	}

	/**
	 * send variation image in single product page
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function wc_variation_images_load_variation_images() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'wc_variation_images_ajax' ) ) {
			wp_send_json_error( 'invalid_nonce' );
		}

		if ( ! isset( $_POST['product_id'] ) ) {
			wp_send_json_error( 'error' );
		}

		$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : '';
		$product_id   = absint( $_POST['product_id'] );

		$image = wc_variation_images_get_variation_images( $product_id, $variation_id );
		wp_send_json_success( array( 'images' => $image ) );
	}
}
