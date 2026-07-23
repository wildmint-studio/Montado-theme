<?php
/**
 * Template Name: Why Cork
 * Template Post Type: page
 *
 * Montado Why Cork page -- editorial scroll, accordion, comparison table, CTA.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

/* ── Settings images ──────────────────────────────────────────────────────── */
$resolve = function_exists( 'natrul_resolved_image_url' ) ? 'natrul_resolved_image_url' : function ( $u ) { return $u; };

$hero_img    = $resolve( get_option( 'natrul_wc_hero_image', '' ) );
$comfort_img = $resolve( get_option( 'natrul_wc_comfort_image', '' ) );
$warmth_img  = $resolve( get_option( 'natrul_wc_warmth_image', '' ) );
$sound_img   = $resolve( get_option( 'natrul_wc_sound_image', '' ) );
$env_img     = $resolve( get_option( 'natrul_wc_environment_image', '' ) );

$seo_title       = get_option( 'natrul_wc_seo_title', '' );
$seo_description = get_option( 'natrul_wc_seo_description', '' );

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
<body <?php body_class( 'natrul-why-cork-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="wc-page" id="main">

	<!-- ── HERO ──────────────────────────────────────────────────────────── -->
	<section class="wc-hero"<?php if ( $hero_img ) : ?> style="background-image:url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
		<div class="wc-hero__inner">
			<p class="wc-hero__eyebrow"><?php echo esc_html( natrul_option( 'natrul_wc_hero_eyebrow', 'Why cork' ) ); ?></p>
			<h1 class="wc-hero__title">
				<?php echo esc_html( natrul_option( 'natrul_wc_hero_title_1', 'A material that starts in the forest,' ) ); ?><br>
				<?php echo esc_html( natrul_option( 'natrul_wc_hero_title_2', 'not the' ) ); ?> <em><?php echo esc_html( natrul_option( 'natrul_wc_hero_accent', 'factory.' ) ); ?></em>
			</h1>
		</div>
	</section>

	<!-- ── SCROLL SECTION 1: COMFORT ────────────────────────────────────── -->
	<section class="wc-scroll" id="wc-comfort">
		<div class="wc-scroll__text">
			<p class="wc-scroll__eyebrow"><?php echo esc_html( natrul_option( 'natrul_wc_comfort_eyebrow', 'Underfoot') ); ?></p>
			<h2 class="wc-scroll__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_wc_comfort_title', "Softer because of\n|how cork is built.") ) ); ?></h2>
			<div class="wc-scroll__body">
				<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_wc_comfort_body', "Cork is made from millions of tiny air filled cells. Granorte describes around 30 to 40 million cells in each cubic centimetre. They compress gently under pressure and return to shape, which is why cork feels less hard underfoot than tile, stone, laminate or LVT.") ) ); ?>
				<p class="wc-scroll__emphasis"><?php echo esc_html( natrul_option( 'natrul_wc_comfort_emphasis', 'It is not added cushioning. It is the material itself.') ); ?></p>
			</div>
		</div>
		<?php if ( $comfort_img ) : ?>
		<div class="wc-scroll__media">
			<img src="<?php echo esc_url( $comfort_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_wc_comfort_image_alt', $comfort_img, 'Cork flooring underfoot comfort - cellular structure absorbs impact' ) ); ?>" loading="lazy" width="800" height="600">
		</div>
		<?php endif; ?>
	</section>

	<!-- ── SCROLL SECTION 2: WARMTH ─────────────────────────────────────── -->
	<section class="wc-scroll wc-scroll--alt" id="wc-warmth">
		<div class="wc-scroll__text">
			<p class="wc-scroll__eyebrow"><?php echo esc_html( natrul_option( 'natrul_wc_warmth_eyebrow', 'Warmth') ); ?></p>
			<h2 class="wc-scroll__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_wc_warmth_title', "A floor that does not\n|feel cold first.") ) ); ?></h2>
			<div class="wc-scroll__body">
				<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_wc_warmth_body', "Cork is a natural insulator. The same cellular structure that softens impact also helps slow heat transfer, so the surface feels warmer to bare feet than harder floor finishes. Underfloor heating compatibility must be checked by range and installed exactly to Granorte's guidance.") ) ); ?>
				<p class="wc-scroll__emphasis"><?php echo esc_html( natrul_option( 'natrul_wc_warmth_emphasis', 'Warmth is one of the quiet advantages of cork.') ); ?></p>
			</div>
		</div>
		<?php if ( $warmth_img ) : ?>
		<div class="wc-scroll__media">
			<img src="<?php echo esc_url( $warmth_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_wc_warmth_image_alt', $warmth_img, 'Cork flooring thermal performance - warm to bare feet in winter' ) ); ?>" loading="lazy" width="800" height="600">
		</div>
		<?php endif; ?>
	</section>

	<!-- ── SCROLL SECTION 3: SOUND ──────────────────────────────────────── -->
	<section class="wc-scroll" id="wc-sound">
		<div class="wc-scroll__text">
			<p class="wc-scroll__eyebrow"><?php echo esc_html( natrul_option( 'natrul_wc_sound_eyebrow', 'Sound') ); ?></p>
			<h2 class="wc-scroll__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_wc_sound_title', "Footsteps feel softer.\n|They sound softer too.") ) ); ?></h2>
			<div class="wc-scroll__body">
				<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_wc_sound_body', "Cork helps reduce impact sound, but the number depends on the product. Naturals floating is rated up to 19dB, Designtrend 17dB and Naturals Fix 14dB. Montado shows the exact figure on each product page so the claim stays clear.") ) ); ?>
				<p class="wc-scroll__emphasis"><?php echo esc_html( natrul_option( 'natrul_wc_sound_emphasis', 'Use the product page when the number matters.') ); ?></p>
			</div>
		</div>
		<?php if ( $sound_img ) : ?>
		<div class="wc-scroll__media">
			<img src="<?php echo esc_url( $sound_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_wc_sound_image_alt', $sound_img, 'Cork flooring acoustic absorption - reduces impact noise between floors' ) ); ?>" loading="lazy" width="800" height="600">
		</div>
		<?php endif; ?>
	</section>

	<!-- ── SCROLL SECTION 4: ENVIRONMENT ─────────────────────────────────── -->
	<section class="wc-scroll wc-scroll--alt wc-scroll--dark" id="wc-environment">
		<div class="wc-scroll__text">
			<p class="wc-scroll__eyebrow"><?php echo esc_html( natrul_option( 'natrul_wc_environment_eyebrow', 'Origin') ); ?></p>
			<h2 class="wc-scroll__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_wc_environment_title', "Cork is harvested from bark,\nnot felled trees.") ) ); ?></h2>
			<div class="wc-scroll__body">
				<?php echo wp_kses_post( natrul_render_editable_paragraphs( natrul_option( 'natrul_wc_environment_body', "Cork comes from the bark of the cork oak. In Portugal, those landscapes are called montado. The bark is removed by skilled harvesters, then left to grow back while the tree continues living. That harvest cycle is the reason cork has such a different material story from timber, laminate or PVC based flooring.") ) ); ?>
				<p class="wc-scroll__emphasis"><?php echo esc_html( natrul_option( 'natrul_wc_environment_emphasis', 'The finished product still has product specific layers, finishes and adhesives. The harvest story belongs to the cork itself.') ); ?></p>
			</div>
		</div>
		<?php if ( $env_img ) : ?>
		<div class="wc-scroll__media">
			<img src="<?php echo esc_url( $env_img ); ?>" alt="<?php echo esc_attr( natrul_img_alt( 'natrul_wc_environment_image_alt', $env_img, 'Cork oak forest - renewable and sustainable flooring source' ) ); ?>" loading="lazy" width="800" height="600">
		</div>
		<?php endif; ?>
	</section>

	<!-- ── ACCORDION ──────────────────────────────────────────────────────── -->
	<section class="wc-accordion-section" id="wc-details">
		<div class="wc-accordion-section__inner">
			<h2 class="wc-accordion-section__title"><?php echo esc_html( natrul_option( 'natrul_wc_details_title', 'The details that matter.' ) ); ?></h2>

			<?php
			$accordion_items = [
				[
					'Durability',
					'Granorte\'s cork ranges use factory sealed surfaces and tested use classes. Durability depends on the range, finish, installation and care. Exact use class and warranty are shown on each product page.',
				],
				[
					'Moisture resistance',
					'Cork flooring is water resistant, not waterproof. Everyday spills should be wiped up promptly. Floating floors are not for bathrooms or wet rooms. Glue down products need the exact Granorte installation method and any required sealing.',
				],
				[
					'Installation',
					'Montado sells floating click floors, glue down cork tiles and wall tiles. Each uses a different installation method, so follow the guide for the specific range rather than a general cork instruction.',
				],
				[
					'Indoor air quality',
					'Emissions and certification data are shown by product range. Do not treat one certification as a site wide claim unless every visible range is confirmed.',
				],
				[
					'Pet and family use',
					'Cork is warmer and quieter than many hard floor finishes, which can make it comfortable in busy homes. Use felt pads, keep grit under control and follow the care guide.',
				],
				[
					'Low maintenance',
					'Sweep or vacuum regularly and damp mop with a well wrung mop when needed. Avoid soaking the floor and use the cleaner recommended in the care guide.',
				],
			];
			foreach ( $accordion_items as $item ) :
			?>
			<div class="wc-acc">
				<button type="button" class="wc-acc__q" aria-expanded="false">
					<span><?php echo esc_html( $item[0] ); ?></span>
					<span class="wc-acc__chevron" aria-hidden="true"></span>
				</button>
				<div class="wc-acc__a" hidden><?php echo esc_html( $item[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- ── COMPARISON TABLE ───────────────────────────────────────────────── -->
	<section class="wc-compare" id="wc-compare">
		<div class="wc-compare__inner">
			<h2 class="wc-compare__title"><?php echo esc_html( natrul_option( 'natrul_wc_compare_title', 'How the materials compare.' ) ); ?></h2>
			<p class="wc-compare__sub"><?php echo esc_html( natrul_option( 'natrul_wc_compare_sub', 'We are honest about what cork does well and where other materials have advantages. The right floor depends on your priorities.' ) ); ?></p>

			<div class="wc-table-wrap">
				<table class="wc-table">
					<thead>
						<tr>
							<th class="wc-table__prop"><?php esc_html_e( 'Property', 'natrul' ); ?></th>
							<th class="wc-table__cork"><?php esc_html_e( 'Cork (Montado)', 'natrul' ); ?></th>
							<th><?php esc_html_e( 'Laminate', 'natrul' ); ?></th>
							<th><?php esc_html_e( 'LVT', 'natrul' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php
						$rows = [
							[
								'Comfort underfoot',
								'Natural cushioning from around 40 million air cells per cm3. Absorbs impact, gentle on joints.',
								'Hard surface. No give. Impact transfers directly into the body.',
								'Rigid PVC. Marginally softer than laminate with underlay, but no natural cushioning.',
							],
							[
								'Thermal insulation',
								'Naturally warm. Does not conduct cold from the subfloor.',
								'Cold to the touch. Conducts subfloor temperature.',
								'Cold to the touch. Adapts to subfloor temperature quickly.',
							],
							[
								'Sound absorption',
								'Product specific impact sound reduction, up to 19dB on Naturals floating.',
								'Can sound louder without suitable underlay.',
								'Usually quieter than laminate, but product construction varies.',
							],
							[
								'Durability',
								'Use class and warranty vary by range, shown on each product page.',
								'Cannot usually be repaired once damaged.',
								'Can be susceptible to indentation from heavy furniture.',
							],
							[
								'Moisture',
								'Moisture-resistant (suberin). Not waterproof. Suitable for kitchens.',
								'Poor moisture resistance. Swells and warps with water exposure.',
								'Fully waterproof surface. Best choice for wet areas.',
							],
							[
								'Sustainability',
								'Cork bark is harvested without felling the cork oak. Finished product content varies by range.',
								'Varies by manufacturer. Avoid unsupported blanket claims.',
								'Varies by manufacturer. Avoid unsupported blanket claims.',
							],
							[
								'Installation',
								'Click system (Uniclic). DIY-friendly. Over existing floors.',
								'Click system. DIY-friendly.',
								'Click or glue-down. DIY-friendly for click.',
							],
							[
								'Upfront cost',
								'Higher initial investment.',
								'Lower. Budget-friendly.',
								'Moderate. Wide price range.',
							],
							[
								'Replacement cycle',
								'Warranty and expected life vary by range, shown on each product page.',
								'Varies by product and use.',
								'Varies by product and use.',
							],
							[
								'Maintenance',
								'Vacuum and damp mop. No annual sealing routine.',
								'Vacuum and damp mop.',
								'Vacuum and damp mop.',
							],
							[
								'Air quality',
								'Emissions and certifications shown by product range, not as one site wide claim.',
								'Varies by product. Check the manufacturer data.',
								'Varies by product. Check the manufacturer data.',
							],
							[
								'Pet suitability',
								'Natural cushioning supports joints. Warm surface for resting. Quiet under paws. Closest to natural ground feel.',
								'Hard surface. No joint support. Cold. Loud under claws.',
								'Hard PVC surface. No joint cushioning. Cold underfoot for animals. Scratch-resistant.',
							],
						];
						foreach ( $rows as $row ) :
						?>
						<tr>
							<td class="wc-table__prop"><?php echo esc_html( $row[0] ); ?></td>
							<td class="wc-table__cork"><?php echo esc_html( $row[1] ); ?></td>
							<td><?php echo esc_html( $row[2] ); ?></td>
							<td><?php echo esc_html( $row[3] ); ?></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<p class="wc-compare__note"><?php echo esc_html( natrul_option( 'natrul_wc_compare_note', 'Cork is not the right choice for every room or every budget. But when you compare total cost, environmental impact, and the experience of living on the floor for years, the calculation changes.' ) ); ?></p>
		</div>
	</section>

	<!-- ── FINAL CTA ──────────────────────────────────────────────────────── -->
	<section class="wc-cta">
		<div class="wc-cta__inner">
			<h2 class="wc-cta__title"><?php echo esc_html( natrul_option( 'natrul_wc_cta_title', 'Feel it for yourself.' ) ); ?></h2>
			<p class="wc-cta__sub"><?php echo esc_html( natrul_option( 'natrul_wc_cta_sub', 'A sample tells you more than a website ever can.' ) ); ?></p>
			<div class="wc-cta__buttons">
				<a href="<?php echo esc_url( natrul_shop_url() ); ?>" class="wc-btn wc-btn--ghost"><?php esc_html_e( 'View the collection', 'natrul' ); ?></a>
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
