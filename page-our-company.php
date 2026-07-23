<?php
/**
 * Template Name: Our Company
 * Template Post Type: page
 *
 * Montado Story page — founder manifesto, pull quotes, beliefs, podcast, CTA.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

/* ── Settings images ──────────────────────────────────────────────────────── */
$resolve = function_exists( 'natrul_resolved_image_url' ) ? 'natrul_resolved_image_url' : function ( $u ) { return $u; };

$hero_img     = $resolve( get_option( 'natrul_co_hero_image', '' ) );
$founder_img  = $resolve( get_option( 'natrul_co_founder_image', '' ) );
$podcast_img  = $resolve( get_option( 'natrul_co_podcast_image', '' ) );
$landfill_img = $resolve( get_option( 'natrul_co_landfill_image', '' ) );
$forest_img   = $resolve( get_option( 'natrul_co_forest_image', '' ) );
$harvest_img  = $resolve( get_option( 'natrul_co_harvest_image', '' ) );

$instagram_url = get_option( 'natrul_co_instagram_url', '' );
$youtube_url   = get_option( 'natrul_co_youtube_url', '' );
$tiktok_url    = get_option( 'natrul_co_tiktok_url', '' );

$seo_title       = get_option( 'natrul_co_seo_title', '' );
$seo_description = get_option( 'natrul_co_seo_description', '' );

if ( ! $seo_title ) {
	$seo_title = get_the_title() . ' | Montado';
}
if ( ! $seo_description ) {
	$seo_description = get_bloginfo( 'description' );
}

add_filter(
	'pre_get_document_title',
	function () use ( $seo_title ): string {
		return $seo_title;
	}
);

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php natrul_render_page_head( [
		'title'       => $seo_title,
		'description' => $seo_description,
		'image'       => $hero_img,
		'url'         => get_permalink(),
	] ); ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'natrul-company-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="co-page" id="main">

	<!-- ── HERO ──────────────────────────────────────────────────────────── -->
	<section class="co-hero"<?php if ( $hero_img ) : ?> style="background-image:url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
		<div class="co-hero__inner">
			<h1 class="co-hero__title">
				<?php echo esc_html( natrul_option( 'natrul_co_hero_title_1', 'Montado begins with' ) ); ?><br>
				<?php echo esc_html( natrul_option( 'natrul_co_hero_title_2', 'the cork' ) ); ?> <em><?php echo esc_html( natrul_option( 'natrul_co_hero_accent', 'oak.' ) ); ?></em>
			</h1>
		</div>
	</section>

	<!-- ── SECTION 1: THE CYCLE ───────────────────────────────────────────── -->
	<section class="co-body-section" id="co-cycle">
		<div class="co-body-section__inner<?php echo $landfill_img ? ' co-body-section__inner--has-image' : ''; ?>">

			<div class="co-body-section__text">
				<p class="co-body-section__eyebrow"><?php echo esc_html( natrul_option( 'natrul_co_cycle_eyebrow', 'Why this exists') ); ?></p>
				<h2 class="co-body-section__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_co_cycle_title', 'The material came |first.') ) ); ?></h2>
				<div class="co-body-section__body">
					<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_co_cycle_body', "After years in flooring, you start to notice what most people never see: the material choices underneath the finished room. Some floors are made to be replaced quickly. Some are difficult to justify once you ask where they came from and where they go next.\n\nMontado was built around a different material. Cork begins as bark. The tree stays standing. The surface that arrives indoors carries a quieter story from the start.") ) ); ?>
				</div>
			</div>

			<?php if ( $landfill_img ) : ?>
			<div class="co-body-section__media">
				<img src="<?php echo esc_url( $landfill_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_co_landfill_image_alt', $landfill_img, 'Flooring waste in landfill - the problem cork flooring solves' ) ); ?>" loading="lazy" width="800" height="600">
			</div>
			<?php endif; ?>

		</div>
	</section>

	<!-- ── PULL QUOTE 1 ───────────────────────────────────────────────────── -->
	<section class="co-pull-quote co-pull-quote--dark">
		<div class="co-pull-quote__inner">
			<blockquote class="co-pull-quote__text">
				<?php echo esc_html( natrul_option( 'natrul_co_quote_1', 'The materials around us shape how a room feels long before we explain why.') ); ?>
			</blockquote>
		</div>
	</section>

	<!-- ── SECTION 2: THE WOOD TRUTH ─────────────────────────────────────── -->
	<section class="co-body-section co-body-section--alt" id="co-wood">
		<div class="co-body-section__inner<?php echo $forest_img ? ' co-body-section__inner--has-image' : ''; ?>">

			<?php if ( $forest_img ) : ?>
			<div class="co-body-section__media">
				<img src="<?php echo esc_url( $forest_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_co_forest_image_alt', $forest_img, 'Cork oak forest ecosystem - sustainable and renewable' ) ); ?>" loading="lazy" width="800" height="600">
			</div>
			<?php endif; ?>

			<div class="co-body-section__text">
				<p class="co-body-section__eyebrow"><?php echo esc_html( natrul_option( 'natrul_co_wood_eyebrow', 'Why cork' ) ); ?></p>
				<h2 class="co-body-section__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_co_wood_title', 'From the montado to the |room.') ) ); ?></h2>
				<div class="co-body-section__body">
					<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_co_wood_body', "Montado is the Portuguese cork oak landscape. The bark is harvested by hand, then left to renew while the tree carries on growing. Granorte turns that cork into floors and wall surfaces in Portugal.\n\nWe select those ranges for homes, studios and considered commercial spaces where warmth, sound and material honesty matter.") ) ); ?>
				</div>
			</div>

		</div>
	</section>

	<!-- ── PULL QUOTE 2 ───────────────────────────────────────────────────── -->
	<section class="co-pull-quote">
		<div class="co-pull-quote__inner">
			<blockquote class="co-pull-quote__text">
				<?php echo esc_html( natrul_option( 'natrul_co_quote_2', 'Only use what grows back. Only build with materials that do not destroy the habitats they come from.' ) ); ?>
			</blockquote>
		</div>
	</section>

	<!-- ── SECTION 3: THE PERSON ─────────────────────────────────────────── -->
	<section class="co-body-section" id="co-solution">
		<div class="co-body-section__inner<?php echo $founder_img ? ' co-body-section__inner--has-image' : ''; ?>">

			<div class="co-body-section__text">
				<p class="co-body-section__eyebrow"><?php echo esc_html( natrul_option( 'natrul_co_person_eyebrow', 'The person behind it' ) ); ?></p>
				<h2 class="co-body-section__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_co_person_title', 'Built from flooring, not just |branding.') ) ); ?></h2>
				<div class="co-body-section__body">
					<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_co_person_body', "Montado is led by Steven Myers, who has spent around 30 years around floors: fitting, planning, specifying and seeing what works once the room is finished.\n\nThat practical background matters. A floor is not just a surface in a photograph. It has to arrive correctly, suit the space, be installed properly and still make sense years later.\n\nMontado exists to make cork feel clear, modern and easy to choose.") ) ); ?>
				</div>
				<p class="co-founder__sig"><?php echo esc_html( natrul_option( 'natrul_co_signature', 'Steven Myers, Founder' ) ); ?></p>
			</div>

			<?php if ( $founder_img ) : ?>
			<div class="co-body-section__media">
				<img src="<?php echo esc_url( $founder_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_co_founder_image_alt', $founder_img, 'Steven Myers - Montado founder and cork flooring specialist') ); ?>" loading="lazy" width="600" height="800">
			</div>
			<?php endif; ?>

		</div>
	</section>

	<!-- ── PULL QUOTE 3 ───────────────────────────────────────────────────── -->
	<section class="co-pull-quote co-pull-quote--dark">
		<div class="co-pull-quote__inner">
			<blockquote class="co-pull-quote__text">
				<?php echo esc_html( natrul_option( 'natrul_co_quote_3', 'The decisions compound. The floor beneath your feet is one of them.' ) ); ?>
			</blockquote>
		</div>
	</section>

	<!-- ── BELIEFS ────────────────────────────────────────────────────────── -->
	<section class="co-beliefs" id="co-beliefs">
		<div class="co-beliefs__inner">
			<p class="co-beliefs__eyebrow"><?php echo esc_html( natrul_option( 'natrul_co_beliefs_eyebrow', 'What we believe' ) ); ?></p>
			<div class="co-beliefs__grid">
				<div class="co-belief">
					<h3 class="co-belief__title"><?php echo esc_html( natrul_option( 'natrul_co_belief_1_title', 'Materials first.' ) ); ?></h3>
					<p class="co-belief__body"><?php echo esc_html( natrul_option( 'natrul_co_belief_1_body', 'Good copy cannot rescue the wrong product. Montado starts with the material and keeps the claims tied to what Granorte actually documents.') ); ?></p>
				</div>
				<div class="co-belief">
					<h3 class="co-belief__title"><?php echo esc_html( natrul_option( 'natrul_co_belief_2_title', 'Clear beats clever.' ) ); ?></h3>
					<p class="co-belief__body"><?php echo esc_html( natrul_option( 'natrul_co_belief_2_body', 'Cork has enough character without over explaining it. The job is to make the choice feel calm and informed.') ); ?></p>
				</div>
				<div class="co-belief">
					<h3 class="co-belief__title"><?php echo esc_html( natrul_option( 'natrul_co_belief_3_title', 'The room has to work.' ) ); ?></h3>
					<p class="co-belief__body"><?php echo esc_html( natrul_option( 'natrul_co_belief_3_body', 'Warmth, sound, care, installation and warranty all matter. Each range page shows the detail clearly.') ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<!-- ── PODCAST ────────────────────────────────────────────────────────── -->
	<?php if ( false ) : // TODO Montado podcast — hidden until a real Montado podcast (The Montado Journal) is live ?>
	<section class="co-podcast" id="co-podcast">
		<span class="co-podcast__watermark" aria-hidden="true">LISTEN</span>
		<div class="co-podcast__inner">
			<?php if ( $podcast_img ) : ?>
			<div class="co-podcast__artwork">
				<img src="<?php echo esc_url( $podcast_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_co_podcast_image_alt', $podcast_img, 'The Montado Journal - cork, material and considered interiors') ); ?>" loading="lazy" width="400" height="400">
			</div>
			<?php endif; ?>
			<div class="co-podcast__text">
				<p class="co-podcast__eyebrow"><?php echo esc_html( natrul_option( 'natrul_co_podcast_eyebrow', 'Now playing' ) ); ?></p>
				<h2 class="co-podcast__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_co_podcast_title', 'The Montado |Journal') ) ); ?></h2>
				<p class="co-podcast__body"><?php echo esc_html( natrul_option( 'natrul_co_podcast_body', 'Conversations about nature, conscious living, regenerative thinking, and the choices we make for the world around us. New episodes released regularly.' ) ); ?></p>
				<div class="co-podcast__platforms">
					<a href="https://podcasts.apple.com/gb/podcast/the-natrul-podcast/id1814542017" class="co-podcast__platform co-podcast__platform--apple" rel="noopener noreferrer" target="_blank" aria-label="<?php esc_attr_e( 'Listen on Apple Podcasts', 'natrul' ); ?>">
						<svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm0 4a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm-.5 4.5v4l3-2-3-2zm-4.95 5.196a7.5 7.5 0 1 0 10.9 0A5.5 5.5 0 0 1 12 17.5a5.5 5.5 0 0 1-4.45-1.804z"/></svg>
						<span><?php esc_html_e( 'Apple Podcasts', 'natrul' ); ?></span>
					</a>
					<a href="https://open.spotify.com/show/4FzPeWLbQ3GrEWMRuvjlSE" class="co-podcast__platform co-podcast__platform--spotify" rel="noopener noreferrer" target="_blank" aria-label="<?php esc_attr_e( 'Listen on Spotify', 'natrul' ); ?>">
						<svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm4.586 14.424a.622.622 0 0 1-.857.207c-2.348-1.435-5.304-1.76-8.785-.964a.623.623 0 0 1-.277-1.215c3.809-.87 7.077-.496 9.713 1.115a.623.623 0 0 1 .206.857zm1.224-2.723a.78.78 0 0 1-1.072.257c-2.687-1.652-6.786-2.131-9.965-1.166a.78.78 0 0 1-.452-1.492c3.632-1.102 8.147-.568 11.234 1.329a.78.78 0 0 1 .255 1.072zm.105-2.835C14.692 8.95 9.375 8.775 6.297 9.71a.934.934 0 1 1-.543-1.79c3.533-1.072 9.404-.865 13.115 1.338a.934.934 0 0 1-.954 1.608z"/></svg>
						<span><?php esc_html_e( 'Spotify', 'natrul' ); ?></span>
					</a>
				</div>
				<?php if ( $instagram_url || $youtube_url || $tiktok_url ) : ?>
				<div class="co-podcast__social">
					<?php if ( $instagram_url ) : ?>
					<a href="<?php echo esc_url( $instagram_url ); ?>" class="co-social-link" aria-label="<?php esc_attr_e( 'Instagram', 'natrul' ); ?>" rel="noopener noreferrer" target="_blank">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1.5" fill="currentColor" stroke="none"/></svg>
					</a>
					<?php endif; ?>
					<?php if ( $youtube_url ) : ?>
					<a href="<?php echo esc_url( $youtube_url ); ?>" class="co-social-link" aria-label="<?php esc_attr_e( 'YouTube', 'natrul' ); ?>" rel="noopener noreferrer" target="_blank">
						<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.546 12 3.546 12 3.546s-7.505 0-9.377.504A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.504 9.376.504 9.376.504s7.505 0 9.377-.504a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
					</a>
					<?php endif; ?>
					<?php if ( $tiktok_url ) : ?>
					<a href="<?php echo esc_url( $tiktok_url ); ?>" class="co-social-link" aria-label="<?php esc_attr_e( 'TikTok', 'natrul' ); ?>" rel="noopener noreferrer" target="_blank">
						<svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1 0-5.78c.27 0 .54.04.8.1v-3.5a6.37 6.37 0 0 0-.8-.05A6.34 6.34 0 0 0 3.14 15a6.34 6.34 0 0 0 10.86 4.48V12.8a8.24 8.24 0 0 0 4.85 1.56V10.9a4.79 4.79 0 0 1-.74.06 4.82 4.82 0 0 1-1.52-.25V6.69h3z"/></svg>
					</a>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- ── CTA ────────────────────────────────────────────────────────────── -->
	<section class="co-cta">
		<div class="co-cta__inner">
			<h2 class="co-cta__title"><?php echo esc_html( natrul_option( 'natrul_co_cta_title', 'Start with the material.' ) ); ?></h2>
			<p class="co-cta__sub"><?php echo esc_html( natrul_option( 'natrul_co_cta_sub', 'Order a sample and see how cork feels in your own light.' ) ); ?></p>
			<div class="co-cta__buttons">
				<a href="<?php echo esc_url( natrul_shop_url() ); ?>" class="wc-btn wc-btn--ghost"><?php esc_html_e( 'Order samples', 'natrul' ); ?></a>
			</div>
		</div>
	</section>

</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
