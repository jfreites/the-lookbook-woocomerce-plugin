<?php
/**
 * Plugin Name: The Lookbook Woocommerce Plugin
 * Description: Reusable lookbook sections with tagged WooCommerce products and grouped add-to-cart support.
 * Version: 1.0.0
 * Author: Jonathan Freites
 * Text Domain: lookbook-woocommerce
 *
 * @package The_Lookbook_Woocommerce_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LOOKBOOK_WOOCOMMERCE_VERSION', '1.0.0' );
define( 'LOOKBOOK_WOOCOMMERCE_PATH', plugin_dir_path( __FILE__ ) );
define( 'LOOKBOOK_WOOCOMMERCE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Register the lookbook custom post type.
 *
 * @return void
 */
function lookbook_woocommerce_register_post_type() {
	$labels = array(
		'name'               => __( 'Lookbooks', 'lookbook-woocommerce' ),
		'singular_name'      => __( 'Lookbook', 'lookbook-woocommerce' ),
		'add_new_item'       => __( 'Add New Lookbook', 'lookbook-woocommerce' ),
		'edit_item'          => __( 'Edit Lookbook', 'lookbook-woocommerce' ),
		'new_item'           => __( 'New Lookbook', 'lookbook-woocommerce' ),
		'view_item'          => __( 'View Lookbook', 'lookbook-woocommerce' ),
		'search_items'       => __( 'Search Lookbooks', 'lookbook-woocommerce' ),
		'not_found'          => __( 'No lookbooks found.', 'lookbook-woocommerce' ),
		'not_found_in_trash' => __( 'No lookbooks found in Trash.', 'lookbook-woocommerce' ),
		'menu_name'          => __( 'Lookbooks', 'lookbook-woocommerce' ),
	);

	register_post_type(
		'lookbook_woocommerce',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
			'capability_type'     => 'post',
			'has_archive'         => false,
			'menu_icon'           => 'dashicons-format-gallery',
			'exclude_from_search' => true,
		)
	);
}
add_action( 'init', 'lookbook_woocommerce_register_post_type' );

/**
 * Register lookbook metaboxes.
 *
 * @return void
 */
function lookbook_woocommerce_add_meta_boxes() {
	add_meta_box(
		'lookbook-woocommerce-details',
		__( 'Lookbook Details', 'lookbook-woocommerce' ),
		'lookbook_woocommerce_render_meta_box',
		'lookbook_woocommerce',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'lookbook_woocommerce_add_meta_boxes' );

/**
 * Render the lookbook metabox.
 *
 * @param WP_Post $post Current post.
 * @return void
 */
function lookbook_woocommerce_render_meta_box( $post ) {
	wp_nonce_field( 'lookbook_woocommerce_save_meta', 'lookbook_woocommerce_nonce' );

	$cta_label = get_post_meta( $post->ID, '_lookbook_woocommerce_cta_label', true );
	$hotspots  = get_post_meta( $post->ID, '_lookbook_woocommerce_hotspots', true );

	if ( ! is_array( $hotspots ) ) {
		$hotspots = array();
	}

	$cta_label = $cta_label ? $cta_label : __( 'Buy the look', 'lookbook-woocommerce' );

	$image_id = get_post_thumbnail_id( $post->ID );
	?>
	<div class="lookbook-admin-editor">
		<?php if ( $image_id ) : ?>
			<div class="lookbook-admin-editor__image-container">
				<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'lookbook-admin-editor__image' ) ); ?>
			</div>
		<?php else : ?>
			<div class="lookbook-admin-editor__placeholder">
				<p><?php esc_html_e( 'Set a Featured Image to use the visual editor.', 'lookbook-woocommerce' ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<p>
		<label for="lookbook-woocommerce-cta-label"><strong><?php esc_html_e( 'CTA Label', 'lookbook-woocommerce' ); ?></strong></label>
		<input type="text" class="widefat" id="lookbook-woocommerce-cta-label" name="lookbook_woocommerce_cta_label" value="<?php echo esc_attr( $cta_label ); ?>">
	</p>

	<p class="description"><?php esc_html_e( 'Use the Featured Image panel for the main lookbook image.', 'lookbook-woocommerce' ); ?></p>

	<p><strong><?php esc_html_e( 'Hotspots', 'lookbook-woocommerce' ); ?></strong></p>
	<p class="description"><?php esc_html_e( 'Configure up to 5 products. Click a row and then click on the image to place the point.', 'lookbook-woocommerce' ); ?></p>

	<table class="widefat striped lookbook-woocommerce-hotspots-table">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Product', 'lookbook-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Variation', 'lookbook-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Label (optional)', 'lookbook-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'X %', 'lookbook-woocommerce' ); ?></th>
				<th><?php esc_html_e( 'Y %', 'lookbook-woocommerce' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php for ( $i = 0; $i < 5; $i++ ) : ?>
				<?php
				$hotspot      = isset( $hotspots[ $i ] ) && is_array( $hotspots[ $i ] ) ? $hotspots[ $i ] : array();
				$product_id   = isset( $hotspot['product_id'] ) ? absint( $hotspot['product_id'] ) : '';
				$variation_id = isset( $hotspot['variation_id'] ) ? absint( $hotspot['variation_id'] ) : '';
				$label        = isset( $hotspot['label'] ) ? $hotspot['label'] : '';
				$x            = isset( $hotspot['x'] ) ? $hotspot['x'] : '';
				$y            = isset( $hotspot['y'] ) ? $hotspot['y'] : '';

				$product_title = '';
				if ( $product_id ) {
					$product = wc_get_product( $product_id );
					if ( $product ) {
						$product_title = $product->get_name();
					}
				}
				?>
				<tr data-index="<?php echo esc_attr( $i ); ?>" class="<?php echo 0 === $i ? 'is-active' : ''; ?>">
					<td>
						<select class="lookbook-product-search" name="lookbook_woocommerce_hotspots[<?php echo esc_attr( $i ); ?>][product_id]" data-placeholder="<?php esc_attr_e( 'Search product...', 'lookbook-woocommerce' ); ?>">
							<?php if ( $product_id ) : ?>
								<option value="<?php echo esc_attr( $product_id ); ?>" selected><?php echo esc_html( $product_title ); ?></option>
							<?php endif; ?>
						</select>
					</td>
					<td>
						<select class="lookbook-variation-search" name="lookbook_woocommerce_hotspots[<?php echo esc_attr( $i ); ?>][variation_id]" data-placeholder="<?php esc_attr_e( 'Any variation', 'lookbook-woocommerce' ); ?>">
							<option value=""><?php esc_html_e( 'Any variation', 'lookbook-woocommerce' ); ?></option>
							<?php
							if ( $product_id ) {
								$product = wc_get_product( $product_id );
								if ( $product && $product->is_type( 'variable' ) ) {
									$variations = $product->get_available_variations();
									foreach ( $variations as $variation ) {
										$v_id = $variation['variation_id'];
										$v_name = implode( ', ', $variation['attributes'] );
										printf( '<option value="%d" %s>%s</option>', $v_id, selected( $variation_id, $v_id, false ), esc_html( $v_name ) );
									}
								}
							}
							?>
						</select>
					</td>
					<td><input type="text" class="widefat" name="lookbook_woocommerce_hotspots[<?php echo esc_attr( $i ); ?>][label]" value="<?php echo esc_attr( $label ); ?>"></td>
					<td><input type="number" class="widefat" min="0" max="100" step="0.01" name="lookbook_woocommerce_hotspots[<?php echo esc_attr( $i ); ?>][x]" value="<?php echo esc_attr( $x ); ?>" readonly></td>
					<td><input type="number" class="widefat" min="0" max="100" step="0.01" name="lookbook_woocommerce_hotspots[<?php echo esc_attr( $i ); ?>][y]" value="<?php echo esc_attr( $y ); ?>" readonly></td>
				</tr>
			<?php endfor; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Save lookbook meta.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function lookbook_woocommerce_save_meta( $post_id ) {
	if ( ! isset( $_POST['lookbook_woocommerce_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lookbook_woocommerce_nonce'] ) ), 'lookbook_woocommerce_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( 'lookbook_woocommerce' !== get_post_type( $post_id ) ) {
		return;
	}

	$cta_label = isset( $_POST['lookbook_woocommerce_cta_label'] ) ? sanitize_text_field( wp_unslash( $_POST['lookbook_woocommerce_cta_label'] ) ) : '';
	$hotspots  = isset( $_POST['lookbook_woocommerce_hotspots'] ) && is_array( $_POST['lookbook_woocommerce_hotspots'] ) ? wp_unslash( $_POST['lookbook_woocommerce_hotspots'] ) : array();

	update_post_meta( $post_id, '_lookbook_woocommerce_cta_label', $cta_label );

	$normalized_hotspots = array();

	foreach ( $hotspots as $hotspot ) {
		$product_id   = isset( $hotspot['product_id'] ) ? absint( $hotspot['product_id'] ) : 0;
		$variation_id = isset( $hotspot['variation_id'] ) ? absint( $hotspot['variation_id'] ) : 0;
		$label        = isset( $hotspot['label'] ) ? sanitize_text_field( $hotspot['label'] ) : '';
		$x            = isset( $hotspot['x'] ) ? max( 0, min( 100, floatval( $hotspot['x'] ) ) ) : '';
		$y            = isset( $hotspot['y'] ) ? max( 0, min( 100, floatval( $hotspot['y'] ) ) ) : '';

		if ( ! $product_id ) {
			continue;
		}

		$normalized_hotspots[] = array(
			'product_id'   => $product_id,
			'variation_id' => $variation_id,
			'label'        => $label,
			'x'            => $x,
			'y'            => $y,
		);
	}

	update_post_meta( $post_id, '_lookbook_woocommerce_hotspots', $normalized_hotspots );
}
add_action( 'save_post', 'lookbook_woocommerce_save_meta' );

/**
 * Enqueue lookbook assets.
 *
 * @return void
 */
function lookbook_woocommerce_enqueue_assets() {
	wp_enqueue_style(
		'lookbook-woocommerce',
		LOOKBOOK_WOOCOMMERCE_URL . 'assets/lookbook.css',
		array(),
		LOOKBOOK_WOOCOMMERCE_VERSION
	);

	wp_enqueue_script(
		'lookbook-woocommerce',
		LOOKBOOK_WOOCOMMERCE_URL . 'assets/lookbook.js',
		array(),
		LOOKBOOK_WOOCOMMERCE_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'lookbook_woocommerce_enqueue_assets' );

/**
 * Enqueue admin lookbook assets.
 *
 * @param string $hook Current admin page hook.
 * @return void
 */
function lookbook_woocommerce_admin_enqueue_assets( $hook ) {
	global $post_type;

	if ( ( 'post-new.php' !== $hook && 'post.php' !== $hook ) || 'lookbook_woocommerce' !== $post_type ) {
		return;
	}

	wp_enqueue_style( 'woocommerce_admin_styles' );
	wp_enqueue_script( 'selectWoo' );
	wp_enqueue_style( 'select2' );

	wp_enqueue_style(
		'lookbook-woocommerce-admin',
		LOOKBOOK_WOOCOMMERCE_URL . 'assets/admin-lookbook.css',
		array(),
		LOOKBOOK_WOOCOMMERCE_VERSION
	);

	wp_enqueue_script(
		'lookbook-woocommerce-admin',
		LOOKBOOK_WOOCOMMERCE_URL . 'assets/admin-lookbook.js',
		array( 'jquery', 'selectWoo' ),
		LOOKBOOK_WOOCOMMERCE_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'lookbook_woocommerce_admin_enqueue_assets' );

/**
 * AJAX handler to get variations for a product.
 *
 * @return void
 */
function lookbook_woocommerce_get_product_variations() {
	check_ajax_referer( 'lookbook_woocommerce_save_meta', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product    = wc_get_product( $product_id );

	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		wp_send_json_error();
	}

	$variations = $product->get_available_variations();
	$results    = array();

	foreach ( $variations as $variation ) {
		$results[ $variation['variation_id'] ] = implode( ', ', $variation['attributes'] );
	}

	wp_send_json_success( $results );
}
add_action( 'wp_ajax_lookbook_get_product_variations', 'lookbook_woocommerce_get_product_variations' );

/**
 * Return validated hotspot data.
 *
 * @param int $post_id Lookbook post ID.
 * @return array
 */
function lookbook_woocommerce_get_hotspots( $post_id ) {
	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
		return array();
	}

	$hotspots = get_post_meta( $post_id, '_lookbook_woocommerce_hotspots', true );

	if ( ! is_array( $hotspots ) ) {
		return array();
	}

	$items = array();

	foreach ( $hotspots as $hotspot ) {
		$product_id   = isset( $hotspot['product_id'] ) ? absint( $hotspot['product_id'] ) : 0;
		$variation_id = isset( $hotspot['variation_id'] ) ? absint( $hotspot['variation_id'] ) : 0;

		if ( ! $product_id ) {
			continue;
		}

		$product = wc_get_product( $product_id );

		if ( ! $product || 'publish' !== get_post_status( $product_id ) ) {
			continue;
		}

		$item = array(
			'product_id'      => $product_id,
			'variation_id'    => 0,
			'product_name'    => $product->get_name(),
			'permalink'       => get_permalink( $product_id ),
			'price_html'      => $product->get_price_html(),
			'label'           => ! empty( $hotspot['label'] ) ? $hotspot['label'] : $product->get_name(),
			'x'               => isset( $hotspot['x'] ) ? floatval( $hotspot['x'] ) : 50,
			'y'               => isset( $hotspot['y'] ) ? floatval( $hotspot['y'] ) : 50,
			'purchasable'     => false,
			'variation_attrs' => array(),
			'product_type'    => $product->get_type(),
		);

		if ( $product->is_type( 'simple' ) ) {
			$item['purchasable'] = $product->is_purchasable() && $product->is_in_stock();
		} elseif ( $product->is_type( 'variable' ) && $variation_id ) {
			$variation = wc_get_product( $variation_id );

			if ( $variation && $variation->is_type( 'variation' ) && (int) $variation->get_parent_id() === $product_id ) {
				$item['variation_id']    = $variation_id;
				$item['product_name']    = $variation->get_name();
				$item['price_html']      = $variation->get_price_html();
				$item['variation_attrs'] = $variation->get_variation_attributes();
				$item['purchasable']     = $variation->is_purchasable() && $variation->is_in_stock();
			}
		}

		$items[] = $item;
	}

	return $items;
}

/**
 * Render a lookbook.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function lookbook_woocommerce_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id' => 0,
		),
		$atts,
		'lookbook_woocommerce'
	);

	$post_id = absint( $atts['id'] );

	if ( ! $post_id || 'lookbook_woocommerce' !== get_post_type( $post_id ) ) {
		return '';
	}

	$image_id = get_post_thumbnail_id( $post_id );

	if ( ! $image_id ) {
		return '';
	}

	$hotspots = lookbook_woocommerce_get_hotspots( $post_id );

	if ( ! $hotspots ) {
		return '';
	}

	$cta_label = get_post_meta( $post_id, '_lookbook_woocommerce_cta_label', true );
	$cta_label = $cta_label ? $cta_label : __( 'Buy the look', 'lookbook-woocommerce' );

	$image_markup = wp_get_attachment_image(
		$image_id,
		'large',
		false,
		array(
			'loading' => 'lazy',
			'class'   => 'lookbook-woocommerce__image',
		)
	);

	if ( ! $image_markup ) {
		return '';
	}

	$buyable_items = array();

	foreach ( $hotspots as $hotspot ) {
		if ( ! empty( $hotspot['purchasable'] ) ) {
			$buyable_items[] = $hotspot['product_id'] . ':' . absint( $hotspot['variation_id'] );
		}
	}

	$buy_url = '';

	if ( $buyable_items ) {
		$buy_url = wp_nonce_url(
			add_query_arg(
				array(
					'lookbook_woocommerce_add' => implode( ',', $buyable_items ),
					'lookbook_id'          => $post_id,
				),
				wc_get_cart_url()
			),
			'lookbook_woocommerce_add_to_cart_' . $post_id
		);
	}

	ob_start();
	?>
	<section class="lookbook-woocommerce" data-lookbook-id="<?php echo esc_attr( $post_id ); ?>">
		<div class="lookbook-woocommerce__inner">
			<div class="lookbook-woocommerce__content">
				<h3 class="lookbook-woocommerce__kicker">#NycteriaStyle</h3>
				<h2 class="lookbook-woocommerce__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h2>
				<?php if ( post_password_required( $post_id ) ) : ?>
					<?php echo get_the_password_form( $post_id ); ?>
				<?php else : ?>
					<?php if ( get_post_field( 'post_content', $post_id ) ) : ?>
						<div class="lookbook-woocommerce__description"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ); ?></div>
					<?php endif; ?>

					<?php if ( $buy_url ) : ?>
						<a class="lookbook-woocommerce__button" href="<?php echo esc_url( $buy_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<div class="lookbook-woocommerce__media">
				<figure class="lookbook-woocommerce__figure">
					<?php echo $image_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php foreach ( $hotspots as $index => $hotspot ) : ?>
						<div
							class="lookbook-woocommerce__hotspot"
							style="<?php echo esc_attr( sprintf( '--hotspot-x: %.2f%%; --hotspot-y: %.2f%%;', $hotspot['x'], $hotspot['y'] ) ); ?>"
							data-lookbook-hotspot>
							<button
								class="lookbook-woocommerce__hotspot-marker"
								type="button"
								aria-expanded="false"
								aria-label="<?php echo esc_attr( $hotspot['product_name'] ); ?>"></button>
							<div class="lookbook-woocommerce__hotspot-card">
								<span class="lookbook-woocommerce__hotspot-label"><?php echo esc_html( $hotspot['label'] ); ?></span>
								<span class="lookbook-woocommerce__hotspot-name"><?php echo esc_html( $hotspot['product_name'] ); ?></span>
								<?php if ( $hotspot['price_html'] ) : ?>
									<span class="lookbook-woocommerce__hotspot-price"><?php echo wp_kses_post( $hotspot['price_html'] ); ?></span>
								<?php endif; ?>
								<a class="lookbook-woocommerce__hotspot-link" href="<?php echo esc_url( $hotspot['permalink'] ); ?>"><?php esc_html_e( 'View product', 'lookbook-woocommerce' ); ?></a>
							</div>
						</div>
					<?php endforeach; ?>
				</figure>
			</div>
		</div>
	</section>
	<?php

	return ob_get_clean();
}
add_shortcode( 'lookbook_woocommerce', 'lookbook_woocommerce_shortcode' );

/**
 * Add all valid lookbook products to the cart.
 *
 * @return void
 */
function lookbook_woocommerce_handle_group_add_to_cart() {
	if ( empty( $_GET['lookbook_woocommerce_add'] ) || empty( $_GET['lookbook_id'] ) ) {
		return;
	}

	if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}

	$lookbook_id = absint( $_GET['lookbook_id'] );

	$nonce = '';

	if ( isset( $_GET['_wpnonce'] ) ) {
		$nonce = sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) );
	}

	if ( ! wp_verify_nonce( $nonce, 'lookbook_woocommerce_add_to_cart_' . $lookbook_id ) ) {
		return;
	}

	$requested_items = array_filter( array_map( 'sanitize_text_field', explode( ',', sanitize_text_field( wp_unslash( $_GET['lookbook_woocommerce_add'] ) ) ) ) );
	$valid_items     = array();

	foreach ( lookbook_woocommerce_get_hotspots( $lookbook_id ) as $hotspot ) {
		if ( ! empty( $hotspot['purchasable'] ) ) {
			$key                = $hotspot['product_id'] . ':' . absint( $hotspot['variation_id'] );
			$valid_items[ $key ] = $hotspot;
		}
	}

	$added = 0;

	foreach ( $requested_items as $item_key ) {
		if ( ! isset( $valid_items[ $item_key ] ) ) {
			continue;
		}

		$item = $valid_items[ $item_key ];

		if ( $item['variation_id'] ) {
			$added_to_cart = WC()->cart->add_to_cart( $item['product_id'], 1, $item['variation_id'], $item['variation_attrs'] );
		} else {
			$added_to_cart = WC()->cart->add_to_cart( $item['product_id'], 1 );
		}

		if ( $added_to_cart ) {
			$added++;
		}
	}

	if ( $added ) {
		wc_add_notice( __( 'The look has been added to your cart.', 'lookbook-woocommerce' ), 'success' );
	}

	wp_safe_redirect( wc_get_cart_url() );
	exit;
}
add_action( 'template_redirect', 'lookbook_woocommerce_handle_group_add_to_cart' );
