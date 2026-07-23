<?php
/**
 * Template Name: Downloads
 * Template Post Type: page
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
<body <?php body_class( 'natrul-downloads-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main class="ndl" id="main">

	<section class="ndl-hero">
		<p class="ndl-hero__eyebrow">Resources</p>
		<h1 class="ndl-hero__title">Specifications and guides.</h1>
		<p class="ndl-hero__sub">Technical data sheets, installation guides and care information for Montado floors and wall tiles by Granorte.</p>
	</section>

	<nav class="ndl-tabs" id="ndlTabs" aria-label="Download categories">
		<div class="ndl-tabs__inner">
			<button type="button" class="ndl-tab is-active" data-tab="tech">Technical Data Sheets</button>
			<button type="button" class="ndl-tab" data-tab="install">Installation and Care</button>
			<button type="button" class="ndl-tab" data-tab="catalogue">Catalogue</button>
		</div>
	</nav>

	<div class="ndl-body">

		<section class="ndl-panel is-active" id="tab-tech" role="tabpanel">
			<p class="ndl-panel__intro">Product specific data, including dimensions, pack coverage, use class, acoustic performance, surface finish, warranty and certification where supplied by Granorte.</p>
			<div class="ndl-grid">

				<a href="https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_floating.pdf" class="ndl-card" target="_blank" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Naturals</p>
						<p class="ndl-card__desc">Cork Floating Floor &mdash; WEARTOP&reg; Finish</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

				<a href="https://natrul.co.uk/wp-content/uploads/2026/05/natrul_naturals_stickdown.pdf" class="ndl-card" target="_blank" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Naturals Fix</p>
						<p class="ndl-card__desc">Glue Down Cork Floor Tiles &mdash; WEARTOP&reg; Finish</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

				<?php // TODO add Designtrend technical data sheet PDF, then point this card at it ?>
				<a href="#" class="ndl-card" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Designtrend</p>
						<p class="ndl-card__desc">Cork Floating Floor &mdash; WEARTOP&reg; Finish</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

				<?php // TODO add Walltrend technical data sheet PDF, then point this card at it ?>
				<a href="#" class="ndl-card" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Walltrend</p>
						<p class="ndl-card__desc">Cork Wall Tiles &mdash; finish by product</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

				<?php /* TODO Recolour is trade only — moved off the public downloads page. Restore in a trade area with the correct Recolour and Recolour Fix PDFs when available. */ ?>

			</div>
		</section>

		<section class="ndl-panel" id="tab-install" role="tabpanel" hidden>
			<p class="ndl-panel__intro">Installation and care guidance depends on product construction. Use the guide that matches the exact floor or wall tile you are fitting.</p>
			<div class="ndl-grid">

				<a href="https://natrul.co.uk/wp-content/uploads/2026/05/natrul_floating_installation.pdf" class="ndl-card" target="_blank" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Cork Floating Floors</p>
						<p class="ndl-card__desc">Laying Instructions</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

				<a href="https://natrul.co.uk/wp-content/uploads/2026/05/natrul_tiles_installation.pdf" class="ndl-card" target="_blank" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Cork Floor Tiles</p>
						<p class="ndl-card__desc">Laying Instructions &mdash; Naturals Fix glue down tiles</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

				<a href="https://natrul.co.uk/wp-content/uploads/2026/05/natrul_care_maintenance.pdf" class="ndl-card" target="_blank" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Care and Maintenance</p>
						<p class="ndl-card__desc">Cork Floor Care and Maintenance Guide</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

			</div>
		</section>

		<section class="ndl-panel" id="tab-catalogue" role="tabpanel" hidden>
			<p class="ndl-panel__intro">The full Granorte product catalogue covering the Naturals and Recolour ranges, with colour references and collection details.</p>
			<div class="ndl-grid">

				<a href="https://natrul.co.uk/wp-content/uploads/2026/05/CATALOGUE-26-DELIVERING-NATURE-NATURALS-RECOLOUR-VERSION.pdf" class="ndl-card" target="_blank" rel="noopener noreferrer">
					<div class="ndl-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" width="22" height="22"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg></div>
					<div class="ndl-card__text">
						<p class="ndl-card__name">Delivering Nature</p>
						<p class="ndl-card__desc">Naturals and Recolour Collection &mdash; Granorte 2026</p>
					</div>
					<span class="ndl-card__dl">PDF</span>
				</a>

			</div>
		</section>

	</div>

	<section class="ndl-faq-link">
		<div class="ndl-faq-link__inner">
			<p class="ndl-faq-link__text">Looking for installation advice or product questions?</p>
			<a href="/questions/" class="ndl-faq-link__btn">Read the FAQ</a>
		</div>
	</section>

</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
