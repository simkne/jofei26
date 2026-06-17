<?php
/**
 * Highlight navigation items that point to a parent page when viewing any descendant page.
 *
 * Core only marks `current-menu-item` for an exact URL/page ID match. This adds
 * `current-menu-ancestor` on the nav `<li>` when the current singular page is a
 * child (or deeper) of the linked page in the page hierarchy.
 *
 * @package jofei
 */

if ( ! function_exists( 'jofei_nav_section_page_id_from_block' ) ) :
	/**
	 * Returns the linked page ID if this nav block points to a published page.
	 *
	 * @param array $block Parsed block array.
	 * @return int|null Post ID or null.
	 */
	function jofei_nav_section_page_id_from_block( array $block ) {
		$attrs = $block['attrs'] ?? array();
		if ( empty( $attrs['id'] ) || ! is_numeric( $attrs['id'] ) ) {
			return null;
		}
		$id   = (int) $attrs['id'];
		$post = get_post( $id );
		if ( ! $post || 'page' !== $post->post_type || 'publish' !== get_post_status( $post ) ) {
			return null;
		}
		return $id;
	}
endif;

if ( ! function_exists( 'jofei_nav_is_descendant_of_section_page' ) ) :
	/**
	 * Whether the main query is a singular page whose ancestors include $section_page_id.
	 *
	 * @param int $section_page_id Linked nav item page ID (e.g. Work).
	 * @return bool
	 */
	function jofei_nav_is_descendant_of_section_page( $section_page_id ) {
		$section_page_id = (int) $section_page_id;
		if ( $section_page_id <= 0 || ! is_singular( 'page' ) ) {
			return false;
		}
		$current_id = (int) get_queried_object_id();
		if ( $current_id <= 0 || $current_id === $section_page_id ) {
			return false;
		}
		$ancestors = get_post_ancestors( $current_id, 'page' );
		if ( empty( $ancestors ) ) {
			return false;
		}
		return in_array( $section_page_id, array_map( 'intval', $ancestors ), true );
	}
endif;

if ( ! function_exists( 'jofei_nav_add_section_ancestor_class' ) ) :
	/**
	 * Adds `current-menu-ancestor` to the outer `<li>` of a nav link / submenu block.
	 *
	 * @param string $html Block HTML.
	 * @return string
	 */
	function jofei_nav_add_section_ancestor_class( $html ) {
		$processor = new WP_HTML_Tag_Processor( $html );
		$found     = $processor->next_tag(
			array(
				'tag_name'   => 'LI',
				'class_name' => 'wp-block-navigation-item',
			)
		);
		if ( ! $found ) {
			$processor = new WP_HTML_Tag_Processor( $html );
			if ( ! $processor->next_tag( 'LI' ) ) {
				return $html;
			}
		}

		$class_attr = $processor->get_attribute( 'class' );
		if ( is_string( $class_attr ) && str_contains( $class_attr, 'current-menu-ancestor' ) ) {
			return $html;
		}

		$processor->add_class( 'current-menu-ancestor' );
		return $processor->get_updated_html();
	}
endif;

if ( ! function_exists( 'jofei_render_navigation_section_highlight' ) ) :
	/**
	 * Filter: mark section parent nav items when viewing descendant pages.
	 *
	 * @param string $block_content The block content.
	 * @param array  $block         The full block, including name and attributes.
	 * @return string
	 */
	function jofei_render_navigation_section_highlight( $block_content, $block ) {
		$name = $block['blockName'] ?? '';
		if ( 'core/navigation-link' !== $name && 'core/navigation-submenu' !== $name ) {
			return $block_content;
		}

		$page_id = jofei_nav_section_page_id_from_block( $block );
		if ( null === $page_id || ! function_exists( 'jofei_page_is_descendant_of' ) || ! jofei_page_is_descendant_of( $page_id ) ) {
			return $block_content;
		}

		return jofei_nav_add_section_ancestor_class( $block_content );
	}
endif;
add_filter( 'render_block', 'jofei_render_navigation_section_highlight', 10, 2 );
