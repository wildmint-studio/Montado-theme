<?php
/**
 * Pattern: Home Why Cork — four blocks
 *
 * @package natrul
 */
$blocks = [
	[
		'title' => natrul_option( 'natrul_home_why_b1_title', 'Naturally comfortable' ),
		'body'  => natrul_option( 'natrul_home_why_b1_body', 'Cork has a softness and warmth that sets it apart from harder flooring materials. Comfortable underfoot and pleasant to live with, it brings a quieter feel to everyday spaces.' ),
	],
	[
		'title' => natrul_option( 'natrul_home_why_b2_title', 'Naturally quieter' ),
		'body'  => natrul_option( 'natrul_home_why_b2_body', 'The unique structure of cork helps absorb sound and soften the noise of footsteps, creating a calmer and more comfortable environment.' ),
	],
	[
		'title' => natrul_option( 'natrul_home_why_b3_title', 'Made for everyday life' ),
		'body'  => natrul_option( 'natrul_home_why_b3_body', 'Beautiful does not have to mean delicate. Granorte floors are made for real homes, with durable finishes and warranties suited to everyday use.' ),
	],
	[
		'title' => natrul_option( 'natrul_home_why_b4_title', 'Naturally different' ),
		'body'  => natrul_option( 'natrul_home_why_b4_body', 'Cork is not made to look perfectly uniform. Its natural variation, texture and character are part of what makes every finished floor feel individual.' ),
	],
];
?>
<style>
.montado-why{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);background:var(--wp--preset--color--surface);padding:clamp(4.5rem,9vw,7rem) clamp(1.5rem,6vw,3rem);}
.montado-why__inner{max-width:1200px;margin:0 auto;}
.montado-why__eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.22em;text-transform:uppercase;color:var(--wp--preset--color--amber);margin:0 0 0.75rem;display:block;}
.montado-why__title{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2rem,3.5vw,2.8rem);font-weight:300;color:var(--wp--preset--color--ink);margin:0 0 clamp(2.5rem,5vw,3.5rem);letter-spacing:-0.01em;}
.montado-why__grid{display:grid;grid-template-columns:1fr;gap:clamp(2rem,4vw,3rem);}
.montado-why__block{border-top:1px solid rgba(26,22,16,0.12);padding-top:1.5rem;}
.montado-why__block-title{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.35rem,2vw,1.7rem);font-weight:300;color:var(--wp--preset--color--ink);margin:0 0 0.75rem;}
.montado-why__block-body{font-family:var(--wp--preset--font-family--sans);font-size:clamp(0.95rem,1.05vw,1.02rem);font-weight:300;line-height:1.8;color:var(--wp--preset--color--ink-muted);margin:0;}
.montado-why__cta{margin-top:clamp(2.5rem,5vw,3.5rem);}
.montado-link{display:inline-flex;align-items:center;gap:0.75rem;font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:600;letter-spacing:0.14em;text-transform:uppercase;color:var(--wp--preset--color--ink);text-decoration:none;}
.montado-link::after{content:"";width:34px;height:1px;background:var(--wp--preset--color--amber);transition:width 0.3s var(--wp--custom--motion--ease-out-expo,ease);}
.montado-link:hover::after{width:52px;}
@media(min-width:700px){.montado-why__grid{grid-template-columns:repeat(2,1fr);}}
@media(min-width:1050px){.montado-why__grid{grid-template-columns:repeat(4,1fr);}}
</style>

<section class="montado-why" aria-label="<?php esc_attr_e( 'Why cork', 'natrul' ); ?>">
	<div class="montado-why__inner">
		<span class="montado-why__eyebrow"><?php echo esc_html( natrul_option( 'natrul_home_why_eyebrow', 'The material' ) ); ?></span>
		<h2 class="montado-why__title"><?php echo esc_html( natrul_option( 'natrul_home_why_title', 'Why cork' ) ); ?></h2>
		<div class="montado-why__grid">
			<?php foreach ( $blocks as $block ) : ?>
			<div class="montado-why__block">
				<h3 class="montado-why__block-title"><?php echo esc_html( $block['title'] ); ?></h3>
				<p class="montado-why__block-body"><?php echo esc_html( $block['body'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<div class="montado-why__cta">
			<a class="montado-link" href="<?php echo esc_url( natrul_option( 'natrul_home_why_cta_url', '/why-cork/' ) ); ?>"><?php echo esc_html( natrul_option( 'natrul_home_why_cta', 'Discover why cork' ) ); ?></a>
		</div>
	</div>
</section>
