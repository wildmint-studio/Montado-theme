<?php
/**
 * Pattern: FAQ Page
 * Full questions page — dark hero, category sticky nav, accordion groups, contact form, sample CTA
 * Uses the design from natrul-questions.html preview
 * @package natrul
 */
$sample_url = home_url( '/order-a-sample/' );
?>

<section class="natrul-page-hero natrul-page-hero--dark" aria-label="<?php esc_attr_e('Questions hero','natrul'); ?>">
	<p class="natrul-page-hero__eyebrow"><?php esc_html_e('Customer help','natrul'); ?></p>
	<h1 class="natrul-page-hero__title"><?php esc_html_e('Questions','natrul'); ?><em><?php esc_html_e('.','natrul'); ?></em></h1>
	<p class="natrul-page-hero__sub"><?php esc_html_e('Clear answers about cork floors, wall tiles, samples, delivery, installation and care.','natrul'); ?></p>
</section>

<!-- Category nav -->
<div class="natrul-faq-cat-nav" id="natrulFaqCatNav">
	<button class="natrul-faq-cat-btn is-active" data-cat="cork"><?php esc_html_e('About Cork','natrul'); ?></button>
	<button class="natrul-faq-cat-btn" data-cat="install"><?php esc_html_e('Installation','natrul'); ?></button>
	<button class="natrul-faq-cat-btn" data-cat="durability"><?php esc_html_e('Durability','natrul'); ?></button>
	<button class="natrul-faq-cat-btn" data-cat="comfort"><?php esc_html_e('Comfort','natrul'); ?></button>
	<button class="natrul-faq-cat-btn" data-cat="care"><?php esc_html_e('Care & Warranty','natrul'); ?></button>
	<button class="natrul-faq-cat-btn" data-cat="shipping"><?php esc_html_e('Shipping & Returns','natrul'); ?></button>
</div>

<?php
$faq_categories = [
	[
		'id'    => 'cork',
		'icon'  => '🌿',
		'title' => __( 'About Cork Flooring', 'natrul' ),
		'items' => [
			[ 'q' => __( 'What is cork flooring?', 'natrul' ),
			  'a' => __( 'More than a surface. Cork is the bark of the cork oak tree, harvested gently every nine years without cutting the cork tree. Soft, warm, and alive beneath your feet.', 'natrul' ) ],
			[ 'q' => __( 'Why choose cork for your home?', 'natrul' ),
			  'a' => __( 'Cork softens sound, holds warmth, and feels less hard underfoot than tile, stone or laminate. Emissions and certifications are shown by product range.', 'natrul' ) ],
			[ 'q' => __( 'Is cork flooring sustainable?', 'natrul' ),
			  'a' => __( 'Cork bark is renewable because the tree stays standing and the bark grows back after harvest. The finished floor still has product specific layers and finishes, so sustainability details are shown by range.', 'natrul' ) ],
			[ 'q' => __( 'What makes Montado different?', 'natrul' ),
			  'a' => __( 'Montado is focused on cork from Granorte, with calm design, free samples and product information tied to official technical data.', 'natrul' ) ],
			[ 'q' => __( 'Is cork new to interiors?', 'natrul' ),
			  'a' => __( 'Not at all. Cork has been used in architecture and interiors for over a century. It is a legacy material reimagined for contemporary living.', 'natrul' ) ],
			[ 'q' => __( 'Will my order look exactly like my sample?', 'natrul' ),
			  'a' => __( 'As close as we can get it, but not guaranteed to be identical. Cork is a natural material, so colour and grain can vary slightly between production batches and even from plank to plank. Screen displays and room lighting can also affect how a sample compares to the finished floor. We recommend viewing your sample in your own room\'s natural light before ordering, especially for made to order and special order ranges, which may not be returnable once placed.', 'natrul' ) ],
		],
	],
	[
		'id'    => 'install',
		'icon'  => '🛠️',
		'title' => __( 'Installation & Performance', 'natrul' ),
		'items' => [
			[ 'q' => __( 'What is a floating cork floor?', 'natrul' ),
			  'a' => __( 'A modern click system. No glue. No mess. Floating floors rest above your subfloor with an integrated cork underlay. A confident DIYer can complete an average room in a day.', 'natrul' ) ],
			[ 'q' => __( 'Where can I install cork?', 'natrul' ),
			  'a' => __( 'Almost anywhere. Bedrooms, living rooms, kitchens, offices, even basements with floating systems, provided the subfloor is dry. Bathrooms and wet rooms are excluded from the manufacturer\'s warranty, so we do not recommend cork there.', 'natrul' ) ],
			[ 'q' => __( 'Is it suitable for underfloor heating?', 'natrul' ),
			  'a' => __( 'Yes, where the specific range and installation method allow it. Follow the Granorte guide for that product, including the surface temperature limit.', 'natrul' ) ],
			[ 'q' => __( 'Do I need underlay?', 'natrul' ),
			  'a' => __( 'Floating cork floors have cork backing built into the product. A PE moisture barrier may still be required over concrete or mineral subfloors. Follow the product installation guide.', 'natrul' ) ],
			[ 'q' => __( 'Can I use cork in a basement?', 'natrul' ),
			  'a' => __( 'Sometimes. It depends entirely on moisture. If the subfloor is dry, tested, and stays that way, a floating floor over a PE moisture barrier can work. If there is any history of damp, cork is the wrong floor and we will tell you so. Ask us before ordering for a basement.', 'natrul' ) ],
			[ 'q' => __( 'Which finish is best?', 'natrul' ),
			  'a' => __( 'The finish depends on the range. Naturals and Naturals Fix use Granorte\'s WEARTOP factory-sealed surface. The exact finish for each product is shown on its product page.', 'natrul' ) ],
		],
	],
	[
		'id'    => 'durability',
		'icon'  => '🛡️',
		'title' => __( 'Durability & Daily Living', 'natrul' ),
		'items' => [
			[ 'q' => __( 'How durable is cork?', 'natrul' ),
			  'a' => __( 'Cork compresses under weight and returns to shape, which is part of why it holds up under normal foot traffic.', 'natrul' ) ],
			[ 'q' => __( 'Is it pet-friendly?', 'natrul' ),
			  'a' => __( 'Yes. Cork is quieter under paws and softer under claws than hard flooring. Keep nails trimmed and polish occasionally, and cork will take care of the rest.', 'natrul' ) ],
			[ 'q' => __( 'What about heavy furniture or heels?', 'natrul' ),
			  'a' => __( 'Cork is dense and stable. Sharp points can leave marks, but with felt pads under furniture legs and sensible care, your floor stays calm under pressure.', 'natrul' ) ],
			[ 'q' => __( 'How long will it last?', 'natrul' ),
			  'a' => __( 'Warranty depends on the range. Naturals and Naturals Fix carry up to 15 years residential cover. Designtrend carries 10 years residential cover. The exact figure is shown on each product page.', 'natrul' ) ],
			[ 'q' => __( 'Is cork fire-resistant?', 'natrul' ),
			  'a' => __( 'Fire reaction is tested and rated by range. The exact fire reaction class is shown on each product page and technical data sheet.', 'natrul' ) ],
		],
	],
	[
		'id'    => 'comfort',
		'icon'  => '💧',
		'title' => __( 'Comfort & Protection', 'natrul' ),
		'items' => [
			[ 'q' => __( 'Is cork waterproof?', 'natrul' ),
			  'a' => __( 'Not waterproof, but water-resistant. Suberin in cork cells repels moisture at a structural level. Ideal for kitchens and resilient to everyday spills.', 'natrul' ) ],
			[ 'q' => __( 'Is it warm to walk on?', 'natrul' ),
			  'a' => __( 'Always. Even over concrete. Cork insulates naturally, warming to body temperature rather than drawing heat from it.', 'natrul' ) ],
			[ 'q' => __( 'Is cork quiet?', 'natrul' ),
			  'a' => __( 'Cork helps reduce impact sound. The exact figure depends on the range: up to 19dB for Naturals floating, 17dB for Designtrend and 14dB for Naturals Fix.', 'natrul' ) ],
			[ 'q' => __( 'Can I use it in a kitchen or bathroom?', 'natrul' ),
			  'a' => __( 'Kitchens, yes. Cork handles everyday spills well when they are wiped promptly. Bathrooms are excluded from the manufacturer\'s warranty, so we do not recommend cork for full bathrooms or wet rooms. If you are considering a cloakroom or WC, talk to us first and we will give you an honest answer for your specific room.', 'natrul' ) ],
			[ 'q' => __( 'Is cork safe for children?', 'natrul' ),
			  'a' => __( 'Cork contains air-filled cells that absorb impact naturally, making it softer underfoot than hard flooring. Emissions and certifications are shown by product range.', 'natrul' ) ],
		],
	],
	[
		'id'    => 'shipping',
		'icon'  => '📦',
		'title' => __( 'Shipping & Returns', 'natrul' ),
		'items' => [
			[ 'q' => __( 'How much does delivery cost?', 'natrul' ),
			  'a' => __( 'We offer nationwide shipping across mainland UK. Devon and Cornwall postcodes carry a flat £40 shipping charge. Samples are free for the first five, then £1 per extra sample.', 'natrul' ) ],
			[ 'q' => __( 'How long does delivery take?', 'natrul' ),
			  'a' => __( 'Stocked items are delivered within 48 hours. Recolour and special-order Naturals are made to order for trade and business customers and take 4 to 8 weeks for delivery. On rare occasions this can run slightly longer due to production or courier delays, and we will keep you updated if that happens. Samples arrive within 1 to 3 working days. You will receive a tracking number as soon as your order leaves us.', 'natrul' ) ],
			[ 'q' => __( 'Do you deliver to Scotland?', 'natrul' ),
			  'a' => __( 'Not through online checkout. Shipping costs to Scotland vary by courier and postcode, so orders to Scotland cannot be placed on the website. Call us on 023 8244 7628 before ordering and we will confirm a shipping price and take your order over the phone.', 'natrul' ) ],
			[ 'q' => __( 'Do you deliver outside the UK?', 'natrul' ),
			  'a' => __( 'Not currently. We ship to mainland UK addresses only. Northern Ireland and island addresses may be subject to extended delivery times.', 'natrul' ) ],
			[ 'q' => __( 'Can I return my order?', 'natrul' ),
			  'a' => __( 'Stocked products can be returned within 14 days of delivery if the packaging is unopened and undamaged. Return postage is paid by the customer. Recolour and any Montado special order or non-stocked product are made specifically for your order, so please make sure of your quantity, room measurements, and chosen product before you place it. Once it is placed it cannot be returned or exchanged.', 'natrul' ) ],
			[ 'q' => __( 'Which products are special order?', 'natrul' ),
			  'a' => __( 'Recolour floors, and certain special-order Naturals floors, are made to order for trade and business customers. They are available to order through our shop, and this will be stated on the product page. If you are a private buyer interested in Recolour, get in touch and we will advise on the best way to order.', 'natrul' ) ],
			[ 'q' => __( 'Who pays for return delivery?', 'natrul' ),
			  'a' => __( 'Return delivery costs are the responsibility of the customer unless the goods are faulty or incorrect. We recommend using a tracked service for your protection.', 'natrul' ) ],
			[ 'q' => __( 'What if my order arrives damaged?', 'natrul' ),
			  'a' => __( 'Contact us within 48 hours of delivery with photographs of the damage and your order number. We will send a replacement box. If a refund is needed instead, this is issued once Granorte has received and inspected the damaged item.', 'natrul' ) ],
			[ 'q' => __( 'How do I start a return?', 'natrul' ),
			  'a' => __( 'Email us with your order number, product name, and reason for return. We will confirm whether the product is eligible and reply with the next steps within one working day.', 'natrul' ) ],
		],
	],
	[
		'id'    => 'care',
		'icon'  => '🧽',
		'title' => __( 'Care, Maintenance & Warranty', 'natrul' ),
		'items' => [
			[ 'q' => __( 'How do I clean it?', 'natrul' ),
			  'a' => __( 'Gently. Vacuum regularly. Damp mop when needed without soaking the surface. Skip harsh chemical cleaners. Let cork breathe and it will look after you in return.', 'natrul' ) ],
			[ 'q' => __( 'How often should I refinish cork?', 'natrul' ),
			  'a' => __( 'For homes, every few years depending on traffic. A single topcoat can restore its original beauty. High-traffic areas may need more frequent attention.', 'natrul' ) ],
			[ 'q' => __( 'Can cork be refinished?', 'natrul' ),
			  'a' => __( 'Yes. Solid cork can be lightly sanded and resealed. Unlike laminate, cork gives you a second life.', 'natrul' ) ],
			[ 'q' => __( 'What is the warranty?', 'natrul' ),
			  'a' => __( 'Warranty depends on the range. Naturals and Naturals Fix carry up to 15 years residential cover. Designtrend carries 10 years residential cover. Commercial warranties and conditions are shown on each product page. See our warranty page for a plain-English breakdown of what is and is not covered.', 'natrul' ) ],
			[ 'q' => __( 'Any extra tips for protection?', 'natrul' ),
			  'a' => __( 'Use felt pads under furniture legs. Add rugs at entry points to catch grit. Avoid dragging furniture. It is a natural material, so treat it like one.', 'natrul' ) ],
		],
	],
];

foreach ( $faq_categories as $cat ) : ?>
<div class="natrul-faq-category" id="cat-<?php echo esc_attr( $cat['id'] ); ?>">
	<div class="natrul-faq-category__header">
		<span class="natrul-faq-category__icon" aria-hidden="true"><?php echo $cat['icon']; ?></span>
		<h2 class="natrul-faq-category__title"><?php echo esc_html( $cat['title'] ); ?></h2>
	</div>
	<?php foreach ( $cat['items'] as $item ) : ?>
	<div class="natrul-faq-item">
		<button class="natrul-faq-question" aria-expanded="false">
			<?php echo esc_html( $item['q'] ); ?>
			<span class="natrul-faq-toggle" aria-hidden="true">+</span>
		</button>
		<div class="natrul-faq-answer" aria-hidden="true"><?php echo esc_html( $item['a'] ); ?></div>
	</div>
	<?php endforeach; ?>
</div>
<?php endforeach; ?>

<!-- Contact section -->
<section class="natrul-contact-section" id="contact-form">
	<p class="natrul-contact-section__eyebrow"><?php esc_html_e( 'Still have a question?', 'natrul' ); ?></p>
	<h2 class="natrul-contact-section__title"><?php esc_html_e( 'We are here ', 'natrul' ); ?><em><?php esc_html_e( 'to help.', 'natrul' ); ?></em></h2>
	<p class="natrul-contact-section__sub"><?php esc_html_e( 'Reach us directly or send a message and we will get back to you within one working day.', 'natrul' ); ?></p>
	<div class="natrul-contact-direct">
		<a href="<?php echo esc_attr( $phone_href ?? 'tel:+02382447628' ); ?>">
			<span class="natrul-contact-direct__icon" aria-hidden="true">📞</span>
			023 8244 7628
		</a>
		<!-- TODO Montado contact details: email left as working Natrul address until Montado email is live -->
		<a href="#"
		   class="natrul-email-reveal"
		   data-rot="<?php echo esc_attr( str_rot13( 'hello@natrul.co.uk' ) ); ?>"
		   aria-label="<?php esc_attr_e( 'Click to reveal email address', 'natrul' ); ?>"
		>
			<span class="natrul-contact-direct__icon" aria-hidden="true">✉</span>
			<?php esc_html_e( 'Click to show email', 'natrul' ); ?>
		</a>
	</div>
	<div class="natrul-contact-divider"><span><?php esc_html_e( 'or send a message', 'natrul' ); ?></span></div>
	<?php if ( function_exists( 'wpcf7_get_contact_form' ) ) : ?>
		<?php echo do_shortcode( '[contact-form-7 id="contact-form"]' ); ?>
	<?php else : ?>
	<form class="natrul-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="natrul_contact">
		<?php wp_nonce_field( 'natrul_contact_nonce' ); ?>
		<div class="natrul-form-row">
			<div class="natrul-form-field">
				<label class="natrul-form-label" for="contact-fname"><?php esc_html_e( 'First name', 'natrul' ); ?></label>
				<input type="text" id="contact-fname" name="fname" class="natrul-form-input" placeholder="<?php esc_attr_e( 'Your name', 'natrul' ); ?>" required>
			</div>
			<div class="natrul-form-field">
				<label class="natrul-form-label" for="contact-lname"><?php esc_html_e( 'Last name', 'natrul' ); ?></label>
				<input type="text" id="contact-lname" name="lname" class="natrul-form-input" placeholder="<?php esc_attr_e( 'Your surname', 'natrul' ); ?>">
			</div>
		</div>
		<div class="natrul-form-field">
			<label class="natrul-form-label" for="contact-email"><?php esc_html_e( 'Email', 'natrul' ); ?></label>
			<input type="email" id="contact-email" name="email" class="natrul-form-input" placeholder="hello@example.com" required>
		</div>
		<div class="natrul-form-field">
			<label class="natrul-form-label" for="contact-message"><?php esc_html_e( 'Message', 'natrul' ); ?></label>
			<textarea id="contact-message" name="message" class="natrul-form-input natrul-form-textarea" placeholder="<?php esc_attr_e( 'Tell us what you need…', 'natrul' ); ?>" required></textarea>
		</div>
		<button type="submit" class="natrul-btn natrul-btn--forest"><?php esc_html_e( 'Send message', 'natrul' ); ?></button>
	</form>
	<?php endif; ?>
</section>


<!-- FAQ accordion and category nav handled by global.js -->
