<?php
/**
 * Pattern: Hero Section
 * @package natrul
 */
// TODO Montado imagery: set the homepage hero image via Appearance settings (a cork floor room shot). Placeholder fallback below.
$default_hero_img = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$hero_img         = natrul_get_section_setting( 'hero', 'image', $default_hero_img );
	$hero_mobile_img  = natrul_get_section_setting( 'hero', 'mobile_image', '' );
	$hero_video       = natrul_get_section_setting( 'hero', 'video', '' );
	$hero_thumb       = natrul_get_section_setting( 'hero', 'video_thumb', '' );
} else {
	$hero_img        = natrul_option( 'natrul_hero_image_url', $default_hero_img );
	$hero_mobile_img = '';
	$hero_video      = '';
	$hero_thumb      = '';
}
$hero_img_raw        = $hero_img;
$hero_mobile_img_raw = $hero_mobile_img ?: $hero_img;
$hero_img            = function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $hero_img ) : $hero_img;
$hero_mobile_img     = $hero_mobile_img ? ( function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $hero_mobile_img ) : $hero_mobile_img ) : $hero_img;
$hero_thumb          = $hero_thumb && function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $hero_thumb ) : $hero_thumb;
$hero_attachment_id  = attachment_url_to_postid( $hero_img_raw );
if ( ! $hero_attachment_id ) {
	$hero_attachment_id = attachment_url_to_postid( $hero_img );
}
$hero_dims   = $hero_attachment_id ? wp_get_attachment_image_src( $hero_attachment_id, '2048x2048' ) : false;
$hero_width  = is_array( $hero_dims ) && ! empty( $hero_dims[1] ) ? (int) $hero_dims[1] : 1920;
$hero_height = is_array( $hero_dims ) && ! empty( $hero_dims[2] ) ? (int) $hero_dims[2] : 1080;
if ( $hero_thumb ) { $hero_video = ''; }
$hero_video_embed = '';
if ( $hero_video && strpos( $hero_video, 'cloudflarestream.com' ) !== false ) {
	$hero_video_embed = preg_replace( '/\/downloads\/default\.mp4$/', '/iframe', $hero_video );
} elseif ( $hero_video ) {
	$hero_video_embed = $hero_video;
}
$sample_url = home_url( '/order-a-sample/' );
$shop_url   = function_exists( 'natrul_shop_url' ) ? natrul_shop_url() : '/shop/';

$eyebrow  = natrul_option( 'natrul_text_hero_eyebrow', 'Cork by Granorte' );
$headline = natrul_option( 'natrul_text_hero_headline', 'This is cork flooring reimagined.' );
$sub      = natrul_option( 'natrul_text_hero_sub', 'Beautifully made in Portugal. Naturally warm, quiet and comfortable.' );
$primary_cta_label = natrul_option( 'natrul_hero_primary_cta_label', 'Explore floors and walls' );
$primary_cta_url   = natrul_option( 'natrul_hero_primary_cta_url', $shop_url );
$secondary_cta_label = natrul_option( 'natrul_hero_secondary_cta_label', 'Order a sample' );
$secondary_cta_url   = natrul_option( 'natrul_hero_secondary_cta_url', $sample_url );
?>

<style>
.natrul-section-eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:.22em;text-transform:uppercase;color:var(--wp--preset--color--ink-muted);margin:0 0 1.6rem;}
.natrul-section-eyebrow--dark{color:rgba(250,248,244,.55);}
.natrul-section-headline{font-family:var(--wp--preset--font-family--serif);font-size:var(--natrul-type-fact-title,clamp(2rem,4vw,3rem));font-weight:300;line-height:1;letter-spacing:0;color:var(--wp--preset--color--ink);margin:0;}
.natrul-section-headline--dark{color:#faf8f4;}
.natrul-section-headline em{font-style:italic;color:var(--wp--preset--color--amber,#92743a);}
.natrul-section-rule{width:36px;height:1px;background:var(--wp--preset--color--amber,#92743a);margin:2rem 0 2.25rem;}
.natrul-section-rule--center{margin-left:auto;margin-right:auto;}
.natrul-section-body{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--body);font-weight:300;line-height:1.8;color:var(--wp--preset--color--ink-muted);margin:0;}
.natrul-section-body--dark{color:rgba(250,248,244,.68);}
.natrul-hero__headline em{color:var(--wp--preset--color--amber,#92743a);}
</style>
<section class="natrul-hero natrul-bleed-viewport" id="natrulHero" aria-label="Hero">

	<?php if ( $hero_video && strpos( $hero_video, 'cloudflarestream.com' ) !== false ) :
		$cf_embed = preg_replace( '/\/downloads\/default\.mp4$/', '/iframe', $hero_video );
	?>
	<div class="natrul-hero__bg natrul-hero__bg--video" id="natrulHeroBg" style="background-image:url('<?php echo esc_url( $hero_img ); ?>');overflow:hidden;">
		<iframe src="<?php echo esc_url( $cf_embed ); ?>?autoplay=true&muted=true&loop=true&controls=false&preload=auto"
			style="position:absolute;top:50%;left:50%;width:177.78vh;height:100vh;min-width:100%;min-height:100%;transform:translate(-50%,-50%);border:0;pointer-events:none;"
			allow="autoplay" allowfullscreen></iframe>
	</div>
	<?php elseif ( $hero_video ) : ?>
	<video class="natrul-hero__bg natrul-hero__bg--video" id="natrulHeroBg" autoplay muted loop playsinline poster="<?php echo esc_url( $hero_img ); ?>">
		<source src="<?php echo esc_url( $hero_video ); ?>" type="video/mp4">
	</video>
	<?php else : ?>
	<div class="natrul-hero__bg" id="natrulHeroBg" role="img" aria-label="Cork flooring in a living room">
		<picture class="natrul-hero__picture">
			<?php if ( $hero_mobile_img && $hero_mobile_img !== $hero_img ) : ?>
			<source media="(max-width: 767px)" srcset="<?php echo esc_url( $hero_mobile_img ); ?>">
			<?php endif; ?>
			<source media="(min-width: 768px)" srcset="<?php echo esc_url( $hero_img ); ?>">
			<img class="natrul-hero__img" src="<?php echo esc_url( $hero_img ); ?>" alt="" width="<?php echo esc_attr( (string) $hero_width ); ?>" height="<?php echo esc_attr( (string) $hero_height ); ?>" loading="eager" fetchpriority="high" decoding="async">
		</picture>
	</div>
	<?php endif; ?>

	<div class="natrul-hero__content">
		<?php if ( $eyebrow ) : ?><p class="natrul-hero__eyebrow natrul-section-eyebrow natrul-section-eyebrow--dark"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
		<h1 class="natrul-hero__headline"><?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $headline, 1 ) : esc_html( $headline ) ); ?></h1>
		<p class="natrul-hero__sub"><?php echo esc_html( $sub ); ?></p>
		<div class="natrul-hero__actions">
			<a href="<?php echo esc_url( $primary_cta_url ); ?>" class="natrul-btn natrul-btn--light"><?php echo esc_html( $primary_cta_label ); ?></a>
			<a href="<?php echo esc_url( $secondary_cta_url ); ?>" class="natrul-btn natrul-btn--ghost-light"><?php echo esc_html( $secondary_cta_label ); ?></a>
		</div>
		<?php if ( $hero_thumb && $hero_video_embed ) : ?>
		<button class="natrul-hero__video-thumb js-natrul-video-open" aria-label="<?php esc_attr_e( 'Watch the film', 'natrul' ); ?>" data-video="<?php echo esc_url( $hero_video_embed ); ?>">
			<img src="<?php echo esc_url( $hero_thumb ); ?>" alt="" loading="lazy" width="280" height="158">
			<span class="natrul-hero__video-play" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M8 5v14l11-7z"/></svg>
			</span>
		</button>
		<?php endif; ?>
	</div>

	<div class="natrul-hero__scroll-hint" aria-hidden="true"><span>Scroll</span></div>

	<?php if ( $hero_thumb && $hero_video_embed ) : ?>
	<div class="natrul-video-lightbox" id="natrulVideoLightbox" aria-hidden="true" role="dialog">
		<button class="natrul-video-lightbox__close js-natrul-video-close" aria-label="<?php esc_attr_e( 'Close video', 'natrul' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="24" height="24"><path d="M18 6L6 18M6 6l12 12"/></svg>
		</button>
		<div class="natrul-video-lightbox__inner">
			<iframe id="natrulVideoFrame" src="" allow="autoplay; fullscreen" allowfullscreen style="position:absolute;inset:0;width:100%;height:100%;border:0;"></iframe>
		</div>
	</div>
	<?php endif; ?>

</section>
