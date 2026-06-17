<?php
/**
 * jofei functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since jofei 1.0
 */

require_once get_theme_file_path( 'inc/section-navigation.php' );
require_once get_theme_file_path( 'inc/navigation-section-highlight.php' );

// Adds theme support for post formats.
if ( ! function_exists( 'jofei_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'jofei_post_format_setup' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'jofei_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'jofei_editor_style' );

// Enqueues the theme stylesheet on the front.
if ( ! function_exists( 'jofei_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'jofei-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'jofei-style',
			'path',
			get_parent_theme_file_path( $src )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'jofei_enqueue_styles' );

// Registers custom block styles.
if ( ! function_exists( 'jofei_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'jofei' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);

		register_block_style(
			'core/gallery',
			array(
				'name'  => 'artwork-masonry',
				'label' => __( 'Artwork masonry', 'jofei' ),
			)
		);

		register_block_style(
			'core/gallery',
			array(
				'name'  => 'artwork-carousel',
				'label' => __( 'Artwork carousel', 'jofei' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'content-slider',
				'label' => __( 'Content slider', 'jofei' ),
			)
		);
	}
endif;
add_action( 'init', 'jofei_block_styles' );

// Artwork gallery carousel (Embla) — frontend only, loaded when block is present.
if ( ! function_exists( 'jofei_enqueue_artwork_carousel' ) ) :
	/**
	 * Registers and enqueues Embla + init script (once per request).
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_enqueue_artwork_carousel() {
		static $done = false;

		if ( $done || is_admin() ) {
			return;
		}

		$done    = true;
		$version = wp_get_theme()->get( 'Version' );

		wp_enqueue_style(
			'jofei-gallery-carousel',
			get_parent_theme_file_uri( 'assets/css/components/gallery-carousel.css' ),
			array( 'jofei-style' ),
			$version
		);

		wp_enqueue_script(
			'embla-carousel',
			get_parent_theme_file_uri( 'assets/vendor/embla-carousel.min.js' ),
			array(),
			'8.6.0',
			true
		);

		wp_enqueue_script(
			'jofei-gallery-carousel',
			get_parent_theme_file_uri( 'assets/js/gallery-carousel.js' ),
			array( 'embla-carousel' ),
			$version,
			true
		);

		wp_localize_script(
			'jofei-gallery-carousel',
			'jofeiCarousel',
			array(
				'i18n' => array(
					'prev'  => __( 'Previous slide', 'jofei' ),
					'next'  => __( 'Next slide', 'jofei' ),
					'slide' => __( 'Go to slide %1$d', 'jofei' ),
				),
			)
		);
	}
endif;

// Content slider (Embla) — horizontal row of any blocks, left/right arrows.
if ( ! function_exists( 'jofei_enqueue_content_slider' ) ) :
	/**
	 * Registers and enqueues content slider assets (once per request).
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_enqueue_content_slider() {
		static $done = false;

		if ( $done || is_admin() ) {
			return;
		}

		$done    = true;
		$version = wp_get_theme()->get( 'Version' );

		wp_enqueue_style(
			'jofei-content-slider',
			get_parent_theme_file_uri( 'assets/css/components/content-slider.css' ),
			array( 'jofei-style' ),
			$version
		);

		wp_enqueue_script(
			'embla-carousel',
			get_parent_theme_file_uri( 'assets/vendor/embla-carousel.min.js' ),
			array(),
			'8.6.0',
			true
		);

		wp_enqueue_script(
			'jofei-content-slider',
			get_parent_theme_file_uri( 'assets/js/content-slider.js' ),
			array( 'embla-carousel' ),
			$version,
			true
		);

		wp_localize_script(
			'jofei-content-slider',
			'jofeiContentSlider',
			array(
				'i18n' => array(
					'prev' => __( 'Previous', 'jofei' ),
					'next' => __( 'Next', 'jofei' ),
				),
			)
		);
	}
endif;

if ( ! function_exists( 'jofei_artwork_carousel_attachment_links' ) ) :
	/**
	 * Point carousel images to the attachment page and remove lightbox behavior.
	 *
	 * @since jofei 1.0
	 *
	 * @param string $content Gallery block HTML.
	 * @return string
	 */
	function jofei_artwork_carousel_attachment_links( $content ) {
		return preg_replace_callback(
			'/<figure(\s[^>]*class="[^"]*wp-block-image[^"]*"[^>]*)>(.*?)<\/figure>/s',
			static function ( $matches ) {
				$figure_open = $matches[1];
				$inner       = $matches[2];
				$full        = $matches[0];

				if ( ! preg_match( '/wp-image-(\d+)/', $full, $id_match ) ) {
					return $full;
				}

				$url = get_attachment_link( (int) $id_match[1] );
				if ( ! $url ) {
					return $full;
				}

				$inner = preg_replace( '/<div[^>]*\bwp-lightbox-container\b[^>]*>/i', '', $inner );
				$inner = preg_replace( '/<button[^>]*\blightbox-trigger\b[^>]*>.*?<\/button>/is', '', $inner );
				$inner = preg_replace( '/\s*data-wp-[^=]+=(["\'])[^"\']*\1/', '', $inner );

				if ( preg_match( '/<a\s/i', $inner ) ) {
					$inner = preg_replace(
						'/<a\s+([^>]*?)href=(["\'])[^"\']*\2/i',
						'<a $1href="' . esc_url( $url ) . '"',
						$inner,
						1
					);
				} elseif ( preg_match( '/<img\s[^>]*\/?>/is', $inner, $img_match ) ) {
					$inner = preg_replace(
						'/<img\s[^>]*\/?>/is',
						'<a href="' . esc_url( $url ) . '">' . $img_match[0] . '</a>',
						$inner,
						1
					);
				}

				return '<figure' . $figure_open . '>' . $inner . '</figure>';
			},
			$content
		);
	}
endif;

if ( ! function_exists( 'jofei_render_artwork_carousel_gallery' ) ) :
	/**
	 * Enqueue carousel assets and fix image links for artwork-carousel galleries.
	 *
	 * @since jofei 1.0
	 *
	 * @param string $block_content Rendered block HTML.
	 * @param array  $block         Block data.
	 * @return string
	 */
	function jofei_render_artwork_carousel_gallery( $block_content, $block ) {
		if ( empty( $block['blockName'] ) || 'core/gallery' !== $block['blockName'] ) {
			return $block_content;
		}

		$class_name = $block['attrs']['className'] ?? '';

		if (
			! str_contains( $class_name, 'is-style-artwork-carousel' )
			&& ! str_contains( $block_content, 'is-style-artwork-carousel' )
		) {
			return $block_content;
		}

		jofei_enqueue_artwork_carousel();

		return jofei_artwork_carousel_attachment_links( $block_content );
	}
endif;
add_filter( 'render_block', 'jofei_render_artwork_carousel_gallery', 10, 2 );

if ( ! function_exists( 'jofei_render_content_slider_group' ) ) :
	/**
	 * Enqueue content slider assets when a Group block uses the content-slider style.
	 *
	 * @since jofei 1.0
	 *
	 * @param string $block_content Rendered block HTML.
	 * @param array  $block         Block data.
	 * @return string
	 */
	function jofei_render_content_slider_group( $block_content, $block ) {
		if ( empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] ) {
			return $block_content;
		}

		$class_name = $block['attrs']['className'] ?? '';

		if (
			! str_contains( $class_name, 'is-style-content-slider' )
			&& ! str_contains( $block_content, 'is-style-content-slider' )
		) {
			return $block_content;
		}

		jofei_enqueue_content_slider();

		// Post-process: find Cover blocks with inner links and wrap the whole Cover.
		$block_content = jofei_wrap_slider_covers_in_links( $block_content );

		return $block_content;
	}
endif;
add_filter( 'render_block', 'jofei_render_content_slider_group', 10, 2 );

if ( ! function_exists( 'jofei_wrap_slider_covers_in_links' ) ) :
	/**
	 * Within a content-slider Group, wrap each wp-block-cover that contains a link
	 * so the entire Cover is clickable. Inner link markup is stripped to avoid nesting.
	 *
	 * @since jofei 1.0
	 *
	 * @param string $html Rendered Group HTML.
	 * @return string
	 */
	function jofei_wrap_slider_covers_in_links( $html ) {
		if ( ! class_exists( 'DOMDocument' ) || ! class_exists( 'DOMXPath' ) ) {
			return $html;
		}

		$doc = new DOMDocument();
		libxml_use_internal_errors( true );

		$wrapped = '<div class="jofei-slider-root">' . $html . '</div>';
		$doc->loadHTML( '<?xml encoding="utf-8"?>' . $wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
		libxml_clear_errors();

		$xpath = new DOMXPath( $doc );
		$covers = $xpath->query( '//div[contains(@class, "wp-block-cover")]' );

		foreach ( $covers as $cover ) {
			// Find first link with href inside this Cover.
			$links = $xpath->query( './/a[@href]', $cover );
			if ( $links->length === 0 ) {
				continue;
			}

			$first_link = $links->item( 0 );
			$url   = $first_link->getAttribute( 'href' );
			$title = trim( $first_link->textContent );

			// Snapshot all <a> nodes before modifying.
			$all_links = $xpath->query( './/a', $cover );
			$to_unwrap = array();
			for ( $i = 0; $i < $all_links->length; $i++ ) {
				$to_unwrap[] = $all_links->item( $i );
			}

			// Unwrap each <a>: move children out, then remove the <a>.
			foreach ( $to_unwrap as $a ) {
				while ( $a->firstChild ) {
					$a->parentNode->insertBefore( $a->firstChild, $a );
				}
				$a->parentNode->removeChild( $a );
			}

			// Remove empty button wrappers left behind.
			$buttons = $xpath->query( './/div[contains(@class, "wp-block-buttons")]', $cover );
			$to_remove = array();
			for ( $i = 0; $i < $buttons->length; $i++ ) {
				$btn = $buttons->item( $i );
				if ( ! $btn->hasChildNodes() || trim( $btn->textContent ) === '' ) {
					$to_remove[] = $btn;
				}
			}
			foreach ( $to_remove as $btn ) {
				$btn->parentNode->removeChild( $btn );
			}

			// Remove empty paragraphs left behind.
			$paragraphs = $xpath->query( './/p', $cover );
			$to_remove = array();
			for ( $i = 0; $i < $paragraphs->length; $i++ ) {
				$p = $paragraphs->item( $i );
				if ( ! $p->hasChildNodes() || trim( $p->textContent ) === '' ) {
					$to_remove[] = $p;
				}
			}
			foreach ( $to_remove as $p ) {
				$p->parentNode->removeChild( $p );
			}

			// Create wrapper <a> and move Cover inside it.
			$wrapper = $doc->createElement( 'a' );
			$wrapper->setAttribute( 'href', esc_url( $url ) );
			$wrapper->setAttribute( 'class', 'jofei-cover-link' );
			if ( $title ) {
				$wrapper->setAttribute( 'aria-label', esc_attr( $title ) );
			}

			$cover->parentNode->insertBefore( $wrapper, $cover );
			$wrapper->appendChild( $cover );
		}

		// Extract children of the root wrapper.
		$root = $xpath->query( '//div[contains(@class, "jofei-slider-root")]' )->item( 0 );
		if ( ! $root ) {
			return $html;
		}

		$result = '';
		foreach ( $root->childNodes as $child ) {
			$result .= $doc->saveHTML( $child );
		}

		return $result;
	}
endif;

// Registers pattern categories.
if ( ! function_exists( 'jofei_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_pattern_categories() {

		register_block_pattern_category(
			'jofei_page',
			array(
				'label'       => __( 'Pages', 'jofei' ),
				'description' => __( 'A collection of full page layouts.', 'jofei' ),
			)
		);

		register_block_pattern_category(
			'jofei_post-format',
			array(
				'label'       => __( 'Post formats', 'jofei' ),
				'description' => __( 'A collection of post format patterns.', 'jofei' ),
			)
		);
	}
endif;
add_action( 'init', 'jofei_pattern_categories' );

// Registers block binding sources.
if ( ! function_exists( 'jofei_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_register_block_bindings() {
		register_block_bindings_source(
			'jofei/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'jofei' ),
				'get_value_callback' => 'jofei_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'jofei_register_block_bindings' );

// Enqueue work sidebar nav script on work section pages.
if ( ! function_exists( 'jofei_enqueue_work_sidebar_nav' ) ) :
	/**
	 * Load work sidebar submenu expansion script.
	 *
	 * @since jofei 1.0
	 *
	 * @return void
	 */
	function jofei_enqueue_work_sidebar_nav() {
		if ( is_admin() ) {
			return;
		}

		$section = jofei_get_current_section();
		if ( 'work' !== $section ) {
			return;
		}

		wp_enqueue_script(
			'jofei-work-sidebar-nav',
			get_parent_theme_file_uri( 'assets/js/work-sidebar-nav.js' ),
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'jofei_enqueue_work_sidebar_nav' );

// Registers block binding callback function for the post format name.
if ( ! function_exists( 'jofei_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since jofei 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function jofei_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;
