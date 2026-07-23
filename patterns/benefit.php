<?php
/**
 * Pattern: Founder Benefit
 * @package natrul
 */
$podcast_eyebrow = get_option( 'natrul_text_founder_podcast_eyebrow', 'From the founder' );
$podcast_heading = get_option( 'natrul_text_founder_podcast_heading', 'The Montado Journal' );
$podcast_body    = get_option( 'natrul_text_founder_podcast_body',    'Notes on cork, material and considered interiors. Hidden for launch until Montado has real podcast assets.' );
$founder_headline = get_option( 'natrul_text_founder_headline', 'The material came first.' );
$founder_body     = get_option( 'natrul_text_founder_body',     'After years in flooring, you start to notice the material choices underneath the finished room. Montado was built around a different material. Cork begins as bark, the tree stays standing, and the surface that arrives indoors carries a quieter story from the start. That is why Montado exists.' );
$founder_sig      = get_option( 'natrul_text_founder_sig',      'Steven Myers, Founder · Montado' );
?>
<!-- wp:group {"className":"is-style-natrul-dark","style":{"spacing":{"padding":{"top":"80px","bottom":"80px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-natrul-dark">


<div>

	<div class="natrul-podcast-row">
		<p class="natrul-eyebrow natrul-eyebrow--light"><?php echo esc_html( $podcast_eyebrow ); ?></p>
		<p class="natrul-subsection-heading natrul-subsection-heading--light"><?php echo esc_html( $podcast_heading ); ?></p>
		<p class="natrul-section-body natrul-section-body--muted"><?php echo esc_html( $podcast_body ); ?></p>
		<div class="natrul-podcast-badges">
			<a href="https://podcasts.apple.com/gb/podcast/the-natrul-podcast/id1814542017" target="_blank" rel="noopener noreferrer" class="natrul-podcast-badge">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a10 10 0 0 1 10 10c0 4.6-3.2 8.4-7.5 9.5"/><path d="M12 2C6.5 2 2 6.5 2 12c0 4.6 3.2 8.4 7.5 9.5"/><path d="M12 7a5 5 0 0 1 5 5c0 1.8-1 3.4-2.5 4.3"/><path d="M12 7a5 5 0 0 0-5 5c0 1.8 1 3.4 2.5 4.3"/><circle cx="12" cy="14" r="1.5" fill="rgba(255,255,255,0.7)"/><path d="M12 15.5v5"/></svg>
				<span class="natrul-podcast-badge__label"><?php esc_html_e( 'Apple Podcasts', 'natrul' ); ?></span>
			</a>
			<a href="https://open.spotify.com/show/4FzPeWLbQ3GrEWMRuvjlSE" target="_blank" rel="noopener noreferrer" class="natrul-podcast-badge">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M8 15c2.5-1 5.5-1 8 0"/><path d="M7 12c3-1.5 7-1.5 10 0"/><path d="M6.5 9c3.5-2 8.5-2 11 0"/></svg>
				<span class="natrul-podcast-badge__label"><?php esc_html_e( 'Spotify', 'natrul' ); ?></span>
			</a>
		</div>
	</div>

	<div class="natrul-founder-block">
		<h2 class="natrul-section-heading natrul-section-heading--light natrul-section-heading--center" data-animate="fade-up">
			<?php echo esc_html( $founder_headline ); ?>
		</h2>
		<p class="natrul-section-body natrul-section-body--muted natrul-section-body--constrained" data-animate="fade-up">
			<?php echo esc_html( $founder_body ); ?>
		</p>
		<p class="natrul-founder-sig"><?php echo esc_html( $founder_sig ); ?></p>
	</div>

</div>


</div>
<!-- /wp:group -->
