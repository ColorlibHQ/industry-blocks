<?php
/** Build editable core blocks for previews, pages and template parts. */
defined( 'ABSPATH' ) || exit;

function industry_get_starter_sites() {
	$sites  = industry_starter_briefs();
	$labels = industry_starter_labels();
	foreach ( $sites as $key => &$site ) {
		$base = 'industry/collection-' . $key . '-';
		$site['home']   = $base . 'home';
		$site['header'] = $base . 'header';
		$site['footer'] = $base . 'footer';
		foreach ( array( 'catalog', 'story', 'contact' ) as $role ) {
			$site['pages'][ $role ] = array( 'title' => $labels[ $role ], 'pattern' => $base . $role );
		}
	}
	return $sites;
}

function industry_starter_group( $class, $inside, $anchor = '', $wide = false ) {
	$attrs = array( 'className' => $class, 'layout' => array( 'type' => 'default' ) );
	if ( $wide ) {
		$attrs['align'] = 'full';
	}
	if ( $anchor ) {
		$attrs['anchor'] = $anchor;
	}
	return '<!-- wp:group ' . serialize_block_attributes( $attrs ) . ' --><div class="wp-block-group ' .
		( $wide ? 'alignfull ' : '' ) . esc_attr( $class ) . '"' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) .
		'>' . $inside . '</div><!-- /wp:group -->';
}

function industry_starter_text( $value, $level = 0, $class = '' ) {
	$tag   = $level ? 'h' . $level : 'p';
	$block = $level ? 'heading' : 'paragraph';
	$attrs = array();
	if ( $level && 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$classes = trim( ( $level ? 'wp-block-heading ' : '' ) . $class );
	$text = str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), esc_html( $value ) );
	return '<!-- wp:' . $block . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' ) . ' --><' . $tag .
		( $classes ? ' class="' . esc_attr( $classes ) . '"' : '' ) . '>' . $text . '</' . $tag . '><!-- /wp:' . $block . ' -->';
}

function industry_starter_image( $photo ) {
	$url = get_parent_theme_file_uri( 'assets/images/' . $photo[0] );
	return '<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' .
		esc_url( $url ) . '" alt="' . esc_attr( $photo[1] ) . '"/></figure><!-- /wp:image -->';
}

function industry_starter_link( $label, $target ) {
	return '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' .
		esc_url( $target ) . '">' . str_replace( array( '[', ']' ), array( '&#91;', '&#93;' ), esc_html( $label ) ) .
		'</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
}

function industry_starter_section( $site, $role ) {
	$labels = industry_starter_labels();
	$photos = $site['photos'];
	$class  = 'cl-site cl-' . $site['design'] . ' cl-' . $role . ' cl-site-' . $site['key'];
	$button = industry_starter_link( $site['cta'], '#cl-action' );
	$label  = industry_starter_text( $site['title'], 0, 'cl-label' );
	$front  = ! empty( $site['one_page'] );
	$level  = $front ? 2 : 1;

	if ( 'header' === $role || 'footer' === $role ) {
		$name = '<!-- wp:site-logo {"width":52,"shouldSyncIcon":false} /--><!-- wp:site-title {"level":0} /-->';
		$bar  = industry_starter_group( 'cl-brand', $name );
		if ( 'header' === $role ) {
			$bar .= '<!-- wp:navigation {"overlayMenu":"mobile"} /-->' . $button;
		} else {
			$bar .= industry_starter_text( $site['headline'] ) . industry_starter_link( $labels['catalog'], '#cl-catalog' );
		}
		return industry_starter_group( $class, $bar, '', true );
	}

	if ( 'home' === $role ) {
		$copy = $label . industry_starter_text( $site['headline'], 1 ) . industry_starter_text( $site['summary'] ) . $button;
		$hero = industry_starter_group( 'cl-hero', industry_starter_group( 'cl-copy', $copy ) . industry_starter_image( $photos[0] ) );
		if ( ! $front ) {
			$intro = industry_starter_text( $labels['catalog'], 2 ) . industry_starter_cards( $site, 3 ) .
				industry_starter_link( $labels['catalog'], '#cl-catalog' );
			$story = industry_starter_group( 'cl-feature', industry_starter_image( $photos[4] ) .
				industry_starter_group( 'cl-copy', industry_starter_text( $site['heading'], 2 ) .
					industry_starter_text( $site['body'] ) . industry_starter_link( $labels['story'], '#cl-story' ) ) );
			$cards = industry_starter_group( 'cl-panel', $intro );
			$hero .= in_array( $site['design'], array( 'journal', 'immersive', 'coast' ), true ) ? $story . $cards : $cards . $story;
		}
		return industry_starter_group( $class, $hero, 'cl-front', true );
	}

	if ( 'catalog' === $role ) {
		$content = industry_starter_text( $labels['catalog'], $level ) . industry_starter_cards( $site, $level + 1 );
		$content = apply_filters( 'industry_starter_catalog', $content, $site );
		$content .= $button;
	} elseif ( 'story' === $role ) {
		$copy = industry_starter_text( $site['heading'], $level ) . industry_starter_text( $site['body'] ) . $button;
		$content = industry_starter_group( 'cl-feature', industry_starter_image( $photos[4] ) . industry_starter_group( 'cl-copy', $copy ) );
		$content .= industry_starter_group( 'cl-strip', industry_starter_image( $photos[5] ) . industry_starter_image( $photos[0] ) );
	} else {
		$copy = industry_starter_text( $site['cta'], $level ) . industry_starter_text( $labels['notice'] );
		$form = '<!-- wp:shortcode -->' . $labels['form'] . '<!-- /wp:shortcode -->';
		$content = industry_starter_group( 'cl-feature', industry_starter_group( 'cl-copy', $copy . industry_starter_image( $photos[5] ) ) .
			industry_starter_group( 'cl-form', $form ) );
	}
	return industry_starter_group( $class, $content, 'cl-' . $role, true );
}

function industry_starter_cards( $site, $level ) {
	$cards = '';
	foreach ( $site['items'] as $index => $item ) {
		$cards .= industry_starter_group( 'cl-card', industry_starter_image( $site['photos'][ $index + 1 ] ) .
			industry_starter_text( $item[0], $level, 'cl-item' ) . industry_starter_text( $item[1] ) );
	}
	return industry_starter_group( 'cl-cards', $cards );
}

function industry_register_starter_sections() {
	static $registered = false;
	if ( $registered ) {
		return;
	}
	$registered = true;
	foreach ( industry_get_starter_sites() as $site ) {
		foreach ( array( 'header', 'footer', 'home', 'catalog', 'story', 'contact' ) as $role ) {
			$pattern = $site[ $role ] ?? $site['pages'][ $role ]['pattern'];
			register_block_pattern( $pattern, array(
				'title'    => $site['title'] . ' / ' . ( $site['pages'][ $role ]['title'] ?? $role ),
				'inserter' => false,
				'content'  => industry_starter_section( $site, $role ),
			) );
		}
	}
}
