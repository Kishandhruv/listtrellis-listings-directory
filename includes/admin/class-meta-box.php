<?php
/**
 * "Listing details" meta box and admin list columns.
 *
 * @package ListTrellis
 */

namespace ListTrellis\Admin;

use ListTrellis\Listing;
use ListTrellis\Query;

defined( 'ABSPATH' ) || exit;

/**
 * Native meta box (no ACF dependency).
 */
final class Meta_Box {

	const NONCE = 'listtrellis_save_details';

	/**
	 * Hook registration.
	 */
	public function init() {
		add_action( 'add_meta_boxes_' . Query::POST_TYPE, array( $this, 'add' ) );
		add_action( 'save_post_' . Query::POST_TYPE, array( $this, 'save' ), 10, 2 );
		add_filter( 'manage_' . Query::POST_TYPE . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . Query::POST_TYPE . '_posts_custom_column', array( $this, 'column' ), 10, 2 );
	}

	/**
	 * Add the meta box.
	 */
	public function add() {
		add_meta_box( 'listtrellis-details', __( 'Listing details', 'listtrellis-listings-directory' ), array( $this, 'render' ), null, 'normal', 'high' );
	}

	/**
	 * Field labels and input types.
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	private function fields() {
		return array(
			'_listtrellis_price'   => array( __( 'Price', 'listtrellis-listings-directory' ), 'number' ),
			'_listtrellis_address' => array( __( 'Address', 'listtrellis-listings-directory' ), 'text' ),
			'_listtrellis_phone'   => array( __( 'Phone', 'listtrellis-listings-directory' ), 'tel' ),
			'_listtrellis_email'   => array( __( 'Email', 'listtrellis-listings-directory' ), 'email' ),
			'_listtrellis_website' => array( __( 'Website', 'listtrellis-listings-directory' ), 'url' ),
		);
	}

	/**
	 * Render the meta box.
	 *
	 * @param \WP_Post $post Current listing.
	 */
	public function render( $post ) {
		wp_nonce_field( self::NONCE, self::NONCE );
		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $this->fields() as $key => list( $label, $type ) ) {
			$id = 'listtrellis' . str_replace( '_listtrellis', '', $key );
			printf(
				'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="%4$s" value="%5$s" class="regular-text"%6$s></td></tr>',
				esc_attr( $id ),
				esc_html( $label ),
				esc_attr( $type ),
				esc_attr( $key ),
				esc_attr( (string) get_post_meta( $post->ID, $key, true ) ),
				'number' === $type ? ' min="0" step="0.01"' : ''
			);
		}
		printf(
			'<tr><th scope="row">%1$s</th><td><label><input type="checkbox" name="_listtrellis_featured" value="1"%2$s> %3$s</label></td></tr>',
			esc_html__( 'Featured', 'listtrellis-listings-directory' ),
			checked( (bool) get_post_meta( $post->ID, '_listtrellis_featured', true ), true, false ),
			esc_html__( 'Show a "Featured" badge on this listing', 'listtrellis-listings-directory' )
		);
		echo '</tbody></table>';
	}

	/**
	 * Save the meta box.
	 *
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post    Post.
	 */
	public function save( $post_id, $post ) {
		if ( ! isset( $_POST[ self::NONCE ] ) || ! wp_verify_nonce( sanitize_key( $_POST[ self::NONCE ] ), self::NONCE ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( array_keys( Listing::FIELDS ) as $key ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised by Listing::sanitize().
			$raw   = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
			$value = Listing::sanitize( $key, $raw );

			if ( '' === $value || false === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}

	/**
	 * Add Price and Featured columns to the listings table.
	 *
	 * @param array $columns Columns.
	 * @return array
	 */
	public function columns( $columns ) {
		$date = $columns['date'] ?? null;
		unset( $columns['date'] );
		$columns['listtrellis_price']    = __( 'Price', 'listtrellis-listings-directory' );
		$columns['listtrellis_featured'] = __( 'Featured', 'listtrellis-listings-directory' );
		if ( $date ) {
			$columns['date'] = $date;
		}
		return $columns;
	}

	/**
	 * Column content.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	public function column( $column, $post_id ) {
		if ( 'listtrellis_price' === $column ) {
			$price = Listing::format_price( get_post_meta( $post_id, '_listtrellis_price', true ), (string) apply_filters( 'listtrellis_currency_symbol', '$' ) );
			echo esc_html( '' === $price ? '-' : $price );
		} elseif ( 'listtrellis_featured' === $column ) {
			echo get_post_meta( $post_id, '_listtrellis_featured', true ) ? '<span class="dashicons dashicons-star-filled" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Featured', 'listtrellis-listings-directory' ) . '</span>' : '';
		}
	}
}
