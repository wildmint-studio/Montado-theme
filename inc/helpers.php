<?php
/**
 * Natrul Theme Helpers
 * Utility functions used across templates and patterns.
 *
 * @package natrul
 */

declare( strict_types=1 );

/**
 * Returns a sanitised list of allowed SVG tags and attributes
 * for use with wp_kses() in pattern files.
 *
 * @return array<string, array<string, bool>>
 */
function natrul_allowed_svg_tags(): array {
	return [
		'svg'      => [
			'viewBox'   => true,
			'fill'      => true,
			'stroke'    => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'xmlns'     => true,
			'width'     => true,
			'height'    => true,
			'aria-hidden' => true,
			'class'     => true,
			'style'     => true,
		],
		'path'     => [
			'd'           => true,
			'fill'        => true,
			'stroke'      => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-linejoin' => true,
			'stroke-dasharray' => true,
			'opacity'     => true,
		],
		'circle'   => [
			'cx'          => true,
			'cy'          => true,
			'r'           => true,
			'fill'        => true,
			'stroke'      => true,
			'stroke-width' => true,
			'opacity'     => true,
		],
		'rect'     => [
			'x'           => true,
			'y'           => true,
			'width'       => true,
			'height'      => true,
			'rx'          => true,
			'fill'        => true,
			'stroke'      => true,
			'stroke-width' => true,
			'stroke-dasharray' => true,
		],
		'line'     => [
			'x1'          => true,
			'y1'          => true,
			'x2'          => true,
			'y2'          => true,
			'stroke'      => true,
			'stroke-width' => true,
			'stroke-linecap' => true,
			'stroke-dasharray' => true,
		],
		'g'        => [
			'stroke'      => true,
			'stroke-linecap' => true,
			'fill'        => true,
			'opacity'     => true,
		],
		'ellipse'  => [
			'cx' => true, 'cy' => true,
			'rx' => true, 'ry' => true,
			'fill' => true, 'stroke' => true,
			'stroke-width' => true,
			'transform' => true,
		],
	];
}

/**
 * Returns the Natrul logo SVG as a string.
 * Used in header and wherever else the logo appears.
 *
 * @param  string $fill  Stroke/fill colour (default white).
 * @param  int    $size  Width/height in px.
 * @return string  Safe SVG markup.
 */
function natrul_logo_svg( string $fill = 'white', int $size = 28 ): string {
	$fill = esc_attr( $fill );
	$size = absint( $size );

	return sprintf(
		'<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"
			width="%1$d" height="%1$d" aria-hidden="true" focusable="false">
			<circle cx="20" cy="20" r="18" stroke="%2$s" stroke-width="1.5" fill="none"/>
			<path d="M20 8 C14 8 10 13 10 20 C10 27 14 32 20 32 C26 32 28 27 28 20"
				stroke="%2$s" stroke-width="1.5" stroke-linecap="round" fill="none"/>
			<circle cx="20" cy="20" r="3" fill="%2$s"/>
			<path d="M20 20 L20 11" stroke="%2$s" stroke-width="1.2" stroke-linecap="round"/>
		</svg>',
		$size,
		$fill
	);
}

/**
 * Returns the Natrul starburst SVG (cork-cell inspired).
 *
 * @param  string $stroke  Stroke colour.
 * @param  string $fill    Centre dot colour.
 * @param  int    $size    Width/height in px.
 * @return string  Safe SVG markup.
 */
function natrul_starburst_svg( string $stroke = '#1a1610', string $fill = '#1a1610', int $size = 200 ): string {
	$stroke = esc_attr( $stroke );
	$fill   = esc_attr( $fill );
	$size   = absint( $size );
	$inner  = ( '#1a1610' === $fill ) ? '#faf8f4' : '#141210';

	return sprintf(
		'<svg class="natrul-starburst" viewBox="0 0 200 200" fill="none"
			xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d"
			aria-hidden="true" focusable="false">
			<ellipse cx="100" cy="100" rx="88" ry="72" stroke="%2$s" stroke-width="1.2" stroke-opacity="1"    stroke-dasharray="6 4"  transform="rotate(-12 100 100)"/>
			<ellipse cx="100" cy="100" rx="68" ry="55" stroke="%2$s" stroke-width="1"   stroke-opacity="0.65" stroke-dasharray="5 5"  transform="rotate(-12 100 100)"/>
			<ellipse cx="100" cy="100" rx="49" ry="40" stroke="%2$s" stroke-width="0.9" stroke-opacity="0.42" stroke-dasharray="4 5"  transform="rotate(-12 100 100)"/>
			<ellipse cx="100" cy="100" rx="31" ry="25" stroke="%2$s" stroke-width="0.8" stroke-opacity="0.25" stroke-dasharray="3 5"  transform="rotate(-12 100 100)"/>
			<ellipse cx="100" cy="100" rx="15" ry="12" stroke="%2$s" stroke-width="0.7" stroke-opacity="0.15" stroke-dasharray="2 4"  transform="rotate(-12 100 100)"/>
			<circle  cx="100" cy="100" r="4.5" fill="#92743a"/>
		</svg>',
		$size,
		$stroke
	);
}

/**
 * Retrieves the sample page URL.
 * Falls back to /sample/ if the option is not set.
 *
 * @return string  Fully qualified URL.
 */
function natrul_sample_url(): string {
	$page_id = (int) get_option( 'natrul_sample_page_id', 0 );
	if ( $page_id > 0 ) {
		return get_permalink( $page_id ) ?: home_url( '/order-a-sample/' );
	}
	return home_url( '/order-a-sample/' );
}

/**
 * Retrieves the shop URL safely regardless of WooCommerce state.
 *
 * @return string  Fully qualified URL.
 */
function natrul_shop_url(): string {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/shop/' );
}

/**
 * If the URL is a Media Library attachment, return a large generated file URL
 * for full-bleed imagery without forcing browsers to download the original.
 */
function natrul_resolved_image_url( string $url ): string {
	$url = trim( $url );
	if ( $url === '' ) {
		return '';
	}
	$id = attachment_url_to_postid( $url );
	if ( $id > 0 ) {
		$large = wp_get_attachment_image_url( $id, '2048x2048' );
		if ( $large ) {
			return $large;
		}
		$full = wp_get_attachment_image_url( $id, 'full' );
		if ( $full ) {
			return $full;
		}
	}
	return $url;
}

/**
 * Render SEO, Open Graph, and Twitter card tags for standalone page templates.
 */
function natrul_render_page_head( array $args ): void {
	$title       = trim( (string) ( $args['title'] ?? '' ) );
	$description = trim( (string) ( $args['description'] ?? '' ) );
	$image       = trim( (string) ( $args['image'] ?? '' ) );
	$url         = trim( (string) ( $args['url'] ?? '' ) );

	if ( '' === $title ) {
		$title = get_bloginfo( 'name' ) ?: 'Natrul';
	}
	if ( '' === $description ) {
		$description = get_bloginfo( 'description' ) ?: 'Natural cork flooring for homes, studios, hotels, and commercial spaces across the UK.';
	}
	if ( '' === $image ) {
		$image = (string) get_option( 'natrul_hero_image_url', '' );
	}
	if ( '' === $url ) {
		$url = home_url( '/' );
	}
	?>
	<title><?php echo esc_html( $title ); ?></title>
	<meta name="description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $image ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
	<meta property="og:type" content="website">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
	<?php
}

/**
 * Resolve image alt text from an option, a default, or the image filename.
 */
function natrul_img_alt( string $option_key, string $image_url, string $hardcoded_default = '' ): string {
	$option_alt = (string) get_option( $option_key, '' );
	$option_alt = sanitize_text_field( $option_alt );
	if ( '' !== trim( $option_alt ) ) {
		return $option_alt;
	}

	$hardcoded_default = sanitize_text_field( $hardcoded_default );
	if ( '' !== trim( $hardcoded_default ) ) {
		return $hardcoded_default;
	}

	$image_url = trim( $image_url );
	if ( '' === $image_url ) {
		return '';
	}

	$path = (string) wp_parse_url( $image_url, PHP_URL_PATH );
	$name = pathinfo( basename( $path ), PATHINFO_FILENAME );
	$name = trim( str_replace( [ '-', '_' ], ' ', $name ) );

	return sanitize_text_field( $name );
}