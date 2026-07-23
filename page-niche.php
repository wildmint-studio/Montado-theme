<?php
/**
 * Template Name: Niche Landing Page
 * Template Post Type: page
 *
 * Duplicate this file and rename it (e.g. page-niche-hotels.php).
 * Change the variables below. Assign the template to the page in WordPress.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

// ─────────────────────────────────────────────────────────────────────────────
// EDIT THESE VARIABLES FOR EACH NICHE
// ─────────────────────────────────────────────────────────────────────────────

// HERO
$niche_hero_image    = 'https://natrul.co.uk/wp-content/uploads/YOUR-HERO-IMAGE.jpg';
$niche_eyebrow       = 'Hotels';
$niche_headline      = 'Quiet floors with a |material story.';   // Use | to mark the amber italic word
$niche_subheading    = 'Cork floors and wall surfaces for spaces where warmth, sound and texture matter.';
$niche_cta_primary   = 'View the Collection';
$niche_cta_primary_url = '/product-category/cork-flooring/';
$niche_cta_secondary = 'Order a Sample';
$niche_cta_secondary_url = '/order-a-sample/';

// PROBLEM STATEMENT (manifesto-style centred section)
$niche_problem_eyebrow   = 'The challenge';
$niche_problem_statement = 'Different spaces ask different things |of a surface.';
$niche_problem_body      = 'Corridors, rooms and shared spaces all ask different things from a surface. Cork can soften footstep impact, add warmth underfoot and bring a natural material story into the project.';

// THREE FACT PANELS (dark)
$niche_facts = [
	[
		'label' => 'Acoustic',
		'number' => 'Up to 19dB',
		'em'     => '',
		'body'   => 'Up to 19dB depending on range. Use the exact product page figure for specification.',
		'ghost'  => '20',
		'color'  => '#141210',
		'image'  => '',
	],
	[
		'label' => 'Thermal',
		'number' => 'Warm',
		'em'     => ' underfoot',
		'body'   => 'Cork feels naturally warmer underfoot than harder finishes.',
		'ghost'  => 'UFH',
		'color'  => '#1a1610',
		'image'  => '',
	],
	[
		'label' => 'Durability',
		'number' => 'By range',
		'em'     => '',
		'body'   => 'Use class and warranty vary by range. Show the product specific data before specification.',
		'ghost'  => '5',
		'color'  => '#141210',
		'image'  => '',
	],
];

// EDITORIAL SPLIT (image + copy)
$niche_split_image   = 'https://natrul.co.uk/wp-content/uploads/YOUR-SPLIT-IMAGE.jpg';
$niche_split_eyebrow = 'Material story';
$niche_split_heading = 'A surface with |provenance.';
$niche_split_body_1  = 'Our floors and wall surfaces are manufactured by Granorte in Portugal, from cork harvested by stripping the bark from the living cork oak. The tree is not cut down. It regrows over around nine years.';
$niche_split_body_2  = 'Emissions, certification and use class are shown by range on each product page and technical sheet, so the claims stay specific to the floor or wall tile being specified.';
$niche_split_pull    = 'Cork does not just look considered. It is considered.';

// WHAT WE PROVIDE (dark section)
$niche_provide_title = 'What we provide';
$niche_provide_items = [
	'Specification support from floor selection through to installation guidance.',
	'Sample packs for client or developer sign-off, with technical data sheets for every product.',
	'Site-specific installation advice — floating or adhesive fix — based on subfloor type and use case. Full installation available, location dependent.',
	'No minimum order. No contract-only catalogue. The same floors, specified properly for your project.',
];

// CLOSE CTA
$niche_close_image   = 'https://natrul.co.uk/wp-content/uploads/YOUR-CTA-IMAGE.jpg';
$niche_close_heading = 'The right floor |changes a room.';
$niche_close_body    = 'Send us the project brief. We will recommend the right floor, get samples to you, and support the specification from there.';
$niche_close_btn     = 'Send us the brief';
$niche_close_url     = '/contact/';

// ─────────────────────────────────────────────────────────────────────────────
// CERT LOGOS — hardcoded, never change
// ─────────────────────────────────────────────────────────────────────────────
$cert_logos = [
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X57_5ebd4744cf8e38c79df50ed9ab3e1e4a.png', 'alt' => 'GREENGUARD Gold certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X90_c2b8fe3b7adfd17cd452532ae6ffc86e.png', 'alt' => 'Cork Mark certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X218_66c5a0896d3a1fdeece44d532e15ad19.png', 'alt' => 'Microban antimicrobial protection' ],
];

// ─────────────────────────────────────────────────────────────────────────────
// HELPERS
// ─────────────────────────────────────────────────────────────────────────────
function niche_accent( string $text ): string {
	if ( strpos( $text, '|' ) === false ) return esc_html( $text );
	$parts = explode( '|', $text, 2 );
	return esc_html( $parts[0] ) . '<em>' . esc_html( $parts[1] ) . '</em>';
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'natrul-niche-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-niche" id="main">

	<!-- ── HERO ─────────────────────────────────────────────────────────── -->
	<section class="natrul-niche__hero natrul-bleed-viewport"
		style="background-image:url('<?php echo esc_url( $niche_hero_image ); ?>');"
		aria-label="<?php echo esc_attr( $niche_eyebrow ); ?>">
		<div class="natrul-niche__hero-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__hero-content">
			<p class="natrul-niche__eyebrow"><?php echo esc_html( $niche_eyebrow ); ?></p>
			<h1 class="natrul-niche__headline"><?php echo niche_accent( $niche_headline ); ?></h1>
			<p class="natrul-niche__sub"><?php echo esc_html( $niche_subheading ); ?></p>
			<div class="natrul-niche__hero-actions">
				<a href="<?php echo esc_url( $niche_cta_primary_url ); ?>" class="natrul-btn natrul-btn--light">
					<?php echo esc_html( $niche_cta_primary ); ?>
				</a>
				<a href="<?php echo esc_url( $niche_cta_secondary_url ); ?>" class="natrul-btn natrul-btn--ghost-light">
					<?php echo esc_html( $niche_cta_secondary ); ?>
				</a>
			</div>
		</div>
		<div class="natrul-hero__scroll-hint" aria-hidden="true"><span>Scroll</span></div>
	</section>

	<!-- ── PROBLEM STATEMENT ─────────────────────────────────────────────── -->
	<section class="natrul-niche__manifesto" data-animate="fade-up">
		<p class="natrul-section-eyebrow"><?php echo esc_html( $niche_problem_eyebrow ); ?></p>
		<h2 class="natrul-niche__manifesto-statement natrul-section-headline">
			<?php echo niche_accent( $niche_problem_statement ); ?>
		</h2>
		<div class="natrul-section-rule natrul-section-rule--center" aria-hidden="true"></div>
		<p class="natrul-section-body natrul-niche__manifesto-body">
			<?php echo esc_html( $niche_problem_body ); ?>
		</p>
	</section>

	<!-- ── THREE FACT PANELS ─────────────────────────────────────────────── -->
	<div class="natrul-fact-panels natrul-bleed-viewport" role="region" aria-label="Why cork works here">
		<?php foreach ( $niche_facts as $i => $fact ) :
			$bg = $fact['image']
				? 'background-color:' . esc_attr( $fact['color'] ) . ';background-image:url(\'' . esc_url( $fact['image'] ) . '\');background-size:cover;background-position:center;'
				: 'background-color:' . esc_attr( $fact['color'] ) . ';';
		?>
		<div class="natrul-fact-panel" style="<?php echo $bg; ?>">
			<div class="natrul-fact-panel__overlay"></div>
			<span class="natrul-fact-panel__bg-ghost" aria-hidden="true"><?php echo esc_html( $fact['ghost'] ); ?></span>
			<div class="natrul-fact-panel__content">
				<?php if ( 0 === $i ) : ?>
				<span class="natrul-fact-panel__section-label">Why cork works here</span>
				<?php endif; ?>
				<span class="natrul-fact-panel__label"><?php echo esc_html( $fact['label'] ); ?></span>
				<h2 class="natrul-fact-panel__number">
					<?php echo esc_html( $fact['number'] ); ?><em><?php echo esc_html( $fact['em'] ); ?></em>
				</h2>
				<div class="natrul-fact-panel__rule"></div>
				<p class="natrul-fact-panel__body"><?php echo esc_html( $fact['body'] ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- ── EDITORIAL SPLIT ───────────────────────────────────────────────── -->
	<section class="natrul-niche__split">
		<div class="natrul-niche__split-image">
			<img src="<?php echo esc_url( $niche_split_image ); ?>"
				alt="<?php echo esc_attr( $niche_eyebrow ); ?> cork flooring"
				loading="lazy">
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( $niche_split_eyebrow ); ?></p>
			<h2 class="natrul-section-headline"><?php echo niche_accent( $niche_split_heading ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( $niche_split_body_1 ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( $niche_split_body_2 ); ?></p>
			<p class="natrul-niche__pull"><?php echo esc_html( $niche_split_pull ); ?></p>
		</div>
	</section>

	<!-- ── CERTIFICATIONS ────────────────────────────────────────────────── -->
	<?php if ( false ) : // TODO Montado: universal GREENGUARD / Cork Mark / Microban badges hidden — show certifications by range on product pages only ?>
	<section class="natrul-cert-row natrul-niche__certs" aria-label="Certifications">
		<div class="natrul-cert-row__inner">
			<?php foreach ( $cert_logos as $logo ) : ?>
			<div class="natrul-cert-row__item">
				<img src="<?php echo esc_url( $logo['src'] ); ?>"
					alt="<?php echo esc_attr( $logo['alt'] ); ?>"
					loading="lazy">
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- ── WHAT WE PROVIDE ───────────────────────────────────────────────── -->
	<section class="natrul-niche__provide">
		<div class="natrul-niche__provide-inner">
			<h2 class="natrul-niche__provide-title"><?php echo esc_html( $niche_provide_title ); ?></h2>
			<ul class="natrul-niche__provide-list">
				<?php foreach ( $niche_provide_items as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- ── CLOSE CTA ─────────────────────────────────────────────────────── -->
	<section class="natrul-niche__close natrul-bleed-viewport"
		style="background-image:url('<?php echo esc_url( $niche_close_image ); ?>');">
		<div class="natrul-niche__close-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__close-inner">
			<h2 class="natrul-niche__close-heading">
				<?php echo niche_accent( $niche_close_heading ); ?>
			</h2>
			<p class="natrul-niche__close-body"><?php echo esc_html( $niche_close_body ); ?></p>
			<a href="<?php echo esc_url( $niche_close_url ); ?>" class="natrul-btn natrul-btn--ghost-light">
				<?php echo esc_html( $niche_close_btn ); ?>
			</a>
		</div>
	</section>

</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
