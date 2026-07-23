<?php
/**
 * Certification logos row — homepage and shared use.
 * Logos are hardcoded URLs (never change).
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

$logos = [
	[
		'url' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X57_5ebd4744cf8e38c79df50ed9ab3e1e4a.png',
		'alt' => 'GREENGUARD Gold certified',
	],
	[
		'url' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X90_c2b8fe3b7adfd17cd452532ae6ffc86e.png',
		'alt' => 'Cork Mark certified',
	],
	[
		'url' => 'https://natrul.co.uk/wp-content/uploads/2026/04/75X218_66c5a0896d3a1fdeece44d532e15ad19.png',
		'alt' => 'Microban antimicrobial protection',
	],
];
?>
<?php if ( false ) : // TODO Montado: universal GREENGUARD / Cork Mark / Microban badges hidden — show certifications by range on product pages only ?>
<section class="natrul-cert-row" aria-label="Certifications">
	<div class="natrul-cert-row__inner">
		<?php foreach ( $logos as $logo ) : ?>
		<div class="natrul-cert-row__item">
			<img
				src="<?php echo esc_url( set_url_scheme( $logo['url'], 'https' ) ); ?>"
				alt="<?php echo esc_attr( $logo['alt'] ); ?>"
				loading="lazy"
			>
		</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>
