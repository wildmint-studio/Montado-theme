<?php
/**
 * Pattern: Recolour Editorial
 * Full-bleed collection showcase — design led, no benefits.
 * Image right, copy left (reversed from Naturals).
 * @package natrul
 */
$img = '';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$img = natrul_get_section_setting( 'recolour_editorial', 'image', '' );
}
if ( $img && function_exists( 'natrul_resolved_image_url' ) ) {
	$img = natrul_resolved_image_url( $img );
}
$fallback = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
if ( ! $img ) { $img = $fallback; }
$img_attachment_id = attachment_url_to_postid( $img );
$img_dims = $img_attachment_id ? wp_get_attachment_image_src( $img_attachment_id, '1536x1536' ) : false;
$img_width = is_array( $img_dims ) && ! empty( $img_dims[1] ) ? (int) $img_dims[1] : 1200;
$img_height = is_array( $img_dims ) && ! empty( $img_dims[2] ) ? (int) $img_dims[2] : 900;
$collection = natrul_option( 'natrul_text_recolour_collection', 'Recolour collection' );
$headline   = natrul_option( 'natrul_text_recolour_headline', 'Colour inside the grain.' );
$body       = natrul_option( 'natrul_text_recolour_body', 'Recolour expands cork into a richer palette of pearl, ash, clay, forest and graphite. Each shade transforms the mood of a room while preserving the warmth and texture that make cork unique.' );
$link_text  = natrul_option( 'natrul_text_recolour_link', 'Explore Recolour' );
$bg_color   = natrul_option( 'natrul_recolour_background', 'var(--wp--preset--color--surface-warm)' );
?>

<style>
.natrul-editorial__moq {
	display: none;
	font-family: var(--wp--preset--font-family--sans);
	font-size: 14px;
	font-weight: 300;
	letter-spacing: 0;
	line-height: 1.7;
	color: var(--wp--preset--color--ink-muted);
	margin: 0 0 2.5rem;
	opacity: 0.68;
	max-width: 34rem;
}
.natrul-editorial__moq-title {
	display: block;
	font-size: 10px;
	font-weight: 400;
	letter-spacing: 0.14em;
	line-height: 1.4;
	text-transform: uppercase;
	color: var(--wp--preset--color--ink);
	opacity: 0.45;
	margin: 0 0 0.45rem;
}
.natrul-editorial__moq-text {
	display: block;
}
</style>
<?php
// Recolour is contract-only — the domestic category archive is empty, so this
// routes to the contract-only shop instead.
$recolour_url = home_url( '/contract/shop/' );
?>
<article class="natrul-editorial natrul-editorial--reverse" aria-label="Recolour Collection" style="background:<?php echo esc_attr( $bg_color ); ?>;">
	<div class="natrul-editorial__copy" data-animate="fade-up" style="background:<?php echo esc_attr( $bg_color ); ?>;">
		<p class="natrul-editorial__collection"><?php echo esc_html( $collection ); ?></p>
		<h2 class="natrul-editorial__headline"><?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $headline, 2 ) : esc_html( $headline ) ); ?></h2>
		<div class="natrul-editorial__rule" aria-hidden="true"></div>
		<p class="natrul-editorial__body"><?php echo esc_html( $body ); ?></p>
		<p class="natrul-editorial__moq"><span class="natrul-editorial__moq-title">Crafted to your specification</span><span class="natrul-editorial__moq-text">Produced to order in Portugal with a minimum order of 30 m².</span></p>
		<a href="<?php echo esc_url( $recolour_url ); ?>" class="natrul-editorial__link">
			<?php echo esc_html( $link_text ); ?>
		</a>
	</div>
	<div class="natrul-editorial__image">
		<img src="<?php echo esc_url( $img ); ?>" alt="Recolour cork flooring — coloured cork veneer" loading="lazy" decoding="async" width="<?php echo esc_attr( (string) $img_width ); ?>" height="<?php echo esc_attr( (string) $img_height ); ?>">
	</div>
</article>
