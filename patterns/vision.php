<?php
/**
 * Pattern: Vision Starburst
 * Section 6 - cream background, spinning SVG starburst, vision statement, progress dots
 *
 * @package natrul
 */
?>
<?php
$fallback_vision = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
$natrul_vision_bg = $fallback_vision;
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$natrul_vision_bg = natrul_get_section_setting( 'vision', 'image', $fallback_vision );
}
if ( $natrul_vision_bg && function_exists( 'natrul_resolved_image_url' ) ) {
	$natrul_vision_bg = natrul_resolved_image_url( $natrul_vision_bg );
}
?>

<div style="
	display:block;
	width:100vw;
	max-width:100vw;
	position:relative;
	left:50%;
	transform:translateX(-50%);
	height:70vh;
	min-height:400px;
	background-image:url('<?php echo esc_url( $natrul_vision_bg ); ?>');
	background-size:cover;
	background-position:center 20%;
	overflow:hidden;
	box-sizing:border-box;
">
	<!-- overlay — uniform so text reads regardless of what the image does underneath -->
	<div style="
		position:absolute;
		inset:0;
		background:rgba(0,0,0,0.45);
	"></div>
	<!-- text centred both axes -->
	<div style="
		position:absolute;
		inset:0;
		display:flex;
		flex-direction:column;
		align-items:center;
		justify-content:center;
		padding:clamp(2rem,5vw,4rem);
		text-align:center;
	">
		<p data-animate="fade-up" style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--h3);font-weight:300;line-height:1.5;max-width:700px;color:#ffffff;margin:0 0 1rem;">
			<?php esc_html_e( 'A floor can be beautiful, last 30 years, and come from a cork tree that is never cut down.', 'natrul' ); ?>
		</p>
		<p data-animate="fade-up" style="font-family:var(--wp--preset--font-family--serif);font-size:var(--wp--preset--font-size--h3);font-weight:300;line-height:1.5;max-width:700px;color:#ffffff;margin:0;">
			<?php esc_html_e( 'That is how it should have been', 'natrul' ); ?> <em style="font-style:italic;color:#92743a;"><?php esc_html_e( 'all along.', 'natrul' ); ?></em>
		</p>
	</div>
</div>

