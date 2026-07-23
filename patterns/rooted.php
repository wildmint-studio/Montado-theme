<?php
/**
 * Pattern: Rooted in Nature
 * @package natrul
 */
$image   = natrul_get_section_setting( 'rooted', 'image', '' );
$pad     = natrul_get_section_padding( 'rooted' );
$eyebrow = get_option( 'natrul_text_rooted_eyebrow',  'Natural Harvesting' );
$headline = get_option( 'natrul_text_rooted_headline', 'Rooted in Nature.' );
$body    = get_option( 'natrul_text_rooted_body',     'The same forests, the same families, the same trees. An industry built on not destroying what it depends on. That is still rare enough to be worth saying out loud.' );
?>

<style>
.natrul-split--rooted,.natrul-split--sanctuary,.natrul-split--memory{position:relative;width:100vw;max-width:100vw;left:50%;transform:translateX(-50%);overflow:hidden;}
.natrul-split__inner{display:grid;grid-template-columns:1fr 1fr;gap:0;align-items:stretch;}
.natrul-split__copy{padding:clamp(3rem,6vw,5rem) clamp(2rem,6vw,5rem);}
.natrul-split__media img{width:100%;height:100%;object-fit:cover;display:block;}
.natrul-split__media{min-height:clamp(400px,55vw,620px);}
@media(max-width:768px){
.natrul-split__inner{grid-template-columns:1fr!important;}
.natrul-split__media{min-height:300px;}
.natrul-split__copy{padding:2rem 1.5rem;}
.natrul-split--sanctuary .natrul-split__media{order:-1;}
}
</style>
<section class="natrul-split natrul-split--rooted" aria-label="Rooted in Nature" style="background:var(--wp--preset--color--surface);">
<div class="natrul-split__inner">
<?php if ( $image ) : ?>
<div class="natrul-split__media" data-animate="fade-up">
<img src="<?php echo esc_url( $image ); ?>" alt="Cork oak trees in Portugal">
</div>
<?php endif; ?>
<div class="natrul-split__copy" <?php echo $image ? '' : 'style="grid-column:1/-1;max-width:680px;margin:0 auto;text-align:center;"'; ?> data-animate="fade-up">
<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.2em;text-transform:uppercase;color:var(--wp--preset--color--amber,#92743a);margin:0 0 1.25rem;"><?php echo esc_html( $eyebrow ); ?></p>
<h2 style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--h2);font-weight:300;line-height:1.2;letter-spacing:-0.01em;color:var(--wp--preset--color--ink);margin:0 0 1.5rem;"><?php echo esc_html( $headline ); ?></h2>
<p style="font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--body);font-weight:300;line-height:1.8;color:var(--wp--preset--color--ink-muted);margin:0;"><?php echo esc_html( $body ); ?></p>
</div>
</div>
</section>

