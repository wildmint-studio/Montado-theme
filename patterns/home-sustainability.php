<?php
/**
 * Pattern: Home Sustainability — editorial split section
 *
 * @package natrul
 */
$sustain_image = natrul_option( 'natrul_home_sustain_image', '' );
$has_image     = ! empty( $sustain_image );

$steps = [
	[
		'n'     => '01',
		'title' => natrul_option( 'natrul_home_sustain_s1_title', 'Grown' ),
		'body'  => natrul_option( 'natrul_home_sustain_s1_body', 'Cork oak trees grow across the montado landscapes of Portugal.' ),
	],
	[
		'n'     => '02',
		'title' => natrul_option( 'natrul_home_sustain_s2_title', 'Harvested by hand' ),
		'body'  => natrul_option( 'natrul_home_sustain_s2_body', 'Skilled harvesters carefully remove the outer bark while the tree remains standing and continues to grow.' ),
	],
	[
		'n'     => '03',
		'title' => natrul_option( 'natrul_home_sustain_s3_title', 'Renewed' ),
		'body'  => natrul_option( 'natrul_home_sustain_s3_body', 'The bark slowly regenerates before the next harvest, beginning the cycle again.' ),
	],
	[
		'n'     => '04',
		'title' => natrul_option( 'natrul_home_sustain_s4_title', 'Made in Portugal' ),
		'body'  => natrul_option( 'natrul_home_sustain_s4_body', 'Granorte transforms the harvested cork into beautifully finished floors and wall surfaces.' ),
	],
];
?>
<style>
.montado-sustain{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);padding:clamp(1.5rem,4vw,3rem) 0;background:transparent;}
.montado-sustain__frame{max-width:1360px;margin:0 auto;display:grid;grid-template-columns:minmax(0,1fr);background:var(--wp--preset--color--surface);overflow:hidden;}
.montado-sustain__frame.has-image{grid-template-columns:minmax(0,1.15fr) minmax(0,0.95fr);min-height:clamp(620px,56vw,740px);}
.montado-sustain__media{position:relative;min-height:320px;background:var(--wp--preset--color--surface-warm);}
.montado-sustain__image{width:100%;height:100%;object-fit:cover;display:block;}
.montado-sustain__panel{background:var(--wp--preset--color--surface);color:var(--wp--preset--color--ink);display:flex;flex-direction:column;justify-content:center;padding:clamp(2.5rem,5vw,5.5rem) clamp(1.5rem,4vw,4.75rem);}
.montado-sustain__eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.22em;text-transform:uppercase;color:var(--wp--preset--color--ink-muted);margin:0 0 1rem;display:block;}
.montado-sustain__heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2.25rem,4vw,4rem);font-weight:300;line-height:0.98;color:var(--wp--preset--color--ink);margin:0;letter-spacing:-0.02em;max-width:9.5ch;}
.montado-sustain__rule{width:52px;height:1px;background:var(--wp--preset--color--amber);margin:clamp(1.4rem,2vw,1.8rem) 0 clamp(1.4rem,2vw,1.8rem);display:block;}
.montado-sustain__intro{font-family:var(--wp--preset--font-family--sans);font-size:clamp(1rem,1.12vw,1.1rem);font-weight:300;line-height:1.85;color:var(--wp--preset--color--ink-muted);margin:0 0 clamp(2rem,3vw,2.75rem);max-width:34ch;}
.montado-sustain__steps{display:grid;grid-template-columns:1fr;gap:1.25rem 1.75rem;margin:0 0 clamp(2rem,3vw,2.75rem);}
.montado-sustain__step{padding-top:1rem;border-top:1px solid rgba(26,22,16,0.12);}
.montado-sustain__step-n{font-family:var(--wp--preset--font-family--sans);font-size:0.74rem;font-weight:500;letter-spacing:0.16em;text-transform:uppercase;color:var(--wp--preset--color--amber);display:block;margin:0 0 0.5rem;line-height:1;}
.montado-sustain__step-title{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.15rem,1.45vw,1.45rem);font-weight:300;color:var(--wp--preset--color--ink);margin:0 0 0.45rem;line-height:1.15;}
.montado-sustain__step-body{font-family:var(--wp--preset--font-family--sans);font-size:0.98rem;font-weight:300;line-height:1.72;color:var(--wp--preset--color--ink-muted);margin:0;max-width:28ch;}
.montado-sustain__cta{margin-top:auto;}
.montado-sustain__cta .montado-link{display:inline-flex;align-items:center;gap:0.8rem;font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:600;letter-spacing:0.14em;text-transform:uppercase;color:var(--wp--preset--color--ink);text-decoration:none;}
.montado-sustain__cta .montado-link::after{content:"";width:34px;height:1px;background:var(--wp--preset--color--amber);transition:width 0.3s var(--wp--custom--motion--ease-out-expo,ease);}
.montado-sustain__cta .montado-link:hover::after{width:52px;}
@media(min-width:700px){.montado-sustain__steps{grid-template-columns:repeat(2,minmax(0,1fr));}}
@media(max-width:1023px){.montado-sustain__frame.has-image{grid-template-columns:1fr;min-height:auto;}.montado-sustain__media{min-height:420px;}.montado-sustain__panel{padding:clamp(2rem,6vw,3rem) clamp(1.25rem,5vw,2rem);}.montado-sustain__heading{max-width:11ch;}.montado-sustain__intro{max-width:unset;}.montado-sustain__step-body{max-width:unset;}}
@media(max-width:699px){.montado-sustain{padding:1rem 0;}.montado-sustain__media{min-height:300px;}.montado-sustain__heading{font-size:clamp(2rem,11vw,3rem);}.montado-sustain__steps{grid-template-columns:1fr;gap:1rem;}}
</style>

<section class="montado-sustain" aria-label="<?php esc_attr_e( 'How cork is harvested', 'natrul' ); ?>">
	<div class="montado-sustain__frame <?php echo $has_image ? 'has-image' : 'no-image'; ?>">
		<?php if ( $has_image ) : ?>
			<div class="montado-sustain__media">
				<img class="montado-sustain__image" src="<?php echo esc_url( $sustain_image ); ?>" alt="" loading="lazy">
			</div>
		<?php endif; ?>

		<div class="montado-sustain__panel">
			<span class="montado-sustain__eyebrow"><?php echo esc_html( natrul_option( 'natrul_home_sustain_eyebrow', 'Sustainability' ) ); ?></span>
			<h2 class="montado-sustain__heading"><?php echo esc_html( natrul_option( 'natrul_home_sustain_heading', 'Harvested from bark, not felled trees.' ) ); ?></h2>
			<span class="montado-sustain__rule" aria-hidden="true"></span>
			<p class="montado-sustain__intro"><?php echo esc_html( natrul_option( 'natrul_home_sustain_intro', 'Cork comes from the bark of the cork oak tree. Once mature, the bark can be carefully harvested by hand without cutting the tree down. It then grows back naturally, ready to be harvested again around nine years later. It is a remarkable material built around renewal.' ) ); ?></p>

			<div class="montado-sustain__steps">
				<?php foreach ( $steps as $step ) : ?>
					<div class="montado-sustain__step">
						<span class="montado-sustain__step-n"><?php echo esc_html( $step['n'] ); ?></span>
						<h3 class="montado-sustain__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="montado-sustain__step-body"><?php echo esc_html( $step['body'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="montado-sustain__cta">
				<a class="montado-link" href="<?php echo esc_url( natrul_option( 'natrul_home_sustain_cta_url', '/our-company/' ) ); ?>"><?php echo esc_html( natrul_option( 'natrul_home_sustain_cta', 'Discover the story of cork' ) ); ?></a>
			</div>
		</div>
	</div>
</section>
