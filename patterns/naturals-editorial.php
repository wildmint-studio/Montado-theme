<?php
/**
 * Pattern: Naturals Editorial
 * Full-bleed collection showcase — design led, no benefits.
 * @package natrul
 */
$img = '';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$img = natrul_get_section_setting( 'naturals_editorial', 'image', '' );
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
$collection = natrul_option( 'natrul_text_naturals_collection', 'Naturals collection' );
$headline   = natrul_option( 'natrul_text_naturals_headline', 'Grain drawn by the material.' );
$body       = natrul_option( 'natrul_text_naturals_body', 'Naturals is the restrained side of the collection: pale wash, smoked tone, raw grain, linear texture. Surfaces for rooms that want material character without visual noise.' );
$link_text  = natrul_option( 'natrul_text_naturals_link', 'Explore Naturals' );
?>

<style>
.natrul-editorial {
	position: relative;
	width: 100vw;
	max-width: 100vw;
	left: 50%;
	transform: translateX(-50%);
	display: grid;
	grid-template-columns: 1fr 1fr;
	min-height: 80vh;
}
.natrul-editorial__image {
	position: relative;
	overflow: hidden;
	min-height: 60vw;
}
.natrul-editorial__image img {
	position: absolute;
	inset: 0;
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}
.natrul-editorial__copy {
	display: flex;
	flex-direction: column;
	justify-content: center;
	padding: clamp(3rem, 6vw, 6rem) clamp(2rem, 5vw, 5rem);
	background: var(--wp--preset--color--surface);
}
.natrul-editorial__collection {
	font-family: var(--wp--preset--font-family--sans);
	font-size: var(--wp--preset--font-size--micro);
	font-weight: 400;
	letter-spacing: 0.22em;
	text-transform: uppercase;
	color: var(--wp--preset--color--ink-muted);
	margin: 0 0 1.6rem;
}
.natrul-editorial__headline {
	font-family: var(--wp--preset--font-family--serif);
	font-size: var(--natrul-type-fact-title, clamp(2rem, 4vw, 3rem));
	font-weight: 300;
	line-height: 1;
	letter-spacing: 0;
	color: var(--wp--preset--color--ink);
	margin: 0;
}
.natrul-editorial__headline em {
	color: var(--wp--preset--color--amber);
	font-style: italic;
}
.natrul-editorial__body {
	font-family: var(--wp--preset--font-family--sans);
	font-size: var(--wp--preset--font-size--body);
	font-weight: 300;
	line-height: 1.8;
	color: var(--wp--preset--color--ink-muted);
	margin: 0 0 1.5rem;
	max-width: 38ch;
}
.natrul-editorial__moq {
	font-family: var(--wp--preset--font-family--sans);
	font-size: 11px;
	font-weight: 400;
	letter-spacing: 0.12em;
	text-transform: uppercase;
	color: var(--wp--preset--color--ink-muted);
	margin: 0 0 2.5rem;
	opacity: 0.7;
}
.natrul-editorial__rule {
	width: 36px;
	height: 1px;
	background: var(--wp--preset--color--amber);
	margin: 2rem 0 2.25rem;
}
.natrul-editorial__link {
	font-family: var(--wp--preset--font-family--sans);
	font-size: var(--wp--preset--font-size--micro);
	font-weight: 500;
	letter-spacing: 0.15em;
	text-transform: uppercase;
	color: var(--wp--preset--color--ink);
	text-decoration: none;
	display: inline-flex;
	align-items: center;
	gap: 0.6rem;
}
.natrul-editorial__link::after {
	content: '';
	display: block;
	width: 24px;
	height: 1px;
	background: currentColor;
	transition: width 0.3s ease;
}
.natrul-editorial__link:hover::after { width: 40px; }
@media (max-width: 768px) {
	.natrul-editorial { grid-template-columns: 1fr; }
	.natrul-editorial__image { min-height: 70vw; }
	.natrul-editorial--reverse .natrul-editorial__image { order: -1; }
	.natrul-editorial__headline { font-size: clamp(2.1rem, 11vw, 3.2rem); }
}
</style>

<article class="natrul-editorial" aria-label="Naturals Collection">
	<div class="natrul-editorial__image">
		<img src="<?php echo esc_url( $img ); ?>" alt="Naturals cork flooring — organic grain and texture" loading="lazy" decoding="async" width="<?php echo esc_attr( (string) $img_width ); ?>" height="<?php echo esc_attr( (string) $img_height ); ?>">
	</div>
	<div class="natrul-editorial__copy" data-animate="fade-up">
		<p class="natrul-editorial__collection"><?php echo esc_html( $collection ); ?></p>
		<h2 class="natrul-editorial__headline"><?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $headline, 2 ) : esc_html( $headline ) ); ?></h2>
		<div class="natrul-editorial__rule" aria-hidden="true"></div>
		<p class="natrul-editorial__body"><?php echo esc_html( $body ); ?></p>
		<a href="<?php echo esc_url( home_url( '/product-category/naturals/' ) ); ?>" class="natrul-editorial__link">
			<?php echo esc_html( $link_text ); ?>
		</a>
	</div>
</article>

