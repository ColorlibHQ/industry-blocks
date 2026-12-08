/**
 * The `industry/site-details` binding source in the editor.
 *
 * The site renders a bound block from PHP (inc/site-details-bindings.php).
 * This gives the editor the same values, so the phone number in the header or
 * the address in the contact section reads as it will on the site, lists the
 * details that work in any block in the block's Attributes panel so a
 * paragraph, heading or button can be connected to one, and adds a note to a
 * bound block's settings saying where the details are changed.
 *
 * Plain script on the wp.* globals: the theme has no build step. Everything is
 * guarded. WordPress 6.6 has no public registerBlockBindingsSource(), so there
 * the source is not registered here and a bound block shows the text saved
 * with it; the note still appears, and says so.
 *
 * @package Industry
 */

( function ( wp, settings ) {
	'use strict';

	if ( ! wp || ! settings || ! settings.fields ) {
		return;
	}

	var fields = settings.fields;
	var own = function ( key ) {
		return 'string' === typeof key && Object.prototype.hasOwnProperty.call( fields, key );
	};
	// Attributes holding rich text take the HTML form of a value; a link takes
	// a URL; anything else (an image's alt) plain text. The same split as the
	// PHP callback makes from the block type's attribute sources, by name
	// where the block type does not say.
	var richText = { content: true, text: true, caption: true };

	function isRichText( attribute, blockName ) {
		var type = blockName && wp.blocks && wp.blocks.getBlockType ? wp.blocks.getBlockType( blockName ) : null;
		var definition = type && type.attributes ? type.attributes[ attribute ] : null;

		if ( definition ) {
			return 'rich-text' === definition.type || 'rich-text' === definition.source || 'html' === definition.source;
		}
		return !! richText[ attribute ];
	}

	// `preview`: the value is shown as words, not edited in a block, as in the
	// Attributes panel's list of fields, which prints it as plain text. HTML
	// there would show its tags and entities ("St John&#039;s").
	function valueFor( attribute, key, blockName, preview ) {
		var field = own( key ) ? fields[ key ] : null;
		var rich;
		var value;

		if ( ! field ) {
			return undefined;
		}
		if ( 'url' === attribute || 'href' === attribute ) {
			return field.url || undefined;
		}

		// A link address bound to text shows the words it links to, and so
		// does a link where a link cannot go: in plain text, or in a button's
		// text, which is a link already.
		rich = ! preview && isRichText( attribute, blockName );
		if ( 'url' === field.type || ( 'html' === field.type && ( ! rich || 'core/button' === blockName ) ) ) {
			field = own( field.plain ) ? fields[ field.plain ] : null;
			if ( ! field ) {
				return undefined;
			}
		}

		value = rich ? field.html : field.text;
		return null === value ? undefined : value;
	}

	function isBound( attributes ) {
		var bindings = attributes && attributes.metadata && attributes.metadata.bindings;

		return !! bindings && Object.keys( bindings ).some( function ( attribute ) {
			return bindings[ attribute ] && settings.source === bindings[ attribute ].source;
		} );
	}

	var registered = wp.blocks && 'function' === typeof wp.blocks.registerBlockBindingsSource;

	if ( registered ) {
		wp.blocks.registerBlockBindingsSource( {
			name: settings.source,
			// The same words as the server registration, so the editor does not
			// warn that the label was overridden.
			label: settings.label,
			getValues: function ( args ) {
				var bindings = ( args && args.bindings ) || {};
				var values = {};
				var blockName = '';
				// A block on the canvas comes with its clientId. Without one the
				// value is a preview: the Attributes panel's list of fields
				// (WordPress 6.9 and later) asks that way, and so do the
				// controls WordPress 7 generates from a block's attributes
				// (autoGenerateControl), which show values as plain text too.
				var preview = ! ( args && args.clientId );

				if ( ! preview && 'function' === typeof args.select ) {
					blockName = args.select( 'core/block-editor' ).getBlockName( args.clientId ) || '';
				}

				Object.keys( bindings ).forEach( function ( attribute ) {
					var key = bindings[ attribute ] && bindings[ attribute ].args ? bindings[ attribute ].args.key : '';
					var value = valueFor( attribute, key, blockName, preview );

					// Left out, an attribute keeps the value saved with the
					// block, as an unknown key does on the site.
					if ( undefined !== value ) {
						values[ attribute ] = value;
					}
				} );

				return values;
			},
			// The fields that work wherever they land (`pick` in
			// industry_site_detail_keys()), since the panel lists the same
			// ones for a paragraph's text and a button's link. Not the link
			// addresses, which "Phone number" and "Email address" give a link
			// already, nor contact_links, which only works in the header's top
			// bar. Blocks bound to those still work, and the panel names them
			// "Business details".
			getFieldsList: function () {
				return Object.keys( fields ).filter( function ( key ) {
					return fields[ key ].pick;
				} ).map( function ( key ) {
					return { label: fields[ key ].label, type: 'string', args: { key: key } };
				} );
			},
		} );
	}

	var hooks = wp.hooks;
	var compose = wp.compose;
	var element = wp.element;
	var blockEditor = wp.blockEditor;
	var components = wp.components;

	if ( ! hooks || ! compose || ! element || ! blockEditor || ! blockEditor.InspectorControls || ! components || ! components.PanelBody ) {
		return;
	}

	var el = element.createElement;

	var withNote = compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( ! props.isSelected || ! isBound( props.attributes ) ) {
				return el( BlockEdit, props );
			}

			var link = settings.settingsUrl && components.ExternalLink ?
				el( 'p', null, el( components.ExternalLink, { href: settings.settingsUrl }, settings.link ) ) :
				null;

			return el(
				element.Fragment,
				null,
				el( BlockEdit, props ),
				el(
					blockEditor.InspectorControls,
					null,
					el( components.PanelBody, { title: settings.panelTitle }, el( 'p', null, registered ? settings.note : settings.noteSaved ), link )
				)
			);
		};
	}, 'withIndustrySiteDetailsNote' );

	hooks.addFilter( 'editor.BlockEdit', 'industry/site-details-note', withNote );
}( window.wp, window.industrySiteDetails ) );
