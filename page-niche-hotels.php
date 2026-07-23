<?php
/**
 * Template Name: Hotels and Hospitality
 * Template Post Type: page
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

// ── Image helper ─────────────────────────────────────────────────────────────
if ( ! function_exists( 'natrul_nh_img' ) ) {
	function natrul_nh_img( string $key ): string {
		$url = get_option( $key, '' );
		if ( $url === '' ) return '';
		return function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $url ) : esc_url( $url );
	}
}

if ( ! function_exists( 'natrul_nh_opt' ) ) {
	function natrul_nh_opt( string $key, string $default = '' ): string {
		if ( '' === $default && function_exists( 'natrul_get_hotels_fields' ) ) {
			$fields  = natrul_get_hotels_fields();
			$default = (string) ( $fields[ $key ]['default'] ?? '' );
		}
		$value = (string) get_option( $key, $default );
		return trim( $value ) === '' ? $default : $value;
	}
}

if ( ! function_exists( 'natrul_nh_accent' ) ) {
	function natrul_nh_accent( string $text ): string {
		if ( strpos( $text, '|' ) === false ) return esc_html( $text );
		$parts = explode( '|', $text, 2 );
		return esc_html( $parts[0] ) . '<em>' . esc_html( $parts[1] ) . '</em>';
	}
}

if ( ! function_exists( 'natrul_nh_provide_line' ) ) {
	function natrul_nh_provide_line( string $text ): string {
		return wp_kses(
			$text,
			[
				'a'      => [
					'href'   => [],
					'title'  => [],
					'target' => [],
					'rel'    => [],
				],
				'strong' => [],
			]
		);
	}
}

if ( ! function_exists( 'natrul_nh_provide_title' ) ) {
	function natrul_nh_provide_title( string $text ): string {
		return preg_replace(
			'/\b(provide)\b/i',
			'<em>$1</em>',
			esc_html( $text ),
			1
		) ?: esc_html( $text );
	}
}

// ── Pull options ─────────────────────────────────────────────────────────────
$hero_img       = natrul_nh_img( 'natrul_nh_hero_image' );
$hero_img_alt   = natrul_nh_opt( 'natrul_nh_hero_image_alt' );
$split1_img     = natrul_nh_img( 'natrul_nh_split1_image' );
$split1_img_alt = natrul_nh_opt( 'natrul_nh_split1_image_alt' );
$split2_img     = natrul_nh_img( 'natrul_nh_split2_image' );
$split2_img_alt = natrul_nh_opt( 'natrul_nh_split2_image_alt' );
$close_img      = natrul_nh_img( 'natrul_nh_close_image' );
$close_img_alt  = natrul_nh_opt( 'natrul_nh_close_image_alt' );
$product1_img   = natrul_nh_img( 'natrul_nh_product1_image' );
$product2_img   = natrul_nh_img( 'natrul_nh_product2_image' );
$gallery        = [];
$gallery_alt    = [];
for ( $i = 1; $i <= 6; $i++ ) {
	$gallery[] = natrul_nh_img( "natrul_nh_gallery_{$i}" );
	$gallery_alt[] = natrul_nh_opt( "natrul_nh_gallery_{$i}_alt" );
}

$cert_logos = [
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X57_5ebd4744cf8e38c79df50ed9ab3e1e4a.png', 'alt' => 'GREENGUARD Gold certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X90_c2b8fe3b7adfd17cd452532ae6ffc86e.png', 'alt' => 'Cork Mark certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X218_66c5a0896d3a1fdeece44d532e15ad19.png', 'alt' => 'Microban antimicrobial protection' ],
];

$seo_title       = natrul_nh_opt( 'natrul_nh_seo_title' );
$seo_description = natrul_nh_opt( 'natrul_nh_seo_description' );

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
<body <?php body_class( 'natrul-niche-page natrul-niche-hotels' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-niche" id="main">

	<!-- HERO -->
	<section class="natrul-niche__hero natrul-bleed-viewport"
		<?php if ( $hero_img ) : ?>style="background-image:url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__hero-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__hero-content">
			<p class="natrul-niche__eyebrow natrul-section-eyebrow natrul-section-eyebrow--dark">
				<?php echo esc_html( natrul_nh_opt( 'natrul_nh_hero_eyebrow', 'Hotels and hospitality' ) ); ?>
			</p>
			<h1 class="natrul-niche__headline">
				<?php echo natrul_nh_accent( natrul_nh_opt( 'natrul_nh_hero_headline', 'Quiet floors with a |material story.' ) ); ?>
			</h1>
			<p class="natrul-niche__sub">
				<?php echo esc_html( natrul_nh_opt( 'natrul_nh_hero_sub', 'Cork floors and wall surfaces for hospitality spaces where warmth, sound and texture matter.' ) ); ?>
			</p>
			<div class="natrul-niche__hero-actions">
				<a href="<?php echo esc_url( natrul_nh_opt( 'natrul_nh_hero_cta1_url', '/product-category/cork-flooring/' ) ); ?>" class="natrul-btn natrul-btn--light">
					<?php echo esc_html( natrul_nh_opt( 'natrul_nh_hero_cta1', 'View the Collection' ) ); ?>
				</a>
				<a href="<?php echo esc_url( natrul_nh_opt( 'natrul_nh_hero_cta2_url', '/order-a-sample/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
					<?php echo esc_html( natrul_nh_opt( 'natrul_nh_hero_cta2', 'Order a Sample' ) ); ?>
				</a>
			</div>
		</div>
		<div class="natrul-hero__scroll-hint" aria-hidden="true"><span>Scroll</span></div>
	</section>

	<!-- MANIFESTO -->
	<section class="natrul-niche__manifesto" data-animate="fade-up">
		<p class="natrul-section-eyebrow">
			<?php echo esc_html( natrul_nh_opt( 'natrul_nh_manifesto_eyebrow', 'The challenge' ) ); ?>
		</p>
		<h2 class="natrul-niche__manifesto-statement natrul-section-headline">
			<?php echo natrul_nh_accent( natrul_nh_opt( 'natrul_nh_manifesto_statement', 'Different spaces ask different things |of a surface.' ) ); ?>
		</h2>
		<div class="natrul-section-rule natrul-section-rule--center" aria-hidden="true"></div>
		<p class="natrul-section-body natrul-niche__manifesto-body">
			<?php echo esc_html( natrul_nh_opt( 'natrul_nh_manifesto_body', 'Hard floors carry footstep impact between floors. Chairs scrape. Ambient noise stacks. Every material decision on a hospitality project either compounds that problem or solves it. Cork flooring for hotels solves it.' ) ); ?>
		</p>
	</section>

	<!-- FACT PANELS -->
	<div class="natrul-fact-panels natrul-bleed-viewport">
		<?php
		$facts = [
			[ 'natrul_nh_fact1_label', 'natrul_nh_fact1_number', 'natrul_nh_fact1_em', 'natrul_nh_fact1_body', 'Acoustic', 'Up to 19dB', '', 'Up to 19dB depending on range. Use the exact product page figure for specification.', 'QUIET', '#100e08' ],
			[ 'natrul_nh_fact2_label', 'natrul_nh_fact2_number', 'natrul_nh_fact2_em', 'natrul_nh_fact2_body', 'Thermal', 'Warm', ' underfoot', 'Cork feels naturally warmer underfoot than harder finishes.', 'WARMTH', '#161209' ],
			[ 'natrul_nh_fact3_label', 'natrul_nh_fact3_number', 'natrul_nh_fact3_em', 'natrul_nh_fact3_body', 'Durability', 'By range', '', 'Use class and warranty vary by range. Show the product specific data before specification.', 'ENDURE', '#100e08' ],
		];
		foreach ( $facts as $i => $f ) :
		?>
		<div class="natrul-fact-panel" style="background-color:<?php echo esc_attr( $f[9] ); ?>;">
			<span class="natrul-fact-panel__bg-ghost" aria-hidden="true"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_fact' . ( $i + 1 ) . '_ghost', $f[8] ) ); ?></span>
			<div class="natrul-fact-panel__content">
				<span class="natrul-fact-panel__section-label<?php echo 0 === $i ? '' : ' natrul-fact-panel__section-label--spacer'; ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>Why cork works here</span>
				<span class="natrul-fact-panel__label"><?php echo esc_html( natrul_nh_opt( $f[0], $f[4] ) ); ?></span>
				<h2 class="natrul-fact-panel__number">
					<?php echo esc_html( natrul_nh_opt( $f[1], $f[5] ) ); ?><em><?php echo esc_html( natrul_nh_opt( $f[2], $f[6] ) ); ?></em>
				</h2>
				<div class="natrul-fact-panel__rule"></div>
				<p class="natrul-fact-panel__body"><?php echo esc_html( natrul_nh_opt( $f[3], $f[7] ) ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>


	<!-- CERTIFICATIONS -->
	<?php if ( false ) : // TODO Montado: universal GREENGUARD / Cork Mark / Microban badges hidden — show certifications by range on product pages only ?>
	<section class="natrul-cert-row natrul-niche__certs" aria-label="Certifications">
		<p class="natrul-niche__certs-label">Certified performance</p>
		<div class="natrul-cert-row__inner">
			<?php foreach ( $cert_logos as $logo ) : ?>
			<div class="natrul-cert-row__item">
				<img src="<?php echo esc_url( $logo['src'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" loading="lazy">
			</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- SPLIT 1 — PROVENANCE (image left) -->
	<section class="natrul-niche__split">
		<div class="natrul-niche__split-image">
			<?php if ( $split1_img ) : ?>
			<img src="<?php echo esc_url( $split1_img ); ?>" alt="<?php echo esc_attr( $split1_img_alt ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split1_eyebrow', 'Material story' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_nh_accent( natrul_nh_opt( 'natrul_nh_split1_heading', 'A surface with |provenance.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split1_body1', '' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split1_body2', '' ) ); ?></p>
			<p class="natrul-niche__pull"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split1_pull', '' ) ); ?></p>
		</div>
	</section>

	<!-- SPLIT 2 — CORK ORIGIN (image right) -->
	<section class="natrul-niche__split natrul-niche__split--reversed">
		<div class="natrul-niche__split-image">
			<?php if ( $split2_img ) : ?>
			<img src="<?php echo esc_url( $split2_img ); ?>" alt="<?php echo esc_attr( $split2_img_alt ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split2_eyebrow', 'The material' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_nh_accent( natrul_nh_opt( 'natrul_nh_split2_heading', 'Grown once. |Harvested forever.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split2_body1', '' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nh_opt( 'natrul_nh_split2_body2', '' ) ); ?></p>
		</div>
	</section>


	<!-- PRODUCT CARDS -->
	<section class="natrul-niche__products">
		<div class="natrul-niche__products-header">
			<p class="natrul-section-eyebrow">Floors we specify here</p>
			<h2 class="natrul-section-headline">Selected for <em><?php echo esc_html( natrul_nh_opt( 'natrul_nh_hero_eyebrow', 'hospitality' ) ); ?></em></h2>
		</div>
		<div class="natrul-niche__products-grid">
			<?php
			$cards = [
				[ $product1_img, 'natrul_nh_product1_range', 'natrul_nh_product1_name', 'natrul_nh_product1_reason', 'natrul_nh_product1_url', 'Naturals', 'Natural cork floors.', '', '/product-category/cork-flooring/' ],
				[ $product2_img, 'natrul_nh_product2_range', 'natrul_nh_product2_name', 'natrul_nh_product2_reason', 'natrul_nh_product2_url', 'Walltrend', 'Cork wall surfaces.', '', '/product-category/wallcoverings/' ],
			];
			foreach ( $cards as $card ) :
				[ $img, $range_key, $name_key, $reason_key, $url_key, $range_def, $name_def, $reason_def, $url_def ] = $card;
			?>
			<div class="natrul-niche__product-card">
				<div class="natrul-niche__product-image">
					<?php if ( $img ) : ?>
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( natrul_nh_opt( $name_key, $name_def ) ); ?>" loading="lazy">
					<?php else : ?>
					<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</div>
				<div class="natrul-niche__product-body">
					<span class="natrul-niche__product-range"><?php echo esc_html( natrul_nh_opt( $range_key, $range_def ) ); ?></span>
					<h3 class="natrul-niche__product-name"><?php echo esc_html( natrul_nh_opt( $name_key, $name_def ) ); ?></h3>
					<p class="natrul-niche__product-reason natrul-section-body"><?php echo esc_html( natrul_nh_opt( $reason_key, $reason_def ) ); ?></p>
					<a href="<?php echo esc_url( natrul_nh_opt( $url_key, $url_def ) ); ?>" class="natrul-niche__product-link">
						View <?php echo esc_html( natrul_nh_opt( $range_key, $range_def ) ); ?>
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
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $gallery_alt[ $i ] ?? '' ); ?>" loading="lazy">
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<!-- WHAT WE PROVIDE -->
	<section class="natrul-niche__provide">
		<div class="natrul-niche__provide-inner">
			<h2 class="natrul-niche__provide-title">
				<?php echo natrul_nh_provide_title( natrul_nh_opt( 'natrul_nh_provide_title', 'What we provide' ) ); ?>
			</h2>
			<ul class="natrul-niche__provide-list">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<li><?php echo natrul_nh_provide_line( natrul_nh_opt( "natrul_nh_provide_item{$i}", '' ) ); ?></li>
				<?php endfor; ?>
			</ul>
		</div>
	</section>

	<!-- FOUNDER NOTE -->
	<section class="natrul-niche__founder-note" data-animate="fade-up">
		<div class="natrul-niche__founder-note-inner">
			<p class="natrul-section-eyebrow">
				<?php echo esc_html( natrul_nh_opt( 'natrul_nh_founder_note_title', 'A note from our founder' ) ); ?>
			</p>
			<blockquote class="natrul-niche__founder-quote">
				<p><?php echo esc_html( natrul_nh_opt( 'natrul_nh_founder_note_quote', '"The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live."' ) ); ?></p>
				<cite><?php echo esc_html( natrul_nh_opt( 'natrul_nh_founder_note_name', 'Steven Myers' ) ); ?></cite>
			</blockquote>
		</div>
	</section>

	<!-- CLOSE CTA -->
	<section class="natrul-niche__close natrul-bleed-viewport"
		<?php if ( $close_img ) : ?>style="background-image:url('<?php echo esc_url( $close_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__close-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__close-inner">
			<h2 class="natrul-niche__close-heading">
				<?php echo natrul_nh_accent( natrul_nh_opt( 'natrul_nh_close_heading', 'The right floor |changes a room.' ) ); ?>
			</h2>
			<p class="natrul-niche__close-body">
				<?php echo esc_html( natrul_nh_opt( 'natrul_nh_close_body', 'Send the project brief. Montado will recommend the right cork range and provide samples and data for review.' ) ); ?>
			</p>
			<a href="<?php echo esc_url( natrul_nh_opt( 'natrul_nh_close_cta_url', '/contact/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
				<?php echo esc_html( natrul_nh_opt( 'natrul_nh_close_cta', 'Send us the brief' ) ); ?>
			</a>
		</div>
	</section>


</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>






