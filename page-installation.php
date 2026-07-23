<?php
/**
 * Template Name: Installation
 * Template Post Type: page
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

// Image helper.
if ( ! function_exists( 'natrul_ni_img' ) ) {
	function natrul_ni_img( string $key ): string {
		$url = (string) get_option( $key, '' );
		if ( trim( $url ) === '' && function_exists( 'natrul_get_installation_fields' ) ) {
			$fields = natrul_get_installation_fields();
			$url    = (string) ( $fields[ $key ]['default'] ?? '' );
		}
		if ( trim( $url ) === '' ) return '';
		return function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $url ) : esc_url( $url );
	}
}

if ( ! function_exists( 'natrul_ni_opt' ) ) {
	function natrul_ni_opt( string $key, string $default = '' ): string {
		if ( '' === $default && function_exists( 'natrul_get_installation_fields' ) ) {
			$fields  = natrul_get_installation_fields();
			$default = (string) ( $fields[ $key ]['default'] ?? '' );
		}
		$value = (string) get_option( $key, $default );
		return trim( $value ) === '' ? $default : $value;
	}
}

if ( ! function_exists( 'natrul_ni_accent' ) ) {
	function natrul_ni_accent( string $text ): string {
		if ( strpos( $text, '|' ) !== false ) {
			$parts = explode( '|', $text, 2 );
			return esc_html( $parts[0] ) . '<em class="natrul-installation__accent">' . esc_html( $parts[1] ) . '</em>';
		}

		$escaped = esc_html( $text );
		if ( preg_match( '/laid properly\.?/i', $text ) ) {
			return preg_replace( '/(laid properly\.?)/i', '<em class="natrul-installation__accent">$1</em>', $escaped, 1 );
		}

		return $escaped;
	}
}

if ( ! function_exists( 'natrul_ni_provide_line' ) ) {
	function natrul_ni_provide_line( string $text ): string {
		$allowed = [
			'a'      => [ 'href' => [], 'title' => [], 'target' => [], 'rel' => [] ],
			'strong' => [],
			'br'     => [],
		];
		$leads = [
			'Guide quote',
			'Site visit',
			'Subfloor preparation',
			'Five year guarantee',
		];

		foreach ( $leads as $lead ) {
			if ( 0 === strpos( wp_strip_all_tags( $text ), $lead ) ) {
				if ( 0 === strpos( $text, '<strong>' . $lead . '</strong>' ) ) {
					return wp_kses( $text, $allowed );
				}
				$rest = trim( substr( $text, strlen( $lead ) ) );
				return '<span class="natrul-niche__provide-lead">' . esc_html( $lead ) . '</span>' . ( $rest ? ' ' . wp_kses( $rest, $allowed ) : '' );
			}
		}

		return wp_kses( $text, $allowed );
	}
}

if ( ! function_exists( 'natrul_ni_provide_title' ) ) {
	function natrul_ni_provide_title( string $text ): string {
		return preg_replace(
			'/\b(offer)\b/i',
			'<em>$1</em>',
			esc_html( $text ),
			1
		) ?: esc_html( $text );
	}
}

if ( ! function_exists( 'natrul_ni_steven_heading' ) ) {
	function natrul_ni_steven_heading( string $text ): string {
		return natrul_ni_accent( $text );
	}
}

// ── Pull options ─────────────────────────────────────────────────────────────
$hero_img       = natrul_ni_img( 'natrul_ni_hero_image' );
$hero_img_alt   = natrul_ni_opt( 'natrul_ni_hero_image_alt' );
$split1_img     = natrul_ni_img( 'natrul_ni_split1_image' );
$split1_img_alt = natrul_ni_opt( 'natrul_ni_split1_image_alt' );
$split2_img     = natrul_ni_img( 'natrul_ni_split2_image' );
$split2_img_alt = natrul_ni_opt( 'natrul_ni_split2_image_alt' );
$steven_img     = natrul_ni_img( 'natrul_ni_steven_image' );
$steven_img_alt = natrul_ni_opt( 'natrul_ni_steven_image_alt' );
$close_img      = natrul_ni_img( 'natrul_ni_close_image' );
$close_img_alt  = natrul_ni_opt( 'natrul_ni_close_image_alt' );
$product1_img   = natrul_ni_img( 'natrul_ni_product1_image' );
$product2_img   = natrul_ni_img( 'natrul_ni_product2_image' );
$gallery        = [];
$gallery_alt    = [];
for ( $i = 1; $i <= 6; $i++ ) {
	$gallery[] = natrul_ni_img( "natrul_ni_gallery_{$i}" );
	$gallery_alt[] = natrul_ni_opt( "natrul_ni_gallery_{$i}_alt" );
}

$cert_logos = [
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X57_5ebd4744cf8e38c79df50ed9ab3e1e4a.png', 'alt' => 'GREENGUARD Gold certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X90_c2b8fe3b7adfd17cd452532ae6ffc86e.png', 'alt' => 'Cork Mark certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X218_66c5a0896d3a1fdeece44d532e15ad19.png', 'alt' => 'Microban antimicrobial protection' ],
];

$steven_lines = array_filter( array_map( 'trim', explode( "\n", natrul_ni_opt( 'natrul_ni_steven_projects', '' ) ) ) );
$venue_lines = array_filter( array_map( 'trim', explode( "\n", natrul_ni_opt( 'natrul_ni_venue_list', "Hampshire\nWiltshire\nDorset\nSurrey\nLondon" ) ) ) );
$seo_title       = natrul_ni_opt( 'natrul_ni_seo_title' );
$seo_description = natrul_ni_opt( 'natrul_ni_seo_description' );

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
<body <?php body_class( 'natrul-niche-page natrul-installation' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-niche" id="main">

	<!-- HERO -->
	<section class="natrul-niche__hero natrul-bleed-viewport"
		<?php if ( $hero_img ) : ?>style="background-image:url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__hero-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__hero-content">
			<p class="natrul-niche__eyebrow natrul-section-eyebrow natrul-section-eyebrow--dark">
				<?php echo esc_html( natrul_ni_opt( 'natrul_ni_hero_eyebrow', 'Installation' ) ); ?>
			</p>
			<h1 class="natrul-niche__headline">
				<?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_hero_headline', 'Cork needs the right |preparation.' ) ); ?>
			</h1>
			<p class="natrul-niche__sub">
				<?php echo esc_html( natrul_ni_opt( 'natrul_ni_hero_sub', 'Professional cork flooring installation and practical guidance for Montado floors, from subfloor checks to the final finish.' ) ); ?>
			</p>
			<div class="natrul-niche__hero-actions">
				<a href="<?php echo esc_url( natrul_ni_opt( 'natrul_ni_hero_cta1_url', '/contact/' ) ); ?>" class="natrul-btn natrul-btn--light">
					<?php echo esc_html( natrul_ni_opt( 'natrul_ni_hero_cta1', 'Discuss Your Project' ) ); ?>
				</a>
				<a href="<?php echo esc_url( natrul_ni_opt( 'natrul_ni_hero_cta2_url', '/contact/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
					<?php echo esc_html( natrul_ni_opt( 'natrul_ni_hero_cta2', 'Request a Guide Quote' ) ); ?>
				</a>
			</div>
		</div>
		<div class="natrul-hero__scroll-hint" aria-hidden="true"><span>Scroll</span></div>
	</section>

	<!-- MANIFESTO -->
	<section class="natrul-niche__manifesto" data-animate="fade-up">
		<p class="natrul-section-eyebrow">
			<?php echo esc_html( natrul_ni_opt( 'natrul_ni_manifesto_eyebrow', 'The standard' ) ); ?>
		</p>
		<h2 class="natrul-niche__manifesto-statement natrul-section-headline">
			<?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_manifesto_statement', 'The floor is only as good as |what sits beneath it.' ) ); ?>
		</h2>
		<div class="natrul-section-rule natrul-section-rule--center" aria-hidden="true"></div>
		<p class="natrul-section-body natrul-niche__manifesto-body">
			<?php echo esc_html( natrul_ni_opt( 'natrul_ni_manifesto_body', 'Cork is forgiving underfoot, but it is not forgiving of poor preparation. Subfloor moisture, flatness, acclimatisation, expansion gaps and the right adhesive or barrier all matter. Montado keeps installation guidance specific to the product being fitted.' ) ); ?>
		</p>
	</section>

	<!-- FACT PANELS -->
	<div class="natrul-fact-panels natrul-bleed-viewport">
		<?php
		$facts = [
			[ 'natrul_ni_fact1_label', 'natrul_ni_fact1_number', 'natrul_ni_fact1_em', 'natrul_ni_fact1_body', 'Experience', '30 years', '', 'Practical flooring experience across residential and commercial projects.', 'EXPERIENCE', '#100e08' ],
			[ 'natrul_ni_fact2_label', 'natrul_ni_fact2_number', 'natrul_ni_fact2_em', 'natrul_ni_fact2_body', 'Workmanship', '5 year', '', 'Montado approved installations are backed by a five year workmanship guarantee where agreed in writing.', 'GUARANTEE', '#161209' ],
			[ 'natrul_ni_fact3_label', 'natrul_ni_fact3_number', 'natrul_ni_fact3_em', 'natrul_ni_fact3_body', 'Underfloor heating', 'By range', '', 'Underfloor heating compatibility depends on the product and installation method. Follow the relevant Granorte guide and surface temperature limit.', 'COMPATIBLE', '#100e08' ],
		];
		foreach ( $facts as $i => $f ) :
		?>
		<div class="natrul-fact-panel" style="background-color:<?php echo esc_attr( $f[9] ); ?>;">
			<span class="natrul-fact-panel__bg-ghost" aria-hidden="true"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_fact' . ( $i + 1 ) . '_ghost', $f[8] ) ); ?></span>
			<div class="natrul-fact-panel__content">
				<span class="natrul-fact-panel__label"><?php echo esc_html( natrul_ni_opt( $f[0], $f[4] ) ); ?></span>
				<h2 class="natrul-fact-panel__number">
					<?php echo esc_html( natrul_ni_opt( $f[1], $f[5] ) ); ?><em><?php echo esc_html( natrul_ni_opt( $f[2], $f[6] ) ); ?></em>
				</h2>
				<div class="natrul-fact-panel__rule"></div>
				<p class="natrul-fact-panel__body"><?php echo esc_html( natrul_ni_opt( $f[3], $f[7] ) ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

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

	<!-- SPLIT 1: PROVENANCE (image left) -->
	<section class="natrul-niche__split">
		<div class="natrul-niche__split-image">
			<?php if ( $split1_img ) : ?>
			<img src="<?php echo esc_url( $split1_img ); ?>" alt="<?php echo esc_attr( $split1_img_alt ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split1_eyebrow', 'Preparation' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_split1_heading', 'Preparation is the quiet |part of the job.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split1_body1', 'The best floors usually fail or succeed before the first plank is laid. Moisture readings, flatness, acclimatisation, adhesive choice and expansion gaps are not extras. They are the work.') ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split1_body2', 'Montado can advise from photographs and measurements first, then confirm what is needed before installation begins.') ); ?></p>
			<p class="natrul-niche__pull"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split1_pull', 'The details that don\'t show are usually the ones that matter most.' ) ); ?></p>
		</div>
	</section>

	<!-- SPLIT 2: CORK ORIGIN (image right) -->
	<section class="natrul-niche__split natrul-niche__split--reversed">
		<div class="natrul-niche__split-image">
			<?php if ( $split2_img ) : ?>
			<img src="<?php echo esc_url( $split2_img ); ?>" alt="<?php echo esc_attr( $split2_img_alt ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split2_eyebrow', 'The right method' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_split2_heading', 'The right method for |the right product.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split2_body1', 'Naturals and Designtrend floating floors use a click system. Naturals Fix is glued directly to the subfloor. Walltrend is glued to the wall. Each product needs its own guide, not a generic cork installation note.' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_split2_body2', 'Follow the Granorte guide for the specific range, including moisture testing, the correct barrier or adhesive, acclimatisation and expansion gaps. If the technical data sheet and installation guide give different limits, use the lower limit until Granorte confirms otherwise.' ) ); ?></p>
		</div>
	</section>

	<!-- VENUE LIST -->
	<section class="natrul-niche__venues">
		<div class="natrul-niche__venues-inner" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_venue_eyebrow', 'Where we work' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_venue_heading', 'Covering |the south of England' ) ); ?></h2>
			<?php if ( $venue_lines ) : ?>
			<ul class="natrul-niche__venues-list">
				<?php foreach ( $venue_lines as $venue ) : ?>
				<li><?php echo esc_html( $venue ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
	</section>

	<!-- STEVEN -->
	<section class="natrul-niche__steven">
		<div class="natrul-niche__steven-image">
			<?php if ( $steven_img ) : ?>
			<img src="<?php echo esc_url( $steven_img ); ?>" alt="<?php echo esc_attr( $steven_img_alt ); ?>" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__steven-text" data-animate="fade-up">
			<p class="natrul-niche__steven-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_steven_eyebrow', 'The person overseeing it' ) ); ?></p>
			<h2 class="natrul-niche__steven-heading">
				<?php echo natrul_ni_steven_heading( natrul_ni_opt( 'natrul_ni_steven_heading', 'Thirty years in flooring. |Overseen from start to finish.' ) ); ?>
			</h2>
			<?php if ( $steven_lines ) : ?>
			<div class="natrul-niche__steven-projects">
				<?php foreach ( $steven_lines as $line ) : ?>
				<span><?php echo esc_html( $line ); ?></span>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<div class="natrul-section-rule" style="background:rgba(146,116,58,0.4);margin:0.5rem 0;" aria-hidden="true"></div>
			<p class="natrul-niche__steven-body"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_steven_body', 'Steven Myers oversees every Montado installation personally, drawing on around 30 years in flooring. He does not fit the floors himself. He makes sure the right range is chosen, the preparation is right, and the standard holds from quote to completion.') ); ?></p>
			<blockquote class="natrul-niche__steven-quote">
				<p><?php echo esc_html( natrul_ni_opt( 'natrul_ni_steven_quote', 'Direct access. The person who answers knows the product, the trade, and your project.' ) ); ?></p>
				<cite><?php echo esc_html( natrul_ni_opt( 'natrul_ni_steven_attribution', 'Steven Myers, Founder' ) ); ?></cite>
			</blockquote>
		</div>
	</section>

	<!-- PRODUCT CARDS -->
	<section class="natrul-niche__products">
		<div class="natrul-niche__products-header">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_products_eyebrow', 'Where we install' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_products_heading', 'Residential and |commercial' ) ); ?></h2>
		</div>
		<div class="natrul-niche__products-grid">
			<?php
			$cards = [
				[ $product1_img, 'natrul_ni_product1_range', 'natrul_ni_product1_name', 'natrul_ni_product1_reason', 'natrul_ni_product1_url', 'Residential', 'Living rooms to whole homes.', 'Living rooms, bedrooms, kitchens, dining spaces, home offices and whole home renovations. The same standard of preparation and finish regardless of room size.', '/contact/' ],
				[ $product2_img, 'natrul_ni_product2_range', 'natrul_ni_product2_name', 'natrul_ni_product2_reason', 'natrul_ni_product2_url', 'Commercial', 'Boutique to large scale.', 'Boutique hotels, wellness and yoga studios, offices, restaurants, retail environments and architect or interior designer specified projects.', '/contact/' ],
			];
			foreach ( $cards as $card ) :
				[ $img, $range_key, $name_key, $reason_key, $url_key, $range_def, $name_def, $reason_def, $url_def ] = $card;
			?>
			<div class="natrul-niche__product-card">
				<div class="natrul-niche__product-image">
					<?php if ( $img ) : ?>
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( natrul_ni_opt( $name_key, $name_def ) ); ?>" loading="lazy">
					<?php else : ?>
					<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</div>
				<div class="natrul-niche__product-body">
					<span class="natrul-niche__product-range"><?php echo esc_html( natrul_ni_opt( $range_key, $range_def ) ); ?></span>
					<h3 class="natrul-niche__product-name"><?php echo esc_html( natrul_ni_opt( $name_key, $name_def ) ); ?></h3>
					<p class="natrul-niche__product-reason natrul-section-body"><?php echo esc_html( natrul_ni_opt( $reason_key, $reason_def ) ); ?></p>
					<a href="<?php echo esc_url( natrul_ni_opt( $url_key, $url_def ) ); ?>" class="natrul-niche__product-link">
						<?php echo esc_html( natrul_ni_opt( str_replace( '_url', '_link_label', $url_key ), 'Discuss Your Project' ) ); ?>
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
				<?php echo natrul_ni_provide_title( natrul_ni_opt( 'natrul_ni_provide_title', 'What we offer' ) ); ?>
			</h2>
			<ul class="natrul-niche__provide-list">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<li><?php echo natrul_ni_provide_line( natrul_ni_opt( "natrul_ni_provide_item{$i}", '' ) ); ?></li>
				<?php endfor; ?>
			</ul>
		</div>
	</section>

	<!-- QUOTE BLOCK -->
	<section class="natrul-niche__quote-block">
		<div class="natrul-niche__quote-block-inner">
			<blockquote class="natrul-niche__founder-quote">
				<p><?php echo esc_html( natrul_ni_opt( 'natrul_ni_quote_block_quote', 'The right floor deserves the same care as every other decision in the project.' ) ); ?></p>
				<cite><?php echo esc_html( natrul_ni_opt( 'natrul_ni_quote_block_attribution', 'Steven Myers, Founder' ) ); ?></cite>
			</blockquote>
		</div>
	</section>

	<!-- SITE CONDITIONS -->
	<section class="natrul-niche__provide">
		<div class="natrul-niche__provide-inner">
			<p class="natrul-section-eyebrow"><?php esc_html_e( 'Before installation day', 'natrul' ); ?></p>
			<h2 class="natrul-niche__provide-title"><?php esc_html_e( 'What the room needs to be ready.', 'natrul' ); ?></h2>
			<ul class="natrul-niche__provide-list">
				<li><span class="natrul-niche__provide-lead"><?php esc_html_e( 'Acclimatisation', 'natrul' ); ?></span> <?php esc_html_e( 'Cork needs a minimum of 2 days in the room before fitting, at 18 to 26°C and 35 to 65% relative humidity.', 'natrul' ); ?></li>
				<li><span class="natrul-niche__provide-lead"><?php esc_html_e( 'Subfloor moisture', 'natrul' ); ?></span> <?php esc_html_e( 'Below 2.0% CM (1.5% with underfloor heating). New concrete needs a minimum of 60 days to dry before flooring goes down.', 'natrul' ); ?></li>
				<li><span class="natrul-niche__provide-lead"><?php esc_html_e( 'Expansion gap', 'natrul' ); ?></span> <?php esc_html_e( 'A 10 to 15mm gap is left at the perimeter of every floating floor to allow for natural movement.', 'natrul' ); ?></li>
				<li><span class="natrul-niche__provide-lead"><?php esc_html_e( 'Underfloor heating', 'natrul' ); ?></span> <?php esc_html_e( 'Run for 3 to 4 days before installation at around 18°C, then returned to normal operation gradually, no earlier than 3 days after fitting.', 'natrul' ); ?></li>
			</ul>
		</div>
	</section>

	<!-- DIY CALLOUT -->
	<section class="natrul-installation__diy">
		<div class="natrul-installation__diy-inner">
			<p class="natrul-installation__diy-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_diy_eyebrow', 'Prefer to fit it yourself?' ) ); ?></p>
			<p class="natrul-installation__diy-body">
				<?php echo esc_html( natrul_ni_opt( 'natrul_ni_diy_body', 'Full installation guides, technical data sheets and care instructions are available to download.' ) ); ?>
				<a href="<?php echo esc_url( natrul_ni_opt( 'natrul_ni_diy_link_url', 'https://natrul.co.uk/downloads/' ) ); ?>"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_diy_link_label', 'View Installation Guides' ) ); ?></a>
			</p>
		</div>
	</section>

	<!-- FAQ -->
	<section class="natrul-installation__faq">
		<div class="natrul-installation__faq-inner">
			<div class="natrul-installation__faq-header">
				<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_ni_opt( 'natrul_ni_faq_eyebrow', 'Common questions' ) ); ?></p>
				<h2 class="natrul-installation__faq-heading">
					<?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_faq_heading', 'Before |you get in touch' ) ); ?>
				</h2>
			</div>
			<?php for ( $i = 1; $i <= 5; $i++ ) :
				$q = natrul_ni_opt( "natrul_ni_faq{$i}_q" );
				$a = natrul_ni_opt( "natrul_ni_faq{$i}_a" );
				if ( ! $q ) continue;
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $q ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $a ); ?></div>
			</div>
			<?php endfor; ?>
		</div>
	</section>

	<!-- CLOSE CTA -->
	<section class="natrul-niche__close natrul-bleed-viewport"
		<?php if ( $close_img ) : ?>style="background-image:url('<?php echo esc_url( $close_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__close-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__close-inner">
			<h2 class="natrul-niche__close-heading">
				<?php echo natrul_ni_accent( natrul_ni_opt( 'natrul_ni_close_heading', 'The right floor deserves the right |installation.' ) ); ?>
			</h2>
			<p class="natrul-niche__close-body">
				<?php echo esc_html( natrul_ni_opt( 'natrul_ni_close_body', 'Send the project brief. The right floor gets recommended, samples follow and installation is discussed from there.' ) ); ?>
			</p>
			<a href="<?php echo esc_url( natrul_ni_opt( 'natrul_ni_close_cta_url', '/contact/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
				<?php echo esc_html( natrul_ni_opt( 'natrul_ni_close_cta', 'Send Us the Brief' ) ); ?>
			</a>
		</div>
	</section>

</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>








