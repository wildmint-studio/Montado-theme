<?php
/**
 * Pattern: Final CTA
 *
 * @package natrul
 */
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$final_cta_img   = natrul_get_section_setting( 'final_cta', 'image', '' );
	$final_cta_video = natrul_get_section_setting( 'final_cta', 'video', '' );
} else {
	$final_cta_img   = '';
	$final_cta_video = '';
}
$tagline = natrul_option( 'natrul_text_final_cta_tagline', 'Start with the sample.' );
?>
<!-- wp:group {"className":"is-style-natrul-dark","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-natrul-dark">


<div class="natrul-final-cta natrul-bleed-viewport" <?php echo $final_cta_img ? 'style="background-image:url(\'' . esc_url( natrul_resolved_image_url( $final_cta_img ) ) . '\');background-size:cover;background-position:center;"' : ''; ?>>
	<?php if ( $final_cta_video ) : ?>
	<video class="natrul-final-cta__video" autoplay muted loop playsinline>
		<source src="<?php echo esc_url( $final_cta_video ); ?>" type="video/mp4">
	</video>
	<?php endif; ?>
	<div class="natrul-final-cta__overlay" aria-hidden="true"></div>
	<h2 class="natrul-final-cta__tagline natrul-section-headline natrul-section-headline--dark"><?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $tagline, 2 ) : esc_html( $tagline ) ); ?></h2>
	<a href="https://natrul.co.uk/order-a-sample/" class="natrul-final-cta__btn"><?php esc_html_e( 'ORDER A SAMPLE', 'natrul' ); ?></a>
</div>


</div>
<!-- /wp:group -->
