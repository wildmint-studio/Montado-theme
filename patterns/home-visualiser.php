<?php
/**
 * Pattern: Home Room Visualiser CTA
 *
 * @package natrul
 * TODO Montado: point the button at the live room-visualiser tool URL when available.
 */
?>
<style>
.montado-visualiser{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);background:var(--wp--preset--color--surface-warm);text-align:center;padding:clamp(4rem,8vw,6.5rem) clamp(1.5rem,6vw,3rem);}
.montado-visualiser__inner{max-width:640px;margin:0 auto;}
.montado-visualiser__eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.22em;text-transform:uppercase;color:var(--wp--preset--color--ink-muted);margin:0 0 1.1rem;display:block;}
.montado-visualiser__heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.9rem,3.6vw,2.8rem);font-weight:300;line-height:1.12;color:var(--wp--preset--color--ink);margin:0 0 1rem;letter-spacing:-0.01em;}
.montado-visualiser__body{font-family:var(--wp--preset--font-family--sans);font-size:clamp(1rem,1.2vw,1.12rem);font-weight:300;line-height:1.8;color:var(--wp--preset--color--ink-muted);margin:0 0 2rem;}
.montado-btn{display:inline-block;font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:600;letter-spacing:0.14em;text-transform:uppercase;color:var(--wp--preset--color--white);background:var(--wp--preset--color--ink);padding:1rem 2.25rem;border-radius:8px;text-decoration:none;transition:background 0.3s ease;}
.montado-btn:hover{background:var(--wp--preset--color--amber);}
</style>

<section class="montado-visualiser" aria-label="<?php esc_attr_e( 'Room visualiser', 'natrul' ); ?>">
	<div class="montado-visualiser__inner">
		<span class="montado-visualiser__eyebrow"><?php echo esc_html( natrul_option( 'natrul_home_vis_eyebrow', 'Room visualiser' ) ); ?></span>
		<h2 class="montado-visualiser__heading"><?php echo esc_html( natrul_option( 'natrul_home_vis_heading', 'See it in your room.' ) ); ?></h2>
		<p class="montado-visualiser__body"><?php echo esc_html( natrul_option( 'natrul_home_vis_body', 'Choose a floor or wall finish, upload a photograph and see how it could look in your own space. A simple way to explore colour, texture and tone before ordering a sample.' ) ); ?></p>
		<a class="montado-btn" href="<?php echo esc_url( natrul_option( 'natrul_home_vis_url', '/visualiser/' ) ); ?>"><?php echo esc_html( natrul_option( 'natrul_home_vis_button', 'Try the visualiser' ) ); ?></a>
	</div>
</section>
