<?php
/**
 * Pattern: Manifesto
 * @package natrul
 */
$eyebrow   = natrul_option( 'natrul_text_manifesto_eyebrow', 'The reveal' );
$statement = natrul_option( 'natrul_text_manifesto_statement', 'This is cork. Not what you expected.' );
$body      = natrul_option( 'natrul_text_manifesto_body', "Harvested from living bark, the cork oak left standing, the forest left whole. What arrives in your home is a floor built for everyday use, with warmth and quiet that come from the material itself.\nBetter materials. Better spaces to live in.\nBecause what surrounds us matters." );
?>

<section class="natrul-manifesto-static" aria-label="Brand belief" style="background:var(--wp--preset--color--surface);padding:var(--natrul-section-padding) var(--natrul-section-padding-inline);text-align:center;position:relative;overflow:hidden;">
	<p class="natrul-manifesto-static__eyebrow natrul-section-eyebrow" style="position:relative;z-index:1;" data-animate="fade-up">
		<?php echo esc_html( $eyebrow ); ?>
	</p>
	<h2 class="natrul-manifesto-static__statement natrul-section-headline" style="position:relative;z-index:1;max-width:980px;margin:0 auto;" data-animate="fade-up">
		<?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $statement, 1 ) : esc_html( $statement ) ); ?>
	</h2>
	<div class="natrul-section-rule natrul-section-rule--center" style="position:relative;z-index:1;" aria-hidden="true"></div>
	<p class="natrul-section-body" style="position:relative;z-index:1;margin:0 auto;max-width:680px;" data-animate="fade-up">
		<?php echo nl2br( esc_html( $body ) ); ?>
	</p>
</section>

