<?php
/**
 * Pattern: A Floor with Memory
 * @package natrul
 */
$image    = natrul_get_section_setting( 'memory', 'image', '' );
$pad      = natrul_get_section_padding( 'memory' );
$eyebrow  = get_option( 'natrul_text_memory_eyebrow',  'Built to Last' );
$headline = get_option( 'natrul_text_memory_headline', 'A Floor with Memory.' );
$body     = get_option( 'natrul_text_memory_body',     'Cork has a natural memory. Its cellular structure compresses underfoot and returns to form, again and again, for decades. A cork floor can last 25 to 30 years without losing what makes it beautiful.' );
?>

<section class="natrul-split natrul-split--memory" aria-label="A Floor with Memory" style="background:var(--wp--preset--color--surface);">
	<div class="natrul-split__inner">
		<?php if ( $image ) : ?>
		<div class="natrul-split__media" data-animate="fade-up">
			<img src="<?php echo esc_url( $image ); ?>" alt="Family living on cork flooring">
		</div>
		<?php endif; ?>
		<div class="natrul-split__copy" <?php echo $image ? '' : 'style="grid-column:1/-1;max-width:680px;margin:0 auto;text-align:center;"'; ?> data-animate="fade-up">
			<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.2em;text-transform:uppercase;color:var(--wp--preset--color--amber,#92743a);margin:0 0 1.25rem;"><?php echo esc_html( $eyebrow ); ?></p>
			<h2 style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--h2);font-weight:300;line-height:1.2;letter-spacing:-0.01em;color:var(--wp--preset--color--ink);margin:0 0 1.5rem;"><?php echo esc_html( $headline ); ?></h2>
			<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--body);font-weight:300;line-height:1.8;color:var(--wp--preset--color--ink-muted);margin:0;"><?php echo esc_html( $body ); ?></p>
		</div>
	</div>
</section>

