<?php
/**
 * Pattern: Home Intro — text interlude between hero and floors/walls split.
 *
 * @package natrul
 */
$eyebrow = natrul_option( 'natrul_home_intro_eyebrow', 'Cork by Granorte' );
$heading = natrul_option( 'natrul_home_intro_heading', 'Designed to live with. Built to last.' );
$body    = natrul_option( 'natrul_home_intro_body', 'Montado brings you cork floors and walls crafted by Granorte in Portugal — a material harvested without felling a single tree, warm underfoot, naturally quiet, and made for everyday life.' );
?>
<style>
.montado-intro{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);background:var(--wp--preset--color--surface);padding:clamp(3.5rem,7vw,5.5rem) clamp(1.5rem,8vw,6rem);text-align:center;}
.montado-intro__eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.22em;text-transform:uppercase;color:var(--wp--preset--color--amber);margin:0 0 1.25rem;display:block;}
.montado-intro__heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2rem,3.8vw,3rem);font-weight:300;line-height:1.15;color:var(--wp--preset--color--ink);margin:0 auto 1.5rem;letter-spacing:-0.01em;max-width:780px;}
.montado-intro__rule{width:36px;height:1px;background:var(--wp--preset--color--amber);margin:0 auto 1.5rem;}
.montado-intro__body{font-family:var(--wp--preset--font-family--sans);font-size:clamp(0.98rem,1.1vw,1.08rem);font-weight:300;line-height:1.85;color:var(--wp--preset--color--ink-muted);margin:0 auto;max-width:620px;}
</style>

<section class="montado-intro" aria-label="<?php esc_attr_e( 'About Montado', 'natrul' ); ?>">
	<span class="montado-intro__eyebrow" data-animate="fade-up"><?php echo esc_html( $eyebrow ); ?></span>
	<h2 class="montado-intro__heading" data-animate="fade-up"><?php echo esc_html( $heading ); ?></h2>
	<div class="montado-intro__rule" aria-hidden="true"></div>
	<p class="montado-intro__body" data-animate="fade-up"><?php echo esc_html( $body ); ?></p>
</section>
