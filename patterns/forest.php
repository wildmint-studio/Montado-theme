<?php
/**
 * Pattern: Forest Section
 * @package natrul
 */
$fallback_img = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$default_img  = natrul_get_section_setting( 'hero', 'image', $fallback_img );
	$forest_img   = natrul_get_section_setting( 'forest', 'image', $default_img );
	$forest_video = natrul_get_section_setting( 'forest', 'video', '' );
} else {
	$forest_img   = get_option( 'natrul_hero_image_url', $fallback_img );
	$forest_video = '';
}
$forest_img = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $forest_img ) : $forest_img;

$eyebrow  = natrul_option( 'natrul_text_forest_eyebrow', 'The living material' );
$headline = natrul_option( 'natrul_text_forest_headline', 'Cork with a past and a future.' );
$body     = natrul_option( 'natrul_text_forest_body', 'Cork begins as bark on the cork oak forests of Portugal. It is removed by hand from mature trees, then left to renew before the next harvest cycle.' );

$steps = [
	[ 'n' => '01', 'title' => 'Read the oak',    'body' => 'Harvesters mark the point where the outer bark is ready to lift.' ],
	[ 'n' => '02', 'title' => 'Lift by hand',    'body' => 'The bark is opened and peeled in sheets using hand tools.' ],
	[ 'n' => '03', 'title' => 'Leave to renew',  'body' => 'The tree remains standing while new bark forms over the following years.' ],
	[ 'n' => '04', 'title' => 'Prepare the cork', 'body' => 'The harvested bark is seasoned, selected, and prepared for flooring.' ],
];
?>


<?php if ( $forest_video && strpos( $forest_video, 'cloudflarestream.com' ) !== false ) :
	$cf_embed = preg_replace( '/\/downloads\/default\.mp4$/', '/iframe', $forest_video );
?>
<div class="natrul-forest__img natrul-hp-fullbleed-img natrul-bleed-viewport natrul-forest__img--video" style="position:relative;">
	<iframe src="<?php echo esc_url( $cf_embed ); ?>?autoplay=true&muted=true&loop=true&controls=false&preload=auto"
		style="position:absolute;inset:0;width:100%;height:100%;border:0;pointer-events:none;"
		allow="autoplay" allowfullscreen></iframe>
</div>
<?php elseif ( $forest_video ) : ?>
<div class="natrul-forest__img natrul-hp-fullbleed-img natrul-bleed-viewport natrul-forest__img--video">
	<video autoplay muted loop playsinline poster="<?php echo esc_url( $forest_img ); ?>" style="width:100%;height:100%;object-fit:cover;">
		<source src="<?php echo esc_url( $forest_video ); ?>" type="video/mp4">
	</video>
</div>
<?php else : ?>
<div class="natrul-forest__img natrul-hp-fullbleed-img natrul-bleed-viewport"
	style="background-image:url('<?php echo esc_url( $forest_img ); ?>');"
	role="img" aria-label="<?php esc_attr_e( 'Cork oak forest', 'natrul' ); ?>">
</div>
<?php endif; ?>

<div style="background:#1a1610;width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);padding:clamp(3rem,6vw,5rem) clamp(1.5rem,5vw,3rem);">
	<div style="max-width:760px;">
		<p class="natrul-section-eyebrow natrul-section-eyebrow--dark" data-animate="fade-up">
			<?php echo esc_html( $eyebrow ); ?>
		</p>
		<h2 class="natrul-section-headline natrul-section-headline--dark" data-animate="fade-up">
			<?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $headline, 2 ) : esc_html( $headline ) ); ?>
		</h2>
		<div class="natrul-section-rule" aria-hidden="true"></div>
		<p class="natrul-section-body natrul-section-body--dark" style="margin:0 0 2.5rem;" data-animate="fade-up">
			<?php echo esc_html( $body ); ?>
		</p>
		<ol style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:0;" data-animate="fade-up">
			<?php foreach ( $steps as $i => $step ) : ?>
			<li style="display:grid;grid-template-columns:2.5rem 1fr;gap:0 1rem;align-items:start;padding:1.25rem 0;<?php echo $i < count($steps)-1 ? 'border-bottom:1px solid rgba(250,248,244,0.1);' : ''; ?>">
				<span style="font-family:var(--wp--preset--font-family--sans);font-size:0.7rem;font-weight:500;letter-spacing:0.1em;color:var(--wp--preset--color--amber,#92743a);padding-top:0.15rem;"><?php echo esc_html( $step['n'] ); ?></span>
				<div>
					<p style="font-family:var(--wp--preset--font-family--sans);font-size:0.9rem;font-weight:600;color:#faf8f4;margin:0 0 0.3rem;letter-spacing:0.01em;"><?php echo esc_html( $step['title'] ); ?></p>
					<p style="font-family:var(--wp--preset--font-family--sans);font-size:clamp(0.875rem,1.2vw,0.95rem);font-weight:300;line-height:1.7;color:rgba(250,248,244,0.65);margin:0;"><?php echo esc_html( $step['body'] ); ?></p>
				</div>
			</li>
			<?php endforeach; ?>
		</ol>
	</div>
</div>


