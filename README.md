# Montado WordPress Theme

Split panel homepage for Montado cork floors and wall tiles by Granorte.  
Built as a block theme (FSE).

---

## Requirements

- WordPress 6.4+
- PHP 8.1+
- WooCommerce (for shop/sample page links — gracefully falls back without it)

---

## Installation

1. Upload the `natrul` folder to `/wp-content/themes/`
2. Activate via **Appearance → Themes**
3. Go to **Appearance → Natrul** to configure:
   - **Sample Page** — select the page used for £1 sample CTA links
   - **Hero Background Image URL** — paste a Media Library URL for the hero
   - **Warmth Sequence Image URL** — paste the image for the pin stage 4 reveal (ideally: bare feet on warm cork in evening light)

---

## Homepage Setup

The homepage uses a **mixed architecture**:

### Hardcoded in `templates/front-page.html`
These sections are crafted scroll experiences. Their copy lives directly in PHP patterns and is translated via `__()`:

- **Hero** — full bleed, ticker, headline, CTAs
- **Manifesto pin** — 4-stage word reveal GSAP sequence
- **Warmth pin** — 4-stage colour transition GSAP sequence

### Gutenberg blocks on the front page
All other sections are inserted as **block patterns** via the editor. On the WordPress front page:

1. Go to **Pages → Front Page → Edit**
2. Open the block inserter (`+`)
3. Browse **Natrul** pattern category
4. Insert in order:

| Order | Pattern slug | Pattern title | Section |
|---|---|---|---|
| 1 | `icon-list` | 03 · Icon List | Features + product feature |
| 2 | `distraction` | 04 · Use Case Stack | Living / Kitchen / Office |
| 3 | `vision` | 05 · Vision Starburst | Starburst + vision text |
| 4 | `forest` | 06 · Forest Section | Tree harvest story |
| 5 | `peach` | 07 · Peach Properties | Suberin / guarantee / lifespan |
| 6 | `warmth` | 08 · Warmth Sequence | Warmth pin sequence |
| 7 | `dark-features` | 09 · Dark Features | No trees cut / VOC / carbon |
| 8 | `router-cards` | 10 · Router Cards | 2x2 explore grid |
| 9 | `testimonials` | 11 · Testimonials | Rachel / James / Mark |
| 10 | `benefit` | 12 · Founder Benefit | Press + founder statement |
| 11 | `final-cta` | 13 · Final CTA | At a glance + wordmark CTA |

---

## File Structure

```
natrul/
├── style.css                    <- Theme registration header
├── theme.json                   <- ALL design tokens (colours, type, spacing)
├── functions.php                <- Hooks, enqueue, block styles, patterns
├── templates/
│   └── front-page.html          <- Homepage template (header + post-content + footer)
├── parts/
│   ├── header.html              <- Fixed nav + mobile menu
│   └── footer.html              <- Dark footer + newsletter
├── patterns/
│   ├── hero.php                 <- 01 · Hero Section
│   ├── manifesto.php            <- 02 · Manifesto Pin
│   ├── icon-list.php            <- 03 · Icon List
│   ├── distraction.php          <- 04 · Use Case Stack
│   ├── vision.php               <- 05 · Vision Starburst
│   ├── forest.php               <- 06 · Forest Section
│   ├── peach.php                <- 07 · Peach Properties
│   ├── warmth.php               <- 08 · Warmth Sequence
│   ├── dark-features.php        <- 09 · Dark Features
│   ├── router-cards.php         <- 10 · Router Cards
│   ├── testimonials.php         <- 11 · Testimonials
│   ├── benefit.php              <- 12 · Founder Benefit
│   ├── final-cta.php            <- 13 · Final CTA
│   └── faq.php                  <- 14 · FAQ Page
├── inc/
│   ├── helpers.php              <- SVG helpers, URL helpers
│   ├── settings.php             <- Admin settings page
│   ├── calculator.php           <- Area calculator hooks
│   ├── calculator-render.php    <- Calculator render partial
│   └── clean-product-descriptions.php <- WooCommerce description cleanup
└── assets/
    ├── css/
    │   ├── main.css             <- All component styles (BEM)
    │   ├── editor.css           <- Block editor preview styles
    │   └── admin.css            <- Admin settings page styles
    └── js/
        ├── homepage.js          <- GSAP animations (front page only)
        ├── global.js            <- Nav, mobile menu, FAQ accordion
        ├── product.js           <- Product page interactions
        ├── why-cork.js          <- Why cork page interactions
        └── admin.js             <- Admin settings page
```

---

## GSAP Animations

### Manifesto Pin (`#natrulManifestoPinWrap`)
- Outer wrap: `350vh` — creates scroll travel
- Inner sticky: `100vh` — stays fixed while scrolling
- Sequence: words fade in > line 1 fades out > line 2 fades in > background warms
- Scrub: `0.8`

### Warmth Pin (`#natrulWarmthPinWrap`)
- Outer wrap: `500vh`
- 4 stages driven by scroll progress:
  - `0.05-0.23`: "When the day ends," fades in
  - `0.25-0.43`: "the warmth stays." fades in
  - `0.42-0.62`: background colour transitions to cork amber (#92743a)
  - `0.65-0.90`: product image fades up through amber; text fades out
- Set image via Appearance > Natrul > Warmth Sequence Image URL

### Scroll reveals
All elements with `[data-animate="fade-up"]`, `.natrul-icon-item`, `.natrul-testi-card`, and `.natrul-glance-item` are observed by IntersectionObserver and revealed with `is-visible` class.

The `render_block` filter in `functions.php` auto-adds `data-animate="fade-up"` to all `h2`-`h6` headings.

---

## Customisation

## Niche Page Template Rules

For Hotels, Yoga, and any future niche page generated from this template:

- Keep the `natrul-niche__projects` section structurally identical on every niche page.
- Do not change its black background, centered header, typography, spacing, two-column grid, divider lines, row heights, alignment, or responsive behavior.
- Only edit the project section eyebrow, heading copy, amber emphasized phrase, and project/client list items.
- Keep the heading emphasis format as a single `|` before the amber italic phrase, for example `Specified and |installed.`.

### Replacing images
- **Hero**: Appearance > Natrul > Hero Background Image URL
- **Warmth sequence**: Appearance > Natrul > Warmth Sequence Image URL
- **Forest section**: Edit `forest.php` — uses `natrul_get_section_setting( 'forest', 'image' )`, falls back to `natrul_hero_image_url`
- **Peach section**: Edit `peach.php` — uses `natrul_get_section_setting( 'peach', 'image' )`, falls back to `natrul_hero_image_url`
- **Use Case Stack**: Edit `distraction.php` — uses `natrul_get_section_setting( 'use_case', 'image_1/2/3' )`

### Changing copy
Copy in patterns lives in the respective `patterns/*.php` files.

### Adding new testimonials
Edit `patterns/testimonials.php` — add items to the `$testimonials` array.

### Colour system
All colours are in `theme.json` under `settings.color.palette`. After editing, flush cache:
```php
// wp-config.php during dev
define( 'WP_DEBUG', true );
define( 'SCRIPT_DEBUG', true );
```
Or use WP-CLI: `wp cache flush`

---

## Notes

- GSAP and ScrollTrigger are only enqueued on `is_front_page()` — no performance impact on other pages
- All animations are gated on `prefers-reduced-motion` — fully accessible
- The mobile menu uses ARIA attributes and traps focus correctly
- WooCommerce is optional — all shop/sample links fall back gracefully via `natrul_shop_url()` and `natrul_sample_url()` helpers

---

## Credits

Theme by Wild Mint for Montado.  
Cork floors and wall tiles supplied by Granorte, Portugal.
