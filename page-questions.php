<?php
/**
 * Template Name: Questions
 * Template Post Type: page
 *
 * Montado Questions page — Apple-style, clean, editorial.
 * No icons. Generous whitespace. Cormorant + Jost.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'natrul-questions-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="nq" id="main">

	<!-- ── HERO ──────────────────────────────────────────────────────────── -->
	<section class="nq-hero">
		<p class="nq-hero__eyebrow"><?php echo esc_html( natrul_option( 'natrul_q_hero_eyebrow', 'Customer Help' ) ); ?></p>
		<h1 class="nq-hero__title"><?php echo esc_html( natrul_option( 'natrul_q_hero_title', 'Questions.' ) ); ?></h1>
		<p class="nq-hero__sub"><?php echo esc_html( natrul_option( 'natrul_q_hero_sub', 'Clear answers about cork floors, wall tiles, samples, delivery, installation and care.') ); ?></p>
	</section>

	<!-- ── CATEGORY NAV ──────────────────────────────────────────────────── -->
	<nav class="nq-tabs" id="nqTabs" aria-label="<?php esc_attr_e( 'FAQ categories', 'natrul' ); ?>">
		<div class="nq-tabs__inner">
			<button type="button" class="nq-tab is-active" data-cat="cork"><?php esc_html_e( 'About Cork', 'natrul' ); ?></button>
			<button type="button" class="nq-tab" data-cat="install"><?php esc_html_e( 'Installation', 'natrul' ); ?></button>
			<button type="button" class="nq-tab" data-cat="durability"><?php esc_html_e( 'Durability', 'natrul' ); ?></button>
			<button type="button" class="nq-tab" data-cat="comfort"><?php esc_html_e( 'Comfort', 'natrul' ); ?></button>
			<button type="button" class="nq-tab" data-cat="care"><?php esc_html_e( 'Care & Warranty', 'natrul' ); ?></button>
			<button type="button" class="nq-tab" data-cat="shipping"><?php esc_html_e( 'Shipping', 'natrul' ); ?></button>
			<button type="button" class="nq-tab" data-cat="returns"><?php esc_html_e( 'Returns', 'natrul' ); ?></button>
			<a href="/contact/?subject=order" class="nq-tab"><?php esc_html_e( 'Problem with my order?', 'natrul' ); ?></a>
		</div>
	</nav>

	<!-- ── FAQ BODY ──────────────────────────────────────────────────────── -->
	<div class="nq-body">

		<!-- ABOUT CORK -->
		<section class="nq-section" id="cat-cork">
			<h2 class="nq-section__title"><?php esc_html_e( 'About Cork', 'natrul' ); ?></h2>

			<?php
			$faqs = [
				[ 'What is cork flooring?',
				  'More than a surface. Cork is the bark of the cork oak tree, harvested gently every nine years without cutting the cork tree down. Each plank carries the warmth, resilience, and quiet of a material that has been growing for decades.' ],
				[ 'Why choose cork for your home?',
				  'Cork softens sound, holds warmth, and feels less hard underfoot than tile, stone or laminate. Emissions and certifications are shown by product range, so the claims stay specific to the floor or wall tile you choose.' ],
				[ 'Is cork flooring sustainable?',
				  'Cork bark is renewable because the tree stays standing and the bark grows back after harvest. The finished floor still has product specific layers, finishes and adhesives, so sustainability details are shown by range rather than treated as one broad claim.' ],
				[ 'What makes Montado different?',
				  'Montado is focused on cork from Granorte, with calm design, free samples and product information tied to official technical data.' ],
				[ 'Is cork new to interiors?',
				  'Not at all. Cork has been used in architecture and interiors for over a century. It is a legacy material, reimagined for contemporary living.' ],
				[ 'Will my order look exactly like my sample?',
				  'As close as we can get it, but not guaranteed to be identical. Cork is a natural material, so colour and grain can vary slightly between production batches and even from plank to plank. Screen displays and room lighting can also affect how a sample compares to the finished floor. We recommend viewing your sample in your own room\'s natural light before ordering, especially for made to order and special order ranges, which may not be returnable once placed.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>

		<!-- INSTALLATION -->
		<section class="nq-section" id="cat-install">
			<h2 class="nq-section__title"><?php esc_html_e( 'Installation', 'natrul' ); ?></h2>

			<?php
			$faqs = [
				[ 'What is a floating cork floor?',
				  'A modern click system. No glue. No mess. Floating floors rest above your subfloor with an integrated cork underlay. A confident DIYer can complete an average room in a single day.' ],
				[ 'Where can I install cork?',
				  'Almost anywhere. Bedrooms, living rooms, kitchens, offices, even basements with floating systems, provided the subfloor is dry. Bathrooms and wet rooms are excluded from the manufacturer\'s warranty, so we do not recommend cork there.' ],
				[ 'Is it suitable for underfloor heating?',
				  'Yes, where the specific range and installation method allow it. Follow the Granorte guide for that product, including the surface temperature limit.' ],
				[ 'Do I need separate underlay?',
				  'Floating cork floors have cork backing built into the product. A PE moisture barrier may still be required over concrete or mineral subfloors. Follow the product installation guide.' ],
				[ 'Can I use cork in a basement?',
				  'Sometimes. It depends entirely on moisture. If the subfloor is dry, tested, and stays that way, a floating floor over a PE moisture barrier can work. If there is any history of damp, cork is the wrong floor and we will tell you so. Ask us before ordering for a basement.' ],
				[ 'Which finish should I choose?',
				  'The finish depends on the range. Naturals and Naturals Fix use Granorte\'s WEARTOP factory-sealed surface, ready to walk on from day one. The exact finish for each product is shown on its product page.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>

		<!-- DURABILITY -->
		<section class="nq-section" id="cat-durability">
			<h2 class="nq-section__title"><?php esc_html_e( 'Durability', 'natrul' ); ?></h2>

			<?php
			$faqs = [
				[ 'How durable is cork?',
				  'Cork compresses under weight and returns to shape, which is part of why it holds up under normal foot traffic. Resilient, forgiving, and naturally tough.' ],
				[ 'Is it pet-friendly?',
				  'Yes. Cork is quieter under paws and softer under claws than hard flooring. Keep nails trimmed and the floor will take care of itself. It is one of the most pet-considerate surfaces available.' ],
				[ 'What about heavy furniture or heels?',
				  'Cork is dense and stable. Use felt pads under furniture legs and your floor will remain unmarked. Stiletto heels can leave impressions on any natural floor, so rugs at entry points help.' ],
				[ 'Will it fade in sunlight?',
				  'Cork evolves naturally over time. It may lighten slightly with UV exposure. Rotate rugs occasionally and let it age evenly. The change is gradual, and often beautiful.' ],
				[ 'How long will it last?',
				  'Warranty depends on the range. Naturals and Naturals Fix carry up to 15 years residential cover. Designtrend carries 10 years residential cover. The exact figure is shown on each product page.' ],
				[ 'Is cork fire-resistant?',
				  'Fire reaction is tested and rated by range. The exact fire reaction class is shown on each product page and technical data sheet.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>

		<!-- COMFORT -->
		<section class="nq-section" id="cat-comfort">
			<h2 class="nq-section__title"><?php esc_html_e( 'Comfort', 'natrul' ); ?></h2>

			<?php
			$faqs = [
				[ 'Is cork waterproof?',
				  'Not waterproof, but highly water-resistant. Suberin in the cork cells repels moisture at a structural level. Ideal for kitchens and resilient to everyday spills. Bathrooms and wet rooms are excluded from the manufacturer\'s warranty, so we do not recommend cork there.' ],
				[ 'Is it warm to walk on?',
				  'Always. Even laid over concrete. Cork insulates naturally, warming to body temperature rather than drawing heat from it. No cold feet, even on winter mornings.' ],
				[ 'How quiet is cork?',
				  'Cork helps reduce impact sound. The exact figure depends on the range: up to 19dB for Naturals floating, 17dB for Designtrend and 14dB for Naturals Fix. Especially valued in hallways, open-plan spaces, home offices, and bedrooms.' ],
				[ 'Can I use it in a kitchen or bathroom?',
				  'Kitchens, yes. Cork handles everyday spills well when they are wiped promptly. Bathrooms are excluded from the manufacturer\'s warranty, so we do not recommend cork for full bathrooms or wet rooms. If you are considering a cloakroom or WC, talk to us first and we will give you an honest answer for your specific room.' ],
				[ 'Is cork safe for children?',
				  'The air-filled cells in cork absorb impact naturally, making it softer underfoot than hard flooring. Emissions and certifications are shown by product range, so you can check the exact data for the floor you are choosing.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>

		<!-- CARE & WARRANTY -->
		<section class="nq-section" id="cat-care">
			<h2 class="nq-section__title"><?php esc_html_e( 'Care & Warranty', 'natrul' ); ?></h2>

			<?php
			$faqs = [
				[ 'How do I clean it?',
				  'Gently. Vacuum regularly. Damp mop when needed without soaking the surface. Skip harsh chemical cleaners. Let cork breathe and it will look after you in return.' ],
				[ 'How often should I refinish cork?',
				  'Every few years, depending on traffic. A single topcoat restores the surface. High-traffic areas like hallways may need more frequent attention. The WEARTOP® finish on our floating floors requires no annual sealing.' ],
				[ 'Can cork be refinished?',
				  'Yes. Solid cork can be lightly sanded and resealed. Veneered options can be cleaned, lightly sanded, and recoated. Unlike laminate, cork gives you a second life.' ],
				[ 'What is the warranty?',
				  'Warranty depends on the range. Naturals and Naturals Fix carry up to 15 years residential cover. Designtrend carries 10 years residential cover. Commercial warranties and conditions are shown on each product page. See our warranty page for a plain-English breakdown of what is and is not covered.' ],
				[ 'Any extra tips for protection?',
				  'Felt pads under all furniture legs. A rug at entry points to catch grit before it reaches the floor. Avoid dragging furniture. Let natural light in but rotate rugs occasionally to age the floor evenly.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>

		<section class="nq-section" id="cat-shipping">
			<h2 class="nq-section__title"><?php esc_html_e( 'Shipping', 'natrul' ); ?></h2>
	
			<?php
			$faqs = [
				[ 'How much does delivery cost?',
				  'We offer nationwide shipping across mainland UK. Devon and Cornwall postcodes carry a flat £40 shipping charge. Samples are free for the first five, then £1 per extra sample.' ],
				[ 'How long does delivery take?',
				  'Stocked items are delivered within 48 hours. Recolour and special-order Naturals are made to order for trade and business customers and take 4 to 8 weeks for delivery. On rare occasions this can run slightly longer due to production or courier delays, and we will keep you updated if that happens. Samples arrive within 1 to 3 working days. You will receive a tracking number as soon as your order leaves us.' ],
				[ 'Do you deliver to Scotland?',
				  'Not through online checkout. Shipping costs to Scotland vary by courier and postcode, so orders to Scotland cannot be placed on the website. Call us on 023 8244 7628 before ordering and we will confirm a shipping price and take your order over the phone.' ],
				[ 'Do you deliver outside the UK?',
				  'Not currently. We ship to mainland UK addresses only. Northern Ireland and island addresses may be subject to extended delivery times. Contact us before ordering if you are unsure.' ],
				[ 'What if my order arrives damaged?',
				  'Contact us within 48 hours of delivery with photographs of the damage and your order number. We will send a replacement box. If a refund is needed instead, this is issued once Granorte has received and inspected the damaged item.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>
	
		<!-- ── RETURNS ───────────────────────────────────────────────────────── -->
		<section class="nq-section" id="cat-returns">
			<h2 class="nq-section__title"><?php esc_html_e( 'Returns', 'natrul' ); ?></h2>
	
			<?php
			$faqs = [
				[ 'Can I return my order?',
				  'Stocked products can be returned within 14 days of delivery if the packaging is unopened and undamaged. Return postage is paid by the customer. Recolour and any Montado special order or non-stocked product are made specifically for your order, so please make sure of your quantity, room measurements, and chosen product before you place it. Once it is placed it cannot be returned or exchanged.' ],
				[ 'Which products are special order?',
				  'Recolour floors, and certain special-order Naturals floors, are made to order for trade and business customers. They are available to order through our shop, and this will be stated on the product page. If you are a private buyer interested in Recolour, get in touch and we will advise on the best way to order.' ],
				[ 'Who pays for return delivery?',
				  'Return delivery costs are the responsibility of the customer unless the goods are faulty or incorrect. We recommend using a tracked service for your own protection.' ],
				[ 'How do I start a return?',
				  'Email us with your order number, product name, and reason for return. We will confirm whether the product is eligible and reply within one working day with the next steps.' ],
				[ 'When will I receive my refund?',
				  'Refunds are processed within 5 working days of us receiving the returned goods in acceptable condition. You will receive an email confirmation once the refund has been issued.' ],
				[ 'What if my floor does not match what I expected?',
				  'Cork is a natural material and every plank is unique. We strongly recommend ordering a sample before committing to a full order, especially for special-order products. If something is materially wrong with the product you receive, contact us and we will help.' ],
			];
			foreach ( $faqs as $faq ) :
			?>
			<div class="nq-item">
				<button type="button" class="nq-item__q" aria-expanded="false">
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<span class="nq-item__chevron" aria-hidden="true"></span>
				</button>
				<div class="nq-item__a" hidden><?php echo esc_html( $faq[1] ); ?></div>
			</div>
			<?php endforeach; ?>
		</section>
	
	</div><!-- .nq-body -->

	<!-- ── CONTACT ───────────────────────────────────────────────────────── -->
	<section class="nq-contact" id="nq-contact">

		<div class="nq-contact__inner">

			<div class="nq-contact__left">
				<p class="nq-contact__eyebrow"><?php echo esc_html( natrul_option( 'natrul_q_contact_eyebrow', 'Still have a question?' ) ); ?></p>
				<h2 class="nq-contact__title"><?php echo wp_kses_post( natrul_render_editable_heading( natrul_option( 'natrul_q_contact_title', 'We are here |to help.' ) ) ); ?></h2>
				<p class="nq-contact__sub">
					<?php echo esc_html( natrul_option( 'natrul_q_contact_sub', 'Reach us directly or send a message and we will reply within one working day.' ) ); ?>
				</p>
				<div class="nq-contact__direct">
					<a href="#" class="natrul-anti-scrape natrul-anti-scrape--tel" data-p="02382447628"><span class="nas-phone">023 8244 7628</span></a>
					<a href="#" class="natrul-anti-scrape" data-u="hello" data-d="natrul.co.uk"><span class="nas-a">hello</span><span class="nas-b" aria-hidden="true">&#64;</span><span class="nas-c">natrul.co.uk</span></a>
				</div>
			</div>

			<div class="nq-contact__right">
				<?php if ( function_exists( 'wpforms' ) ) : ?>
					<?php wpforms_display( get_theme_mod( 'natrul_contact_form_id', '' ) ); ?>
				<?php else : ?>
				<form class="nq-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'natrul_contact', 'natrul_contact_nonce' ); ?>
					<input type="hidden" name="action" value="natrul_contact">

					<div class="nq-form__row">
						<div class="nq-form__field">
							<label for="nq-first"><?php esc_html_e( 'First name', 'natrul' ); ?></label>
							<input type="text" id="nq-first" name="first_name" autocomplete="given-name" required>
						</div>
						<div class="nq-form__field">
							<label for="nq-last"><?php esc_html_e( 'Last name', 'natrul' ); ?></label>
							<input type="text" id="nq-last" name="last_name" autocomplete="family-name" required>
						</div>
					</div>

					<div class="nq-form__field">
						<label for="nq-email"><?php esc_html_e( 'Email', 'natrul' ); ?></label>
						<input type="email" id="nq-email" name="email" autocomplete="email" required>
					</div>

					<div class="nq-form__field">
						<label for="nq-message"><?php esc_html_e( 'Message', 'natrul' ); ?></label>
						<textarea id="nq-message" name="message" rows="5" required></textarea>
					</div>

					<button type="submit" class="nq-form__submit">
						<?php esc_html_e( 'Send message', 'natrul' ); ?>
					</button>
				</form>
				<?php endif; ?>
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
