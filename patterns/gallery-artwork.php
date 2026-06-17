<?php
/**
 * Title: Artwork Gallery
 * Slug: jofei/gallery-artwork
 * Categories: jofei_page, gallery
 * Keywords: gallery, artwork, masonry, portfolio, images
 * Block Types: core/gallery, core/heading, core/paragraph
 * Post Types: page, wp_template
 * Viewport width: 1400
 * Description: A responsive artwork carousel on the frontend (Embla). Clicks open each image's attachment page. Johan inserts this pattern, adds images, and publishes. Editor shows a grid for easy management.
 *
 * @package WordPress
 * @subpackage jofei
 * @since jofei 1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">Gallery Title</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"fontSize":"medium"} -->
<p class="has-text-align-center has-medium-font-size" style="margin-bottom:var(--wp--preset--spacing--50)">Optional description text for the gallery.</p>
<!-- /wp:paragraph -->

<!-- wp:gallery {"linkTo":"post","columns":3,"imageCrop":false,"sizeSlug":"large","align":"full","className":"is-style-artwork-carousel","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<figure class="wp-block-gallery has-nested-images alignfull columns-3 is-style-artwork-carousel"></figure>
<!-- /wp:gallery -->

</div>
<!-- /wp:group -->
