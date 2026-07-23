<?php
/**
 * Pattern: Use Case Stack
 * Section 5 - cream background, large headline, 3 stacked image+caption cards
 *
 * @package natrul
 */
$fallback_img = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$default_img = natrul_get_section_setting( 'hero', 'image', $fallback_img );
	$use_case_img_1 = natrul_get_section_setting( 'use_case', 'image_1', $default_img );
	$use_case_img_2 = natrul_get_section_setting( 'use_case', 'image_2', $default_img );
	$use_case_img_3 = natrul_get_section_setting( 'use_case', 'image_3', $default_img );
} else {
	$default_img = get_option( 'natrul_hero_image_url', $fallback_img );
	$use_case_img_1 = $use_case_img_2 = $use_case_img_3 = $default_img;
}
$resolve = function_exists( 'natrul_resolved_image_url' ) ? 'natrul_resolved_image_url' : function( $url ) { return $url; };
$use_case_img_1 = $resolve( $use_case_img_1 );
$use_case_img_2 = $resolve( $use_case_img_2 );
$use_case_img_3 = $resolve( $use_case_img_3 );
?>

<section class="natrul-distract-section" style="position:relative;overflow:hidden;padding:var(--natrul-section-padding) var(--natrul-section-padding-inline) clamp(3rem,5vw,4rem);background:var(--wp--preset--color--surface);">
<div class="natrul-distract-wrap" style="position:relative;">

	<header class="natrul-editorial-heading-block" data-animate="fade-up">
		<p class="natrul-editorial-heading-block__eyebrow"><?php esc_html_e( 'Where it belongs', 'natrul' ); ?></p>
		<h2 class="natrul-editorial-heading-block__title"><?php esc_html_e( 'Now place it in your home.', 'natrul' ); ?></h2>
	</header>

	<p data-animate="fade-up" style="position:relative;z-index:1;font-size:var(--wp--preset--font-size--body);line-height:1.75;color:var(--wp--preset--color--ink-muted);max-width:480px;margin-bottom:3rem;">
		<?php esc_html_e( 'Most floors are manufactured. This one begins as bark. Harvested from the living cork oak without felling it, finished with a factory-sealed surface, and guaranteed by range (up to 15 years residential, shown on each product page).', 'natrul' ); ?>
	</p>

	<div style="position:relative;z-index:1;">

		<div style="margin-bottom:2.5rem;">
			<div class="natrul-bleed-viewport" style="height:var(--natrul-feature-height);min-height:var(--natrul-feature-min-height);border-radius:10px;overflow:hidden;margin-bottom:0;">
				<img src="<?php echo esc_url( $use_case_img_1 ); ?>" alt="<?php esc_attr_e( 'Cork flooring in a living space', 'natrul' ); ?>" loading="lazy" width="800" height="534" style="width:100%;height:100%;object-fit:cover;">
			</div>
			<h3 style="font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.1rem,1.8vw,1.4rem);font-weight:300;font-style:italic;color:var(--wp--preset--color--ink-muted);margin-bottom:0.4rem;padding-top:1.25rem;"><?php esc_html_e( 'Living spaces', 'natrul' ); ?></h3>
			<p style="font-size:var(--wp--preset--font-size--small);color:var(--wp--preset--color--ink-muted);line-height:1.7;padding-bottom:1.5rem;border-bottom:1px solid rgba(26,22,16,0.1);"><?php esc_html_e( 'Warm to bare feet. Quiet in a room. Cork transforms the feel of a space, not just the look.', 'natrul' ); ?></p>
		</div>

		<div style="margin-bottom:2.5rem;">
			<div class="natrul-bleed-viewport" style="height:var(--natrul-feature-height);min-height:var(--natrul-feature-min-height);border-radius:10px;overflow:hidden;margin-bottom:0;">
				<img src="<?php echo esc_url( $use_case_img_2 ); ?>" alt="<?php esc_attr_e( 'Cork flooring in a kitchen', 'natrul' ); ?>" loading="lazy" width="800" height="534" style="width:100%;height:100%;object-fit:cover;">
			</div>
			<h3 style="font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.1rem,1.8vw,1.4rem);font-weight:300;font-style:italic;color:var(--wp--preset--color--ink-muted);margin-bottom:0.4rem;padding-top:1.25rem;"><?php esc_html_e( 'Kitchens', 'natrul' ); ?></h3>
			<p style="font-size:var(--wp--preset--font-size--small);color:var(--wp--preset--color--ink-muted);line-height:1.7;padding-bottom:1.5rem;border-bottom:1px solid rgba(26,22,16,0.1);"><?php esc_html_e( 'Suberin makes cork naturally water-resistant. WEARTOP UV lacquer adds a sealed surface without annual treatment.', 'natrul' ); ?></p>
		</div>

		<div style="margin-bottom:1rem;">
			<div class="natrul-bleed-viewport" style="height:var(--natrul-feature-height);min-height:var(--natrul-feature-min-height);border-radius:10px;overflow:hidden;margin-bottom:0;">
				<img src="<?php echo esc_url( $use_case_img_3 ); ?>" alt="<?php esc_attr_e( 'Cork flooring in a home office', 'natrul' ); ?>" loading="lazy" width="800" height="534" style="width:100%;height:100%;object-fit:cover;">
			</div>
			<h3 style="font-family:var(--wp--preset--font-family--serif);font-size:clamp(1.1rem,1.8vw,1.4rem);font-weight:300;font-style:italic;color:var(--wp--preset--color--ink-muted);margin-bottom:0.4rem;padding-top:1.25rem;"><?php esc_html_e( 'Home offices', 'natrul' ); ?></h3>
			<p style="font-size:var(--wp--preset--font-size--small);color:var(--wp--preset--color--ink-muted);line-height:1.7;padding-bottom:1.5rem;border-bottom:1px solid rgba(26,22,16,0.1);"><?php esc_html_e( 'Underfloor heating compatible. Easy Uniclic® click installation. A confident DIYer completes an average room in a day.', 'natrul' ); ?></p>
		</div>

	</div>

	<div class="natrul-progress-dots" style="position:relative;z-index:1;">
		<div class="natrul-pdot is-active"></div>
		<div class="natrul-pdot"></div>
		<div class="natrul-pdot"></div>
	</div>
</div>
</section>

