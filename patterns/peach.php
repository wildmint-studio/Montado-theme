<?php
/**
 * Pattern: Peach Properties
 * Section 8 — peach background, diagonal rays, 3 property icon rows
 *
 * @package natrul
 */
$fallback_img = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$default_img = natrul_get_section_setting( 'hero', 'image', $fallback_img );
	$natrul_peach_bg = natrul_get_section_setting( 'peach', 'image', $default_img );
} else {
	$natrul_peach_bg = get_option( 'natrul_hero_image_url', $fallback_img );
}
$natrul_peach_bg = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $natrul_peach_bg ) : $natrul_peach_bg;
?>
<!-- wp:group {"className":"is-style-natrul-peach","style":{"spacing":{"padding":{"top":"80px","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-natrul-peach">





	<div class="natrul-icon-list" style="position:relative;z-index:1;padding-left:var(--natrul-gutter,clamp(1.5rem,5vw,3rem));padding-right:var(--natrul-gutter,clamp(1.5rem,5vw,3rem));padding-top:clamp(2rem,4vw,3rem);">

		<div class="natrul-icon-item natrul-icon-item--peach">
			<div class="natrul-icon-item__icon">
				<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<path d="M24 6 L24 6 C24 6 16 10 16 20 C16 28 20 32 24 34 C28 32 32 28 32 20 C32 10 24 6 24 6Z" stroke="#1a1610" stroke-width="1.5" fill="none"/>
					<path d="M24 34 L24 42" stroke="#1a1610" stroke-width="1.5" stroke-linecap="round"/>
					<path d="M18 40 L30 40" stroke="#1a1610" stroke-width="1.5" stroke-linecap="round"/>
					<circle cx="24" cy="22" r="3" stroke="#1a1610" stroke-width="1.2" fill="none"/>
				</svg>
			</div>
			<div class="natrul-icon-item__text">
				<h3><?php esc_html_e( 'Naturally water-resistant', 'natrul' ); ?></h3>
				<p><?php esc_html_e( 'Cork contains suberin, a waxy compound that repels moisture and resists mould from inside out. Suitable for kitchens and resilient to everyday spills.', 'natrul' ); ?></p>
			</div>
		</div>

		<div class="natrul-icon-item natrul-icon-item--peach">
			<div class="natrul-icon-item__icon">
				<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<rect x="8" y="30" width="32" height="4" rx="2" stroke="#1a1610" stroke-width="1.5" fill="none"/>
					<rect x="12" y="22" width="24" height="8" rx="1" stroke="#1a1610" stroke-width="1.2" fill="none"/>
					<path d="M20 22 L20 30" stroke="#1a1610" stroke-width="1" stroke-linecap="round"/>
					<path d="M28 22 L28 30" stroke="#1a1610" stroke-width="1" stroke-linecap="round"/>
					<path d="M16 14 C16 14 20 10 24 12 C28 10 32 14 32 14" stroke="#1a1610" stroke-width="1.2" stroke-linecap="round" fill="none"/>
					<path d="M12 40 L36 40" stroke="#1a1610" stroke-width="1.5" stroke-linecap="round"/>
				</svg>
			</div>
			<div class="natrul-icon-item__text">
				<h3><?php esc_html_e( 'One purchase, 30 years', 'natrul' ); ?></h3>
				<p><?php esc_html_e( 'At £84/m² and a 30-year expected lifespan, the cost per year underfoot is lower than almost any comparable floor. Minor dents recover naturally.', 'natrul' ); ?></p>
			</div>
		</div>

		<div class="natrul-icon-item natrul-icon-item--peach">
			<div class="natrul-icon-item__icon">
				<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<path d="M24 8 L28 18 L40 18 L30 25 L34 36 L24 29 L14 36 L18 25 L8 18 L20 18 Z" stroke="#1a1610" stroke-width="1.3" fill="none" stroke-linejoin="round"/>
					<circle cx="24" cy="22" r="2" fill="#1a1610"/>
				</svg>
			</div>
			<div class="natrul-icon-item__text">
				<h3><?php esc_html_e( 'Guarantee by range', 'natrul' ); ?></h3>
				<p><?php esc_html_e( 'Warranty depends on the range: Naturals and Naturals Fix carry up to 15 years residential cover, Designtrend 10 years. The exact figure is shown on each product page, backed by Granorte.', 'natrul' ); ?></p>
			</div>
		</div>

	</div>

</div>




</div>
<!-- /wp:group -->
