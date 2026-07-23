<?php
/**
 * Pattern: Home Room Showcase
 *
 * A by-room showcase grid (bedrooms, lounge, hall, study, kitchen, home
 * office) replacing the previous three-feature editorial composition, while
 * keeping the homepage content editable through theme options.
 *
 * @package natrul
 */

$theme_asset_base = trailingslashit( get_template_directory_uri() );
$section_heading  = natrul_option( 'natrul_home_finder_heading', 'Explore cork differently.' );

$rooms = [
	[
		'modifier' => 'bedrooms',
		'title'    => natrul_option( 'natrul_home_finder_r1_name', 'Bedrooms' ),
		'desc'     => natrul_option( 'natrul_home_finder_r1_desc', 'Warm underfoot, quiet by design.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r1_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r1_image', $theme_asset_base . 'IMG_1088.JPEG' ) ),
		'tone'     => '#d7c7b9',
	],
	[
		'modifier' => 'lounge',
		'title'    => natrul_option( 'natrul_home_finder_r2_name', 'Lounge' ),
		'desc'     => natrul_option( 'natrul_home_finder_r2_desc', 'Everyday comfort with lasting character.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r2_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r2_image', $theme_asset_base . 'IMG_1089.JPEG' ) ),
		'tone'     => '#cdb9ab',
	],
	[
		'modifier' => 'hall',
		'title'    => natrul_option( 'natrul_home_finder_r3_name', 'Hall' ),
		'desc'     => natrul_option( 'natrul_home_finder_r3_desc', 'Durable enough for daily footfall.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r3_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r3_image', $theme_asset_base . 'IMG_1090.JPEG' ) ),
		'tone'     => '#baa38f',
	],
	[
		'modifier' => 'study',
		'title'    => natrul_option( 'natrul_home_finder_r4_name', 'Study' ),
		'desc'     => natrul_option( 'natrul_home_finder_r4_desc', 'A calm surface for focused spaces.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r4_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r4_image', $theme_asset_base . 'IMG_1088.JPEG' ) ),
		'tone'     => '#f0e8d8',
	],
	[
		'modifier' => 'kitchen',
		'title'    => natrul_option( 'natrul_home_finder_r5_name', 'Kitchen' ),
		'desc'     => natrul_option( 'natrul_home_finder_r5_desc', 'Resilient warmth for busy rooms.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r5_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r5_image', $theme_asset_base . 'IMG_1089.JPEG' ) ),
		'tone'     => '#f0d4a0',
	],
	[
		'modifier' => 'office',
		'title'    => natrul_option( 'natrul_home_finder_r6_name', 'Home office' ),
		'desc'     => natrul_option( 'natrul_home_finder_r6_desc', 'Grounded comfort for the working day.' ),
		'url'      => natrul_option( 'natrul_home_ranges_r6_url', home_url( '/product-category/cork-flooring/' ) ),
		'image'    => natrul_resolved_image_url( natrul_option( 'natrul_home_ranges_r6_image', $theme_asset_base . 'IMG_1090.JPEG' ) ),
		'tone'     => '#B99A89',
	],
];
?>
<style>
.montado-showcase {
	padding: clamp(4rem, 7vw, 6.5rem) 0;
	background: var(--wp--preset--color--surface);
}

.montado-showcase__inner {
	max-width: 1320px;
	margin: 0 auto;
	padding: 0 clamp(1.5rem, 5vw, 3rem);
}

.montado-showcase__heading {
	max-width: 12ch;
	margin: 0 0 clamp(2rem, 3.6vw, 3.25rem);
	font-family: var(--wp--preset--font-family--serif);
	font-size: clamp(2.35rem, 4.5vw, 3.75rem);
	font-weight: 300;
	line-height: 1;
	letter-spacing: -0.02em;
	color: var(--wp--preset--color--ink);
}

.montado-showcase__grid {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: clamp(1.25rem, 1.8vw, 1.75rem);
}

.montado-showcase__room {
	position: relative;
	display: block;
	overflow: hidden;
	aspect-ratio: 4 / 5;
	background: var(--room-tone, #d7c7b9);
	color: inherit;
	text-decoration: none;
}

.montado-showcase__image {
	display: block;
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.8s ease;
}

.montado-showcase__room:hover .montado-showcase__image,
.montado-showcase__room:focus-visible .montado-showcase__image {
	transform: scale(1.05);
}

.montado-showcase__scrim {
	position: absolute;
	inset: 0;
	background: linear-gradient(to top, rgba(20, 16, 10, 0.72) 0%, rgba(20, 16, 10, 0.18) 45%, rgba(20, 16, 10, 0) 68%);
	pointer-events: none;
}

.montado-showcase__copy {
	position: absolute;
	left: 0;
	right: 0;
	bottom: 0;
	display: grid;
	gap: 0.3rem;
	padding: clamp(1.1rem, 1.8vw, 1.6rem);
}

.montado-showcase__title {
	display: block;
	margin: 0;
	font-family: var(--wp--preset--font-family--serif);
	font-size: clamp(1.3rem, 1.6vw, 1.6rem);
	font-weight: 300;
	line-height: 1.1;
	letter-spacing: -0.01em;
	color: #fff;
}

.montado-showcase__desc {
	display: block;
	margin: 0;
	max-width: 26ch;
	font-family: var(--wp--preset--font-family--sans);
	font-size: 0.86rem;
	font-weight: 300;
	line-height: 1.5;
	color: rgba(255, 255, 255, 0.78);
}

@media (max-width: 1023px) {
	.montado-showcase__grid {
		grid-template-columns: repeat(2, minmax(0, 1fr));
	}

	.montado-showcase__heading {
		max-width: none;
	}
}

@media (max-width: 767px) {
	.montado-showcase {
		padding: 3.5rem 0;
	}

	.montado-showcase__inner {
		padding: 0 1.25rem;
	}

	.montado-showcase__grid {
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 0.85rem;
	}

	.montado-showcase__room {
		aspect-ratio: 3 / 4;
	}

	.montado-showcase__desc {
		display: none;
	}
}
</style>

<section class="montado-showcase" aria-labelledby="montado-showcase-heading">
	<div class="montado-showcase__inner">
		<h2 class="montado-showcase__heading" id="montado-showcase-heading"><?php echo esc_html( $section_heading ); ?></h2>
		<div class="montado-showcase__grid">
			<?php foreach ( $rooms as $room ) : ?>
			<a class="montado-showcase__room montado-showcase__room--<?php echo esc_attr( $room['modifier'] ); ?>" href="<?php echo esc_url( $room['url'] ); ?>" style="--room-tone: <?php echo esc_attr( $room['tone'] ); ?>;">
				<img class="montado-showcase__image" src="<?php echo esc_url( $room['image'] ); ?>" alt="<?php echo esc_attr( $room['title'] ); ?>" loading="lazy">
				<span class="montado-showcase__scrim" aria-hidden="true"></span>
				<span class="montado-showcase__copy">
					<span class="montado-showcase__title"><?php echo esc_html( $room['title'] ); ?></span>
					<span class="montado-showcase__desc"><?php echo esc_html( $room['desc'] ); ?></span>
				</span>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
