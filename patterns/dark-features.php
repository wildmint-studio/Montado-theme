<?php
/**
 * Pattern: Dark Features Section
 *
 * @package natrul
 */
$stat = natrul_option( 'natrul_text_dark_features_stat', 'Built for use, not landfill.' );
$features = [
	[
		'title' => natrul_option( 'natrul_text_dark_features_h1', 'Durability' ),
		'body'  => natrul_option( 'natrul_text_dark_features_b1', 'A sealed wear layer protects the cork surface for daily life: movement, furniture, shoes, spills, and repeat cleaning.' ),
		'icon'  => 'surface',
	],
	[
		'title' => natrul_option( 'natrul_text_dark_features_h2', 'Renewable material' ),
		'body'  => natrul_option( 'natrul_text_dark_features_b2', 'Cork bark is harvested without felling the cork oak, and grows back over around nine years. Finished product content varies by range.' ),
		'icon'  => 'cycle',
	],
];
?>
<!-- wp:group {"className":"is-style-natrul-dark natrul-dark-features-section","style":{"spacing":{"padding":{"top":"var(--natrul-section-padding)","bottom":"80px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-natrul-dark natrul-dark-features-section">


<div class="natrul-dark-features">

	<div class="natrul-dark-features__stat-block" data-animate="fade-up">
		<span class="natrul-dark-features__watermark" aria-hidden="true">30</span>
		<h2 class="natrul-dark-features__stat-text natrul-section-headline natrul-section-headline--dark"><?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $stat, 2 ) : esc_html( $stat ) ); ?></h2>
	</div>

	<div class="natrul-icon-list">
		<?php foreach ( $features as $feature ) : ?>
		<div class="natrul-icon-item natrul-icon-item--dark">
			<div class="natrul-icon-item__icon">
				<?php if ( 'cycle' === $feature['icon'] ) : ?>
				<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<circle cx="24" cy="24" r="13" stroke="rgba(255,255,255,0.18)" stroke-width="1.1"/>
					<path d="M33 16 C37 22 36 30 30 34 C25 38 17 37 13 31" stroke="rgba(255,255,255,0.62)" stroke-width="1.35" stroke-linecap="round"/>
					<path d="M13 31 L13 25 M13 31 L19 31" stroke="rgba(146,116,58,0.9)" stroke-width="1.35" stroke-linecap="round"/>
					<path d="M15 32 C19 24 25 19 34 17" stroke="rgba(146,116,58,0.38)" stroke-width="1" stroke-linecap="round"/>
				</svg>
				<?php else : ?>
				<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<rect x="13" y="15" width="22" height="18" rx="1.5" stroke="rgba(255,255,255,0.58)" stroke-width="1.25"/>
					<rect x="17" y="11" width="22" height="18" rx="1.5" stroke="rgba(255,255,255,0.18)" stroke-width="1.1"/>
					<path d="M17 21 H35" stroke="rgba(146,116,58,0.85)" stroke-width="1.15" stroke-linecap="round"/>
					<path d="M17 27 H31" stroke="rgba(255,255,255,0.28)" stroke-width="1.05" stroke-linecap="round"/>
				</svg>
				<?php endif; ?>
			</div>
			<div class="natrul-icon-item__text">
				<h3><?php echo esc_html( $feature['title'] ); ?></h3>
				<p><?php echo esc_html( $feature['body'] ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
</div>


</div>
<!-- /wp:group -->
