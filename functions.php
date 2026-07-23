<?php
/**
 * Natrul Theme Functions
 * @package natrul
 * @version 2.0.0
 */
declare( strict_types=1 );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/demo-importer.php';
require_once get_template_directory() . '/inc/clean-product-descriptions.php';
require_once get_template_directory() . '/inc/shipping-zones.php';

function natrul_option( string $key, string $default = '' ): string {
        $value = get_option( $key, $default );
        return is_string( $value ) && $value !== '' ? $value : $default;
}

function natrul_render_editable_heading( string $text ): string {
        $lines = preg_split( '/\r\n|\r|\n/', trim( $text ) );
        $out   = [];

        foreach ( $lines as $line ) {
                $line = trim( (string) $line );
                if ( $line === '' ) {
                        continue;
                }
                if ( str_starts_with( $line, '|' ) ) {
                        $out[] = '<em>' . esc_html( ltrim( $line, '|' ) ) . '</em>';
                } elseif ( str_contains( $line, '|' ) ) {
                        [ $main, $accent ] = array_map( 'trim', explode( '|', $line, 2 ) );
                        $out[] = esc_html( $main ) . ' <em>' . esc_html( $accent ) . '</em>';
                } else {
                        $out[] = esc_html( $line );
                }
        }

        return implode( '<br>', $out );
}

function natrul_render_editable_paragraphs( string $text, string $class = '' ): string {
        $paragraphs = preg_split( "/\n\s*\n/", trim( $text ) );
        $out        = '';
        $class_attr = $class !== '' ? ' class="' . esc_attr( $class ) . '"' : '';

        foreach ( $paragraphs as $paragraph ) {
                $paragraph = trim( preg_replace( "/\s*\n\s*/", ' ', (string) $paragraph ) );
                if ( $paragraph !== '' ) {
                        $out .= '<p' . $class_attr . '>' . esc_html( $paragraph ) . '</p>';
                }
        }

        return $out;
}

function natrul_archive_category_meta_fields(): array {
	return [
		'hero_eyebrow'  => [ 'label' => 'Archive eyebrow', 'type' => 'text' ],
		'hero_title'    => [ 'label' => 'Archive heading override', 'type' => 'text' ],
		'hero_sub'      => [ 'label' => 'Archive intro override', 'type' => 'textarea' ],
		'stat_1_value'  => [ 'label' => 'Stat 1 value', 'type' => 'text' ],
		'stat_1_label'  => [ 'label' => 'Stat 1 label', 'type' => 'text' ],
		'stat_2_value'  => [ 'label' => 'Stat 2 value', 'type' => 'text' ],
		'stat_2_label'  => [ 'label' => 'Stat 2 label', 'type' => 'text' ],
		'stat_3_value'  => [ 'label' => 'Stat 3 value', 'type' => 'text' ],
		'stat_3_label'  => [ 'label' => 'Stat 3 label', 'type' => 'text' ],
	];
}

function natrul_archive_category_meta_key( string $key ): string {
	return 'natrul_archive_' . $key;
}

function natrul_archive_term_value( ?WP_Term $term, string $key, string $default = '' ): string {
	if ( ! $term ) {
		return $default;
	}

	$value = get_term_meta( $term->term_id, natrul_archive_category_meta_key( $key ), true );
	return is_string( $value ) && $value !== '' ? $value : $default;
}

function natrul_is_special_order_product( int $product_id ): bool {
	if ( has_term( 'recolour', 'product_cat', $product_id ) ) {
		return true;
	}

	return 'yes' === get_post_meta( $product_id, '_natrul_special_order_non_refundable', true );
}

/**
 * The Naturals range is modelled with a Floating Floor / Stick Down (glue-down "Fixed")
 * installation variation on every colour, but only a subset of colours is actually stocked
 * in the Fixed format. For colours NOT in this list the Fixed option — and all its associated
 * price, spec and feature content — is hidden from the product page. Other ranges (Recolour,
 * etc.) are never restricted here.
 *
 * @return string[] Parent product SKUs that DO offer the Fixed / Stick Down format.
 */
function natrul_naturals_fixed_skus(): array {
	return array(
		'NAT-STD', 'NAT-STD-CRM', 'NAT-CHA', 'NAT-CHA-SND', 'NAT-TWI',
		'NAT-ELE', 'NAT-ELE-CRM', 'NAT-COU', 'NAT-LIN',
	);
}

/**
 * Whether a given product should offer the Fixed / Stick Down installation option.
 * Non-Naturals products are never restricted.
 */
function natrul_product_offers_fixed( WC_Product $product ): bool {
	if ( ! has_term( 'naturals', 'product_cat', $product->get_id() ) ) {
		return true;
	}

	return in_array( $product->get_sku(), natrul_naturals_fixed_skus(), true );
}

add_action( 'woocommerce_product_options_general_product_data', 'natrul_product_special_order_field' );
function natrul_product_special_order_field(): void {
	echo '<div class="options_group">';
	woocommerce_wp_checkbox(
		[
			'id'          => '_natrul_special_order_non_refundable',
			'label'       => __( 'Special order / non-refundable', 'natrul' ),
			'description' => __( 'Use for made-to-order Naturals or any non-returnable flooring. Recolour products are treated as special order automatically.', 'natrul' ),
		]
	);
	echo '</div>';
}

add_action( 'woocommerce_process_product_meta', 'natrul_save_product_special_order_field' );
function natrul_save_product_special_order_field( int $product_id ): void {
	$value = isset( $_POST['_natrul_special_order_non_refundable'] ) ? 'yes' : 'no';
	update_post_meta( $product_id, '_natrul_special_order_non_refundable', $value );
}

add_action( 'product_cat_add_form_fields', 'natrul_render_product_cat_archive_fields' );
function natrul_render_product_cat_archive_fields(): void {
	?>
	<div class="form-field term-group">
		<h3><?php esc_html_e( 'Natrul collection archive overrides', 'natrul' ); ?></h3>
		<p><?php esc_html_e( 'These fields control the collection hero on the individual product category page.', 'natrul' ); ?></p>
	</div>
	<?php

	foreach ( natrul_archive_category_meta_fields() as $key => $field ) :
		$meta_key = natrul_archive_category_meta_key( $key );
		?>
		<div class="form-field term-group">
			<label for="<?php echo esc_attr( $meta_key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
			<?php if ( 'textarea' === $field['type'] ) : ?>
				<textarea name="<?php echo esc_attr( $meta_key ); ?>" id="<?php echo esc_attr( $meta_key ); ?>" rows="5"></textarea>
			<?php else : ?>
				<input type="text" name="<?php echo esc_attr( $meta_key ); ?>" id="<?php echo esc_attr( $meta_key ); ?>" value="">
			<?php endif; ?>
		</div>
		<?php
	endforeach;
}

add_action( 'product_cat_edit_form_fields', 'natrul_edit_product_cat_archive_fields', 10, 2 );
function natrul_edit_product_cat_archive_fields( WP_Term $term ): void {
	?>
	<tr class="form-field term-group-wrap">
		<th colspan="2" style="padding-top:18px;"><h2><?php esc_html_e( 'Natrul collection archive overrides', 'natrul' ); ?></h2></th>
	</tr>
	<?php

	foreach ( natrul_archive_category_meta_fields() as $key => $field ) :
		$meta_key = natrul_archive_category_meta_key( $key );
		$value    = get_term_meta( $term->term_id, $meta_key, true );
		?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="<?php echo esc_attr( $meta_key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
			<td>
				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea name="<?php echo esc_attr( $meta_key ); ?>" id="<?php echo esc_attr( $meta_key ); ?>" rows="5" class="large-text"><?php echo esc_textarea( is_string( $value ) ? $value : '' ); ?></textarea>
				<?php else : ?>
					<input type="text" name="<?php echo esc_attr( $meta_key ); ?>" id="<?php echo esc_attr( $meta_key ); ?>" value="<?php echo esc_attr( is_string( $value ) ? $value : '' ); ?>" class="regular-text">
				<?php endif; ?>
				<p class="description"><?php esc_html_e( 'Leave blank to fall back to the global shop archive settings.', 'natrul' ); ?></p>
			</td>
		</tr>
		<?php
	endforeach;
}

add_action( 'created_product_cat', 'natrul_save_product_cat_archive_fields' );
add_action( 'edited_product_cat', 'natrul_save_product_cat_archive_fields' );
function natrul_save_product_cat_archive_fields( int $term_id ): void {
	foreach ( natrul_archive_category_meta_fields() as $key => $field ) {
		$meta_key = natrul_archive_category_meta_key( $key );
		$value    = isset( $_POST[ $meta_key ] ) ? wp_unslash( $_POST[ $meta_key ] ) : '';
		$clean    = ( 'textarea' === $field['type'] ) ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		update_term_meta( $term_id, $meta_key, $clean );
	}
}

add_action( 'after_setup_theme', 'natrul_setup' );
function natrul_setup(): void {
        load_theme_textdomain( 'natrul', get_template_directory() . '/languages' );
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'editor-styles' );
        add_editor_style(
                array(
                        'assets/css/editor.css',
                        'assets/css/image-blocks-zero-radius.css',
                )
        );
        add_theme_support( 'post-thumbnails' );

        // WooCommerce support
        add_theme_support( 'woocommerce' );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );

        // Register nav menus — editable via Appearance → Menus in WP dashboard
        register_nav_menus( array(
                'primary' => __( 'Primary Navigation', 'natrul' ),
        ) );
}

// Custom HTML blocks (e.g. the footer newsletter shortcode) render via do_blocks() in
// template parts, which never passes through the_content filter — so shortcodes inside
// them are never expanded by do_shortcode(). Run it explicitly for that one block type.
add_filter( 'render_block', 'natrul_process_shortcodes_in_html_block', 10, 2 );
function natrul_process_shortcodes_in_html_block( string $block_content, array $block ): string {
        if ( isset( $block['blockName'] ) && 'core/html' === $block['blockName'] ) {
                return do_shortcode( $block_content );
        }

        return $block_content;
}

// Non-WooCommerce / block / content images: allow larger responsive sources (HiDPI, full-width).
add_filter( 'wp_max_srcset_image_width', static fn () => 3840 );
add_filter( 'big_image_size_threshold', static fn () => 3840 );
add_filter( 'jpeg_quality', static fn () => 88 );
add_filter( 'wp_editor_set_quality', static fn () => 88 );

add_filter( 'wp_resource_hints', 'natrul_resource_hints', 10, 2 );
function natrul_resource_hints( array $urls, string $relation_type ): array {
        if ( $relation_type !== 'preconnect' ) {
                return $urls;
        }

        $urls[] = [
                'href'        => 'https://fonts.gstatic.com',
                'crossorigin' => 'anonymous',
        ];
        $urls[] = 'https://fonts.googleapis.com';

        return $urls;
}

add_filter( 'style_loader_tag', 'natrul_async_google_font_stylesheet', 10, 4 );
function natrul_async_google_font_stylesheet( string $html, string $handle, string $href, string $media ): string {
        return $html;
}

add_action( 'wp_head', 'natrul_font_weight_stability_css', 0 );
function natrul_font_weight_stability_css(): void {
        ?>
        <style id="natrul-font-weight-stability-css">
        :root{--wp--preset--font-family--serif:'Cormorant Garamond',Georgia,serif;--wp--preset--font-family--sans:'Jost',system-ui,sans-serif;--natrul-preview-serif:'Cormorant Garamond',Georgia,serif;--natrul-preview-sans:'Jost',system-ui,sans-serif}body{font-family:var(--natrul-preview-sans)!important;font-weight:300!important;font-synthesis-weight:none;font-synthesis-style:none}h1,h2,h3,h4,.natrul-hero__headline,.natrul-section-headline,.natrul-final-cta__tagline,.natrul-final-cta__heading,.natrul-fact-panel__number{font-family:var(--natrul-preview-serif)!important;font-weight:300!important;font-synthesis-weight:none;font-synthesis-style:none;letter-spacing:0!important}h1 em,h2 em,h3 em,h4 em,.natrul-hero__headline em,.natrul-section-headline em,.natrul-final-cta__tagline em,.natrul-final-cta__heading em,.natrul-fact-panel__number em{font-family:var(--natrul-preview-serif)!important;font-style:italic!important;font-weight:300!important;font-synthesis-weight:none;font-synthesis-style:none}.natrul-nav__desktop a,.natrul-nav__sample,.natrul-btn,.natrul-final-cta__btn{font-family:var(--natrul-preview-sans)!important;font-weight:500!important;font-synthesis-weight:none;font-synthesis-style:none}
        </style>
        <?php
}



add_action( 'wp_head', 'natrul_v105_contract_final_alignment_css', 99998 );
function natrul_v105_contract_final_alignment_css(): void {
	?>
	<style id="natrul-v105-contract-final-alignment-css">
	body.natrul-niche-contract .natrul-niche__provide-title,
	body.page-template-page-niche-contract .natrul-niche__provide-title {
		color: rgba(250,248,244,.96) !important;
	}
	body.natrul-niche-contract .natrul-niche__provide-title em,
	body.page-template-page-niche-contract .natrul-niche__provide-title em {
		color: rgba(146,116,58,.98) !important;
		font-style: italic !important;
	}
	body.home .natrul-fact-panel,
	body.natrul-homepage .natrul-fact-panel {
		align-items: stretch !important;
	}
	body.home .natrul-fact-panel__content,
	body.natrul-homepage .natrul-fact-panel__content {
		display: flex !important;
		flex-direction: column !important;
		justify-content: flex-start !important;
		min-height: 300px !important;
	}
	body.home .natrul-fact-panel__section-label--spacer,
	body.natrul-homepage .natrul-fact-panel__section-label--spacer {
		visibility: hidden !important;
	}
	@media (max-width: 800px) {
		body.natrul-niche-contract .natrul-niche__steven-image,
		body.page-template-page-niche-contract .natrul-niche__steven-image {
			height: clamp(320px, 64vw, 430px) !important;
			min-height: 0 !important;
			margin-top: 0 !important;
			align-self: start !important;
		}
	}
	</style>
	<?php
}

add_action( 'wp_head', 'natrul_font_weight_stability_css_late', 99999 );
function natrul_font_weight_stability_css_late(): void {
        natrul_font_weight_stability_css();
}

add_action( 'wp_head', 'natrul_front_page_critical_css', 1 );
function natrul_front_page_critical_css(): void {
        if ( ! is_front_page() ) {
                return;
        }
        ?>
        <style id="natrul-critical-css">
        :root{--wp--preset--color--ink:#1a1610;--wp--preset--color--surface:#faf8f4;--wp--preset--color--white:#fff;--wp--preset--color--amber:#92743a;--wp--preset--font-family--serif:'Cormorant Garamond',Georgia,serif;--wp--preset--font-family--sans:'Jost',system-ui,sans-serif;--natrul-hero-height:92vh;--natrul-hero-min-height:520px}
        *{box-sizing:border-box}html{margin:0;padding:0}body{margin:0;background:#faf8f4;color:#1a1610;font-family:var(--wp--preset--font-family--sans);text-rendering:optimizeLegibility}.natrul-nav{position:fixed;top:0;left:0;right:0;z-index:10000;display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1rem clamp(1rem,3vw,2rem);background:linear-gradient(to bottom,rgba(10,8,4,.52),rgba(10,8,4,0));color:#fff}.natrul-nav a{color:inherit;text-decoration:none}.natrul-nav__logo-img{display:block;max-height:46px;width:auto}.natrul-nav__right{display:flex;align-items:center;gap:.75rem}.natrul-nav__desktop{display:flex;align-items:center;gap:clamp(.72rem,1.2vw,1.2rem)}.natrul-nav__desktop a,.natrul-nav__sample{font-size:.66rem;font-weight:500;letter-spacing:.1em;line-height:1;text-transform:uppercase;white-space:nowrap}.natrul-hero{position:relative;height:var(--natrul-hero-height);min-height:var(--natrul-hero-min-height);overflow:hidden;display:flex;flex-direction:column;align-items:stretch}.natrul-hero__bg{position:absolute;inset:0;background-size:cover;background-position:center 30%;background-repeat:no-repeat}.natrul-hero__picture,.natrul-hero__img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 30%;display:block}.natrul-hero__bg:after{content:'';position:absolute;inset:0;background:linear-gradient(to right,rgba(10,8,4,.78) 0%,rgba(10,8,4,.45) 42%,rgba(10,8,4,.12) 100%),linear-gradient(to bottom,rgba(10,8,4,.4) 0%,transparent 28%),linear-gradient(to top,rgba(10,8,4,.55) 0%,transparent 22%)}.natrul-hero__content{position:relative;z-index:2;align-self:center;width:100%;max-width:1200px;padding:7rem clamp(1.5rem,5vw,3rem) 2rem;color:#fff}.natrul-hero__eyebrow,.natrul-hero__headline,.natrul-hero__sub,.natrul-hero__actions{max-width:560px}.natrul-hero__eyebrow{font-size:.72rem;font-weight:400;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.55);margin:0 0 .75rem}.natrul-hero__headline{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2.75rem,14vw,4.6rem);font-weight:300;line-height:.98;letter-spacing:0;margin:0 0 1.15rem}.natrul-hero__headline em{font-style:italic;color:#92743a}.natrul-hero__sub{font-size:.94rem;line-height:1.75;color:rgba(250,248,244,.72);max-width:86vw;margin:0}.natrul-hero__actions{display:flex;gap:.75rem;flex-wrap:wrap;margin-top:1.35rem}.natrul-btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:.72rem .9rem;border:1px solid rgba(250,248,244,.44);color:#fff;text-decoration:none;text-transform:uppercase;font-size:.58rem;font-weight:500;letter-spacing:.16em;line-height:1.2}.natrul-btn--light{background:#faf8f4;color:#1a1610;border-color:#faf8f4}.natrul-hero__scroll-hint{display:none}@media (min-width:900px){.natrul-hero__headline{font-size:clamp(4.4rem,6.2vw,7rem)}.natrul-hero__sub{max-width:650px;font-size:clamp(1.05rem,1.25vw,1.3rem)}.natrul-btn{min-height:52px;padding:.95rem 1.55rem;font-size:.7rem}.natrul-hero__scroll-hint{display:block;position:absolute;right:2rem;bottom:2rem;z-index:2;color:rgba(255,255,255,.7)}}@media (max-width:900px){.natrul-nav__desktop,.natrul-nav__sample{display:none}.natrul-nav{align-items:flex-start;padding:.75rem}.natrul-nav__logo-img{max-height:40px}.natrul-hero{height:72vh;min-height:520px}.natrul-hero__content{padding:7.25rem 1.35rem 2rem}}
        </style>
        <?php
}

add_action( 'wp_head', 'natrul_preload_front_page_hero_image', 2 );
function natrul_preload_front_page_hero_image(): void {
	if ( ! is_front_page() ) {
		return;
	}

	$default_hero_img = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
	$hero_img = function_exists( 'natrul_get_section_setting' )
		? natrul_get_section_setting( 'hero', 'image', $default_hero_img )
		: get_option( 'natrul_hero_image_url', $default_hero_img );
	$hero_mobile_img = function_exists( 'natrul_get_section_setting' )
		? natrul_get_section_setting( 'hero', 'mobile_image', '' )
		: '';

	$desktop_url = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $hero_img ) : $hero_img;
	$mobile_url  = $hero_mobile_img ? ( function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $hero_mobile_img ) : $hero_mobile_img ) : $desktop_url;

	if ( ! $desktop_url ) {
		return;
	}

	if ( $mobile_url && $mobile_url !== $desktop_url ) {
		echo '<link rel="preload" as="image" media="(max-width: 767px)" href="' . esc_url( $mobile_url ) . '" fetchpriority="high">' . "\n";
		echo '<link rel="preload" as="image" media="(min-width: 768px)" href="' . esc_url( $desktop_url ) . '" fetchpriority="high">' . "\n";
		return;
	}

	echo '<link rel="preload" as="image" href="' . esc_url( $desktop_url ) . '" fetchpriority="high">' . "\n";
}
add_filter( 'nav_menu_link_attributes', function ( array $atts, WP_Post $menu_item ): array {
        if ( isset( $menu_item->title ) && strtolower( trim( wp_strip_all_tags( $menu_item->title ) ) ) === 'returns' ) {
                $atts['href'] = home_url( '/questions/#cat-returns' );
        }
        return $atts;
}, 20, 2 );

// Shop grid: larger catalog thumbnails (default WC size is ~300px — too small for 2–4 col + HiDPI).
// After changing this, run a thumbnail regenerate so existing uploads get the new size.
if ( class_exists( 'WooCommerce' ) ) {
        add_filter(
                'woocommerce_get_image_size_thumbnail',
                static function ( $size ) {
                        return [
                                'width'  => 840,
                                'height' => 630,
                                'crop'   => true,
                        ];
                }
        );

        // Single product main image — default WC single width is often ~600px; too small for large gallery + HiDPI.
        add_filter(
                'woocommerce_get_image_size_single',
                static function ( $size ) {
                        return [
                                'width'  => 1600,
                                'height' => 1600,
                                'crop'   => false,
                        ];
                }
        );

        // Gallery strip thumbnails (theme uses this size in single-product.php).
        add_filter(
                'woocommerce_get_image_size_gallery_thumbnail',
                static function ( $size ) {
                        return [
                                'width'  => 400,
                                'height' => 400,
                                'crop'   => true,
                        ];
                }
        );
}

add_action( 'wp_enqueue_scripts', 'natrul_enqueue_assets' );
function natrul_enqueue_assets(): void {
        $theme_dir = get_template_directory();
        $style_hashes = array_filter(
                array(
                        is_readable( $theme_dir . '/style.css' ) ? md5_file( $theme_dir . '/style.css' ) : null,
                        is_readable( $theme_dir . '/assets/css/main.css' ) ? md5_file( $theme_dir . '/assets/css/main.css' ) : null,
                )
        );
        $style_ver = $style_hashes ? md5( implode( '|', $style_hashes ) ) : (string) time();
        wp_enqueue_style( 'natrul-style', get_stylesheet_uri(), [], $style_ver );

        $hero_h         = get_option( 'natrul_hero_height',    '92vh' );
        $feature_h      = get_option( 'natrul_feature_height',  '420px' );
        $sec_pad        = get_option( 'natrul_section_padding', '80px' );
        $sec_pad_inline = get_option( 'natrul_section_padding_inline', '24px' );

        // Enforce sensible minimums — prevents layout collapse if user sets values to 0.
        $hero_h    = ( $hero_h === '' || $hero_h === '0' || $hero_h === '0px' )    ? '92vh' : $hero_h;
        $feature_h = ( $feature_h === '' || $feature_h === '0' || $feature_h === '0px' ) ? '420px' : $feature_h;
        $sec_pad   = ( $sec_pad === '' || $sec_pad === '0' || $sec_pad === '0px' ) ? '80px' : $sec_pad;

        // Hardcoded layout gutter — always present regardless of user settings.
        $gutter = 'clamp(1.5rem, 5vw, 3rem)';

        $overrides  = '--natrul-hero-height:'    . esc_attr( $hero_h )    . ';';
        $overrides .= '--natrul-feature-height:' . esc_attr( $feature_h ) . ';';
        $overrides .= '--natrul-feature-min-height:35vh;';
        $overrides .= '--natrul-section-padding:'. esc_attr( $sec_pad )   . ';';
        $overrides .= '--natrul-section-padding-inline:' . esc_attr( $sec_pad_inline ) . ';';
        $overrides .= '--natrul-gutter:' . $gutter . ';';
        $overrides .= '--wp--preset--spacing--50:' . esc_attr( $sec_pad ) . ';';
        wp_add_inline_style( 'natrul-style', ':root{' . $overrides . '}' );

        wp_register_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', [ 'strategy' => 'defer', 'in_footer' => true ] );
        wp_register_script( 'gsap-scroll-trigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', [ 'gsap' ], '3.12.5', [ 'strategy' => 'defer', 'in_footer' => true ] );
        if ( is_front_page() ) {
                wp_enqueue_script( 'gsap' );
                wp_enqueue_script( 'gsap-scroll-trigger' );
                wp_enqueue_script( 'natrul-homepage', get_template_directory_uri() . '/assets/js/homepage.js', [ 'gsap', 'gsap-scroll-trigger' ], filemtime( get_template_directory() . '/assets/js/homepage.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
        }

        // Product page JS (gallery, accordions, calculator — Questions/FAQ uses global.js)
        if ( is_singular( 'product' ) ) {
                wp_enqueue_script( 'natrul-product', get_template_directory_uri() . '/assets/js/product.js', [], filemtime( get_template_directory() . '/assets/js/product.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
        }

        // Why Cork + Our Company page JS (accordion, scroll animations)
        if ( is_page_template( 'page-why-cork.php' ) || is_page_template( 'page-our-company.php' ) ) {
                wp_enqueue_script( 'natrul-why-cork', get_template_directory_uri() . '/assets/js/why-cork.js', [], filemtime( get_template_directory() . '/assets/js/why-cork.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
        }

        // Downloads page JS
        wp_enqueue_script( 'natrul-downloads', get_template_directory_uri() . '/assets/js/downloads.js', [], filemtime( get_template_directory() . '/assets/js/downloads.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );

        wp_enqueue_script( 'natrul-global', get_template_directory_uri() . '/assets/js/global.js', [], filemtime( get_template_directory() . '/assets/js/global.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
        wp_add_inline_script(
                'natrul-global',
                "(function(){\n" .
                "        if (window.natrulNavFallbackReady) { return; }\n" .
                "        window.natrulNavFallbackReady = true;\n" .
                "        function initNatrulNavFallback(){\n" .
                "                var nav = document.getElementById('natrulNav');\n" .
                "                if (nav) {\n" .
                "                        var syncNavScrollState = function(){\n" .
                "                                nav.classList.toggle('is-scrolled', window.scrollY > 60);\n" .
                "                        };\n" .
                "                        syncNavScrollState();\n" .
                "                        window.addEventListener('scroll', syncNavScrollState, { passive: true });\n" .
                "                }\n" .
                "                var burger = document.getElementById('natrulBurger');\n" .
                "                var mobileMenu = document.getElementById('natrulMobileMenu');\n" .
                "                var closeBtn = document.getElementById('natrulMobileClose');\n" .
                "                if (!burger || !mobileMenu) { return; }\n" .
                "                var openMenu = function(){\n" .
                "                        burger.classList.add('is-open');\n" .
                "                        burger.setAttribute('aria-expanded', 'true');\n" .
                "                        mobileMenu.classList.add('is-open');\n" .
                "                        mobileMenu.setAttribute('aria-hidden', 'false');\n" .
                "                        document.body.style.overflow = 'hidden';\n" .
                "                };\n" .
                "                var closeMenu = function(){\n" .
                "                        burger.classList.remove('is-open');\n" .
                "                        burger.setAttribute('aria-expanded', 'false');\n" .
                "                        mobileMenu.classList.remove('is-open');\n" .
                "                        mobileMenu.setAttribute('aria-hidden', 'true');\n" .
                "                        document.body.style.overflow = '';\n" .
                "                };\n" .
                "                burger.addEventListener('click', openMenu);\n" .
                "                if (closeBtn) { closeBtn.addEventListener('click', closeMenu); }\n" .
                "                mobileMenu.querySelectorAll('a').forEach(function(link){\n" .
                "                        link.addEventListener('click', closeMenu);\n" .
                "                });\n" .
                "                document.addEventListener('keydown', function(e){\n" .
                "                        if (e.key === 'Escape') { closeMenu(); }\n" .
                "                });\n" .
                "        }\n" .
                "        if (document.readyState === 'loading') {\n" .
                "                document.addEventListener('DOMContentLoaded', initNatrulNavFallback, { once: true });\n" .
                "        } else {\n" .
                "                initNatrulNavFallback();\n" .
                "        }\n" .
                "})();",
                'before'
        );
}

/**
 * Image blocks: zero border-radius after global-styles.
 * WordPress prints global-styles (theme.json + Site Editor) after the theme stylesheet,
 * so overrides in main.css alone do not reliably win.
 */
add_action( 'wp_enqueue_scripts', 'natrul_enqueue_image_blocks_zero_radius', 100 );
function natrul_enqueue_image_blocks_zero_radius(): void {
        $theme_dir = get_template_directory();
        $rel       = '/assets/css/image-blocks-zero-radius.css';
        $path      = $theme_dir . $rel;
        if ( ! is_readable( $path ) ) {
                return;
        }
        $deps = array( 'natrul-style' );
        if ( wp_style_is( 'global-styles', 'registered' ) ) {
                $deps[] = 'global-styles';
        }
        wp_enqueue_style(
                'natrul-image-blocks-zero',
                get_template_directory_uri() . $rel,
                $deps,
                (string) filemtime( $path )
        );
}

add_action( 'wp_body_open', 'natrul_reading_progress_bar' );
function natrul_reading_progress_bar(): void {
        if ( ! is_front_page() ) return;
        echo '<div class="natrul-reading-progress" id="natrulProgress" aria-hidden="true"></div>';
}

// Add body class on front page so the .natrul-homepage CSS rules fire correctly.
add_filter( 'body_class', function( array $classes ): array {
        if ( is_front_page() ) {
                $classes[] = 'natrul-homepage';
        }
        $scrolled_logo = get_option( 'natrul_logo_scrolled_url', '' );
        if ( $scrolled_logo && is_string( $scrolled_logo ) ) {
                $classes[] = 'has-scrolled-logo';
        }
        return $classes;
} );

add_action( 'init', 'natrul_register_block_patterns' );
function natrul_register_block_patterns(): void {
        register_block_pattern_category( 'natrul', [ 'label' => __( 'Natrul', 'natrul' ) ] );
        $patterns = [
                'hero'          => __( '01 · Hero Section',    'natrul' ),
                'manifesto'     => __( '02 · Manifesto Pin',    'natrul' ),
                'rooted'        => __( '02b · Rooted in Nature',   'natrul' ),
                'sanctuary'     => __( '02c · A Sanctuary Inside', 'natrul' ),
                'memory'        => __( '02d · A Floor with Memory','natrul' ),
                'icon-list'     => __( '03 · Icon List',        'natrul' ),
                'forest'        => __( '06 · Forest Section',   'natrul' ),
                'warmth'        => __( '08 · Warmth Sequence',  'natrul' ),
                'dark-features' => __( '09 · Dark Features',    'natrul' ),
                'router-cards'  => __( '10 · Router Cards',     'natrul' ),
                'testimonials'  => __( '11 · Testimonials',     'natrul' ),
                'benefit'       => __( '12 · Founder Benefit',  'natrul' ),
                'final-cta'     => __( '13 · Final CTA',        'natrul' ),
                'faq'           => __( '14 · FAQ Page',         'natrul' ),
        ];
        foreach ( $patterns as $slug => $title ) {
                $file = get_template_directory() . "/patterns/{$slug}.php";
                if ( file_exists( $file ) ) {
                        register_block_pattern( "natrul/{$slug}", [ 'title' => $title, 'categories' => [ 'natrul' ], 'content' => natrul_get_pattern_content( $file ) ] );
                }
        }
}

function natrul_get_pattern_content( string $file ): string {
        ob_start();
        include $file;
        return ob_get_clean();
}

function natrul_accent_heading( string $text, int $fallback_words = 1 ): string {
        $text = trim( $text );
        if ( $text === '' ) {
                return '';
        }

        if ( strpos( $text, '|' ) !== false ) {
                [ $main, $accent ] = array_map( 'trim', explode( '|', $text, 2 ) );
                return esc_html( $main ) . ' <em>' . esc_html( $accent ) . '</em>';
        }

        $words = preg_split( '/\s+/', $text );
        if ( ! is_array( $words ) || count( $words ) <= $fallback_words ) {
                return '<em>' . esc_html( $text ) . '</em>';
        }

        $accent_words = array_splice( $words, -$fallback_words );
        return esc_html( implode( ' ', $words ) ) . ' <em>' . esc_html( implode( ' ', $accent_words ) ) . '</em>';
}

/**
 * Render homepage sections dynamically.
 * Each file is included fresh on every request — settings changes are live immediately.
 * Edit the $sections array to change section order.
 */
function natrul_render_homepage(): void {
        $dir = get_template_directory() . '/patterns/';
        // Montado homepage — split-panel structure. The old stacked Natrul sections
        // (manifesto, naturals/recolour editorial, sanctuary, dark-features, testimonials,
        // cert-row) are intentionally no longer rendered here.
        $sections = [
                'hero',
                'home-intro',
                'home-split',
                'home-visualiser',
                'home-why-cork',
                'home-sustainability',
                'home-gallery',
                'home-samples',
        ];
        echo '<main class="natrul-homepage">';
        foreach ( $sections as $slug ) {
                $file = $dir . $slug . '.php';
                if ( file_exists( $file ) ) {
                        include $file;
                }
        }
        echo '</main>';
}

/**
 * For pages with baked-in demo HTML (old import style), swap the hardcoded
 * placeholder image URL to the hero image from settings at render time.
 * For full per-section image control, re-import via Appearance → Import Demo.
 */
/**
 * When a video thumbnail is set, strip the hero background video iframe/video tag
 * so the hero shows a static image. The video is only used for the lightbox.
 */
add_filter( 'the_content', 'natrul_suppress_hero_video_for_thumb', 7 );
function natrul_suppress_hero_video_for_thumb( string $content ): string {
        if ( ! is_front_page() ) return $content;
        $thumb = function_exists( 'natrul_get_section_setting' )
                ? natrul_get_section_setting( 'hero', 'video_thumb', '' )
                : '';
        if ( ! $thumb ) return $content;
        // Remove Cloudflare iframe from hero bg
        $content = preg_replace(
                '/<div class="natrul-hero__bg natrul-hero__bg--video"[^>]*>.*?<\/div>/s',
                '<div class="natrul-hero__bg" id="natrulHeroBg" style="background-image:url(\'' . esc_url( function_exists( 'natrul_get_section_setting' ) ? natrul_resolved_image_url( natrul_get_section_setting( 'hero', 'image', '' ) ) : '' ) . '\');" role="img" aria-label="Cork flooring in a living room"></div>',
                $content,
                1
        );
        return $content;
}

add_filter( 'the_content', 'natrul_swap_section_images', 8 );
function natrul_swap_section_images( string $content ): string {
        if ( ! is_front_page() ) {
                return $content;
        }

        $placeholder = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';

        // If the content doesn't contain the placeholder, nothing to swap
        if ( strpos( $content, $placeholder ) === false ) {
                return $content;
        }

        $hero_img = function_exists( 'natrul_get_section_setting' )
                ? natrul_get_section_setting( 'hero', 'image', '' )
                : get_option( 'natrul_hero_image_url', '' );

        if ( ! $hero_img || $hero_img === $placeholder ) {
                return $content;
        }

        $hero_img = function_exists( 'natrul_resolved_image_url' )
                ? natrul_resolved_image_url( $hero_img )
                : $hero_img;

        // Scoped swap — only replace the placeholder inside the hero background element
        $escaped = esc_url( $hero_img );
        $content = preg_replace(
                '/(id=["\']natrulHeroBg["\'][^>]*style=["\'][^"\']*background-image:url\([\'"]?)' . preg_quote( $placeholder, '/' ) . '([\'"]?\))/i',
                '${1}' . $escaped . '${2}',
                $content
        );

        return $content;
}

/**
 * HTML blocks snapshot pattern markup when the page is saved. Re-inserting the pattern
 * from the library does not update existing pages — upgrade legacy use-case headings at render time.
 */
add_filter( 'the_content', 'natrul_upgrade_use_case_stack_heading', 12 );
function natrul_upgrade_use_case_stack_heading( string $content ): string {
        if ( strpos( $content, 'natrul-use-case-stack' ) === false || strpos( $content, 'natrul-editorial-heading-block' ) !== false ) {
                return $content;
        }
        $title   = __( 'A floor that earns its place for life.', 'natrul' );
        $eyebrow = __( 'Where it belongs', 'natrul' );
        $block   = '<header class="natrul-editorial-heading-block" data-animate="fade-up"><p class="natrul-editorial-heading-block__eyebrow">' . esc_html( $eyebrow ) . '</p><h2 class="natrul-editorial-heading-block__title">' . esc_html( $title ) . '</h2></header>';
        // Legacy: single h2 with long inline styles (any attribute order).
        $pattern = '/<h2\b[^>]*>\s*' . preg_quote( $title, '/' ) . '\s*<\/h2>/isu';
        $out     = preg_replace( $pattern, $block, $content, 1 );
        return ( null !== $out && $out !== $content ) ? $out : $content;
}

/**
 * Inject the hero video thumbnail button and lightbox via wp_footer.
 * Avoids fragile HTML string matching in the_content.
 */
add_action( 'wp_head', 'natrul_hero_video_thumb_head', 98 );

// Favicon
add_action( 'wp_head', function (): void {
        $favicon = get_option( 'natrul_favicon_url', '' );
        if ( $favicon ) {
                echo '<link rel="icon" type="image/png" href="' . esc_url( $favicon ) . '">' . "\n";
                echo '<link rel="apple-touch-icon" href="' . esc_url( $favicon ) . '">' . "\n";
        }
}, 1 );
function natrul_hero_video_thumb_head(): void {
        if ( ! is_front_page() ) return;

        $thumb = function_exists( 'natrul_get_section_setting' )
                ? natrul_get_section_setting( 'hero', 'video_thumb', '' )
                : '';
        $video = function_exists( 'natrul_get_section_setting' )
                ? natrul_get_section_setting( 'hero', 'video', '' )
                : '';

        if ( ! $thumb || ! $video ) return;

        $thumb = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $thumb ) : $thumb;
        $embed = strpos( $video, 'cloudflarestream.com' ) !== false
                ? preg_replace( '/\/downloads\/default\.mp4$/', '/iframe', $video ) . '?autoplay=true&muted=false&controls=true'
                : $video;
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
                var thumb = '<?php echo esc_url( $thumb ); ?>';
                var embed = '<?php echo esc_url( $embed ); ?>';
                var hero = document.getElementById('natrulHero');

                var btn = document.createElement('button');
                btn.className = 'natrul-hero__video-thumb';
                btn.setAttribute('aria-label', 'Watch the film');
                btn.innerHTML = '<img src="' + thumb + '" alt="" width="280" height="158"><span class="natrul-hero__video-play"><svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M8 5v14l11-7z"/></svg></span>';
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';
                document.body.appendChild(btn);

                var lb = document.createElement('div');
                lb.style.cssText = 'display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:9999;align-items:center;justify-content:center;';
                lb.innerHTML = '<button onclick="this.parentNode.style.display=\'none\';this.parentNode.querySelector(\'iframe\').src=\'\'" style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:white;font-size:2rem;cursor:pointer;z-index:1;">&#x2715;</button><iframe src="" style="width:90vw;height:56.25vw;max-height:90vh;border:0;" allow="autoplay;fullscreen" allowfullscreen></iframe>';
                document.body.appendChild(lb);

                btn.addEventListener('click', function() {
                        lb.querySelector('iframe').src = embed;
                        lb.style.display = 'flex';
                });

                lb.addEventListener('click', function(e) {
                        if (e.target === lb) { lb.style.display = 'none'; lb.querySelector('iframe').src = ''; }
                });

                if (hero) {
                        window.addEventListener('scroll', function() {
                                var rect = hero.getBoundingClientRect();
                                var visible = rect.bottom > 0;
                                btn.style.opacity = visible ? '1' : '0';
                                btn.style.pointerEvents = visible ? 'auto' : 'none';
                        }, {passive: true});
                }
        });
        </script>
        <?php
}


/**
 * Inject sizing classes into homepage image blocks at render time.
 * This bypasses unreliable CSS attribute selectors by adding real classes.
 */
add_filter( 'the_content', 'natrul_inject_image_sizing_classes', 15 );
function natrul_inject_image_sizing_classes( string $content ): string {
        if ( ! is_front_page() ) {
                return $content;
        }

        // 1. Pattern class: natrul-product-feature → add natrul-hp-product-feature
        $content = preg_replace(
                '/<div([^>]*class=["\'][^"\']*)(natrul-product-feature)([^"\']*["\'][^>]*)>/i',
                '<div$1$2 natrul-hp-product-feature$3>',
                $content
        );

        // 2. Pattern class: natrul-forest__img → add natrul-hp-fullbleed-img
        $content = preg_replace(
                '/<div([^>]*class=["\'][^"\']*)(natrul-forest__img)([^"\']*["\'][^>]*)>/i',
                '<div$1$2 natrul-hp-fullbleed-img$3>',
                $content
        );

        // 3. Pattern class: natrul-peach__foot-img → add natrul-hp-fullbleed-img
        $content = preg_replace(
                '/<div([^>]*class=["\'][^"\']*)(natrul-peach__foot-img)([^"\']*["\'][^>]*)>/i',
                '<div$1$2 natrul-hp-fullbleed-img$3>',
                $content
        );

        // 4. Demo content: div with role="img" and margin-left:-1.8rem (NO class attr)
        //    These are the forest/peach full-bleed images from demo-importer
        $content = preg_replace(
                '/<div\s+style="([^"]*margin-left:-1\.8rem[^"]*)"([^>]*)role="img"([^>]*)>/i',
                '<div class="natrul-hp-fullbleed-img" style="$1"$2role="img"$3>',
                $content
        );

        // 5. Demo content: use-case cards with aspect-ratio:3/2 and border-radius:10px
        $content = preg_replace(
                '/<div\s+style="([^"]*aspect-ratio:3\/2[^"]*border-radius:10px[^"]*)"([^>]*)>/i',
                '<div class="natrul-hp-usecase-img" style="$1"$2>',
                $content
        );
        $content = preg_replace(
                '/<div\s+style="([^"]*border-radius:10px[^"]*aspect-ratio:3\/2[^"]*)"([^>]*)>/i',
                '<div class="natrul-hp-usecase-img" style="$1"$2>',
                $content
        );

        return $content;
}

add_filter( 'render_block', 'natrul_add_animate_attrs', 10, 2 );
function natrul_add_animate_attrs( string $html, array $block ): string {
        if ( 'core/heading' !== $block['blockName'] ) return $html;
        $level = $block['attrs']['level'] ?? 2;
        if ( $level < 2 ) return $html;
        return preg_replace( '/(<h[2-6][^>]*)(>)/', '$1 data-animate="fade-up"$2', $html, 1 );
}

/**
 * Dynamically replace the header logo SVG with an uploaded image when one is set.
 * The header.html uses a static SVG inside .natrul-nav__logo-link.
 * This filter swaps the SVG for a crisp <img> tag backed by the full-resolution file.
 *
 * Uses a simple string marker to target only the nav logo block without risk of
 * false-positive matches elsewhere.
 */
add_filter( 'render_block', 'natrul_inject_logo', 20, 2 );
function natrul_inject_logo( string $html, array $block ): string {
        // Only target core/html blocks that contain the nav logo link
        if ( 'core/html' !== $block['blockName'] ) {
                return $html;
        }
        if ( strpos( $html, 'natrul-nav__logo-link' ) === false ) {
                return $html;
        }

        $logo_url = get_option( 'natrul_logo_url', '' );
        if ( ! $logo_url || ! is_string( $logo_url ) ) {
                return $html;
        }

        // Resolve to full-size attachment URL for crispness
        $logo_url = function_exists( 'natrul_resolved_image_url' )
                ? natrul_resolved_image_url( $logo_url )
                : $logo_url;

        $img = sprintf(
                '<img src="%s" alt="Site logo" class="natrul-nav__logo-img natrul-nav__logo-img--default" loading="eager" decoding="sync">',
                esc_url( $logo_url )
        );

        // Scrolled (dark) logo — hidden by default, shown when nav gets is-scrolled
        $logo_scrolled_url = get_option( 'natrul_logo_scrolled_url', '' );
        if ( $logo_scrolled_url && is_string( $logo_scrolled_url ) ) {
                $logo_scrolled_url = function_exists( 'natrul_resolved_image_url' )
                        ? natrul_resolved_image_url( $logo_scrolled_url )
                        : $logo_scrolled_url;

                $img .= sprintf(
                        '<img src="%s" alt="Site logo" class="natrul-nav__logo-img natrul-nav__logo-img--scrolled" loading="eager" decoding="sync">',
                        esc_url( $logo_scrolled_url )
                );
        }

        // Replace the entire <svg>…</svg> inside the logo link with the <img>(s)
        $html = preg_replace( '/<svg\b[^>]*>.*?<\/svg>/s', $img, $html, 1 );

        return $html;
}

/**
 * NOTE: header.html nav links are intentionally hardcoded, not pulled from
 * a wp_nav_menu(). An earlier attempt to wire this to the registered
 * 'primary' menu location caused confusion: a separate, out of sync menu
 * already existed under Appearance → Menus, and switching the header to
 * read from it surfaced that old menu's stale content instead of fixing
 * anything. Decision: keep header.html as the single source of truth for
 * nav links. Edit parts/header.html directly for any future nav changes,
 * both the desktop and mobile <nav> blocks, and leave Appearance → Menus
 * alone, since nothing reads from it.
 */

/**
 * Replace the footer brand-name text with the uploaded logo image.
 */
add_filter( 'render_block', 'natrul_inject_footer_logo', 20, 2 );
function natrul_inject_footer_logo( string $html, array $block ): string {
        if ( 'core/html' !== $block['blockName'] ) {
                return $html;
        }
        if ( strpos( $html, 'natrul-footer__brand-name' ) === false ) {
                return $html;
        }

        $logo_url = get_option( 'natrul_logo_url', '' );
        if ( ! $logo_url || ! is_string( $logo_url ) ) {
                return $html;
        }

        $logo_url = function_exists( 'natrul_resolved_image_url' )
                ? natrul_resolved_image_url( $logo_url )
                : $logo_url;

        $img = sprintf(
                '<img src="%s" alt="Natrul" class="natrul-footer__logo-img">',
                esc_url( $logo_url )
        );

        // Replace the <p class="natrul-footer__brand-name">…</p> with the logo img
        $html = preg_replace(
                '/<p\s+class=["\']natrul-footer__brand-name["\'][^>]*>.*?<\/p>/s',
                $img,
                $html,
                1
        );

        return $html;
}

add_action( 'init', 'natrul_register_block_styles' );
function natrul_register_block_styles(): void {
        register_block_style( 'core/group', [ 'name' => 'natrul-dark',        'label' => __( 'Dark', 'natrul' ) ] );
        register_block_style( 'core/group', [ 'name' => 'natrul-dark-olive',  'label' => __( 'Dark Olive', 'natrul' ) ] );
        register_block_style( 'core/group', [ 'name' => 'natrul-peach',       'label' => __( 'Peach', 'natrul' ) ] );
        register_block_style( 'core/group', [ 'name' => 'natrul-forest',      'label' => __( 'Forest', 'natrul' ) ] );
        register_block_style( 'core/group', [ 'name' => 'natrul-pin-section', 'label' => __( 'Pin Section', 'natrul' ) ] );
        register_block_style( 'core/button', [ 'name' => 'natrul-primary', 'label' => __( 'Primary (ink)', 'natrul' ) ] );
        register_block_style( 'core/button', [ 'name' => 'natrul-forest',  'label' => __( 'Forest green', 'natrul' ) ] );
        register_block_style( 'core/button', [ 'name' => 'natrul-amber',   'label' => __( 'Amber', 'natrul' ) ] );
        register_block_style( 'core/button', [ 'name' => 'natrul-ghost',   'label' => __( 'Ghost', 'natrul' ) ] );
}

add_action( 'enqueue_block_editor_assets', 'natrul_enqueue_editor_assets' );
function natrul_enqueue_editor_assets(): void {
        wp_enqueue_style( 'natrul-editor', get_template_directory_uri() . '/assets/css/editor.css', [ 'wp-edit-blocks' ], filemtime( get_template_directory() . '/assets/css/editor.css' ) );
}

// ── Force WooCommerce pages to use our PHP templates in block theme context ───
//
// Block themes use a different template resolver that bypasses WooCommerce's
// normal PHP override system. This filter runs at priority 99 (after everything
// else) and explicitly loads our PHP files for shop and product pages.

add_filter( 'template_include', function ( string $template ): string {
        if ( ! function_exists( 'is_woocommerce' ) ) return $template;

        if ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) {
                $override = get_template_directory() . '/woocommerce/archive-product.php';
                if ( file_exists( $override ) ) return $override;
        }

        if ( is_singular( 'product' ) ) {
                $override = get_template_directory() . '/woocommerce/single-product.php';
                if ( file_exists( $override ) ) return $override;
        }

        return $template;
}, 99 );


// ── WooCommerce ───────────────────────────────────────────────────────────────

if ( class_exists( 'WooCommerce' ) ) {

        // Calculator shortcode helper
        require_once get_template_directory() . '/inc/calculator.php';

        // Remove default WooCommerce breadcrumb (we render our own)
        add_action( 'init', function (): void {
                remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
        } );

        // Remove default WooCommerce wrappers (our templates have their own)
        remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper',      10 );
        remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end',  10 );

        // Remove default sidebar
        remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

        // Shop & product archives: 12 products per page (pagination).
        add_filter(
                'loop_shop_per_page',
                static function ( $per_page ) {
                        if ( is_admin() ) {
                                return $per_page;
                        }
                        return 12;
                },
                20
        );

        // WooCommerce breadcrumb defaults
        add_filter( 'woocommerce_breadcrumb_defaults', function ( array $defaults ): array {
                $defaults['delimiter'] = ' <span>/</span> ';
                return $defaults;
        } );

        // Contact form handler (simple fallback when WPForms not active)
        add_action( 'admin_post_natrul_contact',        'natrul_handle_contact_form' );
        add_action( 'admin_post_nopriv_natrul_contact', 'natrul_handle_contact_form' );

        // AJAX versions (used by JS fetch).
        add_action( 'wp_ajax_natrul_contact',        'natrul_handle_contact_ajax' );
        add_action( 'wp_ajax_nopriv_natrul_contact', 'natrul_handle_contact_ajax' );

        // Newsletter signup via Brevo API.
        add_action( 'wp_ajax_natrul_newsletter',        'natrul_handle_newsletter_ajax' );
        add_action( 'wp_ajax_nopriv_natrul_newsletter', 'natrul_handle_newsletter_ajax' );

        // Shop / category archives: no add to cart in the product grid (classic loop + compatibility).
        add_filter( 'woocommerce_loop_add_to_cart_link', 'natrul_hide_loop_add_to_cart_on_archives', 100, 3 );
        function natrul_hide_loop_add_to_cart_on_archives( string $html, $product = null, $args = [] ): string {
                if ( ! ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) ) {
                        return $html;
                }
                return '';
        }

        add_action( 'wp', function (): void {
                if ( ! ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) ) {
                        return;
                }
                remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
        }, 20 );

        // Show price as "… per m²" on product listing archives only.
        add_filter( 'woocommerce_get_price_html', 'natrul_archive_price_per_square_metre', 20, 2 );
        function natrul_archive_price_per_square_metre( string $price, $product ): string {
                if ( ! ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) ) {
                        return $price;
                }
                if ( '' === trim( wp_strip_all_tags( $price ) ) ) {
                        return $price;
                }
                if ( preg_match( '/m²|m&sup2;|per\s*m/i', $price ) ) {
                        return $price;
                }
                return $price . ' <span class="natrul-price-per-m2">' . esc_html__( 'per m²', 'natrul' ) . '</span>';
        }

        // Single product: hide product tag links (tags are managed in admin only).
        add_filter( 'term_links_product_tag', function ( $links ) {
                if ( is_singular( 'product' ) ) {
                        return [];
                }
                return $links;
        }, 99 );

        // Single product: remove default WC sale flash badge and category meta
        add_action( 'woocommerce_before_single_product', function (): void {
                remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
                remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
        } );

        // Single product: hide the default quantity input (calculator handles this)
        add_filter( 'woocommerce_quantity_input_args', function ( array $args, $product ): array {
                if ( is_singular( 'product' ) && has_term( 'cork', 'product_cat', $product->get_id() ) ) {
                        $args['min_value'] = 1;
                        $args['max_value'] = 1;
                        $args['input_value'] = 1;
                }
                return $args;
        }, 10, 2 );

}

// ── Inject AJAX URL for cart count JS ────────────────────────────────────
add_action( 'wp_enqueue_scripts', function (): void {
        wp_localize_script( 'natrul-global', 'natrul_ajax', [
                'url'             => admin_url( 'admin-ajax.php' ),
                'contact_nonce'   => wp_create_nonce( 'natrul_contact_ajax' ),
                'newsletter_nonce' => wp_create_nonce( 'natrul_newsletter_ajax' ),
        ] );
} );

// ── Cart count AJAX endpoint (used by nav badge) ──────────────────────────
add_action( 'wp_ajax_natrul_cart_count',        'natrul_ajax_cart_count' );
add_action( 'wp_ajax_nopriv_natrul_cart_count', 'natrul_ajax_cart_count' );
function natrul_ajax_cart_count(): void {
        $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        wp_send_json( [ 'count' => $count ] );
}

// ── Pack pricing: set the ACTUAL cart item price to the pack price ────────
// WooCommerce stores price per m². Each cart "unit" = 1 pack.
// This hook runs before totals are calculated, so the cart total is correct.
add_action( 'woocommerce_before_calculate_totals', 'natrul_set_pack_price_in_cart', 20, 1 );
function natrul_set_pack_price_in_cart( $cart ): void {
        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
        if ( did_action( 'woocommerce_before_calculate_totals' ) >= 2 ) return;

        foreach ( $cart->get_cart() as $cart_item ) {
                $product_id    = $cart_item['product_id'];
                $pack_coverage = (float) ( get_post_meta( $product_id, '_pack_coverage', true ) ?: 0 );

                // Only adjust cork products that have pack coverage set
                if ( $pack_coverage <= 0 ) continue;
                // Don't adjust sample products
                if ( ! empty( $cart_item['natrul_sample_for'] ) ) continue;

                $price_per_m2 = (float) $cart_item['data']->get_regular_price();
                // Use sale price if available
                if ( $cart_item['data']->is_on_sale() ) {
                        $price_per_m2 = (float) $cart_item['data']->get_sale_price();
                }
                $pack_price = $price_per_m2 * $pack_coverage;
                $cart_item['data']->set_price( $pack_price );
        }
}

// Show per-pack info as cart item meta (display only)
add_filter( 'woocommerce_get_item_data', 'natrul_pack_info_in_cart', 10, 2 );
function natrul_pack_info_in_cart( array $data, array $cart_item ): array {
        $pack_coverage = (float) ( get_post_meta( $cart_item['product_id'], '_pack_coverage', true ) ?: 0 );
        if ( $pack_coverage <= 0 ) return $data;
        if ( ! empty( $cart_item['natrul_sample_for'] ) ) return $data;

        $data[] = [
                'name'    => __( 'Coverage', 'natrul' ),
                'value'   => esc_html( number_format( $pack_coverage, 2 ) ) . ' m² per pack',
                'display' => esc_html( number_format( $pack_coverage, 2 ) ) . ' m² per pack',
        ];
        return $data;
}

// Classic cart price display filter (show pack price label)
add_filter( 'woocommerce_cart_item_price', 'natrul_pack_price_in_cart', 10, 3 );
function natrul_pack_price_in_cart( string $price, array $cart_item, string $cart_item_key ): string {
        $pack_coverage = (float) ( get_post_meta( $cart_item['product_id'], '_pack_coverage', true ) ?: 0 );
        if ( $pack_coverage <= 0 ) return $price;
        if ( ! empty( $cart_item['natrul_sample_for'] ) ) return $price;

        return $price . '<span style="font-size:0.75em;opacity:0.6;display:block;margin-top:2px">per pack</span>';
}

// ── Cart/checkout trust signals ───────────────────────────────────────────
// Works for BOTH WooCommerce block cart/checkout AND classic shortcode cart.

function natrul_trust_signals_html(): string {
        $signals = [
                [ 'icon' => '<path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round"/>',                               'text' => 'Nationwide UK shipping' ],
                [ 'icon' => '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>',            'text' => 'Secure, encrypted checkout' ],
                [ 'icon' => '<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/>',                           'text' => 'Returns policy depends on product type' ],
                [ 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',                                                'text' => '15-year residential guarantee' ],
        ];
        $html = '<div class="natrul-checkout-trust">';
        foreach ( $signals as $s ) {
                $html .= '<div class="natrul-checkout-trust__item">'
                        . '<svg viewBox="0 0 24 24" aria-hidden="true">' . $s['icon'] . '</svg>'
                        . esc_html( $s['text'] )
                        . '</div>';
        }
        $html .= '</div>';
        return $html;
}

// Remove cross-sell products shown on cart page after item removal
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );

// ── Empty cart: prevent shop archive rendering inside cart page ───────────
// WooCommerce's default woocommerce_cart_is_empty action can trigger
// woocommerce_maybe_show_product_subcategories which pulls in archive-product.php.
// Removing it here stops the shop grid appearing when the basket is emptied.
remove_action( 'woocommerce_cart_is_empty', 'woocommerce_maybe_show_product_subcategories' );
remove_action( 'woocommerce_cart_is_empty', 'woocommerce_output_all_notices' );

// Ensure the "return to shop" link points to the /shop/ page (not a category archive).
add_filter( 'woocommerce_return_to_shop_redirect', function (): string {
	return wc_get_page_permalink( 'shop' );
} );

// Classic shortcode cart/checkout hooks
add_action( 'woocommerce_cart_totals_after_order_total',  function (): void { echo natrul_trust_signals_html(); } );
add_action( 'woocommerce_review_order_after_order_total', function (): void { echo natrul_trust_signals_html(); } );

// WooCommerce block cart/checkout — inject via render_block
add_filter( 'render_block', 'natrul_inject_trust_into_blocks', 10, 2 );
function natrul_inject_trust_into_blocks( string $html, array $block ): string {
        $targets = [
                'woocommerce/cart-order-summary-totals-block',
                'woocommerce/checkout-order-summary-totals-block',
        ];
        if ( in_array( $block['blockName'], $targets, true ) ) {
                $html .= natrul_trust_signals_html();
        }
        return $html;
}

// ── Post add-to-cart redirect ─────────────────────────────────────────────
// Sample adds (free_sample / sample_for in the request) → go straight to cart.
// Everything else → bounce back to the product page the customer came from.
add_filter( 'woocommerce_add_to_cart_redirect', function ( string $url ): string {
        if ( ! empty( $_REQUEST['free_sample'] ) || ! empty( $_REQUEST['sample_for'] ) ) {
                return wc_get_cart_url();
        }
        $referer = wc_get_raw_referer();
        return $referer ?: $url;
} );

// ── Checkout: remove non-essential billing fields for free/sample orders ──
// Keep address fields (needed for delivery). Remove company and phone only.
// Classic shortcode checkout
add_filter( 'woocommerce_checkout_fields', function ( array $fields ): array {
	if ( ! WC()->cart || WC()->cart->get_total( 'edit' ) > 0 ) {
		return $fields;
	}
	$remove = [
		'billing_company',
		'billing_phone',
	];
	foreach ( $remove as $field ) {
		unset( $fields['billing'][ $field ] );
	}
	return $fields;
} );

// Block checkout — hide company and phone only via CSS when cart is free.
// Address fields are kept — samples need a delivery address.
add_action( 'wp_head', function (): void {
	if ( ! is_checkout() ) return;
	if ( ! WC()->cart || WC()->cart->get_total( 'edit' ) > 0 ) return;
	?>
	<style>
	.wc-block-components-form-row--company,
	.wc-block-components-form-row--phone {
		display: none !important;
	}
	.wp-block-woocommerce-checkout-billing-address-block .wc-block-components-title,
	.wp-block-woocommerce-checkout-billing-address-block h2,
	.wp-block-woocommerce-checkout-billing-address-block h3 {
		display: none !important;
	}
	</style>
	<?php
} );

// Block checkout — replace "purchase" with "order" in the T&C line.
// Block checkout renders via React so gettext won't work — use a MutationObserver.
add_action( 'wp_footer', function (): void {
	if ( ! is_checkout() ) return;
	if ( ! WC()->cart || WC()->cart->get_total( 'edit' ) > 0 ) return;
	?>
	<script>
	(function () {
		function fixPurchaseText() {
			document.querySelectorAll( '.wc-block-checkout__terms p, .wc-block-checkout__terms, .wp-block-woocommerce-checkout-terms-block p' ).forEach( function ( el ) {
				if ( el.innerHTML.includes( 'your purchase' ) ) {
					el.innerHTML = el.innerHTML.replace( /your purchase/g, 'your order' );
				}
			} );
		}
		fixPurchaseText();
		var observer = new MutationObserver( fixPurchaseText );
		observer.observe( document.body, { childList: true, subtree: true } );
	})();
	</script>
	<?php
} );

// ── My Account: remove Downloads tab (not relevant for flooring) ─────────
add_filter( 'woocommerce_account_menu_items', function ( array $items ): array {
	unset( $items['downloads'] );
	return $items;
} );

// ── Checkout: clarify "price shown per pack" in order summary ─────────────
add_action( 'wp_footer', function (): void {
        if ( ! is_checkout() ) return;
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('dd, p, span, td').forEach(function (el) {
                        if (el.childNodes.length === 1 && el.textContent.trim() === 'Price shown per pack') {
                                el.textContent = 'Price shown for the total number of packs';
                        }
                });
        });
        </script>
        <?php
} );

function natrul_handle_contact_form(): void {
        if ( ! isset( $_POST['natrul_contact_nonce'] ) ||
                ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['natrul_contact_nonce'] ) ), 'natrul_contact' )
        ) {
                wp_die( esc_html__( 'Security check failed.', 'natrul' ) );
        }

        $first   = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
        $last    = sanitize_text_field( wp_unslash( $_POST['last_name']  ?? '' ) );
        $email   = sanitize_email( wp_unslash( $_POST['email']      ?? '' ) );
        $message = sanitize_textarea_field( wp_unslash( $_POST['message']    ?? '' ) );

        if ( ! $email || ! $message ) {
                wp_safe_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ) );
                exit;
        }

        $to      = get_option( 'admin_email' );
        $subject = sprintf( __( 'New enquiry from %s %s', 'natrul' ), $first, $last );
        $body    = "Name: {$first} {$last}\nEmail: {$email}\n\nMessage:\n{$message}";
        $headers = [ "Reply-To: {$first} {$last} <{$email}>" ];

        wp_mail( $to, $subject, $body, $headers );

        wp_safe_redirect( add_query_arg( 'contact', 'sent', wp_get_referer() ) );
        exit;
}

// ── Contact form AJAX handler ─────────────────────────────────────────────────
function natrul_handle_contact_ajax(): void {
        if ( ! isset( $_POST['nonce'] ) ||
                ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'natrul_contact_ajax' )
        ) {
                wp_send_json_error( [ 'message' => 'Security check failed.' ], 403 );
        }

        $first   = sanitize_text_field( wp_unslash( $_POST['fname']   ?? '' ) );
        $last    = sanitize_text_field( wp_unslash( $_POST['lname']   ?? '' ) );
        $email   = sanitize_email( wp_unslash( $_POST['email']        ?? '' ) );
        $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

        if ( ! $email || ! $message ) {
                wp_send_json_error( [ 'message' => 'Please fill in all required fields.' ] );
        }

        $to      = 'hello@natrul.co.uk';
        $subject = sprintf( 'New enquiry from %s %s', $first, $last );
        $body    = "Name: {$first} {$last}\nEmail: {$email}\n\nMessage:\n{$message}";
        $headers = [ "Reply-To: {$first} {$last} <{$email}>" ];

        $sent = wp_mail( $to, $subject, $body, $headers );

        if ( $sent ) {
                wp_send_json_success( [ 'message' => 'Message sent.' ] );
        } else {
                wp_send_json_error( [ 'message' => 'Could not send message. Please try again.' ] );
        }
}

// ── Newsletter signup AJAX handler (Brevo API) ────────────────────────────────
function natrul_handle_newsletter_ajax(): void {
        if ( ! isset( $_POST['nonce'] ) ||
                ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'natrul_newsletter_ajax' )
        ) {
                wp_send_json_error( [ 'message' => 'Security check failed.' ], 403 );
        }

        $email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

        if ( ! $email ) {
                wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
        }

        $response = wp_remote_post(
                'https://api.brevo.com/v3/contacts',
                [
                        'headers' => [
                                'accept'       => 'application/json',
                                'content-type' => 'application/json',
                                'api-key'      => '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',
                        ],
                        'body' => wp_json_encode( [
                                'email'         => $email,
                                'listIds'       => [ 5 ],
                                'updateEnabled' => true,
                                'doubleOptIn'   => true,
                        ] ),
                ]
        );

        if ( is_wp_error( $response ) ) {
                wp_send_json_error( [ 'message' => 'Could not connect. Please try again.' ] );
        }

        $code = wp_remote_retrieve_response_code( $response );

        if ( $code === 201 || $code === 204 ) {
                wp_send_json_success( [ 'message' => "You're on the list." ] );
        } else {
                $body = json_decode( wp_remote_retrieve_body( $response ), true );
                $msg  = $body['message'] ?? 'Something went wrong. Please try again.';
                wp_send_json_error( [ 'message' => $msg ] );
        }
}

// ── Custom CSS from Natrul Settings ──────────────────────────────────────────

// ── Pack Coverage field in WooCommerce product editor ────────────────────────

add_action( 'woocommerce_product_options_general_product_data', 'natrul_pack_coverage_field' );
function natrul_pack_coverage_field(): void {
	woocommerce_wp_text_input( array(
		'id'                => '_pack_coverage',
		'label'             => __( 'Pack Coverage (m²)', 'natrul' ),
		'description'       => __( 'Traditions=1.98, Naturals=1.91, Naturetrend=2.1, Designtrends=1.8', 'natrul' ),
		'desc_tip'          => true,
		'type'              => 'number',
		'custom_attributes' => array( 'step' => '0.01', 'min' => '0' ),
	) );
}

add_action( 'woocommerce_process_product_meta', 'natrul_save_pack_coverage_field' );
function natrul_save_pack_coverage_field( int $post_id ): void {
	$value = isset( $_POST['_pack_coverage'] ) ? wc_clean( wp_unslash( $_POST['_pack_coverage'] ) ) : '';
	if ( $value !== '' ) {
		update_post_meta( $post_id, '_pack_coverage', (float) $value );
	}
}

// ── Downloads page CSS ───────────────────────────────────────────────────────

add_action( 'wp_head', function (): void {
	echo '<style id="natrul-downloads-css">'
		. '.natrul-downloads-page .ndl-hero{padding:7rem 1.5rem 3rem;text-align:center;max-width:680px;margin:0 auto}'
		. '.natrul-downloads-page .ndl-hero__eyebrow{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.7rem;letter-spacing:.18em;text-transform:uppercase;color:var(--natrul-amber,#92743a);margin-bottom:.75rem}'
		. '.natrul-downloads-page .ndl-hero__title{font-family:var(--natrul-serif,Georgia,serif);font-size:clamp(2.8rem,6vw,4.2rem);font-weight:300;color:var(--natrul-midnight,#1a1610);line-height:1.05;margin-bottom:1rem}'
		. '.natrul-downloads-page .ndl-hero__sub{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.95rem;color:var(--natrul-ink-muted,#7a6a50);line-height:1.65}'
		. '.natrul-downloads-page .ndl-tabs{border-bottom:1px solid #d8d0c4;position:sticky;top:60px;background:#faf8f4;z-index:10}'
		. '.natrul-downloads-page .ndl-tabs__inner{display:flex;max-width:900px;margin:0 auto;padding:0 1.5rem;overflow-x:auto;scrollbar-width:none}'
		. '.natrul-downloads-page .ndl-tabs__inner::-webkit-scrollbar{display:none}'
		. '.natrul-downloads-page .ndl-tab{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.8rem;letter-spacing:.06em;color:#7a6a50;background:none;border:none;border-bottom:2px solid transparent;padding:1rem 1.25rem;cursor:pointer;white-space:nowrap;transition:color .2s,border-color .2s}'
		. '.natrul-downloads-page .ndl-tab:hover{color:#1a1610}'
		. '.natrul-downloads-page .ndl-tab.is-active{color:#1a1610;border-bottom-color:#92743a}'
		. '.natrul-downloads-page .ndl-body{max-width:900px;margin:0 auto;padding:3rem 1.5rem 5rem}'
		. '.natrul-downloads-page .ndl-panel__intro{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.9rem;color:#7a6a50;line-height:1.65;margin-bottom:2.5rem;max-width:580px}'
		. '.natrul-downloads-page .ndl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1px;border:1px solid #d8d0c4}'
		. '.natrul-downloads-page .ndl-card{display:flex;align-items:center;gap:1rem;padding:1.25rem;background:#fff;text-decoration:none;border-right:1px solid #d8d0c4;border-bottom:1px solid #d8d0c4;transition:background .18s}'
		. '.natrul-downloads-page .ndl-card:hover{background:#faf8f4}'
		. '.natrul-downloads-page .ndl-card__icon{flex-shrink:0;color:#92743a}'
		. '.natrul-downloads-page .ndl-card__text{flex:1;min-width:0}'
		. '.natrul-downloads-page .ndl-card__name{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.85rem;font-weight:500;color:#1a1610;margin-bottom:.2rem}'
		. '.natrul-downloads-page .ndl-card__desc{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.72rem;color:#7a6a50;line-height:1.4}'
		. '.natrul-downloads-page .ndl-card__dl{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.62rem;letter-spacing:.1em;color:#7a6a50;border:1px solid #d8d0c4;padding:.2rem .45rem;flex-shrink:0}'
		. '.natrul-downloads-page .ndl-faq-link{background:#1a1610;padding:3rem 1.5rem}'
		. '.natrul-downloads-page .ndl-faq-link__inner{max-width:900px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:2rem;flex-wrap:wrap}'
		. '.natrul-downloads-page .ndl-faq-link__text{font-family:var(--natrul-serif,Georgia,serif);font-size:1.4rem;font-weight:300;color:#faf8f4}'
		. '.natrul-downloads-page .ndl-faq-link__btn{font-family:var(--natrul-sans,Jost,sans-serif);font-size:.78rem;letter-spacing:.1em;text-transform:uppercase;color:#1a1610;background:#92743a;padding:.75rem 1.75rem;text-decoration:none;white-space:nowrap;transition:opacity .2s}'
		. '.natrul-downloads-page .ndl-faq-link__btn:hover{opacity:.85}'
		. '.natrul-footer__credit{font-size:.7rem;color:rgba(250,248,244,.4);margin-top:.5rem}'
		. '.natrul-footer__credit a{color:#92743a;text-decoration:none}'
		. '.natrul-footer__credit a:hover{color:#d4a878}'
				. '</style>';
}, 99 );

// ── Custom CSS from Natrul Settings ──────────────────────────────────────────

add_action( 'wp_head', 'natrul_output_custom_css', 99 );
function natrul_output_custom_css(): void {
        $css = get_option( 'natrul_custom_css', '' );
        if ( ! is_string( $css ) || trim( $css ) === '' ) {
                return;
        }
        echo '<style id="natrul-custom-css">' . "\n" . wp_strip_all_tags( $css ) . "\n" . '</style>' . "\n";
}

add_action( 'wp_head', 'natrul_output_split_image_fix', 99 );
function natrul_output_split_image_fix(): void {
        echo '<style id="natrul-split-fix">
.natrul-split { padding: 0 !important; margin-bottom: clamp(2rem,5vw,4rem) !important; }
.natrul-split__inner { align-items: stretch !important; gap: 0 !important; min-height: 560px; }
.natrul-split__media { display: flex !important; }
.natrul-split__media img { width: 100% !important; height: 100% !important; object-fit: cover !important; display: block !important; }
.natrul-split__copy { padding: clamp(3rem,6vw,5rem) clamp(2rem,5vw,4rem) !important; }
@media(max-width:768px){
.natrul-split__inner { grid-template-columns: 1fr !important; min-height: 0 !important; }
.natrul-split__media { width: 100vw !important; position: relative !important; left: 50% !important; margin-left: -50vw !important; margin-right: -50vw !important; min-height: 280px !important; }
.natrul-split__copy { padding: 2rem 1.5rem !important; }
.natrul-split--sanctuary .natrul-split__media { order: -1 !important; }
}
</style>
<style id="natrul-hero-fix">
.natrul-hero__content { position: relative !important; z-index: 2 !important; align-self: center !important; width: 100% !important; max-width: 1200px !important; padding: 7rem clamp(1.5rem,5vw,3rem) 2rem !important; }
.natrul-hero__eyebrow, .natrul-hero__headline, .natrul-hero__sub, .natrul-hero__actions { max-width: 560px !important; }
.natrul-hero__headline { font-size: var(--natrul-type-fact-title,clamp(2rem,4vw,3rem)) !important; line-height: 1 !important; letter-spacing: 0 !important; }
</style>
<style id="natrul-homepage-h2-consistency">
body.natrul-homepage .natrul-section-headline,
body.natrul-homepage .natrul-editorial__headline,
body.natrul-homepage .natrul-feeling-panel__headline,
body.natrul-homepage .natrul-testi-headline,
body.natrul-homepage .natrul-final-cta__tagline,
body.natrul-homepage .natrul-dark-features__stat-text,
body.natrul-homepage .natrul-fact-panel__number,
main.natrul-homepage .natrul-section-headline,
main.natrul-homepage .natrul-editorial__headline,
main.natrul-homepage .natrul-feeling-panel__headline,
main.natrul-homepage .natrul-testi-headline,
main.natrul-homepage .natrul-final-cta__tagline,
main.natrul-homepage .natrul-dark-features__stat-text,
main.natrul-homepage .natrul-fact-panel__number {
	font-family: var(--wp--preset--font-family--serif) !important;
	font-size: clamp(2.5rem,5vw,4.5rem) !important;
	font-weight: 300 !important;
	line-height: 1 !important;
	letter-spacing: -0.01em !important;
}
body.natrul-homepage .natrul-section-headline em,
body.natrul-homepage .natrul-editorial__headline em,
body.natrul-homepage .natrul-feeling-panel__headline em,
body.natrul-homepage .natrul-testi-headline em,
body.natrul-homepage .natrul-final-cta__tagline em,
body.natrul-homepage .natrul-dark-features__stat-text em,
main.natrul-homepage .natrul-section-headline em,
main.natrul-homepage .natrul-editorial__headline em,
main.natrul-homepage .natrul-feeling-panel__headline em,
main.natrul-homepage .natrul-testi-headline em,
main.natrul-homepage .natrul-final-cta__tagline em,
main.natrul-homepage .natrul-dark-features__stat-text em {
	color: var(--wp--preset--color--amber,#92743a) !important;
	font-style: italic !important;
}
body.natrul-homepage .natrul-final-cta__tagline,
main.natrul-homepage .natrul-final-cta__tagline {
	margin-bottom: clamp(3rem,5vw,4.5rem) !important;
}
body.natrul-homepage .natrul-final-cta__btn,
main.natrul-homepage .natrul-final-cta__btn,
body.home .natrul-final-cta__btn {
	border-color: rgba(250,248,244,.96) !important;
	box-shadow: inset 0 0 0 1px rgba(250,248,244,.28) !important;
}
/* Dark features — reduce overlay so background images show through */
body.natrul-homepage .wp-block-group.natrul-dark-features-section::before,
main.natrul-homepage .wp-block-group.natrul-dark-features-section::before {
	background: rgba(14,12,9,0.62) !important;
}
/* Dark features — make watermark/ghost number larger and more visible */
body.natrul-homepage .natrul-dark-features__stat-block::before,
main.natrul-homepage .natrul-dark-features__stat-block::before {
	font-size: clamp(8rem,22vw,18rem) !important;
	color: rgba(255,255,255,0.06) !important;
}
@media(max-width:600px){
	body.natrul-homepage .natrul-section-headline,
	body.natrul-homepage .natrul-editorial__headline,
	body.natrul-homepage .natrul-feeling-panel__headline,
	body.natrul-homepage .natrul-testi-headline,
	body.natrul-homepage .natrul-final-cta__tagline,
	body.natrul-homepage .natrul-dark-features__stat-text,
	body.natrul-homepage .natrul-fact-panel__number,
	main.natrul-homepage .natrul-section-headline,
	main.natrul-homepage .natrul-editorial__headline,
	main.natrul-homepage .natrul-feeling-panel__headline,
	main.natrul-homepage .natrul-testi-headline,
	main.natrul-homepage .natrul-final-cta__tagline,
	main.natrul-homepage .natrul-dark-features__stat-text,
	main.natrul-homepage .natrul-fact-panel__number {
		font-size: clamp(2.2rem,11vw,3.5rem) !important;
	}
}
</style>' . "\n";
}

add_action( 'wp_head', 'natrul_output_dark_features_bg', 99 );
function natrul_output_dark_features_bg(): void {
        if ( ! is_front_page() ) return;
        if ( ! function_exists( 'natrul_get_section_setting' ) ) return;
        $img = natrul_get_section_setting( 'dark_features', 'image', '' );
        if ( ! $img ) return;
        $url = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $img ) : $img;
        if ( ! $url ) return;
        echo '<style id="natrul-dark-features-bg">';
        echo '.wp-block-group.natrul-dark-features-section{background-image:url(' . esc_url( $url ) . ');background-size:cover;background-position:center;}';
        echo '</style>' . "\n";
}



// ── Cart / checkout — push content below fixed nav ────────────────────────────
add_action( 'wp_head', function (): void {
	if ( ! is_cart() && ! is_checkout() ) return;
	echo '<style id="natrul-cart-top-padding">
.woocommerce-cart main.wp-block-group,
.woocommerce-checkout main.wp-block-group {
	padding-top: 80px !important;
}
@media (max-width: 767px) {
	.woocommerce-cart main.wp-block-group,
	.woocommerce-checkout main.wp-block-group {
		padding-top: 60px !important;
	}
}
</style>' . "\n";
}, 99 );


// ── Brevo footer newsletter form styles ───────────────────────────────────────

// Strip the <style> tag Brevo injects as visible text in FSE block themes
add_filter( 'render_block', function( string $html, array $block ): string {
	if ( strpos( $html, 'sib_signup_form' ) !== false ) {
		// Remove any <style> blocks Brevo injects into the shortcode output
		$html = preg_replace( '/<style[^>]*>.*?<\/style>/is', '', $html );
	}
	return $html;
}, 99, 2 );

add_action( 'wp_head', function (): void {
	echo '<style id="natrul-brevo-form">
.natrul-footer__newsletter-form--brevo { border: 1px solid rgba(255,255,255,0.2); overflow: hidden; }
.natrul-footer__newsletter-form--brevo .sib-container,
.natrul-footer__newsletter-form--brevo .sib-page-container { background: transparent !important; padding: 0 !important; margin: 0 !important; box-shadow: none !important; border: none !important; }
#sib_signup_form_1 { display: flex; flex-direction: row; align-items: stretch; width: 100%; margin: 0 !important; padding: 0 !important; }
#sib_signup_form_1 p { margin: 0 !important; padding: 0 !important; }
#sib_signup_form_1 p.sib-email-area { flex: 1; display: flex; align-items: stretch; }
#sib_signup_form_1 input[type="email"] {
	flex: 1; width: 100%; background: transparent; border: none; outline: none;
	padding: 0.5rem 1rem !important;
	font-family: var(--wp--preset--font-family--sans);
	font-size: var(--wp--preset--font-size--micro);
	letter-spacing: 0.06em; text-transform: uppercase;
	color: rgba(255,255,255,0.7) !important;
}
#sib_signup_form_1 input[type="email"]::placeholder { color: rgba(255,255,255,0.3); }
#sib_signup_form_1 p.sib-default-btn-area { display: flex; align-items: stretch; }
#sib_signup_form_1 input[type="submit"] {
	background: #faf8f4 !important; color: #1a1610 !important;
	border: none !important; padding: 0.5rem 1.2rem !important;
	font-family: var(--wp--preset--font-family--sans);
	font-size: var(--wp--preset--font-size--micro);
	font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;
	cursor: pointer; transition: background 0.2s; border-radius: 0; white-space: nowrap;
}
#sib_signup_form_1 input[type="submit"]:hover { background: #92743a !important; color: #fff !important; }
@media (max-width: 599px) {
	#sib_signup_form_1 { flex-direction: column; }
	#sib_signup_form_1 input[type="submit"] { width: 100%; }
}
</style>' . "\n";
}, 99 );

add_filter( 'render_block', 'natrul_vision_wrapper_styles', 20, 2 );
function natrul_vision_wrapper_styles( string $html, array $block ): string {
	if ( 'core/group' !== $block['blockName'] ) {
		return $html;
	}
	if ( strpos( $html, 'natrul-vision-section' ) === false ) {
		return $html;
	}

	$extra = 'min-height:500px !important;padding-top:clamp(4rem,8vw,7rem) !important;padding-bottom:clamp(4rem,8vw,7rem) !important;box-sizing:border-box !important;';

	if ( function_exists( 'natrul_get_section_setting' ) && function_exists( 'natrul_resolved_image_url' ) ) {
		if ( $img ) {
			$url    = natrul_resolved_image_url( $img );
			$extra .= 'background-image:url(' . esc_url( $url ) . ') !important;background-size:cover !important;background-position:center !important;';
		}
	}

	// Append to existing style attr on the wp-block-group div
	$html = preg_replace(
		'/(<div\b[^>]*class=["\'][^"\']*wp-block-group[^"\']*["\'][^>]*)\s+style=["\']([^"\']*)["\']/',
		'$1 style="$2 ' . $extra . '"',
		$html,
		1
	);

	// Fallback: group div has no style attr
	if ( strpos( $html, $extra ) === false ) {
		$html = preg_replace(
			'/(<div\b[^>]*class=["\'][^"\']*wp-block-group[^"\']*["\'])(?![^>]*style=)/',
			'$1 style="' . $extra . '"',
			$html,
			1
		);
	}

	return $html;
}

// Force amber on em in icon-list image heading
add_filter( 'render_block', 'natrul_icon_list_amber_em', 20, 2 );
function natrul_icon_list_amber_em( string $html, array $block ): string {
	if ( 'core/html' !== $block['blockName'] ) {
		return $html;
	}
	if ( strpos( $html, 'floor does.' ) === false ) {
		return $html;
	}
	$html = str_replace(
		'<em>floor does.</em>',
		'<em style="color:var(--natrul-amber,#92743a);">floor does.</em>',
		$html
	);
	return $html;
}

// ── Strip WooCommerce email order grid table ──────────────────────────────────
add_action( 'woocommerce_email_order_details', 'natrul_strip_wc_email_order_grid', 5, 4 );
function natrul_strip_wc_email_order_grid( $order, $sent_to_admin, $plain_text, $email ): void {
	if ( ! did_action( 'woocommerce_init' ) ) {
		return;
	}
	$mailer = WC()->mailer();
	if ( $mailer ) {
		remove_action( 'woocommerce_email_order_details', array( $mailer, 'order_details' ), 10, 4 );
		remove_action( 'woocommerce_email_customer_details', array( $mailer, 'email_addresses' ), 20, 3 );
	}
}

// ── Force footer tagline text regardless of DB-saved template part ────────────
add_filter( 'render_block', 'natrul_force_footer_tagline', 20, 2 );
function natrul_force_footer_tagline( string $html, array $block ): string {
	if ( 'core/html' !== $block['blockName'] ) {
		return $html;
	}
	if ( strpos( $html, 'natrul-footer__tagline' ) === false ) {
		return $html;
	}
	return preg_replace(
		'/(<p\s+class=["\']natrul-footer__tagline["\'][^>]*>).*?(<\/p>)/s',
		'${1}Cork floors and walls, made in Portugal by Granorte and selected by Montado.${2}',
		$html,
		1
	);
}

// ── Strip starburst from vision section regardless of DB-saved pattern ─────────
add_filter( 'render_block', 'natrul_strip_starburst', 20, 2 );
function natrul_strip_starburst( string $html, array $block ): string {
	if ( 'core/html' !== $block['blockName'] ) {
		return $html;
	}
	if ( strpos( $html, 'natrul-starburst-wrap' ) === false ) {
		return $html;
	}
	return preg_replace(
		'/<div\s+class=["\']natrul-starburst-wrap["\'][^>]*>.*?<\/div>/s',
		'',
		$html,
		1
	);
}

// ── Footer podcast & social injection via render_block ────────────────────────
add_filter( 'render_block', 'natrul_inject_footer_sections', 21, 2 );
function natrul_inject_footer_sections( string $html, array $block ): string {
	if ( 'core/html' !== $block['blockName'] ) {
		return $html;
	}
	if ( strpos( $html, 'natrul-footer__podcast' ) === false ) {
		return $html;
	}

	// TODO Montado social accounts: links left as working Natrul accounts until Montado accounts are live.
	// Podcast block removed for launch (see The Montado Journal TODO); restore only when a real Montado podcast exists.
	$podcast_html = '
			<div class="natrul-footer__socials">
				<h4>Follow</h4>
				<div class="natrul-footer__social-icons">
					<a href="https://www.facebook.com/natrulofficial" aria-label="Facebook" rel="noopener noreferrer" target="_blank">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
					</a>
					<a href="https://www.instagram.com/natrul_official" aria-label="Instagram" rel="noopener noreferrer" target="_blank">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none"/></svg>
					</a>
					<a href="https://medium.com/@natrulworld" aria-label="Medium" rel="noopener noreferrer" target="_blank">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true"><circle cx="6.5" cy="12" r="4.5"/><ellipse cx="15" cy="12" rx="2.6" ry="4.5"/><path d="M20.5 7.7v8.6"/></svg>
					</a>
				</div>
			</div>';

	// Replace everything between natrul-footer__socials and natrul-footer__newsletter
	$html = preg_replace(
		'/<div class="natrul-footer__socials">.*?<\/div>\s*<div class="natrul-footer__podcast">.*?<\/div>/s',
		$podcast_html,
		$html,
		1
	);

	return $html;
}


// ── Contract page CSS ────────────────────────────────────────────────────────
add_action( 'wp_head', 'natrul_contract_page_css', 99 );
function natrul_contract_page_css(): void {
	if ( ! is_page_template( 'page-contract.php' ) ) {
		return;
	}
	?>
	<style id="natrul-contract-css">
	/* ── Base ──────────────────────────────────────────────────────────────── */
	.nct-page { padding-top: 60px; }

	/* ── Hero — matches .wc-hero exactly ──────────────────────────────────── */
	.nct-hero {
		min-height: 80vh;
		display: flex;
		align-items: center;
		padding: 0 clamp(1.5rem,5vw,3rem);
		background-color: var(--wp--preset--color--dark);
		background-size: cover;
		background-position: center;
		position: relative;
	}
	.nct-hero::after {
		content: '';
		position: absolute;
		inset: 0;
		background: linear-gradient(to right, rgba(20,18,16,0.7) 0%, rgba(20,18,16,0.3) 60%, transparent 100%);
		pointer-events: none;
	}
	.nct-hero__overlay { display: none; }
	.nct-hero__inner { position: relative; z-index: 1; max-width: 720px; }

	/* Eyebrow — matches .wc-hero__eyebrow */
	.nct-eyebrow {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--micro);
		letter-spacing: 0.18em;
		text-transform: uppercase;
		color: rgba(255,255,255,0.5);
		margin-bottom: 1rem;
	}

	/* Hero title — matches .wc-hero__title */
	.nct-hero__title {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2.2rem, 4.5vw, 3.8rem);
		font-weight: 300;
		line-height: 1.1;
		letter-spacing: -0.02em;
		color: var(--wp--preset--color--white);
		margin-bottom: 1.5rem;
	}
	.nct-hero__title em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}

	/* Hero intro — matches .wc-hero__body p */
	.nct-hero__intro {
		max-width: 560px;
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--body);
		line-height: 1.75;
		color: rgba(255,255,255,0.65);
		margin-bottom: 0.75rem;
	}

	/* ── Scroll sections — matches .wc-scroll exactly ─────────────────────── */
	.nct-split {
		display: grid;
		grid-template-columns: 1fr;
		gap: 0;
		padding: 0;
		background: var(--wp--preset--color--surface);
		border-bottom: 1px solid rgba(26,22,16,0.06);
	}
	@media (min-width: 800px) {
		.nct-split { grid-template-columns: 1fr 1fr; align-items: stretch; gap: 0; }
		.nct-split--image-left .nct-split__image { order: -1; }
		.nct-split--image-right .nct-split__image { order: 1; }
		.nct-split__text { padding: clamp(4rem,8vw,7rem) clamp(1.5rem,5vw,3rem); }
	}

	.nct-split__text {
		padding: clamp(3rem,6vw,5rem) clamp(1.5rem,5vw,3rem);
	}
	.nct-section__title {
		font-family: var(--wp--preset--font-family--serif);
		font-size: var(--wp--preset--font-size--h2);
		font-weight: 300;
		line-height: 1.15;
		letter-spacing: -0.015em;
		color: var(--wp--preset--color--ink);
		margin-bottom: 1.5rem;
	}
	.nct-section__title em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}

	/* Body paragraphs — matches .wc-scroll__body p */
	.nct-split__text p,
	.nct-audience__body,
	.nct-offer--dark p,
	.nct-close__body {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--body);
		line-height: 1.75;
		color: var(--wp--preset--color--ink-muted);
		margin-bottom: 1rem;
	}

	/* Pull/emphasis lines — matches .wc-scroll__emphasis */
	.nct-pull {
		font-family: var(--wp--preset--font-family--serif);
		font-size: var(--wp--preset--font-size--lead);
		font-style: italic;
		color: var(--natrul-amber, #92743a);
		margin-top: 0.5rem;
	}

	/* Images — matches .wc-scroll__media */
	.nct-split__image {
		position: relative;
		width: 100%;
		aspect-ratio: 16 / 9;
		overflow: hidden;
		display: block;
	}
	@media (min-width: 800px) {
		.nct-split__image {
			aspect-ratio: unset;
			min-height: 480px;
			height: 100%;
		}
	}
	.nct-split__image img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		object-position: center;
		display: block;
	}
	.nct-split__image--placeholder { background: var(--wp--preset--color--dark); min-height: 260px; }

	/* Dark variant — matches .wc-scroll--dark */
	.nct-split--dark { background: var(--wp--preset--color--dark); border-bottom-color: transparent; }
	.nct-split--dark .nct-section__title { color: var(--wp--preset--color--white); }
	.nct-split--dark .nct-split__text p { color: rgba(255,255,255,0.6); }
	.nct-split--dark .nct-pull { color: rgba(255,255,255,0.85); }

	/* Mid variant */
	.nct-split--mid { background: #1e1a14; border-bottom-color: transparent; }
	.nct-split--mid .nct-section__title { color: var(--wp--preset--color--white); }
	.nct-split--mid .nct-split__text p { color: rgba(255,255,255,0.6); }

	/* ── Audience section ───────────────────────────────────────────────────── */
	.nct-audience {
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,5vw,3rem);
		background: var(--wp--preset--color--surface);
		text-align: center;
	}
	.nct-audience .nct-section__title { color: var(--wp--preset--color--ink); }
	.nct-audience__body { color: var(--wp--preset--color--ink-muted); max-width: 680px; margin: 0 auto; text-align: justify !important; }

	/* ── Offer section ──────────────────────────────────────────────────────── */
	.nct-offer--dark {
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,5vw,3rem);
		background: var(--wp--preset--color--dark);
		text-align: center;
	}
	.nct-offer--dark .nct-section__inner { max-width: 720px; margin: 0 auto; }
	.nct-offer--dark .nct-section__title { color: rgba(146,116,58,0.9); }
	.nct-offer--dark p { color: rgba(255,255,255,0.6); }

	/* ── Stats row ──────────────────────────────────────────────────────────── */
	.nct-stats {
		padding: clamp(2rem,4vw,3.5rem) clamp(1.5rem,5vw,3rem);
		background: var(--wp--preset--color--ink);
	}
	.nct-stats__grid {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 0;
		max-width: 960px;
		margin: 0 auto;
	}
	@media (min-width: 768px) {
		.nct-stats__grid { grid-template-columns: repeat(4, 1fr); }
	}
	.nct-stat {
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		padding: clamp(1.5rem,3vw,2.5rem) 1rem;
		border-right: 1px solid rgba(255,255,255,0.08);
		border-bottom: 1px solid rgba(255,255,255,0.08);
	}
	.nct-stat:nth-child(2n) { border-right: none; }
	@media (min-width: 768px) {
		.nct-stat { border-bottom: none; }
		.nct-stat:nth-child(2n) { border-right: 1px solid rgba(255,255,255,0.08); }
		.nct-stat:last-child { border-right: none; }
	}
	.nct-stat__number {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2rem, 4vw, 3rem);
		font-weight: 300;
		line-height: 1;
		color: var(--natrul-amber, #92743a);
		display: block;
		margin-bottom: 0.6rem;
	}
	.nct-stat__label {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 0.7rem;
		font-weight: 600;
		letter-spacing: 0.1em;
		text-transform: uppercase;
		color: rgba(255,255,255,0.55);
		display: block;
	}

	/* ── Certifications ──────────────────────────────────────────────────────── */
	.nct-certs {
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,5vw,3rem);
		background: var(--wp--preset--color--surface);
		text-align: center;
	}
	.nct-certs__title {
		color: var(--wp--preset--color--ink);
		margin-bottom: 3rem;
	}
	.nct-certs__grid {
		display: grid;
		grid-template-columns: 1fr;
		gap: 2.5rem;
		max-width: 900px;
		margin: 0 auto;
	}
	@media (min-width: 640px) {
		.nct-certs__grid { grid-template-columns: repeat(3, 1fr); gap: 2rem; }
	}
	.nct-cert {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 1rem;
		padding: 2rem 1.5rem;
		border: 1px solid rgba(26,22,16,0.08);
	}
	.nct-cert__logo {
		height: 64px;
		display: flex;
		align-items: center;
		justify-content: center;
	}
	.nct-cert__logo img {
		max-height: 64px;
		max-width: 120px;
		width: auto;
		object-fit: contain;
	}
	.nct-cert__label {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 0.72rem;
		font-weight: 700;
		letter-spacing: 0.1em;
		text-transform: uppercase;
		color: var(--wp--preset--color--ink);
		margin: 0;
	}
	.nct-cert__desc {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--sm);
		line-height: 1.6;
		color: var(--wp--preset--color--ink-muted);
		margin: 0;
	}

	/* ── Offer list ──────────────────────────────────────────────────────────── */
	.nct-offer__list {
		list-style: none;
		padding: 0;
		margin: 0;
		display: flex;
		flex-direction: column;
		gap: 1.2rem;
	}
	.nct-offer__list li {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--body);
		line-height: 1.75;
		color: rgba(255,255,255,0.72);
		padding-left: 1.4rem;
		position: relative;
	}
	.nct-offer__list li::before {
		content: '';
		position: absolute;
		left: 0;
		top: 0.72em;
		width: 6px;
		height: 1px;
		background: var(--natrul-amber, #92743a);
	}

	/* ── Close / CTA ────────────────────────────────────────────────────────── */
	.nct-close {
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,5vw,3rem);
		background: #0e0c09;
		text-align: center;
		border-top: 1px solid rgba(255,255,255,0.06);
	}
	.nct-close__inner { display: flex; flex-direction: column; align-items: center; gap: 2rem; max-width: 560px; margin: 0 auto; }
	/* Close title — matches .wc-hero__title scale */
	.nct-close__title {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2.2rem, 4.5vw, 3.8rem);
		font-weight: 300;
		line-height: 1.1;
		letter-spacing: -0.02em;
		color: var(--wp--preset--color--white);
		margin: 0;
	}
	.nct-close__title em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}
	.nct-close__body { margin: 0 !important; color: rgba(255,255,255,0.75) !important; }
	.nct-close__buttons { display: flex; justify-content: center; flex-wrap: wrap; gap: 1rem; margin-top: 0.5rem; }
	.nct-close__btn { margin-top: 0; }
	.nct-close .wc-btn { display: inline-flex !important; align-items: center !important; justify-content: center !important; min-height: 54px !important; padding: 0.95rem 2rem !important; border: 1.5px solid transparent !important; text-decoration: none !important; }

	/* ── Scroll reveal ──────────────────────────────────────────────────────── */
	[data-animate="fade-up"] {
		opacity: 0;
		transform: translateY(24px);
		transition: opacity 0.65s ease, transform 0.65s ease;
	}
	[data-animate="fade-up"].is-visible { opacity: 1; transform: translateY(0); }
	@media (prefers-reduced-motion: reduce) {
		[data-animate="fade-up"] { opacity: 1; transform: none; transition: none; }
	}
	</style>
	<?php
}

// ── Contract page JS ─────────────────────────────────────────────────────────
add_action( 'wp_footer', 'natrul_contract_page_js' );
function natrul_contract_page_js(): void {
	if ( ! is_page_template( 'page-contract.php' ) ) {
		return;
	}
	?>
	<script>
	(function(){
		if ( window.matchMedia('(prefers-reduced-motion: reduce)').matches ) return;
		var els = document.querySelectorAll('[data-animate="fade-up"]');
		if ( ! els.length ) return;
		var obs = new IntersectionObserver( function( entries ) {
			entries.forEach( function( e ) {
				if ( e.isIntersecting ) {
					e.target.classList.add('is-visible');
					obs.unobserve( e.target );
				}
			});
		}, { threshold: 0.12 });
		els.forEach( function(el) { obs.observe(el); });
	})();
	</script>
	<?php
}

// ─── Homepage render bypass ────────────────────────────────────────────────
// Renders the homepage directly from PHP pattern files, bypassing stored
// page content in the database. This ensures pattern file changes are live.
add_filter( 'the_content', 'natrul_render_homepage_from_files', 5 );
function natrul_render_homepage_from_files( string $content ): string {
	if ( ! is_front_page() ) { return $content; }
	// The pattern files output fully-formed HTML (including inline <style> blocks).
	// wpautop would inject stray <p>/</p> tags into that markup — breaking CSS rules
	// after blank lines and adding empty paragraphs — so disable it for this content.
	remove_filter( 'the_content', 'wpautop' );
	$sections = array( 'hero','home-intro','home-split','home-visualiser','home-why-cork','home-sustainability','home-gallery','home-samples' );
	$output = '';
	foreach ( $sections as $slug ) {
		$file = get_template_directory() . "/patterns/{$slug}.php";
		if ( file_exists( $file ) ) {
			ob_start();
			include $file;
			$output .= ob_get_clean();
		}
	}
	return $output;
}

// ─── Remove coupon field from cart and checkout ────────────────────────────
// Hide coupon UI without disabling coupons engine (disabling breaks AJAX add-to-cart)
add_filter( 'woocommerce_coupons_enabled', function( $enabled ) {
	if ( is_ajax() ) return $enabled;
	return false;
} );


// ─── Product title font size fix ──────────────────────────────────────────
// --wp--preset--font-size--h1 is not registered in this theme so the variable
// chain collapses to nothing. Set a direct value so the title always renders correctly.
add_action( 'wp_head', function (): void {
	echo '<style id="natrul-product-title-size">
.natrul-product-info__name {
	font-size: clamp(2rem, 4vw, 3.2rem) !important;
	line-height: 1.1 !important;
}
@media (max-width: 767px) {
	.natrul-product-info__name {
		font-size: clamp(1.6rem, 6vw, 2.2rem) !important;
	}
}
</style>' . "\n";
}, 99 );

// ─── Hotels niche page CSS ────────────────────────────────────────────────
add_action( 'wp_head', function (): void {
	echo '<style id="natrul-nh-css">
.natrul-nh__hero{position:relative;min-height:100vh;background-size:cover;background-position:center;display:flex;align-items:flex-end;padding:clamp(4rem,8vw,6rem) clamp(1.5rem,6vw,5rem);}
.natrul-nh__hero-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(14,12,9,0.92) 0%,rgba(14,12,9,0.45) 55%,transparent 100%);}
.natrul-nh__hero-content{position:relative;z-index:1;max-width:740px;}
.natrul-nh__eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:10px;font-weight:400;letter-spacing:0.22em;text-transform:uppercase;color:rgba(250,248,244,0.5);display:block;margin-bottom:1.2rem;}
.natrul-nh__headline{font-family:var(--wp--preset--font-family--serif);font-size:clamp(3rem,6.5vw,5.8rem);font-weight:300;line-height:1.03;letter-spacing:-0.02em;color:#fff;margin-bottom:1.4rem;}
.natrul-nh__headline em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__sub{font-family:var(--wp--preset--font-family--sans);font-size:clamp(0.9rem,1.3vw,1rem);font-weight:300;line-height:1.78;color:rgba(250,248,244,0.65);max-width:520px;margin-bottom:2.4rem;}
.natrul-nh__actions{display:flex;gap:1rem;flex-wrap:wrap;}
.natrul-nh__manifesto{background:var(--wp--preset--color--surface);padding:clamp(5rem,9vw,8rem) clamp(1.5rem,6vw,5rem);text-align:center;}
.natrul-nh__manifesto-statement{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2.2rem,4.5vw,3.8rem);font-weight:300;line-height:1.08;letter-spacing:-0.01em;color:var(--wp--preset--color--ink);max-width:900px;margin:0.8rem auto 0;}
.natrul-nh__manifesto-statement em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__manifesto-body{max-width:600px;margin:0 auto;}
.natrul-nh__facts{display:grid;grid-template-columns:repeat(3,1fr);}
@media(max-width:700px){.natrul-nh__facts{grid-template-columns:1fr;}}
.natrul-nh__fact-panel{position:relative;padding:clamp(3rem,5vw,4.5rem) clamp(2rem,4vw,3rem);overflow:hidden;min-height:360px;display:flex;flex-direction:column;justify-content:flex-end;background:#100e08;}
.natrul-nh__fact-panel:nth-child(2){background:#161209;}
.natrul-nh__fact-ghost{position:absolute;bottom:-0.1em;right:-0.03em;font-family:var(--wp--preset--font-family--serif);font-size:clamp(8rem,15vw,14rem);font-weight:300;color:rgba(255,255,255,0.04);line-height:1;pointer-events:none;letter-spacing:-0.04em;}
.natrul-nh__fact-content{position:relative;z-index:1;}
.natrul-nh__fact-section-label{font-size:9px;letter-spacing:0.2em;text-transform:uppercase;color:rgba(250,248,244,0.3);display:block;margin-bottom:2rem;}
.natrul-nh__fact-label{font-family:var(--wp--preset--font-family--sans);font-size:9px;letter-spacing:0.18em;text-transform:uppercase;color:var(--natrul-amber,#92743a);display:block;margin-bottom:0.9rem;}
.natrul-nh__fact-number{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2rem,3.5vw,3rem);font-weight:300;color:#faf8f4;line-height:1;margin-bottom:1.2rem;}
.natrul-nh__fact-number em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__fact-rule{width:28px;height:1px;background:rgba(146,116,58,0.4);margin-bottom:1.2rem;}
.natrul-nh__fact-body{font-family:var(--wp--preset--font-family--sans);font-size:13px;font-weight:300;line-height:1.78;color:rgba(250,248,244,0.55);}
.natrul-nh__split{display:grid;grid-template-columns:1fr 1fr;}
@media(max-width:700px){.natrul-nh__split{grid-template-columns:1fr;}}
.natrul-nh__split--reversed .natrul-nh__split-image{order:2;}
.natrul-nh__split-image{position:relative;min-height:520px;overflow:hidden;}
@media(max-width:700px){.natrul-nh__split-image{min-height:280px;aspect-ratio:16/9;}}
.natrul-nh__split-image img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;}
.natrul-nh__split-placeholder{position:absolute;inset:0;background:var(--wp--preset--color--dark);}
.natrul-nh__split-text{padding:clamp(3rem,6vw,5rem) clamp(1.5rem,5vw,4rem);display:flex;flex-direction:column;justify-content:center;gap:1rem;background:var(--wp--preset--color--white,#fff);}
.natrul-nh__split--reversed .natrul-nh__split-text{background:var(--wp--preset--color--surface);}
.natrul-nh__split-heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.9rem,3vw,2.9rem);font-weight:300;line-height:1.1;color:var(--wp--preset--color--ink);}
.natrul-nh__split-heading em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__pull{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1rem,1.5vw,1.2rem);font-style:italic;color:var(--natrul-amber,#92743a);line-height:1.5;margin-top:0.4rem;}
.natrul-nh__steven{display:grid;grid-template-columns:1fr 1fr;background:var(--wp--preset--color--dark);}
@media(max-width:700px){.natrul-nh__steven{grid-template-columns:1fr;}}
.natrul-nh__steven-image{position:relative;min-height:580px;overflow:hidden;}
.natrul-nh__steven-image img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center top;}
.natrul-nh__steven-text{padding:clamp(3.5rem,6vw,5.5rem) clamp(1.5rem,5vw,4rem);display:flex;flex-direction:column;justify-content:center;gap:1.2rem;}
.natrul-nh__steven-eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:9px;letter-spacing:0.22em;text-transform:uppercase;color:var(--natrul-amber,#92743a);}
.natrul-nh__steven-heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2rem,3.5vw,3.2rem);font-weight:300;line-height:1.08;color:#faf8f4;}
.natrul-nh__steven-heading em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__steven-projects{display:flex;flex-direction:column;gap:0.25rem;}
.natrul-nh__steven-projects span{font-family:var(--wp--preset--font-family--serif);font-size:clamp(0.95rem,1.5vw,1.1rem);font-weight:300;font-style:italic;color:rgba(250,248,244,0.45);line-height:1.4;}
.natrul-nh__steven-rule{width:36px;height:1px;background:rgba(146,116,58,0.35);margin:0.5rem 0;}
.natrul-nh__steven-body{font-family:var(--wp--preset--font-family--sans);font-size:14px;font-weight:300;line-height:1.85;color:rgba(250,248,244,0.58);}
.natrul-nh__steven-direct{padding-top:1.2rem;border-top:1px solid rgba(255,255,255,0.07);}
.natrul-nh__steven-direct p{font-size:13px;font-weight:300;color:rgba(250,248,244,0.45);line-height:1.7;}
.natrul-nh__products{background:var(--wp--preset--color--surface);padding:clamp(4rem,7vw,6rem) clamp(1.5rem,6vw,5rem);}
.natrul-nh__products-header{text-align:center;margin-bottom:3rem;}
.natrul-nh__products-heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.8rem,3vw,2.8rem);font-weight:300;color:var(--wp--preset--color--ink);}
.natrul-nh__products-heading em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__products-grid{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:rgba(26,22,16,0.08);}
@media(max-width:700px){.natrul-nh__products-grid{grid-template-columns:1fr;}}
.natrul-nh__product-card{background:var(--wp--preset--color--white,#fff);display:flex;flex-direction:column;}
.natrul-nh__product-image{position:relative;aspect-ratio:4/3;overflow:hidden;}
.natrul-nh__product-image img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.6s ease;}
.natrul-nh__product-card:hover .natrul-nh__product-image img{transform:scale(1.04);}
.natrul-nh__product-body{padding:2rem 2rem 2.5rem;}
.natrul-nh__product-range{font-family:var(--wp--preset--font-family--sans);font-size:9px;letter-spacing:0.18em;text-transform:uppercase;color:var(--natrul-amber,#92743a);display:block;margin-bottom:0.5rem;}
.natrul-nh__product-name{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.4rem,2.5vw,2rem);font-weight:300;color:var(--wp--preset--color--ink);margin-bottom:0.8rem;line-height:1.1;}
.natrul-nh__product-reason{font-family:var(--wp--preset--font-family--sans);font-size:13px;font-weight:300;line-height:1.75;color:rgba(19,19,15,0.62);margin-bottom:1.5rem;}
.natrul-nh__product-link{font-family:var(--wp--preset--font-family--sans);font-size:10px;font-weight:500;letter-spacing:0.14em;text-transform:uppercase;color:var(--wp--preset--color--ink);border-bottom:1px solid var(--natrul-amber,#92743a);padding-bottom:2px;display:inline-block;text-decoration:none;}
.natrul-nh__gallery{display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:260px 260px;}
@media(max-width:700px){.natrul-nh__gallery{grid-template-columns:1fr 1fr;grid-auto-rows:180px;}}
.natrul-nh__gallery-item{overflow:hidden;position:relative;}
.natrul-nh__gallery-item img{width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.6s ease;}
.natrul-nh__gallery-item:hover img{transform:scale(1.05);}
.natrul-nh__gallery-item.gallery__item--tall{grid-row:span 2;}
.natrul-nh__gallery-item.gallery__item--wide{grid-column:span 2;}
.natrul-nh__projects{background:#0a0805;padding:clamp(4rem,7vw,6rem) clamp(1.5rem,6vw,5rem);}
.natrul-nh__projects-inner{max-width:860px;margin:0 auto;}
.natrul-nh__projects-header{text-align:center;margin-bottom:3.5rem;}
.natrul-nh__projects-eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:10px;letter-spacing:0.22em;text-transform:uppercase;color:rgba(250,248,244,0.3);display:block;margin-bottom:1rem;}
.natrul-nh__projects-heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.8rem,3vw,2.8rem);font-weight:300;color:#faf8f4;}
.natrul-nh__projects-heading em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__projects-grid{border-top:1px solid rgba(255,255,255,0.06);display:grid;grid-template-columns:1fr 1fr;}
@media(max-width:600px){.natrul-nh__projects-grid{grid-template-columns:1fr;}}
.natrul-nh__project-row{padding:1.4rem 0;border-bottom:1px solid rgba(255,255,255,0.06);}
.natrul-nh__project-row:nth-child(odd){padding-right:3rem;}
.natrul-nh__project-row:nth-child(even){padding-left:3rem;border-left:1px solid rgba(255,255,255,0.06);}
.natrul-nh__project-row span{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.1rem,1.8vw,1.4rem);font-weight:300;color:rgba(250,248,244,0.82);}
.natrul-nh__provide{background:var(--wp--preset--color--dark);padding:clamp(4.5rem,8vw,7rem) clamp(1.5rem,6vw,5rem);}
.natrul-nh__provide-inner{max-width:740px;margin:0 auto;text-align:center;}
.natrul-nh__provide-title{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.9rem,3vw,2.9rem);font-weight:300;font-style:italic;color:var(--natrul-amber,#92743a);margin-bottom:2.8rem;}
.natrul-nh__provide-list{list-style:none;padding:0;text-align:left;display:flex;flex-direction:column;gap:1.2rem;}
.natrul-nh__provide-list li{font-family:var(--wp--preset--font-family--sans);font-size:14px;font-weight:300;line-height:1.85;color:rgba(250,248,244,0.62);padding-left:1.5rem;position:relative;}
.natrul-nh__provide-list li::before{content:"";position:absolute;left:0;top:0.78em;width:7px;height:1px;background:var(--natrul-amber,#92743a);}
.natrul-nh__close{position:relative;min-height:58vh;background:var(--wp--preset--color--dark);background-size:cover;background-position:center;display:flex;align-items:center;justify-content:center;text-align:center;padding:clamp(4rem,8vw,7rem) clamp(1.5rem,6vw,5rem);}
.natrul-nh__close-overlay{position:absolute;inset:0;background:rgba(14,12,9,0.78);}
.natrul-nh__close-inner{position:relative;z-index:1;max-width:620px;display:flex;flex-direction:column;align-items:center;gap:1.8rem;}
.natrul-nh__close-heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2.2rem,4.5vw,4rem);font-weight:300;line-height:1.1;letter-spacing:-0.02em;color:#fff;}
.natrul-nh__close-heading em{font-style:italic;color:var(--natrul-amber,#92743a);}
.natrul-nh__close-body{font-family:var(--wp--preset--font-family--sans);font-size:14px;font-weight:300;line-height:1.85;color:rgba(250,248,244,0.62);}
</style>' . "\n";
}, 99 );

// ─── Niche landing page CSS ───────────────────────────────────────────────
add_action( 'wp_head', function (): void {
	if ( ! is_page_template( 'page-niche.php' ) ) return;
	echo '<style id="natrul-niche-css">

	/* ── Hero ── */
	.natrul-niche__hero {
		position: relative;
		min-height: 100vh;
		background-size: cover;
		background-position: center;
		display: flex;
		align-items: flex-end;
		padding: clamp(4rem,10vw,8rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__hero-overlay {
		position: absolute;
		inset: 0;
		background: linear-gradient(to top, rgba(14,12,9,0.85) 0%, rgba(14,12,9,0.3) 60%, transparent 100%);
	}
	.natrul-niche__hero-content {
		position: relative;
		z-index: 1;
		max-width: 780px;
	}
	.natrul-niche__eyebrow {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--micro);
		font-weight: 400;
		letter-spacing: 0.22em;
		text-transform: uppercase;
		color: rgba(255,255,255,0.55);
		margin: 0 0 1.2rem;
	}
	.natrul-niche__headline {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2.8rem, 6vw, 5.5rem);
		font-weight: 300;
		line-height: 1.05;
		letter-spacing: -0.02em;
		color: #fff;
		margin: 0 0 1.5rem;
	}
	.natrul-niche__headline em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}
	.natrul-niche__sub {
		font-family: var(--wp--preset--font-family--sans);
		font-size: clamp(0.95rem, 1.5vw, 1.1rem);
		font-weight: 300;
		line-height: 1.7;
		color: rgba(255,255,255,0.72);
		max-width: 560px;
		margin: 0 0 2.5rem;
	}
	.natrul-niche__hero-actions {
		display: flex;
		gap: 1rem;
		flex-wrap: wrap;
	}

	/* ── Problem statement ── */
	.natrul-niche__manifesto {
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,6vw,5rem);
		background: var(--wp--preset--color--surface);
		text-align: center;
	}
	.natrul-niche__manifesto-statement {
		font-size: clamp(2rem, 4vw, 3.5rem);
		max-width: 900px;
		margin: 0.8rem auto 0;
	}
	.natrul-niche__manifesto-statement em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}
	.natrul-niche__manifesto-body {
		max-width: 620px;
		margin: 0 auto;
	}

	/* ── Editorial split ── */
	.natrul-niche__split {
		display: grid;
		grid-template-columns: 1fr;
		background: var(--wp--preset--color--surface);
	}
	@media (min-width: 800px) {
		.natrul-niche__split { grid-template-columns: 1fr 1fr; }
	}
	.natrul-niche__split-image {
		position: relative;
		aspect-ratio: 16/9;
		overflow: hidden;
	}
	@media (min-width: 800px) {
		.natrul-niche__split-image {
			aspect-ratio: unset;
			min-height: 540px;
		}
	}
	.natrul-niche__split-image img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
	}
	.natrul-niche__split-text {
		padding: clamp(3rem,6vw,5rem) clamp(1.5rem,5vw,4rem);
		display: flex;
		flex-direction: column;
		justify-content: center;
		gap: 1rem;
	}
	.natrul-niche__split-text .natrul-section-headline em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}
	.natrul-niche__pull {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(1rem, 1.8vw, 1.25rem);
		font-style: italic;
		color: var(--natrul-amber, #92743a);
		margin-top: 0.5rem;
		line-height: 1.5;
	}

	/* ── Cert row on niche page ── */
	.natrul-niche__certs {
		border-bottom: 1px solid rgba(26,22,16,0.06);
	}

	/* ── What we provide ── */
	.natrul-niche__provide {
		background: var(--wp--preset--color--dark);
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__provide-inner {
		max-width: 720px;
		margin: 0 auto;
		text-align: center;
	}
	.natrul-niche__provide-title {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(1.8rem, 3.5vw, 3rem);
		font-weight: 300;
		color: var(--natrul-amber, #92743a);
		margin: 0 0 2.5rem;
		font-style: italic;
	}
	.natrul-niche__provide-list {
		list-style: none;
		padding: 0;
		margin: 0;
		display: flex;
		flex-direction: column;
		gap: 1.2rem;
		text-align: left;
	}
	.natrul-niche__provide-list li {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--body);
		line-height: 1.75;
		color: rgba(255,255,255,0.72);
		padding-left: 1.4rem;
		position: relative;
	}
	.natrul-niche__provide-list li::before {
		content: "";
		position: absolute;
		left: 0;
		top: 0.72em;
		width: 6px;
		height: 1px;
		background: var(--natrul-amber, #92743a);
	}

	/* ── Close CTA ── */
	.natrul-niche__close {
		position: relative;
		min-height: 60vh;
		background-size: cover;
		background-position: center;
		display: flex;
		align-items: center;
		justify-content: center;
		text-align: center;
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__close-overlay {
		position: absolute;
		inset: 0;
		background: rgba(14,12,9,0.72);
	}
	.natrul-niche__close-inner {
		position: relative;
		z-index: 1;
		max-width: 640px;
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 1.5rem;
	}
	.natrul-niche__close-heading {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2.2rem, 4.5vw, 4rem);
		font-weight: 300;
		line-height: 1.1;
		letter-spacing: -0.02em;
		color: #fff;
		margin: 0;
	}
	.natrul-niche__close-heading em {
		font-style: italic;
		color: var(--natrul-amber, #92743a);
	}
	.natrul-niche__close-body {
		font-family: var(--wp--preset--font-family--sans);
		font-size: var(--wp--preset--font-size--body);
		line-height: 1.75;
		color: rgba(255,255,255,0.72);
		margin: 0;
	}

</style>' . "\n";
}, 99 );

// ─── Hotels niche page CSS ────────────────────────────────────────────────
add_action( 'wp_head', function (): void {
	echo '<style id="natrul-hotels-css">

	.natrul-niche__hero {
		position: relative;
		min-height: 100vh;
		background-size: cover;
		background-position: center;
		background-color: var(--wp--preset--color--dark);
		display: flex;
		align-items: flex-end;
		padding: clamp(3rem,8vw,6rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__hero-overlay {
		position: absolute;
		inset: 0;
		background: linear-gradient(to top, rgba(14,12,9,0.92) 0%, rgba(14,12,9,0.4) 55%, transparent 100%);
	}
	.natrul-niche__hero-content { position: relative; z-index: 1; max-width: 720px; }
	.natrul-niche__eyebrow { margin-bottom: 1.2rem; }
	.natrul-niche__headline {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(3rem,6.5vw,5.8rem);
		font-weight: 300;
		line-height: 1.03;
		letter-spacing: -0.02em;
		color: var(--wp--preset--color--white);
		margin-bottom: 1.5rem;
	}
	.natrul-niche__headline em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__sub {
		font-family: var(--wp--preset--font-family--sans);
		font-size: clamp(0.9rem,1.3vw,1rem);
		font-weight: 300;
		line-height: 1.78;
		color: rgba(250,248,244,0.65);
		max-width: 520px;
		margin-bottom: 2.5rem;
	}
	.natrul-niche__hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }

	/* Manifesto */
	.natrul-niche__manifesto {
		padding: clamp(5rem,9vw,8rem) clamp(1.5rem,6vw,5rem);
		background: var(--wp--preset--color--surface);
		text-align: center;
	}
	.natrul-niche__manifesto-statement {
		font-size: clamp(2.2rem,4.5vw,3.8rem) !important;
		max-width: 900px;
		margin: 0.8rem auto 0 !important;
	}
	.natrul-niche__manifesto-statement em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__manifesto-body { max-width: 620px; margin: 0 auto !important; }

	/* Fact panels */
	.natrul-fact-panels { display: grid; grid-template-columns: repeat(3,1fr); }
	@media (max-width: 700px) { .natrul-fact-panels { grid-template-columns: 1fr; } }
	.natrul-fact-panel {
		position: relative;
		padding: clamp(3rem,5vw,4.5rem) clamp(2rem,4vw,3rem);
		overflow: hidden;
		min-height: 380px;
		display: flex;
		flex-direction: column;
		justify-content: flex-end;
	}
	.natrul-fact-panel__bg-ghost {
		position: absolute;
		bottom: -0.1em;
		right: -0.03em;
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(8rem,15vw,14rem);
		font-weight: 300;
		color: rgba(255,255,255,0.04);
		line-height: 1;
		pointer-events: none;
		letter-spacing: -0.04em;
	}
	.natrul-fact-panel__content { position: relative; z-index: 1; }
	.natrul-fact-panel__section-label {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 9px;
		letter-spacing: 0.2em;
		text-transform: uppercase;
		color: rgba(250,248,244,0.3);
		display: block;
		margin-bottom: 2rem;
	}
	.natrul-fact-panel__label {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 9px;
		letter-spacing: 0.18em;
		text-transform: uppercase;
		color: var(--natrul-amber, #92743a);
		display: block;
		margin-bottom: 0.9rem;
	}
	.natrul-fact-panel__number {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2rem,3.5vw,3rem);
		font-weight: 300;
		color: var(--wp--preset--color--white);
		line-height: 1;
		margin-bottom: 1.2rem;
	}
	.natrul-fact-panel__number em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-fact-panel__rule { width: 28px; height: 1px; background: rgba(146,116,58,0.4); margin-bottom: 1.2rem; }
	.natrul-fact-panel__body {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 13px;
		font-weight: 300;
		line-height: 1.78;
		color: rgba(250,248,244,0.55);
	}

	/* Splits */
	.natrul-niche__split {
		display: grid;
		grid-template-columns: 1fr 1fr;
		background: var(--wp--preset--color--white);
	}
	@media (max-width: 800px) { .natrul-niche__split { grid-template-columns: 1fr; } }
	.natrul-niche__split--reversed { background: var(--wp--preset--color--surface); }
	.natrul-niche__split--reversed .natrul-niche__split-image { order: 2; }
	@media (max-width: 800px) { .natrul-niche__split--reversed .natrul-niche__split-image { order: 0; } }
	.natrul-niche__split-image {
		position: relative;
		aspect-ratio: 16/9;
		overflow: hidden;
	}
	@media (min-width: 800px) {
		.natrul-niche__split-image { aspect-ratio: unset; min-height: 560px; height: 100%; }
	}
	.natrul-niche__split-image img {
		position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block;
	}
	.natrul-niche__split-placeholder { background: var(--wp--preset--color--dark); height: 100%; min-height: 300px; }
	.natrul-niche__split-text {
		padding: clamp(3.5rem,6vw,6rem) clamp(2rem,5vw,4.5rem);
		display: flex;
		flex-direction: column;
		justify-content: center;
		gap: 1.1rem;
	}
	.natrul-niche__split-text .natrul-section-headline em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__pull {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(1rem,1.5vw,1.2rem);
		font-style: italic;
		color: var(--natrul-amber, #92743a);
		line-height: 1.5;
		margin-top: 0.4rem;
	}

	/* Steven */
	.natrul-niche__steven {
		display: grid;
		grid-template-columns: 1fr 1fr;
		background: var(--wp--preset--color--dark);
	}
	@media (max-width: 800px) { .natrul-niche__steven { grid-template-columns: 1fr; } }
	.natrul-niche__steven-image {
		position: relative;
		min-height: 560px;
		overflow: hidden;
	}
	.natrul-niche__steven-image img {
		position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center top;
	}
	.natrul-niche__steven-text {
		padding: clamp(4rem,7vw,6rem) clamp(2rem,5vw,4.5rem);
		display: flex;
		flex-direction: column;
		justify-content: center;
		gap: 1.2rem;
	}
	.natrul-niche__steven-eyebrow {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 9px;
		letter-spacing: 0.22em;
		text-transform: uppercase;
		color: var(--natrul-amber, #92743a);
	}
	.natrul-niche__steven-heading {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2rem,3.5vw,3.2rem);
		font-weight: 300;
		line-height: 1.08;
		color: var(--wp--preset--color--white);
		margin: 0;
	}
	.natrul-niche__steven-heading em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__steven-projects { display: flex; flex-direction: column; gap: 0.3rem; }
	.natrul-niche__steven-projects span {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(0.95rem,1.5vw,1.1rem);
		font-weight: 300;
		font-style: italic;
		color: rgba(250,248,244,0.5);
		line-height: 1.4;
	}
	.natrul-niche__steven-body {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 14px;
		font-weight: 300;
		line-height: 1.85;
		color: rgba(250,248,244,0.58);
	}
	.natrul-niche__steven-direct {
		padding-top: 1.5rem;
		border-top: 1px solid rgba(255,255,255,0.07);
	}
	.natrul-niche__steven-direct p {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 13px;
		font-weight: 300;
		line-height: 1.7;
		color: rgba(250,248,244,0.45);
	}

	/* Products */
	.natrul-niche__products {
		background: var(--wp--preset--color--surface);
		padding: clamp(4rem,7vw,6rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__products-header { text-align: center; margin-bottom: 3rem; }
	.natrul-niche__products-header .natrul-section-headline em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__products-grid {
		display: grid;
		grid-template-columns: repeat(2,1fr);
		gap: 1px;
		background: rgba(19,19,15,0.08);
	}
	@media (max-width: 640px) { .natrul-niche__products-grid { grid-template-columns: 1fr; } }
	.natrul-niche__product-card { background: var(--wp--preset--color--white); display: flex; flex-direction: column; }
	.natrul-niche__product-image { position: relative; aspect-ratio: 4/3; overflow: hidden; }
	.natrul-niche__product-image img {
		position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
		transition: transform 0.6s ease;
	}
	.natrul-niche__product-card:hover .natrul-niche__product-image img { transform: scale(1.04); }
	.natrul-niche__product-body { padding: 2rem 2rem 2.5rem; display: flex; flex-direction: column; gap: 0.8rem; }
	.natrul-niche__product-range {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 9px;
		letter-spacing: 0.18em;
		text-transform: uppercase;
		color: var(--natrul-amber, #92743a);
	}
	.natrul-niche__product-name {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(1.4rem,2.5vw,2rem);
		font-weight: 300;
		color: var(--wp--preset--color--ink);
		line-height: 1.1;
		margin: 0;
	}
	.natrul-niche__product-link {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 10px;
		font-weight: 500;
		letter-spacing: 0.14em;
		text-transform: uppercase;
		color: var(--wp--preset--color--ink);
		border-bottom: 1px solid var(--natrul-amber, #92743a);
		padding-bottom: 2px;
		display: inline-block;
		text-decoration: none;
		margin-top: 0.5rem;
	}

	/* Gallery */
	.natrul-niche__gallery {
		display: grid;
		grid-template-columns: repeat(4,1fr);
		grid-template-rows: 280px 280px;
	}
	@media (max-width: 700px) {
		.natrul-niche__gallery { grid-template-columns: repeat(2,1fr); grid-template-rows: auto; }
		.natrul-niche__gallery-item--tall,
		.natrul-niche__gallery-item--wide { grid-row: auto; grid-column: auto; }
	}
	.natrul-niche__gallery-item { overflow: hidden; position: relative; }
	.natrul-niche__gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; display: block; }
	.natrul-niche__gallery-item:hover img { transform: scale(1.05); }
	.natrul-niche__gallery-item--tall { grid-row: span 2; }
	.natrul-niche__gallery-item--wide { grid-column: span 2; }

	/* Projects */
	.natrul-niche__projects {
		background: #0a0805;
		padding: clamp(4rem,7vw,6rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__projects-inner { max-width: 860px; margin: 0 auto; }
	.natrul-niche__projects-header { text-align: center; margin-bottom: 3.5rem; }
	.natrul-niche__projects-header .natrul-section-headline--dark em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__projects-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		border-top: 1px solid rgba(255,255,255,0.06);
	}
	@media (max-width: 600px) { .natrul-niche__projects-grid { grid-template-columns: 1fr; } }
	.natrul-niche__project-row {
		padding: 1.4rem 0;
		border-bottom: 1px solid rgba(255,255,255,0.06);
	}
	.natrul-niche__projects-grid .natrul-niche__project-row:nth-child(odd) { padding-right: 3rem; }
	.natrul-niche__projects-grid .natrul-niche__project-row:nth-child(even) {
		padding-left: 3rem;
		border-left: 1px solid rgba(255,255,255,0.06);
	}
	.natrul-niche__project-row span {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(1.1rem,1.8vw,1.4rem);
		font-weight: 300;
		color: rgba(250,248,244,0.82);
	}

	/* Provide */
	.natrul-niche__provide {
		background: var(--wp--preset--color--dark);
		padding: clamp(4.5rem,8vw,7rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__provide-inner { max-width: 740px; margin: 0 auto; text-align: center; }
	.natrul-niche__provide-title {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(1.9rem,3vw,2.9rem);
		font-weight: 300;
		font-style: italic;
		color: var(--natrul-amber, #92743a);
		margin-bottom: 2.8rem;
	}
	.natrul-niche__provide-list { list-style: none; padding: 0; margin: 0; text-align: left; display: flex; flex-direction: column; gap: 1.2rem; }
	.natrul-niche__provide-list li {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 14px;
		font-weight: 300;
		line-height: 1.85;
		color: rgba(250,248,244,0.62);
		padding-left: 1.5rem;
		position: relative;
	}
	.natrul-niche__provide-list li::before {
		content: "";
		position: absolute;
		left: 0;
		top: 0.78em;
		width: 7px;
		height: 1px;
		background: var(--natrul-amber, #92743a);
	}

	/* Close CTA */
	.natrul-niche__close {
		position: relative;
		min-height: 58vh;
		background-color: var(--wp--preset--color--dark);
		background-size: cover;
		background-position: center;
		display: flex;
		align-items: center;
		justify-content: center;
		text-align: center;
		padding: clamp(4rem,8vw,7rem) clamp(1.5rem,6vw,5rem);
	}
	.natrul-niche__close-overlay {
		position: absolute; inset: 0; background: rgba(14,12,9,0.78);
	}
	.natrul-niche__close-inner {
		position: relative; z-index: 1; max-width: 620px;
		display: flex; flex-direction: column; align-items: center; gap: 1.8rem;
	}
	.natrul-niche__close-heading {
		font-family: var(--wp--preset--font-family--serif);
		font-size: clamp(2.2rem,4.5vw,4rem);
		font-weight: 300;
		line-height: 1.1;
		letter-spacing: -0.02em;
		color: var(--wp--preset--color--white);
		margin: 0;
	}
	.natrul-niche__close-heading em { font-style: italic; color: var(--natrul-amber, #92743a); }
	.natrul-niche__close-body {
		font-family: var(--wp--preset--font-family--sans);
		font-size: 14px;
		font-weight: 300;
		line-height: 1.85;
		color: rgba(250,248,244,0.62);
		margin: 0;
	}

</style>' . "\n";
}, 99 );

// ─── Cert logo row CSS ────────────────────────────────────────────────────
add_action( 'wp_head', function (): void {
	echo '<style id="natrul-cert-row-css">
	.natrul-cert-row {
		padding: clamp(2.5rem,5vw,4rem) clamp(1.5rem,5vw,3rem);
		background: var(--wp--preset--color--surface);
		border-top: 1px solid rgba(26,22,16,0.06);
	}
	.natrul-cert-row__inner {
		display: flex;
		align-items: center;
		justify-content: center;
		gap: clamp(2rem,5vw,5rem);
		flex-wrap: wrap;
		max-width: 700px;
		margin: 0 auto;
	}
	.natrul-cert-row__item {
		display: flex;
		align-items: center;
		justify-content: center;
		opacity: 0.6;
		filter: grayscale(100%);
		transition: opacity 0.2s ease, filter 0.2s ease;
	}
	.natrul-cert-row__item:hover { opacity: 0.9; filter: grayscale(0%); }
	.natrul-cert-row__item img {
		height: 36px;
		width: auto;
		max-width: 100px;
		object-fit: contain;
		display: block;
	}
	.natrul-cert-row--product {
		padding: 1.5rem 0 0;
		background: transparent;
		border-top: 1px solid rgba(26,22,16,0.08);
		margin-top: 1rem;
	}
	.natrul-cert-row--product .natrul-cert-row__inner {
		justify-content: flex-start;
		gap: 2rem;
		max-width: none;
		margin: 0;
	}
	.natrul-cert-row--product .natrul-cert-row__item img {
		height: 28px !important;
		width: auto !important;
		max-width: 80px !important;
		max-height: none !important;
		display: block;
	}
</style>' . "\n";
}, 99 );

// ─── Nav desktop refinement ───────────────────────────────────────────────
add_action( 'wp_head', function (): void {
	echo '<style id="natrul-nav-desktop-fix">
@media (min-width: 1024px) {
	.natrul-nav__desktop {
		gap: clamp(1.4rem, 2vw, 2.2rem);
	}
	.natrul-nav__desktop a,
	.natrul-nav__sample {
		font-size: 0.72rem;
	}
	.natrul-nav__right {
		gap: 1.2rem;
	}
	.natrul-nav.is-scrolled .natrul-nav__sample,
	body:not(.home) .natrul-nav .natrul-nav__sample {
		border-color: rgba(26, 22, 16, 0.55);
		padding: 0.68rem 1.3rem;
	}
}
</style>' . "\n";
}, 99 );

// ─── Sample page: handle ?product=slug → add sample to cart ───────────────
add_action( 'template_redirect', function (): void {
	if ( empty( $_GET['product'] ) ) return;
	$slug    = sanitize_text_field( wp_unslash( $_GET['product'] ) );
	$post    = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $post ) return;
	$sample_product_id = (int) get_option( 'natrul_sample_product_id', 972 );
	WC()->cart->add_to_cart( $sample_product_id, 1, 0, [], [
		'natrul_sample_for' => $post->ID,
	] );
	wp_safe_redirect( wc_get_cart_url() );
	exit;
} );

// ─── Visible considered homepage refinement: inline to avoid stale CSS cache ───
add_action( 'wp_head', 'natrul_visible_considered_homepage_css', 999 );
function natrul_visible_considered_homepage_css(): void {
	?>
	<style id="natrul-visible-considered-homepage-css">
	@media (min-width: 900px) {
		.natrul-nav { min-height: 92px !important; padding-left: clamp(3rem,4.8vw,4.75rem) !important; padding-right: clamp(3rem,4.8vw,4.75rem) !important; }
		.natrul-nav__desktop { gap: clamp(1.5rem,2.35vw,2.75rem) !important; }
		.natrul-nav__desktop a, .natrul-nav__sample { font-size: .72rem !important; font-weight: 500 !important; letter-spacing: .14em !important; }
		.natrul-nav__desktop a:nth-last-child(-n+2),
		.natrul-nav__desktop li:nth-last-child(-n+2) a,
		.natrul-nav__desktop li:nth-last-child(-n+2) { display: none !important; }
		.natrul-hero__headline { font-size: clamp(4.4rem,6.2vw,7rem) !important; font-weight: 300 !important; line-height: .98 !important; letter-spacing: 0 !important; max-width: 820px !important; }
		.natrul-hero__sub { max-width: 650px !important; font-size: clamp(1.05rem,1.25vw,1.3rem) !important; line-height: 1.75 !important; color: rgba(250,248,244,.76) !important; }
		.natrul-hero__actions .natrul-btn { width: auto !important; min-width: 0 !important; max-width: none !important; flex: 0 0 auto !important; box-shadow: none !important; border-radius: 0 !important; padding: .95rem 1.55rem !important; font-size: .7rem !important; font-weight: 500 !important; letter-spacing: .16em !important; }
		.natrul-warmth-static { min-height: 760px !important; }
		.natrul-warmth-static > div:nth-of-type(2) { padding-left: clamp(4rem,5.8vw,6rem) !important; max-width: 1120px !important; }
		.natrul-warmth-static > div:nth-of-type(2) h2 { font-size: clamp(3.6rem,4.8vw,5.45rem) !important; font-weight: 300 !important; line-height: 1.02 !important; letter-spacing: 0 !important; max-width: 680px !important; }
		.natrul-warmth-static > div:nth-of-type(2) p:last-child { color: rgba(250,248,244,.68) !important; font-size: clamp(1rem,1.1vw,1.16rem) !important; line-height: 1.85 !important; }
		.natrul-warmth-static > div:nth-of-type(3) { min-height: 168px !important; background: rgba(8,7,5,.28) !important; border-top: 1px solid rgba(250,248,244,.2) !important; border-bottom: 1px solid rgba(250,248,244,.2) !important; }
		.natrul-warmth-static > div:nth-of-type(3) p:first-child { color: rgba(250,248,244,.56) !important; letter-spacing: .28em !important; }
		.natrul-warmth-static > div:nth-of-type(3) p:last-child { font-size: clamp(1.05rem,1.35vw,1.38rem) !important; font-weight: 300 !important; line-height: 1.45 !important; color: rgba(250,248,244,.9) !important; }
		.natrul-fact-panels { display: grid !important; grid-template-columns: repeat(3,minmax(0,1fr)) !important; min-height: 430px !important; background: #0b0a08 !important; border-top: 1px solid rgba(250,248,244,.13) !important; border-bottom: 1px solid rgba(250,248,244,.13) !important; }
		.natrul-fact-panel { min-height: 430px !important; padding: clamp(3.1rem,4vw,4.25rem) clamp(2rem,3.7vw,4.5rem) !important; justify-content: center !important; border-right: 1px solid rgba(250,248,244,.14) !important; }
		.natrul-fact-panel:last-child { border-right: 0 !important; }
		.natrul-fact-panel__overlay { background: linear-gradient(to right,rgba(7,6,5,.8),rgba(7,6,5,.58)), rgba(0,0,0,.34) !important; mix-blend-mode: normal !important; }
		.natrul-fact-panel__label { color: rgba(146,116,58,.9) !important; opacity: 1 !important; letter-spacing: .24em !important; }
		.natrul-fact-panel__number { font-size: clamp(3rem,4vw,4.7rem) !important; font-weight: 300 !important; line-height: 1.02 !important; letter-spacing: 0 !important; color: rgba(250,248,244,.95) !important; }
		.natrul-fact-panel__body { font-family: var(--wp--preset--font-family--sans) !important; font-size: clamp(.98rem,1.05vw,1.12rem) !important; font-weight: 300 !important; line-height: 1.9 !important; color: rgba(250,248,244,.66) !important; max-width: 470px !important; }
		.natrul-fact-panel__bg-ghost { font-size: clamp(8rem,14vw,16rem) !important; color: rgba(250,248,244,.025) !important; }
	}
	</style>
	<?php
}
// ─── V93 global proof/refinement: no conditional, targets actual visible classes ───
add_action( 'wp_head', 'natrul_v93_global_considered_css', 1000 );
function natrul_v93_global_considered_css(): void {
	?>
	<style id="natrul-v93-global-considered-css">
	@media (min-width: 900px) {
		body .natrul-nav { min-height: 92px !important; }
		body .natrul-nav__desktop a:nth-last-child(-n+2),
		body .natrul-nav__desktop li:nth-last-child(-n+2) a,
		body .natrul-nav__desktop li:nth-last-child(-n+2) { display: none !important; }
		body .natrul-hero__headline { font-weight: 300 !important; letter-spacing: 0 !important; line-height: .98 !important; }
		body .natrul-hero__actions .natrul-btn { width: auto !important; min-width: 0 !important; max-width: none !important; flex: 0 0 auto !important; box-shadow: none !important; border-radius: 0 !important; }
		body .natrul-warmth-static > div:nth-of-type(3) { display: grid !important; grid-template-columns: repeat(3,minmax(0,1fr)) !important; background: rgba(8,7,5,.28) !important; }
		body .natrul-fact-panels { display: grid !important; grid-template-columns: repeat(3,minmax(0,1fr)) !important; min-height: 430px !important; }
		body .natrul-fact-panel { min-height: 430px !important; justify-content: center !important; border-right: 1px solid rgba(250,248,244,.14) !important; }
		body .natrul-fact-panel__body { font-family: var(--wp--preset--font-family--sans) !important; color: rgba(250,248,244,.66) !important; }
	}
	</style>
	<?php
}
// ─── V94 mobile considered pass: targets the screenshot viewport ─────────────
add_action( 'wp_head', 'natrul_v94_mobile_considered_css', 1001 );
function natrul_v94_mobile_considered_css(): void {
	?>
	<style id="natrul-v94-mobile-considered-css">
	@media (max-width: 899px) {
		body .natrul-hero { min-height: 520px !important; height: 72vh !important; }
		body .natrul-hero__bg { background-position: center center !important; }
		body .natrul-hero__bg::after { background: linear-gradient(to right,rgba(8,7,5,.82),rgba(8,7,5,.4)), linear-gradient(to top,rgba(8,7,5,.58),transparent 42%) !important; }
		body .natrul-hero__content { padding: 7.25rem 1.35rem 2rem !important; }
		body .natrul-hero__eyebrow { font-size: .62rem !important; letter-spacing: .24em !important; color: rgba(250,248,244,.58) !important; margin-bottom: 1.25rem !important; }
		body .natrul-hero__headline { font-size: clamp(2.75rem,14vw,4.6rem) !important; font-weight: 300 !important; line-height: .98 !important; letter-spacing: 0 !important; margin-bottom: 1.15rem !important; max-width: 92vw !important; }
		body .natrul-hero__sub { max-width: 86vw !important; font-size: .94rem !important; line-height: 1.75 !important; color: rgba(250,248,244,.72) !important; margin-bottom: 0 !important; }
		body .natrul-hero__actions { margin-top: 1.35rem !important; gap: .75rem !important; align-items: flex-start !important; width: auto !important; }
		body .natrul-hero__actions .natrul-btn { width: auto !important; min-width: 0 !important; max-width: none !important; min-height: 0 !important; flex: 0 0 auto !important; padding: .72rem .9rem !important; border-radius: 0 !important; box-shadow: none !important; font-size: .58rem !important; font-weight: 500 !important; letter-spacing: .16em !important; }
		body .natrul-hero__scroll-hint { display: none !important; }

		body .natrul-manifesto { padding-top: 5rem !important; padding-bottom: 5.5rem !important; }
		body .natrul-section-headline, body .natrul-manifesto h2 { font-weight: 300 !important; letter-spacing: 0 !important; }

		body .natrul-warmth-static { min-height: auto !important; display: block !important; }
		body .natrul-warmth-static > div:nth-of-type(2) { padding: 5rem 1.35rem 3rem !important; max-width: none !important; }
		body .natrul-warmth-static > div:nth-of-type(2) h2 { font-size: clamp(2.25rem,11vw,3.4rem) !important; font-weight: 300 !important; line-height: 1.03 !important; letter-spacing: 0 !important; max-width: 90vw !important; }
		body .natrul-warmth-static > div:nth-of-type(2) p:last-child { max-width: 88vw !important; font-size: .92rem !important; line-height: 1.85 !important; color: rgba(250,248,244,.68) !important; }
		body .natrul-warmth-static > div:nth-of-type(3) { display: block !important; border-top: 1px solid rgba(250,248,244,.16) !important; background: rgba(8,7,5,.34) !important; }
		body .natrul-warmth-static > div:nth-of-type(3) > div { padding: 1.55rem 1.35rem !important; border-right: 0 !important; border-bottom: 1px solid rgba(250,248,244,.12) !important; }
		body .natrul-warmth-static > div:nth-of-type(3) p:first-child { color: rgba(250,248,244,.54) !important; letter-spacing: .24em !important; margin-bottom: .8rem !important; }
		body .natrul-warmth-static > div:nth-of-type(3) p:last-child { font-size: 1rem !important; line-height: 1.55 !important; font-weight: 300 !important; color: rgba(250,248,244,.9) !important; }

		body .natrul-fact-panels { display: block !important; background: #0b0a08 !important; border-top: 1px solid rgba(250,248,244,.14) !important; }
		body .natrul-fact-panel { min-height: 0 !important; padding: 3rem 1.35rem !important; justify-content: center !important; border-bottom: 1px solid rgba(250,248,244,.12) !important; }
		body .natrul-fact-panel__overlay { background: rgba(7,6,5,.72) !important; mix-blend-mode: normal !important; }
		body .natrul-fact-panel__section-label { color: rgba(250,248,244,.5) !important; margin-bottom: 1.8rem !important; }
		body .natrul-fact-panel__label { color: rgba(146,116,58,.86) !important; opacity: 1 !important; letter-spacing: .23em !important; margin-bottom: 1rem !important; }
		body .natrul-fact-panel__number { font-size: clamp(2.45rem,12vw,3.45rem) !important; font-weight: 300 !important; line-height: 1.02 !important; letter-spacing: 0 !important; color: rgba(250,248,244,.95) !important; }
		body .natrul-fact-panel__body { font-family: var(--wp--preset--font-family--sans) !important; font-size: .92rem !important; font-weight: 300 !important; line-height: 1.85 !important; color: rgba(250,248,244,.68) !important; }
		body .natrul-fact-panel__bg-ghost { display: none !important; }
	}
	</style>
	<?php
}
// ─── V95 thin italic refinement ──────────────────────────────────────────────
add_action( 'wp_head', 'natrul_v95_thin_italic_css', 1002 );
function natrul_v95_thin_italic_css(): void {
	?>
	<style id="natrul-v95-thin-italic-css">
	body h1 em,
	body h2 em,
	body h3 em,
	body h4 em,
	body .natrul-hero__headline em,
	body .natrul-section-headline em,
	body .natrul-fact-panel__number em,
	body .natrul-dark-features__stat-text em,
	body .natrul-final-cta__heading em,
	body .natrul-manifesto em {
		font-family: var(--wp--preset--font-family--serif) !important;
		font-style: italic !important;
		font-weight: 300 !important;
		letter-spacing: 0 !important;
		color: rgba(146,116,58,0.96) !important;
	}

	body .natrul-hero__headline,
	body .natrul-section-headline,
	body .natrul-fact-panel__number,
	body .natrul-warmth-static h2,
	body .natrul-manifesto h2 {
		font-weight: 300 !important;
		letter-spacing: 0 !important;
	}

	@supports (font-variation-settings: normal) {
		body h1 em,
		body h2 em,
		body h3 em,
		body h4 em,
		body .natrul-hero__headline em,
		body .natrul-section-headline em,
		body .natrul-fact-panel__number em,
		body .natrul-dark-features__stat-text em,
		body .natrul-final-cta__heading em,
		body .natrul-manifesto em {
			font-variation-settings: "wght" 300 !important;
		}
	}
	</style>
	<?php
}
// ─── V96 preview font match: load the same faces as the hotel reference ──────
add_action( 'wp_enqueue_scripts', 'natrul_v96_enqueue_preview_fonts', 1 );
function natrul_v96_enqueue_preview_fonts(): void {
	wp_enqueue_style(
		'natrul-v96-preview-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Jost:wght@300;400;500&display=block',
		array(),
		null
	);
}

add_action( 'wp_head', 'natrul_v96_preview_font_css', 1003 );
function natrul_v96_preview_font_css(): void {
	?>
	<style id="natrul-v96-preview-font-css">
	:root {
		--wp--preset--font-family--serif: 'Cormorant Garamond', Georgia, serif;
		--wp--preset--font-family--sans: 'Jost', system-ui, sans-serif;
		--natrul-preview-serif: 'Cormorant Garamond', Georgia, serif;
		--natrul-preview-sans: 'Jost', system-ui, sans-serif;
	}

	body,
	body .natrul-nav__desktop a,
	body .natrul-nav__sample,
	body .natrul-hero__eyebrow,
	body .natrul-section-eyebrow,
	body .natrul-fact-panel__label,
	body .natrul-fact-panel__section-label,
	body .natrul-section-body,
	body .natrul-fact-panel__body,
	body .natrul-hero__sub {
		font-family: var(--natrul-preview-sans) !important;
	}

	body h1,
	body h2,
	body h3,
	body h4,
	body .natrul-hero__headline,
	body .natrul-section-headline,
	body .natrul-manifesto h2,
	body .natrul-fact-panel__number,
	body .natrul-dark-features__stat-text,
	body .natrul-final-cta__heading,
	body .natrul-warmth-static h2 {
		font-family: var(--natrul-preview-serif) !important;
		font-weight: 300 !important;
		letter-spacing: -0.01em !important;
		font-synthesis-weight: none;
		font-synthesis-style: none;
	}

	body h1 em,
	body h2 em,
	body h3 em,
	body h4 em,
	body .natrul-hero__headline em,
	body .natrul-section-headline em,
	body .natrul-manifesto em,
	body .natrul-fact-panel__number em,
	body .natrul-dark-features__stat-text em,
	body .natrul-final-cta__heading em,
	body .natrul-warmth-static h2 em {
		font-family: var(--natrul-preview-serif) !important;
		font-style: italic !important;
		font-weight: 300 !important;
		font-synthesis-weight: none;
		font-synthesis-style: none;
		letter-spacing: -0.01em !important;
		color: rgba(146,116,58,0.96) !important;
	}

	body .natrul-hero__headline {
		line-height: 1.03 !important;
	}

	body .natrul-manifesto h2,
	body .natrul-section-headline {
		line-height: 1.08 !important;
	}
	</style>
	<?php
}
// ─── V97 mobile hero buttons: full desktop-style button width ───────────────
add_action( 'wp_head', 'natrul_v97_mobile_hero_buttons_css', 1004 );
function natrul_v97_mobile_hero_buttons_css(): void {
	?>
	<style id="natrul-v97-mobile-hero-buttons-css">
	@media (max-width: 899px) {
		body .natrul-hero__actions {
			width: min(100%, 22rem) !important;
			max-width: 100% !important;
			display: flex !important;
			flex-direction: column !important;
			align-items: stretch !important;
			gap: .85rem !important;
		}

		body .natrul-hero__actions .natrul-btn {
			width: 100% !important;
			min-width: 0 !important;
			max-width: 100% !important;
			min-height: 54px !important;
			padding: .95rem 1.2rem !important;
			display: inline-flex !important;
			align-items: center !important;
			justify-content: center !important;
			flex: 0 0 auto !important;
			box-sizing: border-box !important;
			white-space: nowrap !important;
			text-align: center !important;
			font-size: .68rem !important;
			letter-spacing: .16em !important;
		}
	}
	</style>
	<?php
}
// ─── V98 hotel page typography scale: match approved page hero scale ─────────
add_action( 'wp_head', 'natrul_v98_hotel_type_scale_css', 1005 );
function natrul_v98_hotel_type_scale_css(): void {
	?>
	<style id="natrul-v98-hotel-type-scale-css">
	body.natrul-niche-hotels .natrul-niche__headline {
		font-family: var(--natrul-preview-serif, 'Cormorant Garamond', Georgia, serif) !important;
		font-size: clamp(4.4rem, 6.2vw, 7rem) !important;
		font-weight: 300 !important;
		line-height: 1.03 !important;
		letter-spacing: -0.015em !important;
		max-width: 900px !important;
	}

	body.natrul-niche-hotels .natrul-niche__headline em {
		font-family: var(--natrul-preview-serif, 'Cormorant Garamond', Georgia, serif) !important;
		font-style: italic !important;
		font-weight: 300 !important;
		letter-spacing: -0.015em !important;
	}

	body.natrul-niche-hotels .natrul-niche__hero-content {
		max-width: 980px !important;
	}

	body.natrul-niche-hotels .natrul-niche__sub {
		font-size: clamp(1rem, 1.25vw, 1.24rem) !important;
		line-height: 1.78 !important;
		max-width: 680px !important;
		color: rgba(250,248,244,0.72) !important;
	}

	body.natrul-niche-hotels .natrul-niche__manifesto-statement {
		font-size: clamp(2.8rem, 4.8vw, 4.65rem) !important;
		line-height: 1.07 !important;
		max-width: 1120px !important;
	}

	body.natrul-niche-hotels .natrul-section-headline,
	body.natrul-niche-hotels .natrul-niche__steven-heading,
	body.natrul-niche-hotels .natrul-niche__close-heading {
		font-family: var(--natrul-preview-serif, 'Cormorant Garamond', Georgia, serif) !important;
		font-size: clamp(2.35rem, 3.75vw, 3.75rem) !important;
		font-weight: 300 !important;
		line-height: 1.08 !important;
		letter-spacing: -0.01em !important;
	}

	body.natrul-niche-hotels .natrul-niche__product-name {
		font-size: clamp(1.7rem, 2.8vw, 2.35rem) !important;
		line-height: 1.08 !important;
	}

	body.natrul-niche-hotels .natrul-niche__project-row span {
		font-size: clamp(1.25rem, 1.95vw, 1.58rem) !important;
		line-height: 1.35 !important;
	}

	body.natrul-niche-hotels .natrul-section-body,
	body.natrul-niche-hotels .natrul-niche__manifesto-body,
	body.natrul-niche-hotels .natrul-niche__steven-body,
	body.natrul-niche-hotels .natrul-niche__product-reason,
	body.natrul-niche-hotels .natrul-niche__close-body,
	body.natrul-niche-hotels .natrul-niche__provide-list li,
	body.natrul-niche-hotels .natrul-fact-panel__body {
		font-family: var(--natrul-preview-sans, 'Jost', system-ui, sans-serif) !important;
		font-size: clamp(0.98rem, 1.05vw, 1.12rem) !important;
		font-weight: 300 !important;
		line-height: 1.85 !important;
	}

	body.natrul-niche-hotels .natrul-niche__manifesto-body {
		max-width: 820px !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__number {
		font-size: clamp(2.4rem, 3.7vw, 3.45rem) !important;
		line-height: 1.02 !important;
	}

	@media (max-width: 899px) {
		body.natrul-niche-hotels .natrul-niche__headline {
			font-size: clamp(3.05rem, 14vw, 4.85rem) !important;
			line-height: 0.98 !important;
			max-width: 92vw !important;
		}

		body.natrul-niche-hotels .natrul-niche__manifesto-statement,
		body.natrul-niche-hotels .natrul-section-headline,
		body.natrul-niche-hotels .natrul-niche__steven-heading,
		body.natrul-niche-hotels .natrul-niche__close-heading {
			font-size: clamp(2.45rem, 10vw, 3.6rem) !important;
		}
	}
	</style>
	<?php
}
// ─── V99 hotel close CTA button size fix ────────────────────────────────────
add_action( 'wp_head', 'natrul_v99_hotel_cta_button_fix_css', 1006 );
function natrul_v99_hotel_cta_button_fix_css(): void {
	?>
	<style id="natrul-v99-hotel-cta-button-fix-css">
	body.natrul-niche-hotels .natrul-niche__close .natrul-btn,
	body.natrul-niche-hotels .natrul-niche__close .natrul-btn--ghost-light {
		width: auto !important;
		min-width: 0 !important;
		max-width: none !important;
		height: auto !important;
		min-height: 54px !important;
		max-height: none !important;
		aspect-ratio: auto !important;
		flex: 0 0 auto !important;
		padding: 0.95rem 2rem !important;
		display: inline-flex !important;
		align-items: center !important;
		justify-content: center !important;
		box-sizing: border-box !important;
		white-space: nowrap !important;
		line-height: 1.2 !important;
	}
	</style>
	<?php
}
// ─── V101 hotel page text contrast pass ─────────────────────────────────────
add_action( 'wp_head', 'natrul_v101_hotel_text_contrast_css', 1007 );
function natrul_v101_hotel_text_contrast_css(): void {
	?>
	<style id="natrul-v101-hotel-text-contrast-css">
	body.natrul-niche-hotels .natrul-niche__hero-overlay {
		background: linear-gradient(to right, rgba(7,6,5,.76), rgba(7,6,5,.34) 52%, rgba(7,6,5,.48)), linear-gradient(to top, rgba(7,6,5,.58), transparent 45%) !important;
	}

	body.natrul-niche-hotels .natrul-niche__eyebrow,
	body.natrul-niche-hotels .natrul-hero__scroll-hint,
	body.natrul-niche-hotels .natrul-niche__hero .natrul-section-eyebrow--dark,
	body.natrul-niche-hotels .natrul-niche__projects .natrul-section-eyebrow--dark {
		color: rgba(250,248,244,.72) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__sub,
	body.natrul-niche-hotels .natrul-niche__close-body {
		color: rgba(250,248,244,.82) !important;
	}

	body.natrul-niche-hotels .natrul-niche__manifesto,
	body.natrul-niche-hotels .natrul-niche__split,
	body.natrul-niche-hotels .natrul-niche__split--reversed,
	body.natrul-niche-hotels .natrul-niche__products,
	body.natrul-niche-hotels .natrul-niche__product-card {
		background-color: var(--wp--preset--color--surface, #faf8f4) !important;
		color: #17130e !important;
	}

	body.natrul-niche-hotels .natrul-niche__split,
	body.natrul-niche-hotels .natrul-niche__product-card {
		background-color: #fff !important;
	}

	body.natrul-niche-hotels .natrul-niche__manifesto .natrul-section-eyebrow,
	body.natrul-niche-hotels .natrul-niche__split .natrul-section-eyebrow,
	body.natrul-niche-hotels .natrul-niche__products .natrul-section-eyebrow,
	body.natrul-niche-hotels .natrul-niche__manifesto .natrul-section-eyebrow--dark,
	body.natrul-niche-hotels .natrul-niche__split .natrul-section-eyebrow--dark,
	body.natrul-niche-hotels .natrul-niche__products .natrul-section-eyebrow--dark {
		color: rgba(23,19,14,.58) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__manifesto-statement,
	body.natrul-niche-hotels .natrul-niche__split .natrul-section-headline,
	body.natrul-niche-hotels .natrul-niche__products .natrul-section-headline,
	body.natrul-niche-hotels .natrul-niche__product-name {
		color: #17130e !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-section-body,
	body.natrul-niche-hotels .natrul-niche__manifesto-body,
	body.natrul-niche-hotels .natrul-niche__split .natrul-section-body,
	body.natrul-niche-hotels .natrul-niche__product-reason,
	body.natrul-niche-hotels .natrul-niche__product-link {
		color: rgba(23,19,14,.72) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__manifesto p,
	body.natrul-niche-hotels .natrul-niche__split p,
	body.natrul-niche-hotels .natrul-niche__products p {
		color: rgba(23,19,14,.72) !important;
	}

	body.natrul-niche-hotels .natrul-niche__pull,
	body.natrul-niche-hotels .natrul-niche__manifesto-statement em,
	body.natrul-niche-hotels .natrul-niche__split .natrul-section-headline em,
	body.natrul-niche-hotels .natrul-niche__products .natrul-section-headline em {
		color: rgba(146,116,58,.98) !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel,
	body.natrul-niche-hotels .natrul-niche__steven,
	body.natrul-niche-hotels .natrul-niche__projects,
	body.natrul-niche-hotels .natrul-niche__provide,
	body.natrul-niche-hotels .natrul-niche__close {
		color: rgba(250,248,244,.92) !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__section-label {
		color: rgba(250,248,244,.62) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__label {
		color: rgba(146,116,58,.96) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__number,
	body.natrul-niche-hotels .natrul-niche__steven-heading,
	body.natrul-niche-hotels .natrul-niche__projects .natrul-section-headline,
	body.natrul-niche-hotels .natrul-niche__provide-title,
	body.natrul-niche-hotels .natrul-niche__close-heading {
		color: rgba(250,248,244,.97) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__body,
	body.natrul-niche-hotels .natrul-niche__steven-body,
	body.natrul-niche-hotels .natrul-niche__steven-direct p,
	body.natrul-niche-hotels .natrul-niche__projects p,
	body.natrul-niche-hotels .natrul-niche__provide-list li {
		color: rgba(250,248,244,.78) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__steven-eyebrow,
	body.natrul-niche-hotels .natrul-niche__provide-title,
	body.natrul-niche-hotels .natrul-fact-panel__number em,
	body.natrul-niche-hotels .natrul-niche__steven-heading em,
	body.natrul-niche-hotels .natrul-niche__projects .natrul-section-headline em,
	body.natrul-niche-hotels .natrul-niche__close-heading em {
		color: rgba(146,116,58,.98) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__steven-projects span,
	body.natrul-niche-hotels .natrul-niche__project-row span {
		color: rgba(250,248,244,.86) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__projects .natrul-section-eyebrow--dark {
		color: rgba(250,248,244,.64) !important;
	}
	</style>
	<?php
}

// V102 hotel page fixes: reveal text, contain fact ghosts, add gallery sixth slot layout.
add_action( 'wp_head', 'natrul_v102_hotel_page_fixes_css', 1008 );
function natrul_v102_hotel_page_fixes_css(): void {
	?>
	<style id="natrul-v102-hotel-page-fixes-css">
	body.natrul-niche-hotels .natrul-fact-panel {
		isolation: isolate !important;
		overflow: hidden !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__bg-ghost {
		display: block !important;
		z-index: 0 !important;
		right: clamp(1rem, 2.4vw, 2.8rem) !important;
		bottom: clamp(0.55rem, 1vw, 1.1rem) !important;
		font-family: var(--natrul-preview-serif, 'Cormorant Garamond', Georgia, serif) !important;
		font-size: clamp(5.8rem, 10vw, 10.5rem) !important;
		font-weight: 300 !important;
		line-height: 0.85 !important;
		letter-spacing: -0.035em !important;
		color: rgba(250,248,244,.095) !important;
		opacity: 1 !important;
		max-width: 86% !important;
		overflow: hidden !important;
		white-space: nowrap !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__content {
		position: relative !important;
		z-index: 2 !important;
	}

	body.natrul-niche-hotels .natrul-fact-panel__section-label--spacer {
		visibility: hidden !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-title {
		font-family: var(--natrul-preview-serif, 'Cormorant Garamond', Georgia, serif) !important;
		font-size: clamp(2.35rem, 3.75vw, 3.75rem) !important;
		font-style: normal !important;
		font-weight: 300 !important;
		line-height: 1.08 !important;
		letter-spacing: -0.01em !important;
		color: rgba(250,248,244,.97) !important;
		margin: 0 0 2.8rem !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-title em {
		color: rgba(146,116,58,.98) !important;
		font-style: italic !important;
		font-weight: 300 !important;
	}

	body.natrul-niche-hotels .natrul-niche__steven-eyebrow {
		color: rgba(250,248,244,.58) !important;
		opacity: 1 !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-list {
		max-width: 740px !important;
		margin: 0 auto !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-list li {
		padding-left: 0 !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-list li::before {
		content: none !important;
		display: none !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-lead {
		color: rgba(250,248,244,.96) !important;
		font-weight: 400 !important;
		letter-spacing: .01em !important;
	}

	body.natrul-niche-hotels .natrul-niche__provide-list li:empty {
		display: none !important;
	}

	body.natrul-niche-hotels .natrul-niche__gallery {
		grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
		grid-template-rows: minmax(260px, 22vw) minmax(260px, 22vw) !important;
	}

	body.natrul-niche-hotels .natrul-niche__gallery-item--wide {
		grid-column: span 2 !important;
	}

	@media (max-width: 700px) {
		body.natrul-niche-hotels .natrul-niche__gallery {
			grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
			grid-template-rows: none !important;
		}

		body.natrul-niche-hotels .natrul-niche__gallery-item {
			aspect-ratio: 1 / 1 !important;
		}

		body.natrul-niche-hotels .natrul-niche__gallery-item--tall,
		body.natrul-niche-hotels .natrul-niche__gallery-item--wide {
			grid-column: auto !important;
			grid-row: auto !important;
		}

		body.natrul-niche-hotels .natrul-fact-panel__bg-ghost {
			right: 1.2rem !important;
			bottom: 0.9rem !important;
			font-size: clamp(4.75rem, 22vw, 7rem) !important;
			color: rgba(250,248,244,.068) !important;
			max-width: 70% !important;
		}

		body.natrul-niche-hotels .natrul-fact-panel__section-label--spacer {
			display: none !important;
		}
	}
	</style>
	<?php
}

add_action( 'wp_footer', 'natrul_v102_hotel_reveal_js', 1008 );
function natrul_v102_hotel_reveal_js(): void {
	if ( ! is_page_template( 'page-niche-hotels.php' ) && ! is_page_template( 'page-niche-yoga.php' ) ) {
		return;
	}
	?>
	<script id="natrul-v102-hotel-reveal-js">
	(function(){
		var els = document.querySelectorAll('body.natrul-niche-hotels [data-animate="fade-up"]');
		if ( ! els.length ) return;
		if ( window.matchMedia('(prefers-reduced-motion: reduce)').matches || ! ('IntersectionObserver' in window) ) {
			els.forEach(function(el){ el.classList.add('is-visible'); });
			return;
		}
		var obs = new IntersectionObserver(function(entries){
			entries.forEach(function(entry){
				if ( entry.isIntersecting ) {
					entry.target.classList.add('is-visible');
					obs.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
		els.forEach(function(el){ obs.observe(el); });
	})();
	</script>
	<?php
}


// ------------------------------------------------------------
// v103 Cookie Consent Banner
// ------------------------------------------------------------

add_action( 'wp_head', function (): void {
	?>
	<style>
	#natrul-cookie-banner {
		position: fixed;
		bottom: 0;
		left: 0;
		right: 0;
		z-index: 99999;
		background: #1a1610;
		border-top: 1px solid rgba(146,116,58,0.25);
		padding: 20px 40px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 24px;
		font-family: 'Jost', 'Just Sans', sans-serif;
		font-size: 13px;
		color: rgba(250,248,244,0.7);
		line-height: 1.5;
		transform: translateY(100%);
		transition: transform 0.4s ease;
	}
	#natrul-cookie-banner.is-visible {
		transform: translateY(0);
	}
	#natrul-cookie-banner a {
		color: #92743a;
		text-decoration: none;
	}
	#natrul-cookie-banner a:hover {
		text-decoration: underline;
	}
	.natrul-cookie-actions {
		display: flex;
		gap: 12px;
		flex-shrink: 0;
	}
	.natrul-cookie-btn {
		font-family: 'Jost', 'Just Sans', sans-serif;
		font-size: 12px;
		letter-spacing: 0.08em;
		text-transform: uppercase;
		padding: 10px 24px;
		border: none;
		cursor: pointer;
		transition: opacity 0.2s ease;
	}
	.natrul-cookie-btn:hover {
		opacity: 0.8;
	}
	.natrul-cookie-btn--accept {
		background: #92743a;
		color: #1a1610;
	}
	.natrul-cookie-btn--decline {
		background: transparent;
		color: rgba(250,248,244,0.5);
		border: 1px solid rgba(250,248,244,0.2);
	}
	@media (max-width: 640px) {
		#natrul-cookie-banner {
			flex-direction: column;
			align-items: flex-start;
			padding: 20px 24px;
		}
		.natrul-cookie-actions {
			width: 100%;
		}
		.natrul-cookie-btn {
			flex: 1;
			text-align: center;
		}
	}
	</style>
	<?php
}, 99 );

add_action( 'wp_footer', function (): void {
	?>
	<div id="natrul-cookie-banner" role="dialog" aria-label="Cookie consent">
		<p>We use analytics cookies to understand how visitors use this site. See our <a href="/privacy-policy/">Privacy Policy</a>.</p>
		<div class="natrul-cookie-actions">
			<button class="natrul-cookie-btn natrul-cookie-btn--decline" id="natrul-cookie-decline">Decline</button>
			<button class="natrul-cookie-btn natrul-cookie-btn--accept" id="natrul-cookie-accept">Accept</button>
		</div>
	</div>
	<script>
	(function(){
		var CONSENT_KEY = 'natrul_cookie_consent';
		var banner = document.getElementById('natrul-cookie-banner');

		function getConsent() {
			try { return localStorage.getItem(CONSENT_KEY); } catch(e) { return null; }
		}
		function setConsent(val) {
			try { localStorage.setItem(CONSENT_KEY, val); } catch(e) {}
		}
		function hideBanner() {
			banner.style.transition = 'transform 0.3s ease';
			banner.style.transform = 'translateY(100%)';
			setTimeout(function(){ banner.style.display = 'none'; }, 350);
		}
		function enableAnalytics() {
			if (typeof window.gtag === 'function') {
				window.gtag('consent', 'update', {
					analytics_storage: 'granted'
				});
			}
		}
		function disableAnalytics() {
			if (typeof window.gtag === 'function') {
				window.gtag('consent', 'update', {
					analytics_storage: 'denied'
				});
			}
		}

		// Set default denied state before Site Kit fires
		window.dataLayer = window.dataLayer || [];
		function gtag(){ dataLayer.push(arguments); }
		if (!getConsent()) {
			gtag('consent', 'default', {
				analytics_storage: 'denied'
			});
		}

		// Show banner if no decision yet
		if (!getConsent()) {
			setTimeout(function(){
				banner.classList.add('is-visible');
			}, 800);
		} else if (getConsent() === 'accepted') {
			enableAnalytics();
		}

		document.getElementById('natrul-cookie-accept').addEventListener('click', function(){
			setConsent('accepted');
			enableAnalytics();
			hideBanner();
		});

		document.getElementById('natrul-cookie-decline').addEventListener('click', function(){
			setConsent('declined');
			disableAnalytics();
			hideBanner();
		});
	})();
	</script>
	<?php
}, 99 );

add_action( 'wp_head', 'natrul_contract_steven_scale_css', 3000 );
function natrul_contract_steven_scale_css(): void {
	?>
	<style id="natrul-contract-steven-scale-css">
	body.natrul-niche-contract .natrul-niche__steven {
		min-height: 0 !important;
		grid-template-columns: 42% 58% !important;
		align-items: start !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-image {
		height: clamp(340px, 30vw, 440px) !important;
		min-height: 0 !important;
		align-self: start !important;
		margin-top: clamp(2.4rem, 3.7vw, 3.8rem) !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-image img {
		object-position: center top !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-text {
		padding: clamp(2.4rem, 3.7vw, 3.8rem) clamp(1.8rem, 4.2vw, 4rem) !important;
		gap: .82rem !important;
		justify-content: center !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-heading {
		font-size: clamp(2.2rem, 3.4vw, 3.45rem) !important;
		line-height: 1.08 !important;
		margin: 0 !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-projects {
		gap: .22rem !important;
		margin: .35rem 0 .7rem !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-projects span {
		font-size: clamp(1.05rem, 1.35vw, 1.24rem) !important;
		line-height: 1.45 !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-body {
		font-size: clamp(1.08rem, 1.28vw, 1.24rem) !important;
		line-height: 1.85 !important;
		margin: .7rem 0 0 !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-quote {
		margin-top: .9rem !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-quote p {
		font-size: clamp(1.1rem, 1.45vw, 1.42rem) !important;
		line-height: 1.35 !important;
		margin-bottom: .7rem !important;
	}

	body.natrul-niche-contract .natrul-niche__steven-quote cite {
		font-size: .9rem !important;
	}

	@media (max-width: 800px) {
		body.natrul-niche-contract .natrul-niche__steven {
			grid-template-columns: 1fr !important;
		}

		body.natrul-niche-contract .natrul-niche__steven-image {
			height: clamp(320px, 64vw, 430px) !important;
			min-height: 0 !important;
			margin-top: 0 !important;
			align-self: start !important;
		}
	}
	</style>
	<?php
}


// Mini cart: keep product rows clickable in WooCommerce block drawer.
add_action( 'wp_footer', function (): void {
	if ( is_admin() ) { return; }
	?>
	<style id="natrul-mini-cart-clickable-fix">
		.wc-block-mini-cart__drawer a.wc-block-components-product-name,
		.wc-block-mini-cart__drawer .wc-block-cart-item__image a,
		.wc-block-mini-cart__drawer .wc-block-components-product-metadata a {
			pointer-events: auto !important;
			cursor: pointer !important;
		}
	</style>
	<script id="natrul-mini-cart-clickable-fix-js">
	(function(){
		function fixMiniCartLinks(){
			document.querySelectorAll('.wc-block-mini-cart__drawer .wc-block-cart-item__wrap').forEach(function(row){
				var link = row.querySelector('a[href*="/product/"]') || row.querySelector('a[href*="/shop/"]');
				var name = row.querySelector('.wc-block-components-product-name');
				if (link && name && name.tagName.toLowerCase() !== 'a') {
					var a = document.createElement('a');
					a.href = link.href;
					a.className = name.className;
					a.innerHTML = name.innerHTML;
					name.replaceWith(a);
				}
			});
		}
		document.addEventListener('DOMContentLoaded', fixMiniCartLinks);
		new MutationObserver(fixMiniCartLinks).observe(document.body, {childList:true, subtree:true});
	})();
	</script>
	<?php
}, 80 );

require_once get_template_directory() . '/inc/cart-premium-fixes.php';
