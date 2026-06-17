<?php
/**
 * Title: Content Slider
 * Slug: jofei/content-slider
 * Categories: jofei, gallery
 * Keywords: slider, carousel, content, row
 * Block Types: core/group, core/image, core/heading, core/paragraph
 * Post Types: page, wp_template
 * Viewport width: 1400
 * Description: A horizontal content slider with left/right arrows. Add any blocks inside—images, text, cards. Frontend becomes an Embla carousel; editor shows a static grid.
 *
 * @package WordPress
 * @subpackage jofei
 * @since jofei 1.0
 */

?>
<!-- wp:group {"align":"full","className":"is-style-content-slider","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-content-slider" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img alt="<?php echo esc_attr__( 'Slide 1', 'jofei' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img alt="<?php echo esc_attr__( 'Slide 2', 'jofei' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img alt="<?php echo esc_attr__( 'Slide 3', 'jofei' ); ?>"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->
