<?php
/**
 * Template Name: Contract Flooring
 * Template Post Type: page
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

// ── Image helper ─────────────────────────────────────────────────────────────
if ( ! function_exists( 'natrul_nc_img' ) ) {
	function natrul_nc_img( string $key ): string {
		$url = get_option( $key, '' );
		if ( '' === $url ) {
			$legacy_map = [
				'natrul_nc_hero_image'     => 'natrul_ct_hero_image',
				'natrul_nc_split1_image'   => 'natrul_ct_provenance_image',
				'natrul_nc_split2_image'   => 'natrul_ct_sound_image',
				'natrul_nc_steven_image'   => 'natrul_nh_steven_image',
				'natrul_nc_close_image'    => 'natrul_ct_hero_image',
				'natrul_nc_product1_image' => 'natrul_ct_warmth_image',
				'natrul_nc_product2_image' => 'natrul_ct_sound_image',
				'natrul_nc_gallery_1'      => 'natrul_ct_provenance_image',
				'natrul_nc_gallery_2'      => 'natrul_ct_sound_image',
				'natrul_nc_gallery_3'      => 'natrul_ct_warmth_image',
			];
			if ( isset( $legacy_map[ $key ] ) ) {
				$url = get_option( $legacy_map[ $key ], '' );
			}
			if ( '' === $url && 'natrul_nc_steven_image' === $key ) {
				$url = get_option( 'natrul_co_founder_image', '' );
			}
		}
		if ( $url === '' ) return '';
		return function_exists( 'natrul_resolved_image_url' ) ? natrul_resolved_image_url( $url ) : esc_url( $url );
	}
}

if ( ! function_exists( 'natrul_nc_opt' ) ) {
	function natrul_nc_opt( string $key, string $default = '' ): string {
		if ( '' === $default && function_exists( 'natrul_get_contract_fields' ) ) {
			$fields  = natrul_get_contract_fields();
			$default = (string) ( $fields[ $key ]['default'] ?? '' );
		}
		$value = (string) get_option( $key, $default );
		$upgrades = [
			'natrul_nc_fact3_number'    => [ '5 Year' => 'Built to endure' ],
			'natrul_nc_fact3_em'        => [ ' warranty' => '' ],
			'natrul_nc_fact3_body'      => [
				'A sealed wear layer rated for commercial use. Furniture, cleaning cycles, foot traffic. The warranty is commercial, not domestic.' => 'A five year commercial warranty provides reassurance, but the floor itself is designed for a lifespan measured in decades rather than years.',
			],
			'natrul_nc_venue_heading'   => [ 'Spaces that demand more.' => 'Spaces that |demand more.' ],
			'natrul_nc_product1_range'  => [ 'Designtrend' => 'Naturals' ],
			'natrul_nc_product1_name'   => [ 'Wood grain. Cork performance.' => 'Cork texture. Cork performance.' ],
			'natrul_nc_product1_reason' => [
				'Designtrend delivers the visual warmth of wood with the acoustic and thermal properties cork provides. The floor that looks at home in a boutique hotel and performs like a contract surface.' => 'Naturals delivers the warmth and character of natural cork with the acoustic and thermal properties the material provides. The floor that looks at home in a boutique hotel and performs like a contract surface.',
			],
			'natrul_nc_product2_range'  => [ 'Naturetrend' => 'Walltrend', 'Recolour' => 'Walltrend' ],
			'natrul_nc_product2_reason' => [
				'Naturetrend shows the grain and texture of cork as a design statement. For spaces where the material story matters to the guest. Suites, spa corridors, reception areas.' => 'Recolour shows the grain and texture of cork as a design statement. For spaces where the material story matters to the guest. Suites, spa corridors, reception areas.',
			],
			'natrul_nc_provide_item1'   => [
				'Specification support from floor selection through to validation guidance.' => "<strong>Specification support</strong><br>\nSupport throughout the selection process, helping ensure the chosen floor aligns with the aesthetic, performance and practical requirements of the project.",
				'<strong>Specification support</strong> from initial floor selection through to installation planning, helping ensure the right floor is chosen for the demands of the project.' => "<strong>Specification support</strong><br>\nSupport throughout the selection process, helping ensure the chosen floor aligns with the aesthetic, performance and practical requirements of the project.",
			],
			'natrul_nc_provide_item2'   => [
				'Sample packs for client sign-off, with technical data sheets for every product.' => "<strong>Product samples and technical documentation</strong><br>\nSupporting presentations, design approvals and project sign off with confidence.",
				'<strong>Product samples and technical documentation</strong> to support specification, design approval and project delivery.' => "<strong>Product samples and technical documentation</strong><br>\nSupporting presentations, design approvals and project sign off with confidence.",
			],
			'natrul_nc_provide_item3'   => [
				'Site-specific installation advice, based on surface type and use case. Full installation resources available on our <a href="/downloads/">downloads page</a>.' => "<strong>Project guidance</strong><br>\nAdvice informed by subfloor conditions, installation requirements and intended use, helping avoid costly issues later in the process.",
				'<strong>Site specific installation advice</strong> informed by subfloor conditions, project requirements and intended use. Full installation resources available on our <a href="/downloads/">downloads page</a>.' => "<strong>Project guidance</strong><br>\nAdvice informed by subfloor conditions, installation requirements and intended use, helping avoid costly issues later in the process.",
			],
			'natrul_nc_provide_item4'   => [
				'No minimum order. No contractors catalogue. The same floors, specified properly for your project.' => "<strong>Contract installation</strong><br>\nWorking alongside trusted flooring professionals and specialist contractors, we can coordinate installation from specification through to final handover, providing a single point of contact throughout the project and helping ensure the floor specified is the floor successfully delivered.",
				'<strong>Contract installation support</strong> available for selected commercial and high-end projects, location dependent. Working alongside trusted flooring professionals where required, we help ensure the floor specified is the floor successfully delivered.' => "<strong>Contract installation</strong><br>\nWorking alongside trusted flooring professionals and specialist contractors, we can coordinate installation from specification through to final handover, providing a single point of contact throughout the project and helping ensure the floor specified is the floor successfully delivered.",
			],
		];
		if ( isset( $upgrades[ $key ][ $value ] ) ) {
			$value = $upgrades[ $key ][ $value ];
		}
		return trim( $value ) === '' ? $default : $value;
	}
}

if ( ! function_exists( 'natrul_nc_accent' ) ) {
	function natrul_nc_accent( string $text ): string {
		if ( strpos( $text, '|' ) === false ) return esc_html( $text );
		$parts = explode( '|', $text, 2 );
		return esc_html( $parts[0] ) . '<em>' . esc_html( $parts[1] ) . '</em>';
	}
}

if ( ! function_exists( 'natrul_nc_accent_phrase' ) ) {
	// Same amber-accent behaviour as natrul_nc_accent(), but falls back to
	// wrapping a known phrase in <em> when the stored text has no | delimiter
	// (e.g. a Customizer save wrote the plain default text back without one).
	function natrul_nc_accent_phrase( string $text, string $phrase ): string {
		if ( strpos( $text, '|' ) !== false ) {
			return natrul_nc_accent( $text );
		}
		$pos = stripos( $text, $phrase );
		if ( false === $pos ) {
			return esc_html( $text );
		}
		$before = substr( $text, 0, $pos );
		$match  = substr( $text, $pos, strlen( $phrase ) );
		$after  = substr( $text, $pos + strlen( $phrase ) );
		return esc_html( $before ) . '<em>' . esc_html( $match ) . '</em>' . esc_html( $after );
	}
}

if ( ! function_exists( 'natrul_nc_provide_line' ) ) {
	function natrul_nc_provide_line( string $text ): string {
		$allowed = [
			'a'      => [ 'href' => [], 'title' => [], 'target' => [], 'rel' => [] ],
			'strong' => [],
			'br'     => [],
		];
		$leads = [
			'Specification support',
			'Product samples and technical documentation',
			'Project guidance',
			'Contract installation',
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

if ( ! function_exists( 'natrul_nc_provide_title' ) ) {
	function natrul_nc_provide_title( string $text ): string {
		return preg_replace(
			'/\b(provide)\b/i',
			'<em>$1</em>',
			esc_html( $text ),
			1
		) ?: esc_html( $text );
	}
}

if ( ! function_exists( 'natrul_nc_steven_heading' ) ) {
	function natrul_nc_steven_heading( string $text ): string {
		$normalized = ltrim( $text, '|' );
		if ( 'Thirty years. Hundreds of projects.' === $normalized ) {
			return 'Thirty years. <em>Hundreds of projects.</em>';
		}

		return natrul_nc_accent( $text );
	}
}

// ── Pull options ─────────────────────────────────────────────────────────────
$hero_img       = natrul_nc_img( 'natrul_nc_hero_image' );
$hero_img_alt   = natrul_nc_opt( 'natrul_nc_hero_image_alt' );
$split1_img     = natrul_nc_img( 'natrul_nc_split1_image' );
$split1_img_alt = natrul_nc_opt( 'natrul_nc_split1_image_alt' );
$split2_img     = natrul_nc_img( 'natrul_nc_split2_image' );
$split2_img_alt = natrul_nc_opt( 'natrul_nc_split2_image_alt' );
$steven_img     = natrul_nc_img( 'natrul_nc_steven_image' );
$steven_img_alt = natrul_nc_opt( 'natrul_nc_steven_image_alt' );
$close_img      = natrul_nc_img( 'natrul_nc_close_image' );
$close_img_alt  = natrul_nc_opt( 'natrul_nc_close_image_alt' );
$gallery        = [];
$gallery_alt    = [];
for ( $i = 1; $i <= 6; $i++ ) {
	$gallery[] = natrul_nc_img( "natrul_nc_gallery_{$i}" );
	$gallery_alt[] = natrul_nc_opt( "natrul_nc_gallery_{$i}_alt" );
}

$cert_logos = [
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X57_5ebd4744cf8e38c79df50ed9ab3e1e4a.png', 'alt' => 'GREENGUARD Gold certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X90_c2b8fe3b7adfd17cd452532ae6ffc86e.png', 'alt' => 'Cork Mark certified' ],
	[ 'src' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X218_66c5a0896d3a1fdeece44d532e15ad19.png', 'alt' => 'Microban antimicrobial protection' ],
];

$steven_lines = array_filter( array_map( 'trim', explode( "\n", natrul_nc_opt( 'natrul_nc_steven_projects', "Winchester Cathedral. Salisbury Cathedral.\nBeaulieu Hotel. Beaulieu Motor Museum.\nEnglish Heritage.\nBurley Manor. Bartley Lodge.\nMaster Builders House Hotel.
Paultons Park." ) ) ) );
$venue_lines = array_filter( array_map( 'trim', explode( "\n", natrul_nc_opt( 'natrul_nc_venue_list', "Hotels\nWellness studios\nYoga and Pilates studios\nOffices\nRestaurants\nBoutique retail\nHealthcare environments\nEducation spaces" ) ) ) );
$seo_title       = natrul_nc_opt( 'natrul_nc_seo_title' );
$seo_description = natrul_nc_opt( 'natrul_nc_seo_description' );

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
<body <?php body_class( 'natrul-niche-page natrul-niche-contract' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="natrul-niche" id="main">

	<!-- HERO -->
	<section class="natrul-niche__hero natrul-bleed-viewport"
		<?php if ( $hero_img ) : ?>style="background-image:url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__hero-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__hero-content">
			<p class="natrul-niche__eyebrow natrul-section-eyebrow natrul-section-eyebrow--dark">
				<?php echo esc_html( natrul_nc_opt( 'natrul_nc_hero_eyebrow', 'Trade and contract' ) ); ?>
			</p>
			<h1 class="natrul-niche__headline">
				<?php echo natrul_nc_accent( natrul_nc_opt( 'natrul_nc_hero_headline', 'Cork specified |clearly.' ) ); ?>
			</h1>
			<p class="natrul-niche__sub">
				<?php echo esc_html( natrul_nc_opt( 'natrul_nc_hero_sub', 'Cork floors and wall surfaces by Granorte, with product data, samples and installation guidance kept clear from the start.' ) ); ?>
			</p>
			<div class="natrul-niche__hero-actions">
				<a href="<?php echo esc_url( natrul_nc_opt( 'natrul_nc_hero_cta1_url', '/contract/shop/' ) ); ?>" class="natrul-btn natrul-btn--light">
					<?php echo esc_html( natrul_nc_opt( 'natrul_nc_hero_cta1', 'View the Collection' ) ); ?>
				</a>
				<a href="<?php echo esc_url( natrul_nc_opt( 'natrul_nc_hero_cta2_url', '/order-a-sample/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
					<?php echo esc_html( natrul_nc_opt( 'natrul_nc_hero_cta2', 'Order a Sample' ) ); ?>
				</a>
			</div>
		</div>
		<div class="natrul-hero__scroll-hint" aria-hidden="true"><span>Scroll</span></div>
	</section>

	<!-- MANIFESTO -->
	<section class="natrul-niche__manifesto" data-animate="fade-up">
		<p class="natrul-section-eyebrow">
			<?php echo esc_html( natrul_nc_opt( 'natrul_nc_manifesto_eyebrow', 'The specification' ) ); ?>
		</p>
		<h2 class="natrul-niche__manifesto-statement natrul-section-headline">
			<?php echo natrul_nc_accent( natrul_nc_opt( 'natrul_nc_manifesto_statement', 'The floor is part of the |brief, or it isn\'t.' ) ); ?>
		</h2>
		<div class="natrul-section-rule natrul-section-rule--center" aria-hidden="true"></div>
		<p class="natrul-section-body natrul-niche__manifesto-body">
			<?php echo esc_html( natrul_nc_opt( 'natrul_nc_manifesto_body', 'Hotels, restaurants, healthcare spaces, offices. The specifier who recommends the wrong floor answers for it for years. Cork gives you acoustic performance, thermal comfort, and a material provenance you can put in a document and defend.' ) ); ?>
		</p>
	</section>

	<!-- FACT PANELS -->
	<div class="natrul-fact-panels natrul-bleed-viewport">
		<?php
		$facts = [
			[ 'natrul_nc_fact1_label', 'natrul_nc_fact1_number', 'natrul_nc_fact1_em', 'natrul_nc_fact1_body', 'Acoustic', 'Up to 19dB', '', 'Impact sound reduction depends on the range: Naturals floating up to 19dB, Designtrend 17dB and Naturals Fix 14dB.', 'QUIET', '#100e08' ],
			[ 'natrul_nc_fact2_label', 'natrul_nc_fact2_number', 'natrul_nc_fact2_em', 'natrul_nc_fact2_body', 'Origin', 'Portugal', '', 'Cork bark is harvested from cork oak landscapes and manufactured by Granorte in Portugal.', 'ORIGIN', '#161209' ],
			[ 'natrul_nc_fact3_label', 'natrul_nc_fact3_number', 'natrul_nc_fact3_em', 'natrul_nc_fact3_body', 'Warranty', 'By range', '', 'Warranty and use class are shown on each product page and technical sheet.', 'WARRANTY', '#100e08' ],
		];
		foreach ( $facts as $i => $f ) :
		?>
		<div class="natrul-fact-panel" style="background-color:<?php echo esc_attr( $f[9] ); ?>;">
			<span class="natrul-fact-panel__bg-ghost" aria-hidden="true"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_fact' . ( $i + 1 ) . '_ghost', $f[8] ) ); ?></span>
			<div class="natrul-fact-panel__content">
				<span class="natrul-fact-panel__label"><?php echo esc_html( natrul_nc_opt( $f[0], $f[4] ) ); ?></span>
				<?php
				$fact_number = natrul_nc_opt( $f[1], $f[5] );
				$fact_em     = natrul_nc_opt( $f[2], $f[6] );
				if ( 2 === $i && false !== stripos( $fact_number, 'endure' ) ) {
					$fact_number = preg_replace( '/(endure)/i', '<em>$1</em>', esc_html( $fact_number ), 1 ) ?: esc_html( $fact_number );
					$fact_em     = '';
				} else {
					$fact_number = esc_html( $fact_number );
					$fact_em     = esc_html( $fact_em );
				}
				?>
				<h2 class="natrul-fact-panel__number">
					<?php echo wp_kses( $fact_number, [ 'em' => [] ] ); ?><em><?php echo $fact_em; ?></em>
				</h2>
				<div class="natrul-fact-panel__rule"></div>
				<p class="natrul-fact-panel__body"><?php echo esc_html( natrul_nc_opt( $f[3], $f[7] ) ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>

	<!-- SOUND -->
	<?php
	$sound_img = natrul_resolved_image_url( natrul_option( 'natrul_ct_sound_image', '' ) );
	$sound_body = array_filter( [
		natrul_option( 'natrul_ct_sound_body_1', 'Corridors, dining rooms, studios and shared spaces all ask different things from a surface. In each one, the floor is either working with the room or against it.' ),
		natrul_option( 'natrul_ct_sound_body_2', 'Cork helps reduce impact sound. The figure depends on the range: Naturals floating up to 19dB, Designtrend 17dB and Naturals Fix 14dB. Use the exact product page figure when specifying.' ),
		natrul_option( 'natrul_ct_sound_body_3', 'For hospitality and studios, that softer footstep can be part of how the room is experienced. The exact acoustic value belongs on the product page.' ),
	] );
	?>
	<section class="natrul-niche__split">
		<div class="natrul-niche__split-image">
			<?php if ( $sound_img ) : ?>
			<img src="<?php echo esc_url( $sound_img ); ?>" alt="Cork flooring acoustic performance" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow">Sound</p>
			<h2 class="natrul-section-headline"><?php echo natrul_nc_accent_phrase( natrul_option( 'natrul_ct_sound_title', 'A floor that |quiets a room' ), 'quiets a room' ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<?php foreach ( $sound_body as $para ) : ?>
			<p class="natrul-section-body"><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- WARMTH -->
	<?php
	$warmth_img = natrul_resolved_image_url( natrul_option( 'natrul_ct_warmth_image', '' ) );
	$warmth_body = array_filter( [
		natrul_option( 'natrul_ct_warmth_body_1', 'Cork is a natural thermal insulator. It does not conduct cold the way stone, tile, or engineered wood does. It retains warmth and returns it underfoot.' ),
		natrul_option( 'natrul_ct_warmth_body_2', 'For hospitality and studio spaces, that means a surface that feels warmer underfoot than harder finishes. Underfloor heating compatibility depends on the range and installation method; follow the Granorte guide and surface temperature limit.' ),
		natrul_option( 'natrul_ct_warmth_body_3', 'Cork does not just feel warmer. It performs warmer.' ),
	] );
	?>
	<section class="natrul-niche__split natrul-niche__split--reversed">
		<div class="natrul-niche__split-image">
			<?php if ( $warmth_img ) : ?>
			<img src="<?php echo esc_url( $warmth_img ); ?>" alt="Cork flooring thermal performance" loading="lazy">
			<?php else : ?>
			<div class="natrul-niche__split-placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow">Warmth</p>
			<h2 class="natrul-section-headline"><?php echo natrul_nc_accent_phrase( natrul_option( 'natrul_ct_warmth_title', 'Warmer rooms. |Lower bills.' ), 'Lower bills' ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<?php foreach ( $warmth_body as $para ) : ?>
			<p class="natrul-section-body"><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- CERTIFICATIONS -->
	<?php if ( false ) : // TODO Montado: universal GREENGUARD / Cork Mark / Microban badges hidden — show certifications by range on product pages only ?>
	<section class="natrul-cert-row natrul-niche__certs" aria-label="Certifications">
		<div class="natrul-niche__certs-header">
			<p class="natrul-section-eyebrow">Certifications</p>
			<h2 class="natrul-section-headline"><?php echo esc_html( natrul_option( 'natrul_ct_cert_title', 'Independently certified' ) ); ?></h2>
		</div>
		<div class="natrul-cert-row__inner">
			<?php
			$cert_desc_defaults = [
				1 => 'Certified low chemical emissions. Suitable for schools, healthcare, and sensitive environments.',
				2 => 'Industry certification for authentic cork products meeting quality and sustainability standards.',
				3 => 'Built-in antimicrobial protection that works continuously to keep surfaces cleaner between cleans.',
			];
			foreach ( $cert_logos as $i => $logo ) :
				$n = $i + 1;
				$cert_label = natrul_option( "natrul_ct_cert_label_{$n}", $logo['alt'] );
				$cert_desc  = natrul_option( "natrul_ct_cert_desc_{$n}", $cert_desc_defaults[ $n ] ?? '' );
			?>
			<div class="natrul-cert-row__item">
				<img src="<?php echo esc_url( $logo['src'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" loading="lazy">
				<?php if ( $cert_label ) : ?><p class="natrul-cert-row__label"><?php echo esc_html( $cert_label ); ?></p><?php endif; ?>
				<?php if ( $cert_desc ) : ?><p class="natrul-cert-row__desc"><?php echo esc_html( $cert_desc ); ?></p><?php endif; ?>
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
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split1_eyebrow', 'Material provenance' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_nc_accent( natrul_nc_opt( 'natrul_nc_split1_heading', 'In writing. |On every sheet.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split1_body1', '' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split1_body2', '' ) ); ?></p>
			<p class="natrul-niche__pull"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split1_pull', '' ) ); ?></p>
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
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split2_eyebrow', 'The material' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_nc_accent( natrul_nc_opt( 'natrul_nc_split2_heading', 'Grown once. |Harvested forever.' ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split2_body1', '' ) ); ?></p>
			<p class="natrul-section-body"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_split2_body2', '' ) ); ?></p>
		</div>
	</section>

	<!-- VENUE LIST -->
	<section class="natrul-niche__venues">
		<div class="natrul-niche__venues-inner" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_venue_eyebrow', 'Specified for' ) ); ?></p>
			<h2 class="natrul-section-headline"><?php echo natrul_nc_accent( natrul_nc_opt( 'natrul_nc_venue_heading', 'Spaces that |demand more.' ) ); ?></h2>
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
			<p class="natrul-niche__steven-eyebrow"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_steven_eyebrow', 'The specification difference' ) ); ?></p>
			<h2 class="natrul-niche__steven-heading">
				<?php echo natrul_nc_steven_heading( natrul_nc_opt( 'natrul_nc_steven_heading', 'Thirty years. |Hundreds of projects.' ) ); ?>
			</h2>
			<?php if ( $steven_lines ) : ?>
			<div class="natrul-niche__steven-projects">
				<?php foreach ( $steven_lines as $line ) : ?>
				<span><?php echo esc_html( $line ); ?></span>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<div class="natrul-section-rule" style="background:rgba(146,116,58,0.4);margin:0.5rem 0;" aria-hidden="true"></div>
			<p class="natrul-niche__steven-body"><?php echo esc_html( natrul_nc_opt( 'natrul_nc_steven_body', '' ) ); ?></p>
			<blockquote class="natrul-niche__steven-quote">
				<p><?php echo esc_html( natrul_nc_opt( 'natrul_nc_steven_quote', 'The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live.' ) ); ?></p>
				<cite><?php echo esc_html( natrul_nc_opt( 'natrul_nc_steven_attribution', 'Steven Myers, Founder' ) ); ?></cite>
			</blockquote>
		</div>
	</section>

	<!-- NATURALS + RECOLOUR — duplicated from the homepage, restyled to this page's split-section language -->
	<?php
	$natrul_nc_naturals_img = function_exists( 'natrul_get_section_setting' ) ? natrul_get_section_setting( 'naturals_editorial', 'image', '' ) : '';
	if ( $natrul_nc_naturals_img && function_exists( 'natrul_resolved_image_url' ) ) {
		$natrul_nc_naturals_img = natrul_resolved_image_url( $natrul_nc_naturals_img );
	}
	$natrul_nc_recolour_img = function_exists( 'natrul_get_section_setting' ) ? natrul_get_section_setting( 'recolour_editorial', 'image', '' ) : '';
	if ( $natrul_nc_recolour_img && function_exists( 'natrul_resolved_image_url' ) ) {
		$natrul_nc_recolour_img = natrul_resolved_image_url( $natrul_nc_recolour_img );
	}
	$natrul_nc_editorial_fallback = 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg';
	if ( ! $natrul_nc_naturals_img ) { $natrul_nc_naturals_img = $natrul_nc_editorial_fallback; }
	if ( ! $natrul_nc_recolour_img ) { $natrul_nc_recolour_img = $natrul_nc_editorial_fallback; }

	$natrul_nc_naturals_eyebrow = get_option( 'natrul_text_naturals_collection', 'Naturals collection' );
	$natrul_nc_naturals_heading = get_option( 'natrul_text_naturals_headline', 'Grain drawn by the material.' );
	$natrul_nc_naturals_body    = get_option( 'natrul_text_naturals_body', 'Naturals is the restrained side of the collection: pale wash, smoked tone, raw grain, linear texture. Surfaces for rooms that want material character without visual noise.' );
	$natrul_nc_naturals_link    = get_option( 'natrul_text_naturals_link', 'Explore Naturals' );

	$natrul_nc_recolour_eyebrow = get_option( 'natrul_text_recolour_collection', 'Recolour collection' );
	$natrul_nc_recolour_heading = get_option( 'natrul_text_recolour_headline', 'Colour inside the grain.' );
	$natrul_nc_recolour_body    = get_option( 'natrul_text_recolour_body', 'Recolour expands cork into a richer palette of pearl, ash, clay, forest and graphite. Each shade transforms the mood of a room while preserving the warmth and texture that make cork unique.' );
	$natrul_nc_recolour_link    = get_option( 'natrul_text_recolour_link', 'Explore Recolour' );
	?>
	<section class="natrul-niche__split">
		<div class="natrul-niche__split-image">
			<img src="<?php echo esc_url( $natrul_nc_naturals_img ); ?>" alt="Naturals cork flooring — organic grain and texture" loading="lazy">
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( $natrul_nc_naturals_eyebrow ); ?></p>
			<h2 class="natrul-section-headline"><?php echo wp_kses_post( natrul_accent_heading( $natrul_nc_naturals_heading, 2 ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( $natrul_nc_naturals_body ); ?></p>
			<a href="<?php echo esc_url( home_url( '/contract/shop/' ) ); ?>" class="natrul-niche__product-link">
				<?php echo esc_html( $natrul_nc_naturals_link ); ?>
			</a>
		</div>
	</section>

	<section class="natrul-niche__split natrul-niche__split--reversed">
		<div class="natrul-niche__split-image">
			<img src="<?php echo esc_url( $natrul_nc_recolour_img ); ?>" alt="Recolour cork flooring — coloured cork veneer" loading="lazy">
		</div>
		<div class="natrul-niche__split-text" data-animate="fade-up">
			<p class="natrul-section-eyebrow"><?php echo esc_html( $natrul_nc_recolour_eyebrow ); ?></p>
			<h2 class="natrul-section-headline"><?php echo wp_kses_post( natrul_accent_heading( $natrul_nc_recolour_heading, 2 ) ); ?></h2>
			<div class="natrul-section-rule" aria-hidden="true"></div>
			<p class="natrul-section-body"><?php echo esc_html( $natrul_nc_recolour_body ); ?></p>
			<p class="natrul-niche__pull"><?php esc_html_e( 'Crafted to your specification. Produced to order in Portugal, minimum order 30m² per design.', 'natrul' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/contract/shop/' ) ); ?>" class="natrul-niche__product-link">
				<?php echo esc_html( $natrul_nc_recolour_link ); ?>
			</a>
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
				<?php echo natrul_nc_provide_title( natrul_nc_opt( 'natrul_nc_provide_title', 'What we provide' ) ); ?>
			</h2>
			<ul class="natrul-niche__provide-list">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<li><?php echo natrul_nc_provide_line( natrul_nc_opt( "natrul_nc_provide_item{$i}", '' ) ); ?></li>
				<?php endfor; ?>
			</ul>
		</div>
	</section>

	<!-- QUOTE BLOCK -->
	<section class="natrul-niche__quote-block">
		<div class="natrul-niche__quote-block-inner">
			<blockquote class="natrul-niche__founder-quote">
				<p><?php echo esc_html( natrul_nc_opt( 'natrul_nc_quote_block_quote', 'The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live.' ) ); ?></p>
				<cite><?php echo esc_html( natrul_nc_opt( 'natrul_nc_quote_block_attribution', 'Steven Myers, Founder' ) ); ?></cite>
			</blockquote>
		</div>
	</section>

	<!-- CLOSE CTA -->
	<section class="natrul-niche__close natrul-bleed-viewport"
		<?php if ( $close_img ) : ?>style="background-image:url('<?php echo esc_url( $close_img ); ?>');"<?php endif; ?>>
		<div class="natrul-niche__close-overlay" aria-hidden="true"></div>
		<div class="natrul-niche__close-inner">
			<h2 class="natrul-niche__close-heading">
				<?php echo natrul_nc_accent( natrul_nc_opt( 'natrul_nc_close_heading', 'The right floor |changes a room.' ) ); ?>
			</h2>
			<p class="natrul-niche__close-body">
				<?php echo esc_html( natrul_nc_opt( 'natrul_nc_close_body', 'Send the project brief. We will point you to the right range, samples and technical data.' ) ); ?>
			</p>
			<a href="<?php echo esc_url( natrul_nc_opt( 'natrul_nc_close_cta_url', '/contact/' ) ); ?>" class="natrul-btn natrul-btn--ghost-light">
				<?php echo esc_html( natrul_nc_opt( 'natrul_nc_close_cta', 'Send us the brief' ) ); ?>
			</a>
		</div>
	</section>

</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>








