<?php
/**
 * Pattern: Home Samples Close
 *
 * @package natrul
 */
$bg_image = natrul_option( 'natrul_home_samples_image', 'https://montado.co.uk/wp-content/uploads/2026/05/Naturals-Champagner.png.webp' );
?>
<style>
.montado-ranges{padding-bottom:clamp(2.5rem,5vw,4rem);}
.montado-samples{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);text-align:center;padding:clamp(5rem,10vw,8rem) clamp(1.5rem,6vw,3rem);background-size:cover;background-position:center;background-attachment:scroll;}
.montado-samples::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(14,11,8,0.55) 0%,rgba(14,11,8,0.70) 100%);z-index:0;}
.montado-samples__inner{position:relative;z-index:1;max-width:620px;margin:0 auto;}
.montado-samples__heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2.2rem,4.5vw,3.4rem);font-weight:300;line-height:1.08;color:var(--wp--preset--color--surface);margin:0 0 1.1rem;letter-spacing:-0.01em;}
.montado-samples__body{font-family:var(--wp--preset--font-family--sans);font-size:clamp(1rem,1.2vw,1.12rem);font-weight:300;line-height:1.8;color:rgba(250,248,244,0.80);margin:0 0 2.25rem;}
.montado-samples .montado-btn{display:inline-block;font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:600;letter-spacing:0.14em;text-transform:uppercase;color:var(--wp--preset--color--ink);background:var(--wp--preset--color--surface);padding:1rem 2.5rem;border-radius:8px;text-decoration:none;transition:background 0.3s ease,color 0.3s ease;}
.montado-samples .montado-btn:hover{background:var(--wp--preset--color--amber);color:var(--wp--preset--color--ink);}
</style>

<section class="montado-samples" aria-label="<?php esc_attr_e( 'Order free samples', 'natrul' ); ?>"<?php echo $bg_image ? ' style="background-image:url(' . esc_url( $bg_image ) . ');"' : ''; ?>>
	<div class="montado-samples__inner">
		<h2 class="montado-samples__heading"><?php echo esc_html( natrul_option( 'natrul_home_samples_heading', 'Start with a sample.' ) ); ?></h2>
		<p class="montado-samples__body"><?php echo esc_html( natrul_option( 'natrul_home_samples_body', 'The best way to understand cork is to see it and feel it. Order free samples of any floor or wall finish and experience the colour, texture and natural character in your own home before deciding.' ) ); ?></p>
		<a class="montado-btn" href="<?php echo esc_url( natrul_option( 'natrul_home_samples_url', '/order-a-sample/' ) ); ?>"><?php echo esc_html( natrul_option( 'natrul_home_samples_button', 'Order free samples' ) ); ?></a>
	</div>
</section>
