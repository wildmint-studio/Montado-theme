<?php
/**
 * Pattern: Cork Flooring Feeling Panel
 *
 * @package natrul
 */
$fallback_img = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$default_img = natrul_get_section_setting( 'hero', 'image', $fallback_img );
	$image       = natrul_get_section_setting( 'sanctuary', 'image', $default_img );
} else {
	$image = $fallback_img;
}
$image = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $image ) : $image;

$eyebrow  = natrul_option( 'natrul_text_sanctuary_eyebrow', 'Cork flooring' );
$headline = natrul_option( 'natrul_text_sanctuary_headline', 'A naturally better surface.' );
$body     = natrul_option( 'natrul_text_sanctuary_body', 'Cork gives you the warmth and tactility of a natural material, with a lower-impact story behind the surface.' );

$facts = [
	[
		'label' => natrul_option( 'natrul_text_sanctuary_fact_1_label', 'Natural cork' ),
		'body'  => natrul_option( 'natrul_text_sanctuary_fact_1_body', 'Made from cork bark by Granorte' ),
	],
	[
		'label' => natrul_option( 'natrul_text_sanctuary_fact_2_label', 'Clear by range' ),
		'body'  => natrul_option( 'natrul_text_sanctuary_fact_2_body', 'Emissions and certifications shown per product' ),
	],
	[
		'label' => natrul_option( 'natrul_text_sanctuary_fact_3_label', 'Low impact harvest' ),
		'body'  => natrul_option( 'natrul_text_sanctuary_fact_3_body', 'Bark peeled every 9 years, tree lives' ),
	],
];
?>

<style>
.natrul-feeling-panel{position:relative;width:100vw;max-width:100vw;left:50%;transform:translateX(-50%);min-height:78vh;background-size:cover;background-position:center;display:flex;flex-direction:column;justify-content:flex-end;overflow:hidden;color:#f7f2ea;}
.natrul-feeling-panel::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(9,8,6,.86) 0%,rgba(9,8,6,.62) 46%,rgba(9,8,6,.34) 100%);}
.natrul-feeling-panel::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(9,8,6,.16) 0%,rgba(9,8,6,.42) 100%);}
.natrul-feeling-panel__copy{position:relative;z-index:1;width:min(760px,calc(100% - 3rem));padding:clamp(6rem,14vh,10rem) clamp(1.5rem,5vw,6rem) clamp(4rem,8vh,6rem);}
.natrul-feeling-panel__eyebrow,.natrul-feeling-panel__cell-label{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:.22em;text-transform:uppercase;color:rgba(250,248,244,.55);margin:0;}
.natrul-feeling-panel__headline{font-family:var(--wp--preset--font-family--serif);font-size:var(--natrul-type-fact-title,clamp(2rem,4vw,3rem));font-weight:300;line-height:1;letter-spacing:0;color:#faf8f4;margin:1.6rem 0 0;}
.natrul-feeling-panel__headline em{font-style:italic;color:var(--wp--preset--color--amber,#92743a);}
.natrul-feeling-panel__rule{width:36px;height:1px;background:var(--wp--preset--color--amber,#92743a);margin:2rem 0 2.25rem;}
.natrul-feeling-panel__body{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--body);font-weight:300;line-height:1.8;color:rgba(247,242,234,.72);margin:0;max-width:60ch;}
.natrul-feeling-panel__grid{position:relative;z-index:1;display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid rgba(255,255,255,.18);}
.natrul-feeling-panel__cell{min-height:184px;padding:clamp(2rem,3.5vw,3rem);border-right:1px solid rgba(255,255,255,.16);background:rgba(9,8,6,.28);}
.natrul-feeling-panel__cell:last-child{border-right:0;}
.natrul-feeling-panel__cell-body{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.15rem,1.7vw,1.55rem);font-weight:600;line-height:1.32;color:#fff;margin:1.1rem 0 0;max-width:31ch;}
@media(max-width:800px){.natrul-feeling-panel{min-height:auto;}.natrul-feeling-panel__copy{padding:7rem 1.5rem 4rem;width:auto;}.natrul-feeling-panel__grid{grid-template-columns:1fr;}.natrul-feeling-panel__cell{min-height:0;border-right:0;border-bottom:1px solid rgba(255,255,255,.16);}.natrul-feeling-panel__cell:last-child{border-bottom:0;}}
</style>

<section class="natrul-feeling-panel" aria-label="<?php esc_attr_e( 'Cork flooring underfoot', 'natrul' ); ?>" style="background-image:url('<?php echo esc_url( $image ); ?>');">
	<div class="natrul-feeling-panel__copy" data-animate="fade-up">
		<p class="natrul-feeling-panel__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="natrul-feeling-panel__headline"><?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $headline, 1 ) : esc_html( $headline ) ); ?></h2>
		<div class="natrul-feeling-panel__rule" aria-hidden="true"></div>
		<p class="natrul-feeling-panel__body"><?php echo esc_html( $body ); ?></p>
	</div>
	<div class="natrul-feeling-panel__grid" data-animate="fade-up">
		<?php foreach ( $facts as $fact ) : ?>
		<div class="natrul-feeling-panel__cell">
			<p class="natrul-feeling-panel__cell-label"><?php echo esc_html( $fact['label'] ); ?></p>
			<p class="natrul-feeling-panel__cell-body"><?php echo esc_html( $fact['body'] ); ?></p>
		</div>
		<?php endforeach; ?>
	</div>
</section>

