<?php
/**
 * Template Name: Yoga Studios and Wellness Spaces
 * Template Post Type: page
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

// ── Image helper ─────────────────────────────────────────────────────────────
if ( ! function_exists( 'natrul_ny_img' ) ) {
	function natrul_ny_img( string $key ): string {
		$url = get_option( $key, '' );
		if ( $url === '' ) return '';
		return function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $url ) : esc_url( $url );
	}
}

if ( ! function_exists( 'natrul_ny_opt' ) ) {
	function natrul_ny_opt( string $key, string $default = '' ): string {
		if ( '' === $default && function_exists( 'natrul_get_yoga_fields' ) ) {
			$fields  = natrul_get_yoga_fields();
			$default = (string) ( $fields[ $key ]['default'] ?? '' );
		}
		$value = (string) get_option( $key, $default );
		return trim( $value ) === '' ? $default : $value;
	}
}

if ( ! function_exists( 'natrul_ny_accent' ) ) {
	function natrul_ny_accent( string $text ): string {
		if ( strpos( $text, '|' ) === false ) return esc_html( $text );
		$parts = explode( '|', $text, 2 );
		return esc_html( $parts[0] ) . '<em>' . esc_html( $parts[1] ) . '</em>';
	}
}

if ( ! function_exists( 'natrul_ny_provide_line' ) ) {
	function natrul_ny_provide_line( string $text ): string {
		$leads = [
			'Specification support',
			'Sample service.',
			'The cut sheet.',
			'The aftercare guide.',
		];

		foreach ( $leads as $lead ) {
			if ( 0 === strpos( $text, $lead ) ) {
				$rest = trim( substr( $text, strlen( $lead ) ) );
				return '<span class="natrul-niche__provide-lead">' . esc_html( $lead ) . '</span>' . ( $rest ? ' ' . esc_html( $rest ) : '' );
			}
		}

		return esc_html( $text );
	}
}

if ( ! function_exists( 'natrul_ny_provide_title' ) ) {
	function natrul_ny_provide_title( string $text ): string {
		return preg_replace(
			'/\b(provide)\b/i',
			'<em>$1</em>',
			esc_html( $text ),
			1
		) ?: esc_html( $text );
	}
}

if ( ! function_exists( 'natrul_ny_steven_heading' ) ) {
	function natrul_ny_steven_heading( string $text ): string {
		$normalized = ltrim( $text, '|' );
		if ( 'Thirty years. Hundreds of projects.' === $normalized ) {
			return 'Thirty years. <em>Hundreds of projects.</em>';
		}

		return natrul_ny_accent( $text );
	}
}

// ── Pull options ─────────────────────────────────────────────────────────────
$hero_img      = natrul_ny_img( 'natrul_ny_hero_image' );
$split1_img    = natrul_ny_img( 'natrul_ny_split1_image' );
$split2_img    = natrul_ny_img( 'natrul_ny_split2_image' );
$steven_img    = natrul_ny_img( 'natrul_ny_steven_image' );
$close_img     = natrul_ny_img( 'natrul_ny_close_image' );
$product1_img  = natrul_ny_img( 'natrul_ny_product1_image' );
$product2_img  = natrul_ny_img( 'natrul_ny_product2_image' );
$gallery       = [];
$gallery_alt   = [];
for ( $i = 1; $i <= 6; $i++ ) {
	$gallery[] = natrul_ny_img( "natrul_ny_gallery_{$i}" );
	$gallery_alt[] = natrul_ny_opt( "natrul_ny_gallery_{$i}_alt" );
}

$cert_logos = [
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X57_5ebd4744cf8e38c79df50ed9ab3e1e4a.png', 'alt' => 'GREENGUARD Gold certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X90_c2b8fe3b7adfd17cd452532ae6ffc86e.png', 'alt' => 'Cork Mark certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X218_66c5a0896d3a1fdeece44d532e15ad19.png', 'alt' => 'Microban antimicrobial protection' ],
];

$projects = array_filter( array_map( 'trim', explode( "\n", natrul_ny_opt( 'natrul_ny_projects_list', "Yoga studios\nPilates spaces\nWellness rooms\nResidential gyms\nTreatment rooms\nCalm commercial interiors" ) ) ) );

$steven_lines = array_filter( array_map( 'trim', explode( "\n", natrul_ny_opt( 'natrul_ny_steven_projects', "Yoga studios. Dance academies.\nPilates and movement studios.\nWellness retreats.\nResidential gyms.\nSports performance facilities." ) ) ) );

$seo_title       = get_option( 'natrul_ny_seo_title', '' );
$seo_description = get_option( 'natrul_ny_seo_description', '' );

if ( ! $seo_title ) {
	$seo_title = get_the_title() . ' | Natrul';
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
<body <?php body_class( 'natrul-niche-page natrul-niche-hotels natrul-niche-yoga' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-niche" id="main">

	<!-- HERO -->
	<section class="natrul-niche__hero natrul-bleed-viewport"
		<?php if ( $hero_img ) : ?>style="background-image:url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__hero-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__hero-content">
			<p class="natrul-niche__eyebrow natrul-section-eyebrow natrul-section-eyebrow--dark">
				<?php echo esc_html( natrul_ny_opt( 'natrul_ny_hero_eyebrow', 'Yoga and wellness spaces' ) ); ?>
			</p>
			<h1 class="natrul-niche__headline">
				<?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_hero_headline', 'A quieter surface for |movement.' ) ); ?>
			</h1>
			<p class="natrul-niche__sub">
				<?php echo esc_html( natrul_ny_opt( 'natrul_ny_hero_sub', 'Cork flooring feels warm, softens impact and helps reduce sound, with exact performance depending on the range.' ) ); ?>
			</p>
			<div class="natrul-niche__hero-actions">
				<a href="<?php echo esc_url( natrul_ny_opt( 'natrul_ny_hero_cta1_url', '/product-category/cork-flooring/' ) ); ?>" class="natrul-btn natrul-btn--light">
					<?php echo esc_html( natrul_ny_opt( 'natrul_ny_hero_cta1', 'View the Collection' ) ); ?>
				</a>
				<a href="<?php echo esc_url( natrul_ny_opt( 'natrul_ny_hero_cta2_url', '/order-a-sample/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
					<?php echo esc_html( natrul_ny_opt( 'natrul_ny_hero_cta2', 'Order a Sample' ) ); ?>
				</a>
			</div>
		</div>
		<div class="natrul-hero__scroll-hint" aria-hidden="true"><span>Scroll</span></div>
	</section>

	<!-- MANIFESTO -->
	<section class="natrul-niche__manifesto" data-animate="fade-up">
		<p class="natrul-section-eyebrow">
			<?php echo esc_html( natrul_ny_opt( 'natrul_ny_manifesto_eyebrow', 'The challenge' ) ); ?>
		</p>
		<h2 class="natrul-niche__manifesto-statement natrul-section-headline">
			<?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_manifesto_statement', 'A studio floor should support the room, |not fight it.' ) ); ?>
		</h2>
		<div class="natrul-section-rule natrul-section-rule--center" aria-hidden="true"></div>
		<p class="natrul-section-body natrul-niche__manifesto-body">
			<?php echo esc_html( natrul_ny_opt( 'natrul_ny_manifesto_body', 'Hard floors return force. Joints absorb what the surface refuses. Every material decision in a studio either supports the practice or taxes it. Cork supports it.' ) ); ?>
		</p>
	</section>

	<!-- FACT PANELS -->
	<div class="natrul-fact-panels natrul-bleed-viewport">
		<?php
		$facts = [
			[ 'natrul_ny_fact1_label', 'natrul_ny_fact1_number', 'natrul_ny_fact1_em', 'natrul_ny_fact1_body', 'Acoustic', 'Up to 19dB', '', 'Up to 19dB depending on range. Use the exact product page figure for specification.', 'QUIET', '#100e08' ],
			[ 'natrul_ny_fact2_label', 'natrul_ny_fact2_number', 'natrul_ny_fact2_em', 'natrul_ny_fact2_body', 'Thermal', 'Warm', ' underfoot', 'Cork feels naturally warmer underfoot than harder finishes.', 'WARMTH', '#161209' ],
			[ 'natrul_ny_fact3_label', 'natrul_ny_fact3_number', 'natrul_ny_fact3_em', 'natrul_ny_fact3_body', 'Cushioned response', 'By range', '', 'Cork\'s natural cell structure gives a resilient feel underfoot. Suitability still depends on the range, installation and use.', 'GROUND', '#100e08' ],
		];
		foreach ( $facts as $i => $f ) :
		?>
		<div class="natrul-fact-panel" style="background-color:<?php echo esc_attr( $f[9] ); ?>;">
			<span class="natrul-fact-panel__bg-ghost" aria-hidden="true"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_fact' . ( $i + 1 ) . '_ghost', $f[8] ) ); ?></span>
			<div class="natrul-fact-panel__content">
				<span class="natrul-fact-panel__section-label<?php echo 0 === $i ? '' : ' natrul-fact-panel__section-label--spacer'; ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>Why cork works here</span>
				<span class="natrul-fact-panel__label"><?php echo esc_html( natrul_ny_opt( $f[0], $f[4] ) ); ?></span>
				<h2 class="natrul-fact-panel__number">
					<?php echo esc_html( natrul_ny_opt( $f[1], $f[5] ) ); ?><em><?php echo esc_html( natrul_ny_opt( $f[2], $f[6] ) ); ?></em>
				</h2>
				<div class="natrul-fact-panel__rule"></div>
				<p class="natrul-fact-panel__body"><?php echo esc_html( natrul_ny_opt( $f[3], $f[7] ) ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- SPLIT 1 — PROVENANCE (image left) -->
	<section class="natrul-niche__split">
		<div class="natrul-niche__split-image">
			<?php if ( $split1_img ) : ?>
			<img src="<?php echo esc_url( $split1_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_ny_split1_image_alt', $split1_img, 'Cork flooring for yoga studios showing warmth and acoustic performance' ) ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split1_eyebrow', 'Material story' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_split1_heading', 'A surface with |provenance.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split1_body1', '' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split1_body2', '' ) ); ?></p>
			<p class="natrul-niche__pull"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split1_pull', '' ) ); ?></p>
		</div>
	</section>

	<!-- SPLIT 2 — CORK ORIGIN (image right) -->
	<section class="natrul-niche__split natrul-niche__split--reversed">
		<div class="natrul-niche__split-image">
			<?php if ( $split2_img ) : ?>
			<img src="<?php echo esc_url( $split2_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_ny_split2_image_alt', $split2_img, 'Cork oak forest - sustainable source material for studio flooring' ) ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split2_eyebrow', 'The material' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_split2_heading', 'Grown once. |Harvested forever.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split2_body1', '' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_split2_body2', '' ) ); ?></p>
		</div>
	</section>

	<!-- CERTIFICATIONS -->
	<?php if ( false ) : // TODO Montado: universal GREENGUARD / Cork Mark / Microban badges hidden — show certifications by range on product pages only ?>
	<section class="natrul-cert-row natrul-niche__certs" aria-label="Certifications">
		<div class="natrul-cert-row__inner">
			<?php foreach ( $cert_logos as $logo ) : ?>
			<div class="natrul-cert-row__item">
				<img src="<?php echo esc_url( $logo['src'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" loading="lazy">
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- STEVEN -->
	<section class="natrul-niche__steven">
		<div class="natrul-niche__steven-image">
			<?php if ( $steven_img ) : ?>
			<img src="<?php echo esc_url( $steven_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_ny_steven_image_alt', $steven_img, 'Steven Myers - Montado founder and flooring specialist') ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__steven-text" data-animate="fade-up">
			<p class="natrul-niche__steven-eyebrow"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_steven_eyebrow', 'The specification difference' ) ); ?></p>
			<h2 class="natrul-niche__steven-heading">
				<?php echo natrul_ny_steven_heading( natrul_ny_opt( 'natrul_ny_steven_heading', 'Thirty years. |Hundreds of projects.' ) ); ?>
			</h2>
			<?php if ( $steven_lines ) : ?>
			<div class="natrul-niche__steven-projects">
				<?php foreach ( $steven_lines as $line ) : ?>
				<span><?php echo esc_html( $line ); ?></span>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<div class="natrul-section-rule" style="background:rgba(146,116,58,0.4);margin:0.5rem 0;" aria-hidden="true"></div>
			<p class="natrul-niche__steven-body"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_steven_body', '' ) ); ?></p>
			<div class="natrul-niche__steven-direct">
				<p><?php echo esc_html( natrul_ny_opt( 'natrul_ny_steven_direct', 'Direct access. The person who answers knows the product, the trade, and your project.' ) ); ?></p>
			</div>
		</div>
	</section>

	<!-- PRODUCT CARDS -->
	<section class="natrul-niche__products">
		<div class="natrul-niche__products-header">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ny_opt( 'natrul_ny_products_eyebrow', 'Floors we specify here' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_products_heading', 'Selected for |wellness' ) ); ?></h2>
		</div>
		<div class="natrul-niche__products-grid">
			<?php
			$cards = [
				[ $product1_img, 'natrul_ny_product1_range', 'natrul_ny_product1_name', 'natrul_ny_product1_reason', 'natrul_ny_product1_url', 'Naturals', 'Natural cork floors.', '', '/product-category/cork-flooring/' ],
				[ $product2_img, 'natrul_ny_product2_range', 'natrul_ny_product2_name', 'natrul_ny_product2_reason', 'natrul_ny_product2_url', 'Walltrend', 'Cork wall surfaces.', '', '/product-category/wallcoverings/' ],
			];
			foreach ( $cards as $card ) :
				[ $img, $range_key, $name_key, $reason_key, $url_key, $range_def, $name_def, $reason_def, $url_def ] = $card;
			?>
			<div class="natrul-niche__product-card">
				<div class="natrul-niche__product-image">
					<?php if ( $img ) : ?>
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( natrul_ny_opt( $name_key, $name_def ) ); ?>" loading="lazy">
					<?php else : ?>
					<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</div>
				<div class="natrul-niche__product-body">
					<span class="natrul-niche__product-range"><?php echo esc_html( natrul_ny_opt( $range_key, $range_def ) ); ?></span>
					<h3 class="natrul-niche__product-name"><?php echo esc_html( natrul_ny_opt( $name_key, $name_def ) ); ?></h3>
					<p class="natrul-niche__product-reason natrul-section-body"><?php echo esc_html( natrul_ny_opt( $reason_key, $reason_def ) ); ?></p>
					<a href="<?php echo esc_url( natrul_ny_opt( $url_key, $url_def ) ); ?>" class="natrul-niche__product-link">
						View <?php echo esc_html( natrul_ny_opt( $range_key, $range_def ) ); ?>
					</a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- GALLERY -->
	<?php if ( array_filter( $gallery ) ) : ?>
	<div class="natrul-niche__gallery">
		<?php
		$classes = [ 'natrul-niche__gallery-item--tall', '', 'natrul-niche__gallery-item--wide', '', '', '' ];
		foreach ( $gallery as $i => $img ) :
			if ( ! $img ) continue;
		?>
		<div class="natrul-niche__gallery-item <?php echo esc_attr( $classes[ $i ] ?? '' ); ?>">
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_ny_gallery_' . ( $i + 1 ) . '_alt', $img, $gallery_alt[ $i ] ?? 'Cork flooring for yoga and wellness spaces' ) ); ?>" loading="lazy">
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<!-- PROJECTS
		Locked niche template section: keep the layout, typography, spacing, grid,
		divider lines, background, alignment, and responsive behavior identical
		across all niche pages. Only change the eyebrow, heading, amber emphasis,
		and project/client list text.
	-->
	<section class="natrul-niche__projects">
		<div class="natrul-niche__projects-inner">
			<div class="natrul-niche__projects-header">
				<p class="natrul-section-eyebrow natrul-section-eyebrow--dark">
					<?php echo esc_html( natrul_ny_opt( 'natrul_ny_projects_eyebrow', 'Thirty years of project work' ) ); ?>
				</p>
				<h2 class="natrul-section-headline natrul-section-headline--dark">
					<?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_projects_heading', 'Specified and |installed.' ) ); ?>
				</h2>
			</div>
			<div class="natrul-niche__projects-grid">
				<?php foreach ( $projects as $project ) : ?>
				<div class="natrul-niche__project-row">
					<span><?php echo esc_html( $project ); ?></span>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- WHAT WE PROVIDE -->
	<section class="natrul-niche__provide">
		<div class="natrul-niche__provide-inner">
			<h2 class="natrul-niche__provide-title">
				<?php echo natrul_ny_provide_title( natrul_ny_opt( 'natrul_ny_provide_title', 'What we provide' ) ); ?>
			</h2>
			<ul class="natrul-niche__provide-list">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<li><?php echo natrul_ny_provide_line( natrul_ny_opt( "natrul_ny_provide_item{$i}", '' ) ); ?></li>
				<?php endfor; ?>
			</ul>
		</div>
	</section>

	<!-- CLOSE CTA -->
	<section class="natrul-niche__close natrul-bleed-viewport"
		<?php if ( $close_img ) : ?>style="background-image:url('<?php echo esc_url( $close_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__close-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__close-inner">
			<h2 class="natrul-niche__close-heading">
				<?php echo natrul_ny_accent( natrul_ny_opt( 'natrul_ny_close_heading', 'The right floor |grounds a room.' ) ); ?>
			</h2>
			<p class="natrul-niche__close-body">
				<?php echo esc_html( natrul_ny_opt( 'natrul_ny_close_body', 'Send the studio brief. We will recommend the right range, send samples and share the technical data you need.' ) ); ?>
			</p>
			<a href="<?php echo esc_url( natrul_ny_opt( 'natrul_ny_close_cta_url', '/contact/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
				<?php echo esc_html( natrul_ny_opt( 'natrul_ny_close_cta', 'Send us the brief' ) ); ?>
			</a>
		</div>
	</section>

</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
