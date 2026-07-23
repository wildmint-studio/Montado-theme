<?php
/**
 * Admin tool: strip legacy accordion / tab markup from WooCommerce product long descriptions.
 * Run once from WooCommerce → Clean legacy descriptions (backup your DB first).
 *
 * @package natrul
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

/**
 * Remove common legacy tab / accordion wrappers from HTML while keeping other copy.
 *
 * @param string $html Raw post_content from the product.
 * @return string Cleaned HTML.
 */
function natrul_clean_product_description_html( string $html ): string {
	$html = trim( $html );
	if ( $html === '' ) {
		return '';
	}

	libxml_use_internal_errors( true );
	$dom = new DOMDocument();
	$dom->encoding = 'UTF-8';

	$wrapped = '<div id="natrul-clean-root">' . $html . '</div>';
	$dom->loadHTML(
		'<?xml encoding="UTF-8">' . $wrapped,
		LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
	);

	$root = $dom->getElementById( 'natrul-clean-root' );
	if ( ! $root ) {
		return $html;
	}

	$xpath   = new DOMXPath( $dom );
	$markers = [
		'woocommerce-tabs',
		'wc-tabs-wrapper',
		'wc-tabs',
		'woocommerce-Tabs-panel',
		'panel-group',
		'tab-content',
		'tab-pane',
		'accordion',
		'elementor-accordion',
		'elementor-widget-accordion',
		'elementor-widget-tabs',
		'elementor-tabs',
		'elementor-toggle',
		'et_pb_tabs',
		'et_pb_toggle',
		'vc_tta-tabs',
		'vc_tta-panel',
		'wp-block-accordion',
	];

	foreach ( $markers as $class_fragment ) {
		$literal = str_replace( '"', '\\"', $class_fragment );
		$nodes   = $xpath->query( '//*[contains(@class, "' . $literal . '")]' );
		if ( ! $nodes ) {
			continue;
		}
		/** @var DOMElement[] $to_remove */
		$to_remove = [];
		foreach ( $nodes as $n ) {
			$to_remove[] = $n;
		}
		foreach ( $to_remove as $node ) {
			if ( $node->parentNode ) {
				$node->parentNode->removeChild( $node );
			}
		}
	}

	// WooCommerce classic tab <ul class="tabs wc-tabs"> (only if clearly WC tabs).
	$extra = $xpath->query( '//*[self::ul and contains(@class, "wc-tabs")]' );
	if ( $extra ) {
		$to_remove = [];
		foreach ( $extra as $n ) {
			$to_remove[] = $n;
		}
		foreach ( $to_remove as $node ) {
			if ( $node->parentNode ) {
				$node->parentNode->removeChild( $node );
			}
		}
	}

	$out = '';
	foreach ( $root->childNodes as $child ) {
		$out .= $dom->saveHTML( $child );
	}

	$out = trim( $out );

	// Strip known shortcode blocks if any remain as plain text wrappers.
	$shortcodes = [ 'accordion', 'vc_tta_section', 'vc_tta_tabs', 'su_accordion', 'su_spoiler' ];
	foreach ( $shortcodes as $sc ) {
		$out = preg_replace( '/\[' . preg_quote( $sc, '/' ) . '[^\]]*\].*?\[\/' . preg_quote( $sc, '/' ) . '\]/is', '', $out );
	}

	$out = trim( $out );

	return (string) apply_filters( 'natrul_clean_product_description_html', $out, $html );
}

/**
 * Run cleaner on all published products; returns counts.
 *
 * @return array{updated:int, skipped:int, errors:int}
 */
function natrul_run_clean_all_product_descriptions(): array {
	$counts = [ 'updated' => 0, 'skipped' => 0, 'errors' => 0 ];

	if ( ! function_exists( 'wc_get_products' ) ) {
		return $counts;
	}

	$ids = wc_get_products(
		[
			'limit'  => -1,
			'status' => 'publish',
			'return' => 'ids',
		]
	);

	foreach ( $ids as $id ) {
		$post = get_post( (int) $id );
		if ( ! $post || 'product' !== $post->post_type ) {
			++$counts['skipped'];
			continue;
		}

		$original = (string) $post->post_content;
		$cleaned  = natrul_clean_product_description_html( $original );

		if ( $cleaned === $original ) {
			++$counts['skipped'];
			continue;
		}

		$r = wp_update_post(
			[
				'ID'           => (int) $id,
				'post_content' => $cleaned,
			],
			true
		);

		if ( is_wp_error( $r ) ) {
			++$counts['errors'];
		} else {
			++$counts['updated'];
		}
	}

	return $counts;
}

/**
 * Admin page under WooCommerce.
 */
function natrul_register_clean_descriptions_admin_page(): void {
	add_submenu_page(
		'woocommerce',
		__( 'Clean legacy product descriptions', 'natrul' ),
		__( 'Clean legacy descriptions', 'natrul' ),
		'manage_woocommerce',
		'natrul-clean-product-descriptions',
		'natrul_render_clean_descriptions_admin_page'
	);
}
add_action( 'admin_menu', 'natrul_register_clean_descriptions_admin_page', 99 );

/**
 * @return void
 */
function natrul_render_clean_descriptions_admin_page(): void {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'You do not have permission.', 'natrul' ) );
	}

	$message = '';
	$type    = '';

	if ( isset( $_POST['natrul_clean_descriptions'] ) && check_admin_referer( 'natrul_clean_descriptions' ) ) {
		$counts  = natrul_run_clean_all_product_descriptions();
		$type    = $counts['errors'] > 0 ? 'warning' : 'success';
		$message = sprintf(
			/* translators: 1: updated count, 2: unchanged count, 3: error count */
			__( 'Finished. Updated: %1$d. Unchanged: %2$d. Errors: %3$d.', 'natrul' ),
			$counts['updated'],
			$counts['skipped'],
			$counts['errors']
		);
	}

	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Clean legacy product descriptions', 'natrul' ); ?></h1>
		<p><?php esc_html_e( 'This removes common accordion and tab HTML (WooCommerce tabs, Elementor, Divi, WPBakery, generic accordions) from each product’s long description. Other text and formatting in the description are kept. Back up your site or database before running.', 'natrul' ); ?></p>
		<?php if ( $message ) : ?>
			<div class="notice notice-<?php echo esc_attr( $type ); ?> is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'natrul_clean_descriptions' ); ?>
			<p>
				<button type="submit" name="natrul_clean_descriptions" class="button button-primary" value="1" onclick="return confirm('<?php echo esc_js( __( 'Run cleaner on all published products now?', 'natrul' ) ); ?>');">
					<?php esc_html_e( 'Run on all products', 'natrul' ); ?>
				</button>
			</p>
		</form>
	</div>
	<?php
}
