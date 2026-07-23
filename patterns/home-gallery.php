<?php
/**
 * Pattern: Home Editorial Features
 *
 * Replaces the previous collection router with an editorial three-feature
 * composition while keeping the homepage content editable through theme options.
 *
 * @package natrul
 */

$theme_asset_base = trailingslashit( get_template_directory_uri() );
$section_heading  = natrul_option( 'natrul_home_finder_heading', 'Explore cork differently.' );

$features = [
	[
		'modifier' => 'quiet',
		'title'    => natrul_option( 'natrul_home_finder_r1_name', 'Quiet spaces' ),
		'desc'     => natrul_option( 'natrul_home_finder_r1_desc', 'Cork for bedrooms, studios and places designed around calm.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r1_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r1_image', $theme_asset_base . 'IMG_1088.JPEG' ) ),
		'tone'     => '#d7c7b9',
	],
	[
		'modifier' => 'living',
		'title'    => natrul_option( 'natrul_home_finder_r2_name', 'Everyday living' ),
		'desc'     => natrul_option( 'natrul_home_finder_r2_desc', 'Warm, resilient surfaces for kitchens and living spaces.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r2_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r2_image', $theme_asset_base . 'IMG_1089.JPEG' ) ),
		'tone'     => '#cdb9ab',
	],
	[
		'modifier' => 'walls',
		'title'    => natrul_option( 'natrul_home_finder_r3_name', 'Walls with texture' ),
		'desc'     => natrul_option( 'natrul_home_finder_r3_desc', 'Cork used architecturally, bringing warmth, depth and natural character to vertical surfaces.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r3_url', home_url( '/product-category/walltrend/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r3_image', $theme_asset_base . 'IMG_1090.JPEG' ) ),
		'tone'     => '#baa38f',
	],
];
?>
<style>
.montado-editorial {
	padding: clamp(4rem, 7vw, 6.5rem) 0;
	background: var(--wp--preset--color--surface);
}

.montado-editorial__inner {
	max-width: 1320px;
	margin: 0 auto;
	padding: 0 clamp(1.5rem, 5vw, 3rem);
}

.montado-editorial__heading {
	max-width: 10ch;
	margin: 0 0 clamp(2rem, 3.6vw, 3.25rem);
	font-family: var(--wp--preset--font-family--serif);
	font-size: clamp(2.35rem, 4.5vw, 3.75rem);
	font-weight: 300;
	line-height: 1;
	letter-spacing: -0.02em;
	color: var(--wp--preset--color--ink);
}

.montado-editorial__grid {
	display: grid;
	grid-template-columns: minmax(0, 1.18fr) minmax(0, 0.82fr);
	gap: clamp(1.5rem, 2.2vw, 2.5rem);
	align-items: start;
}

.montado-editorial__stack {
	display: grid;
	gap: clamp(1.5rem, 2.2vw, 2.5rem);
}

.montado-editorial__feature {
	display: grid;
	gap: clamp(1rem, 1.5vw, 1.4rem);
	min-width: 0;
	color: inherit;
	text-decoration: none;
}

.montado-editorial__feature--quiet {
	grid-row: 1 / span 2;
}

.montado-editorial__media {
	position: relative;
	display: block;
	overflow: hidden;
	background: var(--feature-tone, #d7c7b9);
}

.montado-editorial__feature--quiet .montado-editorial__media {
	aspect-ratio: 11 / 14;
}

.montado-editorial__feature--living .montado-editorial__media,
.montado-editorial__feature--walls .montado-editorial__media {
	aspect-ratio: 16 / 11;
}

.montado-editorial__image {
	display: block;
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.8s ease;
}

.montado-editorial__feature:hover .montado-editorial__image,
.montado-editorial__feature:focus-visible .montado-editorial__image {
	transform: scale(1.025);
}

.montado-editorial__copy {
	display: grid;
	gap: 0.55rem;
	max-width: 34rem;
}

.montado-editorial__feature--quiet .montado-editorial__copy {
	max-width: 29rem;
}

.montado-editorial__title {
	display: block;
	margin: 0;
	font-family: var(--wp--preset--font-family--serif);
	font-size: clamp(1.55rem, 2vw, 2rem);
	font-weight: 300;
	line-height: 1.08;
	letter-spacing: -0.015em;
	color: var(--wp--preset--color--ink);
}

.montado-editorial__feature--quiet .montado-editorial__title {
	font-size: clamp(1.85rem, 2.35vw, 2.5rem);
}

.montado-editorial__desc {
	display: block;
	margin: 0;
	font-family: var(--wp--preset--font-family--sans);
	font-size: clamp(0.94rem, 1.02vw, 1.02rem);
	font-weight: 300;
	line-height: 1.78;
	color: var(--wp--preset--color--ink-muted);
}

@media (max-width: 1023px) {
	.montado-editorial__grid {
		grid-template-columns: 1fr;
	}

	.montado-editorial__feature--quiet {
		grid-row: auto;
	}

	.montado-editorial__stack {
		gap: 2rem;
	}

	.montado-editorial__feature--quiet .montado-editorial__media,
	.montado-editorial__feature--living .montado-editorial__media,
	.montado-editorial__feature--walls .montado-editorial__media {
		aspect-ratio: 16 / 10;
	}

	.montado-editorial__heading {
		max-width: none;
	}
}

@media (max-width: 767px) {
	.montado-editorial {
		padding: 3.5rem 0;
	}

	.montado-editorial__inner {
		padding: 0 1.25rem;
	}

	.montado-editorial__grid,
	.montado-editorial__stack {
		gap: 1.75rem;
	}

	.montado-editorial__feature--quiet .montado-editorial__media,
	.montado-editorial__feature--living .montado-editorial__media,
	.montado-editorial__feature--walls .montado-editorial__media {
		aspect-ratio: 6 / 5;
	}
}
</style>

<section class="montado-editorial" aria-labelledby="montado-editorial-heading">
	<div class="montado-editorial__inner">
		<h2 class="montado-editorial__heading" id="montado-editorial-heading"><?php echo esc_html( $section_heading ); ?></h2>
		<div class="montado-editorial__grid">
			<a class="montado-editorial__feature montado-editorial__feature--<?php echo esc_attr( $features[0]['modifier'] ); ?>" href="<?php echo esc_url( $features[0]['url'] ); ?>">
				<span class="montado-editorial__media" style="--feature-tone: <?php echo esc_attr( $features[0]['tone'] ); ?>;">
					<img class="montado-editorial__image" src="<?php echo esc_url( $features[0]['image'] ); ?>" alt="<?php echo esc_attr( $features[0]['title'] ); ?>">
				</span>
				<span class="montado-editorial__copy">
					<span class="montado-editorial__title"><?php echo esc_html( $features[0]['title'] ); ?></span>
					<span class="montado-editorial__desc"><?php echo esc_html( $features[0]['desc'] ); ?></span>
				</span>
			</a>

			<div class="montado-editorial__stack">
				<?php foreach ( array_slice( $features, 1 ) as $feature ) : ?>
				<a class="montado-editorial__feature montado-editorial__feature--<?php echo esc_attr( $feature['modifier'] ); ?>" href="<?php echo esc_url( $feature['url'] ); ?>">
					<span class="montado-editorial__media" style="--feature-tone: <?php echo esc_attr( $feature['tone'] ); ?>;">
						<img class="montado-editorial__image" src="<?php echo esc_url( $feature['image'] ); ?>" alt="<?php echo esc_attr( $feature['title'] ); ?>">
					</span>
					<span class="montado-editorial__copy">
						<span class="montado-editorial__title"><?php echo esc_html( $feature['title'] ); ?></span>
						<span class="montado-editorial__desc"><?php echo esc_html( $feature['desc'] ); ?></span>
					</span>
				</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
