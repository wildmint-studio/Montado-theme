<?php
/**
 * Pattern: Warmth — Static Full-Bleed Banner
 * @package natrul
 */
$warmth_img = '';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$warmth_img = natrul_get_section_setting( 'warmth_static', 'image', '' );
	if ( ! $warmth_img ) { $warmth_img = natrul_get_section_setting( 'warmth', 'image', '' ); }
}
if ( $warmth_img && function_exists( 'natrul_resolved_image_url' ) ) {
	$warmth_img = natrul_resolved_image_url( $warmth_img );
}
$bg_style = $warmth_img ? "background-image:url('" . esc_url( $warmth_img ) . "');background-size:cover;background-position:center 35%;" : 'background-color:#1a1610;';

$eyebrow  = get_option( 'natrul_text_warmth_eyebrow',  'Cork Flooring' );
$headline = get_option( 'natrul_text_warmth_headline', 'When the day ends, the warmth stays.' );
$body     = get_option( 'natrul_text_warmth_body',     'Cork naturally insulates, warming to body temperature. No cold floors at 6am. No overheated summers. A surface that stays constant while everything else changes.' );
?>

<section class="natrul-warmth-static" aria-label="<?php esc_attr_e( 'Warmth', 'natrul' ); ?>" style="position:relative;width:100vw;max-width:100vw;left:50%;transform:translateX(-50%);min-height:85vh;display:flex;flex-direction:column;justify-content:flex-end;<?php echo $bg_style; ?>overflow:hidden;">
	<div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(10,8,5,0.25) 0%,rgba(10,8,5,0.50) 50%,rgba(10,8,5,0.82) 100%);pointer-events:none;" aria-hidden="true"></div>
	<div style="position:relative;z-index:1;padding:clamp(3rem,6vw,5rem) clamp(1.5rem,6vw,4rem) 0;max-width:1200px;">
		<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.2em;text-transform:uppercase;color:var(--natrul-amber,#92743a);margin:0 0 1.5rem;" data-animate="fade-up">
			<?php echo esc_html( $eyebrow ); ?>
		</p>
		<h2 style="font-family:var(--wp--preset--font-family--serif);font-size:clamp(2.4rem,5.5vw,4.5rem);font-weight:300;line-height:1.1;letter-spacing:-0.02em;color:#ffffff;margin:0 0 1.75rem;max-width:720px;" data-animate="fade-up">
			<?php echo esc_html( $headline ); ?>
		</h2>
		<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--body);font-weight:300;line-height:1.75;color:rgba(255,255,255,0.75);margin:0;max-width:560px;" data-animate="fade-up">
			<?php echo esc_html( $body ); ?>
		</p>
	</div>
	<div style="position:relative;z-index:1;display:grid;grid-template-columns:repeat(3,1fr);width:100%;border-top:1px solid rgba(255,255,255,0.15);margin-top:clamp(2.5rem,5vw,4rem);" data-animate="fade-up">
		<div style="padding:clamp(1.25rem,2.5vw,1.75rem) clamp(1.5rem,4vw,2.5rem);border-right:1px solid rgba(255,255,255,0.12);">
			<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.18em;text-transform:uppercase;color:var(--natrul-amber,#92743a);margin:0 0 0.6rem;"><?php esc_html_e( 'Temperature', 'natrul' ); ?></p>
			<p style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--lead);font-weight:300;color:#ffffff;margin:0;line-height:1.4;"><?php esc_html_e( 'Warm underfoot. Cool in summer. No energy required.', 'natrul' ); ?></p>
		</div>
		<div style="padding:clamp(1.25rem,2.5vw,1.75rem) clamp(1.5rem,4vw,2.5rem);border-right:1px solid rgba(255,255,255,0.12);">
			<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.18em;text-transform:uppercase;color:var(--natrul-amber,#92743a);margin:0 0 0.6rem;"><?php esc_html_e( 'Comfort', 'natrul' ); ?></p>
			<p style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--lead);font-weight:300;color:#ffffff;margin:0;line-height:1.4;"><?php esc_html_e( 'Around 40 million air cells per cm³. Gentle on every joint.', 'natrul' ); ?></p>
		</div>
		<div style="padding:clamp(1.25rem,2.5vw,1.75rem) clamp(1.5rem,4vw,2.5rem);">
			<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.18em;text-transform:uppercase;color:var(--natrul-amber,#92743a);margin:0 0 0.6rem;"><?php esc_html_e( 'Quiet', 'natrul' ); ?></p>
			<p style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--lead);font-weight:300;color:#ffffff;margin:0;line-height:1.4;"><?php esc_html_e( 'Up to 19dB on Naturals floating. Softer underfoot.', 'natrul' ); ?></p>
		</div>
	</div>
</section>

