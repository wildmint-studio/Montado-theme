<?php
/**
 * Front page template.
 * Renders all homepage sections dynamically — settings changes are live immediately.
 *
 * @package natrul
 */

block_template_part( 'header' );
natrul_render_homepage();
block_template_part( 'footer' );
