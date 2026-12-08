<?php
/**
 * Responsive theme photographs, and the one image a page fetches first.
 *
 * The photographs in assets/images reach a page as bare `<img src>` tags,
 * written into the patterns and so into the pages built from them at
 * activation: no width or height, no srcset, no sizes. A phone downloaded the
 * same 1920px hero as a desktop. WordPress's own loading logic skips any image
 * without dimensions, so it passed over every one of them and gave
 * fetchpriority="high" to the first blog card further down the page instead.
 *
 * This fills the gap at render time for core/cover and core/image blocks whose
 * src is one of the theme's photographs. Every other image is left to
 * WordPress, except the one that opens the page (3).
 *
 * 1. width and height: the photograph's real size, from
 *    assets/images/manifest.json, which .dev/build_images.mjs writes along
 *    with the smaller copies beside each file;
 * 2. srcset of those copies, and sizes worked out from where the block sits
 *    (the rule is below);
 * 3. priority. The image that opens the page is the LCP image: the image of
 *    a cover that is the page's first section, or, inside that section, the
 *    image of a hero or banner (.industry-hero, .industry-banner, on the
 *    block or around it). Whatever it shows (a theme photograph, an upload a
 *    site put in its place, any other address) it gets fetchpriority="high",
 *    is never lazy, and is preloaded from the head. An upload first gets the
 *    width, height and srcset WordPress would give it later, and on a cover
 *    the sizes below, so the preload asks for the file the img will use. A
 *    fixed or repeated background has no img: its file is preloaded instead.
 *    Either way WordPress is told the high-priority slot is taken, so it
 *    never marks a second image high, and that one of its above-the-fold
 *    slots is used. In the section after it, which shows in the first
 *    screen under a page banner, the next images load at once as WordPress
 *    counts them (two, by default), at low priority so that they do not
 *    share the connection with the banner; WordPress gives images in the
 *    template itself no loading attributes, so theme photographs there are
 *    counted here the same way. Every theme photograph after that section is
 *    loading="lazy" decoding="async". After a hero that fills the window all
 *    the slots are used and every photograph below it is lazy. A page that
 *    opens with anything else keeps WordPress's own logic, which the new
 *    dimensions let it apply: the first few images in the content load at
 *    once and the first large one is high.
 *
 * Because all of it happens at render time, pages that 1.0.x built and stored
 * in the database get the same attributes without a migration.
 *
 * The sizes rule
 * --------------
 * The width of a block's box comes from its ancestors:
 * - a full-width block (alignfull all the way up from the template): 100vw;
 * - a block in a constrained layout: that layout's content size (1110px) or
 *   wide size (1290px), less the root padding on each side below that;
 * - a column: its share of the row from 782px up, less its part of the gaps
 *   (every gap, split between the columns without a width; for columns whose
 *   percentages fill the row, a share in proportion, as flexbox shrinks
 *   them). A gap is taken at its smallest (a clamp()'s minimum) and one this
 *   cannot read counts as none, which can only overstate a width. Below 782px
 *   columns stack and a column is as wide as its row.
 * A cover crops its photograph to fill the box, so the photograph is drawn at
 * max(box width, box height x the photograph's aspect ratio):
 * - a cover with a minimum height (px, em, rem or vh) uses that height,
 *   taking its content to fit inside it. Heights style.css sets (the hero
 *   filling the window, the quote panel, the split hero's photograph) are
 *   mirrored in styled_height();
 * - a cover without one is as tall as its content, which nothing here can
 *   know: below 782px, where columns stack and a band of them grows taller
 *   than the screen, it asks for the whole photograph; from 782px up it is
 *   taken to be no taller than the screen (and at least core's 430px).
 *   Measured between 782 and 1199px wide: the counters band 430 to 580px
 *   tall, the reviews band 608 to 704px.
 * An image block set to crop (an aspect ratio with "cover") is drawn wider
 * than its box by the ratio of the two shapes. Widths round up, so a sizes
 * value asks for a little more than the box needs rather than less; only
 * content taller than those two assumptions allow can make it ask for too
 * little. A height turned into a width (the vh terms, a min height in vw) is
 * cut to two decimals instead, a fraction of a pixel short, because at one
 * device pixel per px a browser takes the next copy up for any excess:
 * 177.78vh on a 900px screen is 1600.02px, and fetched the 1920px file where
 * the 1600px copy fits. max() in a value is the CSS function, which every
 * current browser accepts in sizes; an older one skips that entry for the
 * next.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render-time srcset, sizes and loading priority for the theme's photographs.
 */
final class Industry_Images {

	/**
	 * Below this viewport width core/columns stack (core's own breakpoint).
	 * Below it too a cover whose content sets its height asks for the whole
	 * photograph.
	 */
	const STACK_BELOW = 782;

	/**
	 * Below this viewport width the quote panel's form can make the panel
	 * taller than its photograph's shape (474 to 520px tall at 231 to 350px
	 * wide, measured), and the split hero's words its row taller than a short
	 * screen, so they ask for the whole photograph.
	 */
	const CONTENT_HEIGHT_BELOW = 1200;

	/**
	 * The min-height core/cover gives itself when the block sets none.
	 */
	const COVER_MIN_HEIGHT = 430;

	/**
	 * The hero's fill-the-window rule, mirrored from style.css: a fixed 38rem
	 * below 768px, otherwise max(30rem, the screen less the 6.875rem header).
	 */
	const HERO_PHONE_BELOW  = 768;
	const HERO_PHONE_HEIGHT = 608;
	const HERO_MIN_HEIGHT   = 480;
	const HERO_HEADER       = 110;

	/**
	 * A cover at least this tall in vh fills the first screen below the
	 * header, so nothing after it shows there.
	 */
	const FILL_VH = 85;

	/**
	 * A box as wide as the screen.
	 */
	const FULL = array(
		'full' => true,
		'cap'  => INF,
		'pad'  => 0,
		'f'    => 1,
	);

	/**
	 * Photographs from the manifest, keyed by file name.
	 *
	 * @var array|null
	 */
	private static $manifest = null;

	/**
	 * Content size, wide size and root padding, in px.
	 *
	 * @var array|null
	 */
	private static $layout = null;

	/**
	 * Spacing presets by slug.
	 *
	 * @var array|null
	 */
	private static $spacing = null;

	/**
	 * The blocks being rendered, outermost first.
	 *
	 * @var array
	 */
	private static $stack = array();

	/**
	 * Whether the front end's block template is being rendered.
	 *
	 * @var bool
	 */
	private static $active = false;

	/**
	 * 0 before the page's first section, 1 inside it, 2 after it (in or
	 * before the next section), 3 after the next section.
	 *
	 * @var int
	 */
	private static $section = 0;

	/**
	 * Stack depth of the first section.
	 *
	 * @var int
	 */
	private static $section_depth = -1;

	/**
	 * Stack depth of the next section, once it has started.
	 *
	 * @var int
	 */
	private static $next_depth = -1;

	/**
	 * The LCP image's srcset, sizes and src once claimed; false when the
	 * page's opening image is left to whatever already marked it.
	 *
	 * @var array|false|null
	 */
	private static $lcp = null;

	/**
	 * How the opening image took WordPress's above-the-fold slots: 'spent'
	 * (it fills the window: all of them) or 'counted' (one).
	 *
	 * @var string|null
	 */
	private static $fold = null;

	/**
	 * sizes values written for cropped photographs, which core's "auto" (the
	 * box width) would undercut.
	 *
	 * @var array
	 */
	private static $crops = array();

	/**
	 * Hook in.
	 */
	public static function init() {
		add_filter( 'template_include', array( __CLASS__, 'start' ), PHP_INT_MAX );
		add_filter( 'render_block_data', array( __CLASS__, 'enter' ) );
		add_filter( 'render_block', array( __CLASS__, 'leave' ), 10, 2 );
		add_filter( 'render_block_core/image', array( __CLASS__, 'lightbox' ), 20 );
		add_filter( 'wp_content_img_tag', array( __CLASS__, 'keep_crop_sizes' ) );
		add_filter( 'wp_get_loading_optimization_attributes', array( __CLASS__, 'hold_priority' ), 10, 3 );
		add_filter( 'wp_get_loading_optimization_attributes', array( __CLASS__, 'behind_opening' ), 10, 4 );
		add_filter( 'wp_preload_resources', array( __CLASS__, 'preload' ) );
	}

	/**
	 * Priority is only decided while the front end's block template renders,
	 * never for a feed, a REST request or the editor.
	 *
	 * @param string $template Template file.
	 * @return string
	 */
	public static function start( $template ) {
		self::$active = is_string( $template ) && 'template-canvas.php' === basename( $template );
		return $template;
	}

	/**
	 * Before a block renders: remember where it sits.
	 *
	 * @param array $block Parsed block.
	 * @return array The block, unchanged.
	 */
	public static function enter( $block ) {
		$name   = isset( $block['blockName'] ) ? $block['blockName'] : null;
		$attrs  = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
		$parent = self::$stack ? self::$stack[ count( self::$stack ) - 1 ] : null;
		$entry  = array(
			'name'   => $name,
			'attrs'  => $attrs,
			'box'    => self::box( $parent, $name, $attrs ),
			'header' => ( $parent && $parent['header'] ) || self::is_header( $name, $attrs ),
			'cols'   => 'core/columns' === $name ? self::columns( $block ) : null,
		);

		// The first block that is neither the header, a wrapper nor the
		// whitespace between blocks is the page's first section; the first
		// after that, the next one.
		if (
			self::$active && ( 0 === self::$section || ( 2 === self::$section && -1 === self::$next_depth ) )
			&& ! $entry['header'] && ! self::is_wrapper( $name, $attrs )
			&& ( null !== $name || '' !== trim( isset( $block['innerHTML'] ) ? (string) $block['innerHTML'] : '' ) )
		) {
			if ( 0 === self::$section ) {
				self::$section       = 1;
				self::$section_depth = count( self::$stack );
			} else {
				self::$next_depth = count( self::$stack );
			}
		}

		self::$stack[] = $entry;
		return $block;
	}

	/**
	 * After a block renders: fill in its photograph and step back out.
	 *
	 * @param string $content Rendered block.
	 * @param array  $block   Parsed block.
	 * @return string
	 */
	public static function leave( $content, $block ) {
		$name  = isset( $block['blockName'] ) ? $block['blockName'] : null;
		$depth = count( self::$stack ) - 1;

		// Rendered without render_block_data, as a Post Template renders its
		// per-post copy: not on the stack, so nothing to pop or to fill in.
		if ( $depth < 0 || self::$stack[ $depth ]['name'] !== $name ) {
			return $content;
		}

		$entry = array_pop( self::$stack );

		if ( is_string( $content ) && ( 'core/cover' === $name || 'core/image' === $name ) ) {
			$content = self::photograph( $content, $entry, $depth );
		}

		if ( 1 === self::$section && $depth === self::$section_depth ) {
			self::$section = 2;
		} elseif ( 2 === self::$section && $depth === self::$next_depth ) {
			self::$section = 3;
		}

		return $content;
	}

	/**
	 * Give a block's theme photograph its size, sources and priority, and
	 * claim the page's opening image whatever it shows.
	 *
	 * @param string $html  Rendered block.
	 * @param array  $entry The block's stack entry.
	 * @param int    $depth Its depth.
	 * @return string
	 */
	private static function photograph( $html, $entry, $depth ) {
		$cover = 'core/cover' === $entry['name'];
		$attrs = $entry['attrs'];
		$opens = self::$active && ! $entry['header'] && null === self::$lcp && 1 === self::$section && self::opens_page( $entry, $depth );

		// A fixed or repeated background is a CSS background, not an img.
		if ( $cover && ( ! empty( $attrs['hasParallax'] ) || ! empty( $attrs['isRepeated'] ) ) ) {
			if ( $opens ) {
				self::claim_background( $html, self::fills_screen( $attrs, true ) );
			}
			return $html;
		}

		if ( false === stripos( $html, '<img' ) ) {
			return $html;
		}

		$tags = new WP_HTML_Tag_Processor( $html );
		$tag  = $cover ? array(
			'tag_name'   => 'IMG',
			'class_name' => 'wp-block-cover__image-background',
		) : array( 'tag_name' => 'IMG' );

		if ( ! $tags->next_tag( $tag ) ) {
			return $html;
		}

		$file = self::theme_file( $tags->get_attribute( 'src' ) );

		if ( null !== $file ) {
			$image = self::manifest()[ $file ];

			if ( null === $tags->get_attribute( 'width' ) && null === $tags->get_attribute( 'height' ) ) {
				$tags->set_attribute( 'width', (string) $image['width'] );
				$tags->set_attribute( 'height', (string) $image['height'] );
			}

			if ( null === $tags->get_attribute( 'srcset' ) && $image['variants'] ) {
				$tags->set_attribute( 'srcset', self::srcset( $file, $image ) );
				$tags->set_attribute( 'sizes', self::fit( $entry, $image['width'] / $image['height'], $image['width'], $cover ) );
			}
		} elseif ( $opens ) {
			self::upload( $tags, $entry, $cover );
		} else {
			// Any other image is WordPress's.
			return $html;
		}

		// A page that opens with something else (text, say) gives no clue where
		// the fold is: its photographs keep WordPress's own logic, which their
		// dimensions now let it apply.
		if ( $opens ) {
			self::claim( $tags, self::fills_screen( $attrs, $cover ) );
		} elseif ( self::$active && ! $entry['header'] && self::$section >= 2 && null !== self::$lcp ) {
			self::below( $tags, self::fills_screen( $attrs, $cover ) );
		}

		return $tags->get_updated_html();
	}

	/**
	 * The sizes value for a photograph in this block, from the sizes rule.
	 *
	 * @param array $entry    The block's stack entry.
	 * @param float $aspect   The photograph's width over its height.
	 * @param int   $original Its width, or the widest file in its srcset.
	 * @param bool  $cover    Whether the block is a cover.
	 * @return string
	 */
	private static function fit( $entry, $aspect, $original, $cover ) {
		$attrs  = $entry['attrs'];
		$box    = $entry['box'];
		$styled = self::styled_height( $attrs );
		$crop   = null === $styled || isset( $styled['from'] ) ? self::crop( $attrs, $aspect, $cover ) : null;
		$height = null !== $styled ? $styled : ( $cover && null === $crop ? self::cover_height( $attrs ) : null );

		if ( ! $cover ) {
			// An image block given a width is that wide, or narrower.
			$width = isset( $attrs['width'] ) ? self::px( $attrs['width'] ) : null;
			if ( null !== $width ) {
				$box['m'] = self::cap( $box['m'], $width, 0 );
				$box['d'] = self::cap( $box['d'], $width, 0 );
			}
		}

		$sizes = self::sizes( $box, null === $crop ? 1.0 : $crop, $height, $aspect, $original );

		if ( $cover || null !== $height || $crop > 1 ) {
			self::$crops[ $sizes ] = true;
		}

		return $sizes;
	}

	/**
	 * Width, height and srcset for an uploaded photograph that opens the page,
	 * as WordPress would add them, before it is claimed.
	 *
	 * WordPress adds them itself after the blocks render (when it filters the
	 * content or the template) and leaves an img that has them alone, so the
	 * preload could not know them. Added here, through the same functions and
	 * filters, the preload asks for the file the img will use. On a cover,
	 * and on an image the stylesheet stretches to fill its box, sizes comes
	 * from the theme's rule, which knows the photograph is cropped; any other
	 * image block keeps WordPress's sizes, which also stop it growing past
	 * the file's own width. An image with no attachment behind it is
	 * preloaded by its src.
	 *
	 * @param WP_HTML_Tag_Processor $tags  Positioned on the img.
	 * @param array                 $entry The block's stack entry.
	 * @param bool                  $cover Whether the block is a cover.
	 */
	private static function upload( $tags, $entry, $cover ) {
		$attrs = $entry['attrs'];
		$src   = $tags->get_attribute( 'src' );
		$id    = isset( $attrs['id'] ) && is_numeric( $attrs['id'] ) ? (int) $attrs['id'] : 0;

		if ( $id <= 0 && preg_match( '/(?:^|\s)wp-image-(\d+)(?:\s|$)/', (string) $tags->get_attribute( 'class' ), $match ) ) {
			$id = (int) $match[1];
		}

		if ( $id <= 0 || ! is_string( $src ) || '' === $src || null !== $tags->get_attribute( 'srcset' ) || ! wp_attachment_is_image( $id ) ) {
			return;
		}

		$context = doing_filter( 'the_content' ) ? 'the_content' : 'template';
		$probe   = '<img src="' . esc_attr( $src ) . '"';

		foreach ( array( 'width', 'height', 'sizes', 'style' ) as $name ) {
			$value = $tags->get_attribute( $name );
			if ( is_string( $value ) ) {
				$probe .= ' ' . $name . '="' . esc_attr( $value ) . '"';
			}
		}

		$probe .= ' />';

		if ( null === $tags->get_attribute( 'width' ) && null === $tags->get_attribute( 'height' ) ) {
			$probe = wp_img_tag_add_width_and_height_attr( $probe, $context, $id );
		}

		$probe = wp_img_tag_add_srcset_and_sizes_attr( $probe, $context, $id );
		$read  = new WP_HTML_Tag_Processor( $probe );

		if ( ! $read->next_tag( 'IMG' ) || ! is_string( $read->get_attribute( 'srcset' ) ) ) {
			return;
		}

		foreach ( array( 'width', 'height', 'srcset', 'sizes' ) as $name ) {
			$value = $read->get_attribute( $name );
			if ( is_string( $value ) && '' !== $value && null === $tags->get_attribute( $name ) ) {
				$tags->set_attribute( $name, $value );
			}
		}

		$width  = (int) $tags->get_attribute( 'width' );
		$height = (int) $tags->get_attribute( 'height' );

		if ( $width <= 0 || $height <= 0 || ( ! $cover && null === self::styled_height( $attrs ) ) ) {
			return;
		}

		// The widest file on offer stands for "the whole photograph".
		$widest = $width;
		if ( preg_match_all( '/\s(\d+)w(?:\s*,|\s*$)/', (string) $tags->get_attribute( 'srcset' ), $matches ) ) {
			$widest = max( $widest, max( array_map( 'intval', $matches[1] ) ) );
		}

		$tags->set_attribute( 'sizes', self::fit( $entry, $width / $height, $widest, $cover ) );
	}

	/**
	 * Make this the page's LCP image.
	 *
	 * @param WP_HTML_Tag_Processor $tags  Positioned on the image.
	 * @param bool                  $fills Whether its block fills the window.
	 */
	private static function claim( $tags, $fills ) {
		self::$lcp = false;
		self::spend( $fills );

		if ( 'lazy' === $tags->get_attribute( 'loading' ) ) {
			$tags->remove_attribute( 'loading' );
		}

		$own = $tags->get_attribute( 'fetchpriority' );

		if ( 'high' !== $own ) {
			// Something earlier already holds the slot (a plugin, an image above
			// this one), or the image asks for a priority of its own: leave it
			// there rather than have two.
			if ( null !== $own || ! wp_high_priority_element_flag() ) {
				return;
			}

			$tags->set_attribute( 'fetchpriority', 'high' );
		}

		wp_high_priority_element_flag( false );

		self::$lcp = array(
			'src'    => $tags->get_attribute( 'src' ),
			'srcset' => $tags->get_attribute( 'srcset' ),
			'sizes'  => $tags->get_attribute( 'sizes' ),
		);
	}

	/**
	 * Make a cover's fixed or repeated background the page's LCP image: its
	 * file is preloaded, and no image below takes the slot.
	 *
	 * @param string $html  Rendered cover.
	 * @param bool   $fills Whether the cover fills the window.
	 */
	private static function claim_background( $html, $fills ) {
		$tags = new WP_HTML_Tag_Processor( $html );

		if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-cover__image-background' ) ) ) {
			return;
		}

		if ( ! preg_match( '/background-image\s*:\s*url\(\s*([\'"]?)(.+?)\1\s*\)/i', (string) $tags->get_attribute( 'style' ), $match ) ) {
			return;
		}

		self::$lcp = false;
		self::spend( $fills );

		if ( ! wp_high_priority_element_flag() ) {
			return;
		}

		wp_high_priority_element_flag( false );

		self::$lcp = array(
			'src'    => $match[2],
			'srcset' => null,
			'sizes'  => null,
		);
	}

	/**
	 * Use WordPress's above-the-fold slots for the opening image: one, so the
	 * images after it load at once as WordPress counts them, or all of them
	 * after a block that fills the window.
	 *
	 * @param bool $fills Whether the opening image's block fills the window.
	 */
	private static function spend( $fills ) {
		self::$fold = $fills ? 'spent' : 'counted';
		wp_increase_content_media_count( $fills ? wp_omit_loading_attr_threshold() : 1 );
	}

	/**
	 * Loading attributes for a theme photograph after the opening section.
	 *
	 * After a block that fills the window, and after the section that
	 * follows a slimmer one, every one is lazy. In that following section,
	 * which shows in the first screen under a page banner, WordPress counts
	 * the ones in post content and template parts with the rest of their
	 * images, and those in the template itself, where it adds nothing, are
	 * counted here the same way: eager while its above-the-fold count lasts
	 * (two after the opening image), lazy after. An eager one is fetched at
	 * low priority, behind the opening image (behind_opening() does the same
	 * for the images WordPress counts), unless it fills the window: a hero
	 * put under a page banner is larger than the banner on a phone and is
	 * what paints last there, so it keeps the browser's own priority ("auto").
	 *
	 * @param WP_HTML_Tag_Processor $tags  Positioned on the photograph.
	 * @param bool                  $fills Whether its block fills the window.
	 */
	private static function below( $tags, $fills ) {
		$lazy = 'spent' === self::$fold || 3 === self::$section;

		if ( ! $lazy && $fills && null === $tags->get_attribute( 'fetchpriority' ) ) {
			$tags->set_attribute( 'fetchpriority', 'auto' );
		}

		if ( ! $lazy && self::core_loads() ) {
			return;
		}

		if ( null === $tags->get_attribute( 'loading' ) ) {
			if ( ! $lazy && wp_increase_content_media_count( 0 ) < wp_omit_loading_attr_threshold() ) {
				wp_increase_content_media_count();
				if ( null === $tags->get_attribute( 'fetchpriority' ) ) {
					$tags->set_attribute( 'fetchpriority', 'low' );
				}
			} elseif ( wp_lazy_loading_enabled( 'img', doing_filter( 'the_content' ) ? 'the_content' : 'template' ) ) {
				$tags->set_attribute( 'loading', 'lazy' );
			}
		}

		if ( null === $tags->get_attribute( 'decoding' ) ) {
			$tags->set_attribute( 'decoding', 'async' );
		}
	}

	/**
	 * Whether WordPress gives the image being rendered its loading attributes
	 * itself: in post content and in template parts, not in the template.
	 *
	 * @return bool
	 */
	private static function core_loads() {
		if ( doing_filter( 'the_content' ) ) {
			return true;
		}

		foreach ( self::$stack as $entry ) {
			if ( 'core/template-part' === $entry['name'] ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether a block fills the window below the header, so nothing after it
	 * shows in the first screen: the hero's fill-the-window class, or a cover
	 * at least FILL_VH tall.
	 *
	 * @param array $attrs Block attributes.
	 * @param bool  $cover Whether the block is a cover.
	 * @return bool
	 */
	private static function fills_screen( $attrs, $cover ) {
		$styled = self::styled_height( $attrs );

		if ( null !== $styled ) {
			return 'fill' === $styled['type'];
		}

		if ( ! $cover ) {
			return false;
		}

		$height = self::cover_height( $attrs );
		return 'vh' === $height['type'] && $height['value'] >= self::FILL_VH;
	}

	/**
	 * Preload the LCP image from the head, choosing the same source the
	 * `<img>` will.
	 *
	 * No href when there is a srcset: a browser that cannot read imagesrcset
	 * would otherwise fetch the full-size file and then the one the page asks for.
	 *
	 * @param array $resources Resources to preload.
	 * @return array
	 */
	public static function preload( $resources ) {
		if ( ! is_array( self::$lcp ) ) {
			return $resources;
		}

		$resource = array(
			'as'            => 'image',
			'fetchpriority' => 'high',
		);

		if ( is_string( self::$lcp['srcset'] ) && is_string( self::$lcp['sizes'] ) ) {
			$resource['imagesrcset'] = self::$lcp['srcset'];
			$resource['imagesizes']  = self::$lcp['sizes'];
		} elseif ( is_string( self::$lcp['src'] ) && '' !== self::$lcp['src'] ) {
			$resource['href'] = self::$lcp['src'];
		} else {
			return $resources;
		}

		$resources   = is_array( $resources ) ? $resources : array();
		$resources[] = $resource;
		return $resources;
	}

	/**
	 * Keep the header from taking the high-priority slot before the page's
	 * first section has been seen.
	 *
	 * WordPress treats a large image in the header (a big site logo, say) as
	 * above the fold and marks it high; in this theme the hero or banner below
	 * it is what paints last. The slot is handed back, and if no cover claims
	 * it, WordPress gives it to the first large image after, as it would have.
	 *
	 * @param array  $loading_attrs Loading attributes WordPress chose.
	 * @param string $tag_name      Tag name.
	 * @param array  $attr          The element's own attributes.
	 * @return array
	 */
	public static function hold_priority( $loading_attrs, $tag_name, $attr ) {
		if (
			'img' === $tag_name && self::$active && null === self::$lcp && 0 === self::$section && self::in_header()
			&& isset( $loading_attrs['fetchpriority'] ) && 'high' === $loading_attrs['fetchpriority']
			&& ! ( isset( $attr['fetchpriority'] ) && 'high' === $attr['fetchpriority'] )
		) {
			unset( $loading_attrs['fetchpriority'] );
			wp_high_priority_element_flag( true );
		}

		return $loading_attrs;
	}

	/**
	 * Fetch the images that load at once under a page banner behind it.
	 *
	 * Under a banner the next section shows in the first screen, so WordPress
	 * leaves its first images eager. A browser would then fetch them alongside
	 * the banner's photograph (Chrome raises the first few large images to
	 * medium priority, and to high once it sees them in view) and they would
	 * share the connection with it: on a throttled phone that put the
	 * banner's paint a second later. At low priority they still start at once,
	 * sooner than lazy images, which wait for layout, but after the banner.
	 * Only for images WordPress itself left eager, with no priority of their
	 * own, after this class claimed an opening image that leaves room below it.
	 *
	 * @param array  $loading_attrs Loading attributes WordPress chose.
	 * @param string $tag_name      Tag name.
	 * @param array  $attr          The element's own attributes.
	 * @param string $context       Where the element is.
	 * @return array
	 */
	public static function behind_opening( $loading_attrs, $tag_name, $attr, $context ) {
		if (
			'img' !== $tag_name || 'template' === $context || ! self::$active || 'counted' !== self::$fold
			|| ! is_array( $loading_attrs ) || ! isset( $attr['width'], $attr['height'], $loading_attrs['decoding'] )
			|| isset( $loading_attrs['loading'] ) || isset( $loading_attrs['fetchpriority'] ) || ! empty( $attr['fetchpriority'] )
		) {
			return $loading_attrs;
		}

		$loading_attrs['fetchpriority'] = 'low';
		return $loading_attrs;
	}

	/**
	 * Take core's "auto" back off a cropped photograph.
	 *
	 * WordPress prefixes sizes with "auto" on lazy images, which means "the
	 * box's width". A cover's photograph is cropped to fill a box taller than
	 * the photograph's shape and is drawn wider than its box, so "auto" would
	 * fetch a copy too small for it.
	 *
	 * @param string $image The img tag.
	 * @return string
	 */
	public static function keep_crop_sizes( $image ) {
		if ( ! self::$crops || ! is_string( $image ) || false === strpos( $image, 'sizes="auto' ) ) {
			return $image;
		}

		$tags = new WP_HTML_Tag_Processor( $image );
		if ( ! $tags->next_tag( 'IMG' ) ) {
			return $image;
		}

		$sizes = (string) $tags->get_attribute( 'sizes' );
		$rest  = preg_replace( '/^auto\s*,\s*/i', '', $sizes );
		if ( $rest === $sizes || ! isset( self::$crops[ $rest ] ) ) {
			return $image;
		}

		$tags->set_attribute( 'sizes', $rest );
		return $tags->get_updated_html();
	}

	/**
	 * Tell the image block's lightbox how big the photograph really is.
	 *
	 * Without an attachment it falls back to the image's naturalWidth, which a
	 * srcset reports as the size of the copy shown, so the enlarged image would
	 * stop at the size of the one on the page.
	 *
	 * @param string $content Rendered image block, after core's lightbox markup.
	 * @return string
	 */
	public static function lightbox( $content ) {
		if ( ! is_string( $content ) || false === strpos( $content, 'data-wp-context' ) || false === strpos( $content, ' srcset=' ) ) {
			return $content;
		}

		$tags = new WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag( 'FIGURE' ) ) {
			return $content;
		}

		$tags->set_bookmark( 'figure' );
		$context = json_decode( (string) $tags->get_attribute( 'data-wp-context' ), true );

		if ( ! is_array( $context ) || ! $tags->next_tag( 'IMG' ) ) {
			return $content;
		}

		$file = self::theme_file( $tags->get_attribute( 'src' ) );
		if ( null === $file ) {
			return $content;
		}

		$image = self::manifest()[ $file ];
		$size  = array(
			'targetWidth'  => $image['width'],
			'targetHeight' => $image['height'],
		);

		if ( ! empty( $context['imageId'] ) && function_exists( 'wp_interactivity_state' ) ) {
			// Current WordPress keeps it in the store's state.
			wp_interactivity_state( 'core/image', array( 'metadata' => array( $context['imageId'] => $size ) ) );
			return $content;
		}

		if ( array_key_exists( 'targetWidth', $context ) ) {
			// WordPress 6.6 keeps it in the figure's context.
			$tags->seek( 'figure' );
			$tags->set_attribute( 'data-wp-context', wp_json_encode( array_merge( $context, $size ), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP ) );
			return $tags->get_updated_html();
		}

		return $content;
	}

	/**
	 * The manifest file name of a theme photograph, or null.
	 *
	 * Matched on the path, so a page saved under http:// or another host name
	 * still counts, but only in this theme's own folder: a child theme's
	 * photograph of the same name may not be the same size.
	 *
	 * @param string|null $src Image URL.
	 * @return string|null
	 */
	private static function theme_file( $src ) {
		if ( ! is_string( $src ) || '' === $src ) {
			return null;
		}

		$path = wp_parse_url( $src, PHP_URL_PATH );
		$dir  = wp_parse_url( get_template_directory_uri() . '/assets/images/', PHP_URL_PATH );

		if ( ! is_string( $path ) || ! is_string( $dir ) || 0 !== strpos( $path, $dir ) ) {
			return null;
		}

		$file = rawurldecode( substr( $path, strlen( $dir ) ) );
		return isset( self::manifest()[ $file ] ) ? $file : null;
	}

	/**
	 * The srcset: every smaller copy, then the photograph itself.
	 *
	 * Always from this theme's folder on this site, where the copies are known
	 * to exist, whatever host the saved src names.
	 *
	 * @param string $file  File name.
	 * @param array  $image Manifest entry.
	 * @return string
	 */
	private static function srcset( $file, $image ) {
		$base = get_template_directory_uri() . '/assets/images/';
		$name = pathinfo( $file, PATHINFO_FILENAME );
		$list = array();

		foreach ( $image['variants'] as $width ) {
			$list[] = $base . rawurlencode( $name . '-' . $width . '.webp' ) . ' ' . $width . 'w';
		}

		$list[] = $base . rawurlencode( $file ) . ' ' . $image['width'] . 'w';
		return implode( ', ', $list );
	}

	/**
	 * The photographs, from assets/images/manifest.json.
	 *
	 * @return array
	 */
	private static function manifest() {
		if ( null !== self::$manifest ) {
			return self::$manifest;
		}

		self::$manifest = array();
		$path           = get_template_directory() . '/assets/images/manifest.json';
		$data           = is_readable( $path ) ? wp_json_file_decode( $path, array( 'associative' => true ) ) : null;

		if ( ! isset( $data['images'] ) || ! is_array( $data['images'] ) ) {
			return self::$manifest;
		}

		foreach ( $data['images'] as $file => $image ) {
			if ( ! is_string( $file ) || empty( $image['width'] ) || empty( $image['height'] ) ) {
				continue;
			}

			$width    = (int) $image['width'];
			$variants = array();
			foreach ( isset( $image['variants'] ) && is_array( $image['variants'] ) ? $image['variants'] : array() as $variant ) {
				if ( (int) $variant > 0 && (int) $variant < $width ) {
					$variants[] = (int) $variant;
				}
			}
			sort( $variants );

			self::$manifest[ $file ] = array(
				'width'    => $width,
				'height'   => (int) $image['height'],
				'variants' => $variants,
			);
		}

		return self::$manifest;
	}

	/**
	 * Content size, wide size and the root padding on both sides, in px, from
	 * the site's global styles.
	 *
	 * @return array
	 */
	private static function layout() {
		if ( null !== self::$layout ) {
			return self::$layout;
		}

		$settings = wp_get_global_settings( array( 'layout' ) );
		$padding  = wp_get_global_styles( array( 'spacing', 'padding' ), array( 'transforms' => array( 'resolve-variables' ) ) );
		$left     = is_array( $padding ) && isset( $padding['left'] ) ? self::px( $padding['left'] ) : null;
		$right    = is_array( $padding ) && isset( $padding['right'] ) ? self::px( $padding['right'] ) : null;

		self::$layout = array(
			'content' => isset( $settings['contentSize'] ) ? self::px( $settings['contentSize'] ) : null,
			'wide'    => isset( $settings['wideSize'] ) ? self::px( $settings['wideSize'] ) : null,
			// A padding that is not a plain length counts as none: overstating
			// a width is safe, understating it is not.
			'pad'     => (float) $left + (float) $right,
		);

		return self::$layout;
	}

	/**
	 * A spacing preset's value, by slug.
	 *
	 * @param string $slug Preset slug.
	 * @return string|null
	 */
	private static function spacing( $slug ) {
		if ( null === self::$spacing ) {
			self::$spacing = array();
			$sizes         = wp_get_global_settings( array( 'spacing', 'spacingSizes' ) );

			foreach ( array( 'default', 'theme', 'custom' ) as $origin ) {
				foreach ( isset( $sizes[ $origin ] ) && is_array( $sizes[ $origin ] ) ? $sizes[ $origin ] : array() as $size ) {
					if ( isset( $size['slug'], $size['size'] ) && is_string( $size['size'] ) ) {
						self::$spacing[ (string) $size['slug'] ] = $size['size'];
					}
				}
			}
		}

		return isset( self::$spacing[ $slug ] ) ? self::$spacing[ $slug ] : null;
	}

	/**
	 * A columns block's horizontal gap in px, at its smallest.
	 *
	 * @param array $attrs Block attributes.
	 * @return float 0 for none, or one this cannot read: leaving a gap out
	 *               only overstates a width.
	 */
	private static function gap( $attrs ) {
		$gap = isset( $attrs['style']['spacing']['blockGap'] ) ? $attrs['style']['spacing']['blockGap'] : null;

		if ( is_array( $gap ) ) {
			$gap = isset( $gap['left'] ) ? $gap['left'] : null;
		}

		// A preset, as the editor stores it or as CSS.
		if ( is_string( $gap ) && preg_match( '/^\s*var(?::preset\|spacing\||\(\s*--wp--preset--spacing--)([a-z0-9-]+)/i', $gap, $match ) ) {
			$gap = self::spacing( $match[1] );
		}

		// A fluid value is at least its minimum.
		if ( is_string( $gap ) && preg_match( '/^\s*clamp\(\s*([^,]+),/i', $gap, $match ) ) {
			$gap = $match[1];
		}

		$px = self::px( $gap );
		return null === $px ? 0.0 : $px;
	}

	/**
	 * A block's box, from its parent's.
	 *
	 * Two branches, below and from 782px, each a width of
	 * f x (full ? viewport : min(viewport - pad, cap)).
	 *
	 * @param array|null  $parent Parent's stack entry.
	 * @param string|null $name   Block name.
	 * @param array       $attrs  Block attributes.
	 * @return array
	 */
	private static function box( $parent, $name, $attrs ) {
		if ( null === $parent ) {
			return array(
				'm' => self::FULL,
				'd' => self::FULL,
			);
		}

		$box = $parent['box'];

		if ( 'core/columns' === $parent['name'] ) {
			if ( 'core/column' !== $name ) {
				return $box;
			}

			$cols     = $parent['cols'];
			$branches = $cols['stack'] ? array( 'd' ) : array( 'm', 'd' );
			$width    = isset( $attrs['width'] ) ? $attrs['width'] : '';
			$fixed    = '' === $width ? null : self::px( $width );
			$share    = $cols['share'];
			$gaps     = 0.0;

			if ( is_string( $width ) && preg_match( '/^\s*(\d*\.?\d+)\s*%\s*$/', $width, $match ) ) {
				$share = (float) $match[1] / 100;

				// Percentages that fill the row shrink to make room for the
				// gaps, each in proportion to its own.
				if ( ! $cols['auto'] && $cols['percent'] >= 0.999 ) {
					$gaps = $share * $cols['gaps'];
				}
			} elseif ( null === $fixed && $cols['auto'] && $cols['percent'] < 1 ) {
				// Columns without a width share what the others and the gaps
				// leave.
				$gaps = $cols['gaps'] / $cols['auto'];
			}

			foreach ( $branches as $branch ) {
				if ( null !== $fixed ) {
					$box[ $branch ] = self::cap( $box[ $branch ], $fixed, 0 );
				} else {
					$box[ $branch ]['f'] *= max( $share, 0.01 );
					$box[ $branch ]       = self::narrow( $box[ $branch ], $gaps );
				}
			}

			return $box;
		}

		$layout = isset( $parent['attrs']['layout'] ) && is_array( $parent['attrs']['layout'] ) ? $parent['attrs']['layout'] : array();
		$type   = isset( $layout['type'] ) ? $layout['type'] : ( empty( $layout['inherit'] ) ? 'default' : 'constrained' );
		$align  = isset( $attrs['align'] ) ? $attrs['align'] : '';

		if ( 'constrained' !== $type || 'full' === $align ) {
			// Flow, flex and grid children, and full-width ones, can be as wide
			// as their parent.
			return $box;
		}

		// A layout that sets one size uses it for both, as core does.
		$content = isset( $layout['contentSize'] ) && '' !== $layout['contentSize'] ? $layout['contentSize'] : null;
		$wide    = isset( $layout['wideSize'] ) && '' !== $layout['wideSize'] ? $layout['wideSize'] : null;

		if ( null === $content && null === $wide ) {
			$size = 'wide' === $align ? self::layout()['wide'] : self::layout()['content'];
		} else {
			$size = self::px( 'wide' === $align ? ( null !== $wide ? $wide : $content ) : ( null !== $content ? $content : $wide ) );
		}

		// The root padding is the gutter of a full-width container. A cover
		// pads itself instead, by less, so none is counted inside one.
		$pad = 'core/cover' === $parent['name'] ? 0 : self::layout()['pad'];

		$box['m'] = self::cap( $box['m'], $size, $pad );
		$box['d'] = self::cap( $box['d'], $size, $pad );
		return $box;
	}

	/**
	 * Limit one branch of a box to a width.
	 *
	 * @param array      $branch Branch.
	 * @param float|null $size   Width in px, or null for no limit.
	 * @param float      $pad    Gutters to take off a full-width box.
	 * @return array
	 */
	private static function cap( $branch, $size, $pad ) {
		$f = $branch['f'];

		if ( $branch['full'] ) {
			$branch['full'] = false;
			$branch['pad']  = $pad / $f;
			$branch['cap']  = null === $size ? INF : $size / $f;
		} elseif ( null !== $size ) {
			$branch['cap'] = min( $branch['cap'], $size / $f );
		}

		return $branch;
	}

	/**
	 * Take a fixed width (a column's part of the gaps) off one branch of a box.
	 *
	 * f x min(viewport - pad, cap) - px is f x min(viewport - pad - px / f,
	 * cap - px / f), so it folds into pad and cap.
	 *
	 * @param array $branch Branch.
	 * @param float $px     Width in px.
	 * @return array
	 */
	private static function narrow( $branch, $px ) {
		if ( $px <= 0 ) {
			return $branch;
		}

		$by = $px / $branch['f'];

		if ( $branch['full'] ) {
			$branch['full'] = false;
			$branch['pad']  = $by;
			$branch['cap']  = INF;
		} else {
			$branch['pad'] += $by;
			$branch['cap']  = max( $branch['cap'] - $by, 1 );
		}

		return $branch;
	}

	/**
	 * How a columns block shares its row out.
	 *
	 * @param array $block Parsed core/columns block.
	 * @return array
	 */
	private static function columns( $block ) {
		$percent = 0.0;
		$auto    = 0;
		$count   = 0;

		foreach ( isset( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ? $block['innerBlocks'] : array() as $column ) {
			if ( ! isset( $column['blockName'] ) || 'core/column' !== $column['blockName'] ) {
				continue;
			}

			++$count;
			$width = isset( $column['attrs']['width'] ) ? $column['attrs']['width'] : '';

			if ( is_string( $width ) && preg_match( '/^\s*(\d*\.?\d+)\s*%\s*$/', $width, $match ) ) {
				$percent += (float) $match[1] / 100;
			} elseif ( '' === $width ) {
				++$auto;
			}
		}

		$share = $auto ? ( 1 - $percent ) / $auto : 0;
		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();

		return array(
			'share'   => $share > 0 ? $share : 1 / max( $count, 1 ),
			'stack'   => ! isset( $attrs['isStackedOnMobile'] ) || false !== $attrs['isStackedOnMobile'],
			'auto'    => $auto,
			'percent' => $percent,
			'gaps'    => max( $count - 1, 0 ) * self::gap( $attrs ),
		);
	}

	/**
	 * How much wider than its box a photograph is drawn when the block crops
	 * it to a fixed shape (an image block's or a cover's aspect ratio).
	 *
	 * @param array $attrs  Block attributes.
	 * @param float $aspect The photograph's width over its height.
	 * @param bool  $cover  Whether the block is a cover.
	 * @return float|null Null when the block sets no shape.
	 */
	private static function crop( $attrs, $aspect, $cover ) {
		if ( $cover ) {
			$ratio = isset( $attrs['style']['dimensions']['aspectRatio'] ) ? $attrs['style']['dimensions']['aspectRatio'] : '';
		} else {
			$ratio = isset( $attrs['scale'], $attrs['aspectRatio'] ) && 'cover' === $attrs['scale'] ? $attrs['aspectRatio'] : '';
		}

		if ( ! is_string( $ratio ) || ! preg_match( '#^\s*(\d*\.?\d+)\s*(?:/\s*(\d*\.?\d+))?\s*$#', $ratio, $match ) ) {
			return null;
		}

		$box = (float) $match[1] / ( isset( $match[2] ) && (float) $match[2] > 0 ? (float) $match[2] : 1 );
		return $box > 0 ? max( 1.0, $aspect / $box ) : null;
	}

	/**
	 * The height of a block whose box the stylesheet shapes, whatever the
	 * block's own attributes say. Mirrors style.css: a class added there that
	 * changes a photograph's height belongs here too.
	 *
	 * @param array $attrs Block attributes.
	 * @return array|null A height as cover_height() returns it, or null; with
	 *                    `from`, it holds from that viewport width up, and the
	 *                    block's own shape below it.
	 */
	private static function styled_height( $attrs ) {
		// The hero fills the window (the HERO_ constants above).
		if ( self::has_class( $attrs, array( 'industry-hero--fill' ) ) ) {
			return array( 'type' => 'fill' );
		}

		// The quote panel: a heading and the compact form on a portrait
		// photograph, never taller than that photograph at the panel's width
		// from CONTENT_HEIGHT_BELOW up.
		if ( self::has_class( $attrs, array( 'industry-quote-panel' ) ) ) {
			return array(
				'type'   => 'content',
				'value'  => 0,
				'screen' => false,
				'whole'  => self::CONTENT_HEIGHT_BELOW,
			);
		}

		// The split hero's photograph (1.1's hero patterns) fills the row
		// beside the words from 782px up, whatever its aspect ratio; below
		// that it keeps the block's own. Its words, in half the row, make the
		// row taller than a short screen below CONTENT_HEIGHT_BELOW (743px at
		// 800x600, measured).
		if ( self::has_class( $attrs, array( 'industry-hero__photo' ) ) ) {
			return array(
				'type'   => 'content',
				'value'  => 0,
				'screen' => true,
				'from'   => self::STACK_BELOW,
				'whole'  => self::CONTENT_HEIGHT_BELOW,
			);
		}

		return null;
	}

	/**
	 * What sets a cover's height.
	 *
	 * @param array $attrs Block attributes.
	 * @return array Type px, vh or vw with a value, fill (the hero), or content
	 *               with the minimum height in px, whether it may be as tall
	 *               as the screen, and below which viewport width it asks for
	 *               the whole photograph instead.
	 */
	private static function cover_height( $attrs ) {
		$min  = isset( $attrs['minHeight'] ) && is_numeric( $attrs['minHeight'] ) ? (float) $attrs['minHeight'] : 0;
		$unit = isset( $attrs['minHeightUnit'] ) ? $attrs['minHeightUnit'] : 'px';

		if ( $min > 0 ) {
			if ( 'px' === $unit || 'em' === $unit || 'rem' === $unit ) {
				return array(
					'type'  => 'px',
					'value' => 'px' === $unit ? $min : $min * 16,
				);
			}
			if ( in_array( $unit, array( 'vh', 'svh', 'lvh', 'dvh', 'vw' ), true ) ) {
				return array(
					'type'  => 'vw' === $unit ? 'vw' : 'vh',
					'value' => $min,
				);
			}
		}

		return array(
			'type'   => 'content',
			'value'  => self::COVER_MIN_HEIGHT,
			'screen' => true,
			'whole'  => self::STACK_BELOW,
		);
	}

	/**
	 * Below which viewport width a box whose content sets its height asks for
	 * the whole photograph.
	 *
	 * @param array $height A content height, as cover_height() or
	 *                      styled_height() returns it.
	 * @return int
	 */
	private static function whole_below( $height ) {
		return isset( $height['whole'] ) ? (int) $height['whole'] : self::CONTENT_HEIGHT_BELOW;
	}

	/**
	 * The sizes value for a box, viewport range by viewport range.
	 *
	 * @param array      $box      The block's box.
	 * @param float      $crop     How much wider than the box the photograph is drawn.
	 * @param array|null $height   What sets the box's height (cover_height(),
	 *                             styled_height()), or null.
	 * @param float      $aspect   The photograph's width over its height.
	 * @param int        $original The photograph's width.
	 * @return string
	 */
	private static function sizes( $box, $crop, $height, $aspect, $original ) {
		$breaks = array( self::STACK_BELOW );

		foreach ( array( 'm', 'd' ) as $branch ) {
			$b = $box[ $branch ];
			if ( ! $b['full'] && is_finite( $b['cap'] ) ) {
				$knee = $b['cap'] + $b['pad'];
				if ( 'm' === $branch ? $knee < self::STACK_BELOW : $knee > self::STACK_BELOW ) {
					$breaks[] = $knee;
				}
			}
		}

		if ( $height && 'fill' === $height['type'] ) {
			$breaks[] = self::HERO_PHONE_BELOW;
		} elseif ( $height && 'content' === $height['type'] ) {
			$breaks[] = self::whole_below( $height );
		}

		$from = $height && isset( $height['from'] ) ? $height['from'] : 0;
		if ( $from > 0 ) {
			$breaks[] = $from;
		}

		sort( $breaks );
		$breaks[] = INF;

		$entries = array();
		$low     = 0;

		foreach ( $breaks as $high ) {
			if ( $high <= $low ) {
				continue;
			}

			// A styled height that starts partway up: the block's own shape
			// below it, the styled height (and no crop) from it.
			$value = $low < $from
				? self::range( $box[ $low < self::STACK_BELOW ? 'm' : 'd' ], $crop, null, $aspect, $original, $low, $high )
				: self::range( $box[ $low < self::STACK_BELOW ? 'm' : 'd' ], $from > 0 ? 1.0 : $crop, $height, $aspect, $original, $low, $high );
			$last  = count( $entries ) - 1;

			if ( $last >= 0 && $entries[ $last ][1] === $value ) {
				$entries[ $last ][0] = $high;
			} else {
				$entries[] = array( $high, $value );
			}

			$low = $high;
		}

		$out = array();
		foreach ( $entries as $entry ) {
			$out[] = is_finite( $entry[0] ) ? '(max-width: ' . ( (int) ceil( $entry[0] ) - 1 ) . 'px) ' . $entry[1] : $entry[1];
		}

		return implode( ', ', $out );
	}

	/**
	 * The width a photograph is drawn at across one viewport range.
	 *
	 * @param array      $b        The box's branch for this range.
	 * @param float      $crop     How much wider than the box the photograph is drawn.
	 * @param array|null $height   What sets the box's height, or null.
	 * @param float      $aspect   The photograph's width over its height.
	 * @param int        $original The photograph's width.
	 * @param float      $low      Range start, px.
	 * @param float      $high     Range end, px (INF for none).
	 * @return string
	 */
	private static function range( $b, $crop, $height, $aspect, $original, $low, $high ) {
		// The box width across the range is a * viewport + c.
		if ( $b['full'] ) {
			$a = $b['f'];
			$c = 0;
		} elseif ( $low < $b['cap'] + $b['pad'] ) {
			$a = $b['f'];
			$c = -$b['f'] * $b['pad'];
		} else {
			$a = 0;
			$c = $b['f'] * $b['cap'];
		}

		$a    *= $crop;
		$c    *= $crop;
		$terms = array( self::linear( $a, $c ) );
		$floor = 0;

		if ( $height ) {
			switch ( $height['type'] ) {
				case 'px':
					$floor = $height['value'] * $aspect;
					break;
				case 'vh':
				case 'vw':
					$terms[] = self::number( self::down( $height['value'] * $aspect ) ) . $height['type'];
					break;
				case 'fill':
					if ( $low < self::HERO_PHONE_BELOW ) {
						$floor = self::HERO_PHONE_HEIGHT * $aspect;
					} else {
						$floor   = self::HERO_MIN_HEIGHT * $aspect;
						$terms[] = 'calc(' . self::number( self::down( 100 * $aspect ) ) . 'vh - ' . (int) floor( self::HERO_HEADER * $aspect ) . 'px)';
					}
					break;
				case 'content':
					if ( $low < self::whole_below( $height ) ) {
						return $original . 'px';
					}
					$floor = $height['value'] * $aspect;
					if ( $height['screen'] ) {
						$terms[] = self::number( self::down( 100 * $aspect ) ) . 'vh';
					}
					break;
			}
		}

		if ( $floor > 0 ) {
			$floor = (int) ceil( round( $floor, 4 ) );
			$from  = $a * $low + $c;
			$to    = $a > 0 ? ( is_finite( $high ) ? $a * $high + $c : INF ) : $c;

			if ( $to <= $floor ) {
				$terms[0] = $floor . 'px';
			} elseif ( $from < $floor ) {
				$terms[] = $floor . 'px';
			}
		}

		return 1 === count( $terms ) ? $terms[0] : 'max(' . implode( ', ', $terms ) . ')';
	}

	/**
	 * A width of a * viewport + c as CSS, rounded up.
	 *
	 * @param float $a Share of the viewport.
	 * @param float $c Pixels.
	 * @return string
	 */
	private static function linear( $a, $c ) {
		$vw = self::up( $a * 100 );
		$px = (int) ceil( round( $c, 4 ) );

		if ( $vw <= 0 ) {
			return max( $px, 0 ) . 'px';
		}
		if ( 0 === $px ) {
			return self::number( $vw ) . 'vw';
		}

		return 'calc(' . self::number( $vw ) . 'vw ' . ( $px < 0 ? '- ' : '+ ' ) . abs( $px ) . 'px)';
	}

	/**
	 * Round up to two decimals.
	 *
	 * @param float $value Value.
	 * @return float
	 */
	private static function up( $value ) {
		return ceil( round( $value * 100, 4 ) ) / 100;
	}

	/**
	 * Cut to two decimals.
	 *
	 * @param float $value Value.
	 * @return float
	 */
	private static function down( $value ) {
		return floor( round( $value * 100, 4 ) ) / 100;
	}

	/**
	 * A number without trailing zeros.
	 *
	 * @param float $value Value.
	 * @return string
	 */
	private static function number( $value ) {
		return rtrim( rtrim( number_format( $value, 2, '.', '' ), '0' ), '.' );
	}

	/**
	 * A length in px: a number, or px, em or rem (at 16px).
	 *
	 * @param mixed $value Length.
	 * @return float|null Null for anything else (%, clamp(), a variable).
	 */
	private static function px( $value ) {
		if ( is_int( $value ) || is_float( $value ) ) {
			return $value > 0 ? (float) $value : null;
		}

		if ( ! is_string( $value ) || ! preg_match( '/^\s*(\d*\.?\d+)\s*(px|em|rem)?\s*$/', $value, $match ) ) {
			return null;
		}

		return (float) $match[1] * ( isset( $match[2] ) && ( 'em' === $match[2] || 'rem' === $match[2] ) ? 16 : 1 );
	}

	/**
	 * Whether a block's image opens the page: a cover that is the page's
	 * first section, or the image of a hero or banner (the class on the
	 * block or on a block around it in that section) with no cover around
	 * it, whose own image would paint first and larger.
	 *
	 * @param array $entry The block's stack entry, already popped.
	 * @param int   $depth Its depth.
	 * @return bool
	 */
	private static function opens_page( $entry, $depth ) {
		if ( 'core/cover' === $entry['name'] && $depth === self::$section_depth ) {
			return true;
		}

		$classes = array( 'industry-hero', 'industry-banner' );
		$marked  = self::has_class( $entry['attrs'], $classes );

		for ( $i = count( self::$stack ) - 1; $i >= self::$section_depth; $i-- ) {
			if ( 'core/cover' === self::$stack[ $i ]['name'] ) {
				return false;
			}
			$marked = $marked || self::has_class( self::$stack[ $i ]['attrs'], $classes );
		}

		return $marked;
	}

	/**
	 * Whether the block's class attribute carries any of these classes.
	 *
	 * @param array    $attrs   Block attributes.
	 * @param string[] $classes Classes.
	 * @return bool
	 */
	private static function has_class( $attrs, $classes ) {
		$own = isset( $attrs['className'] ) && is_string( $attrs['className'] ) ? preg_split( '/\s+/', $attrs['className'] ) : array();
		return (bool) array_intersect( $classes, $own );
	}

	/**
	 * Whether a block is the header template part.
	 *
	 * @param string|null $name  Block name.
	 * @param array       $attrs Block attributes.
	 * @return bool
	 */
	private static function is_header( $name, $attrs ) {
		if ( 'core/template-part' !== $name ) {
			return false;
		}

		$area = isset( $attrs['area'] ) ? $attrs['area'] : '';
		if ( '' === $area && ! empty( $attrs['slug'] ) && function_exists( 'wp_get_theme_data_template_parts' ) ) {
			$parts = wp_get_theme_data_template_parts();
			$area  = isset( $parts[ $attrs['slug'] ]['area'] ) ? $parts[ $attrs['slug'] ]['area'] : '';
		}

		return 'header' === $area || ( isset( $attrs['tagName'] ) && 'header' === $attrs['tagName'] );
	}

	/**
	 * Whether a block only wraps the page's sections: the first section is
	 * inside it.
	 *
	 * @param string|null $name  Block name.
	 * @param array       $attrs Block attributes.
	 * @return bool
	 */
	private static function is_wrapper( $name, $attrs ) {
		if ( in_array( $name, array( 'core/pattern', 'core/block', 'core/post-content', 'core/template-part' ), true ) ) {
			return true;
		}

		return 'core/group' === $name && isset( $attrs['tagName'] ) && 'main' === $attrs['tagName'];
	}

	/**
	 * Whether the header is rendering.
	 *
	 * @return bool
	 */
	private static function in_header() {
		return self::$stack && self::$stack[ count( self::$stack ) - 1 ]['header'];
	}
}

Industry_Images::init();
