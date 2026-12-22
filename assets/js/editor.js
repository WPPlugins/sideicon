/**
 * Block editor: adds an icon setting to the Button block.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var RawHTML = wp.element.RawHTML;
	var useState = wp.element.useState;
	var __ = wp.i18n.__;
	var sprintf = wp.i18n.sprintf;
	var blockEditor = wp.blockEditor;
	var components = wp.components;

	var BLOCK = 'core/button';
	var ToggleGroupControl = components.ToggleGroupControl || components.__experimentalToggleGroupControl;
	var ToggleGroupControlOption = components.ToggleGroupControlOption || components.__experimentalToggleGroupControlOption;

	var TOOLBAR_ICON = el(
		'svg',
		{ xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 24 24', width: 24, height: 24 },
		el( 'path', { d: 'M11.776 4.454a.25.25 0 01.448 0l2.069 4.192a.25.25 0 00.188.137l4.626.672a.25.25 0 01.139.426l-3.348 3.263a.25.25 0 00-.072.222l.79 4.607a.25.25 0 01-.362.263l-4.138-2.175a.25.25 0 00-.232 0l-4.138 2.175a.25.25 0 01-.363-.263l.79-4.607a.25.25 0 00-.071-.222L4.754 9.881a.25.25 0 01.139-.426l4.626-.672a.25.25 0 00.188-.137l2.069-4.192z' } )
	);

	// Inline styles keep the editor to a single script file.
	var STYLES = {
		current: { display: 'flex', alignItems: 'center', gap: '12px', marginBottom: '16px' },
		tile: { display: 'flex', alignItems: 'center', justifyContent: 'center', width: '48px', height: '48px', border: '1px solid #e0e0e0', borderRadius: '2px', flex: 'none' },
		name: { display: 'grid', gap: '4px', minWidth: 0 },
		slug: { fontSize: '12px', color: '#757575', overflowWrap: 'anywhere' },
		actions: { display: 'flex', gap: '8px' },
		svg: { width: '24px', height: '24px', display: 'block' },
		group: { margin: '24px 0 8px', fontSize: '11px', fontWeight: 500, textTransform: 'uppercase', color: '#757575' },
		grid: { display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(96px, 1fr))', gap: '4px' },
		item: { display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '8px', height: 'auto', padding: '12px 4px', fontSize: '12px', textAlign: 'center', overflowWrap: 'anywhere' },
		empty: { padding: '24px 0', textAlign: 'center' },
	};

	wp.hooks.addFilter( 'blocks.registerBlockType', 'sideicon/attribute', function ( settings, name ) {
		if ( name !== BLOCK ) {
			return settings;
		}
		return Object.assign( {}, settings, {
			attributes: Object.assign( {}, settings.attributes, { sideicon: { type: 'object' } } ),
		} );
	} );

	// One shared empty list, because useSelect re-renders when a returned value changes identity.
	var EMPTY = [];

	// Core data loads each list once per editor session and shares it between blocks.
	function useIcons( enabled ) {
		return wp.data.useSelect(
			function ( select ) {
				if ( ! enabled ) {
					return { icons: EMPTY, collections: EMPTY, loaded: false };
				}
				var store = select( 'core' );
				var icons = store.getEntityRecords( 'root', 'icon' );
				var collections = store.getEntityRecords( 'root', 'iconCollection' );
				return { icons: icons || EMPTY, collections: collections || EMPTY, loaded: !! icons && !! collections };
			},
			[ enabled ]
		);
	}

	function findIcon( icons, name ) {
		for ( var i = 0; i < icons.length; i++ ) {
			if ( icons[ i ].name === name ) {
				return icons[ i ];
			}
		}
		return null;
	}

	function IconImage( props ) {
		// Markup from the icon registry: core's own files, or other icons after the registry's sanitizer.
		return el( RawHTML, { style: STYLES.svg }, props.content );
	}

	function IconPicker( props ) {
		var search = useState( '' );
		var data = useIcons( true );
		var term = search[ 0 ].trim().toLowerCase();

		var groups = data.collections
			.map( function ( collection ) {
				return {
					slug: collection.slug,
					label: collection.label,
					icons: data.icons.filter( function ( icon ) {
						return icon.collection === collection.slug && ( ! term || icon.name.toLowerCase().indexOf( term ) !== -1 || String( icon.label ).toLowerCase().indexOf( term ) !== -1 );
					} ),
				};
			} )
			.filter( function ( group ) {
				return group.icons.length > 0;
			} );

		var body;
		if ( ! data.loaded ) {
			body = el( 'div', { style: STYLES.empty }, el( components.Spinner ) );
		} else if ( ! groups.length ) {
			body = el( 'p', { style: STYLES.empty }, __( 'No icons found.', 'sideicon' ) );
		} else {
			body = groups.map( function ( group ) {
				return el(
					'div',
					{ key: group.slug },
					el( 'h2', { style: STYLES.group }, group.label ),
					el(
						'div',
						{ style: STYLES.grid },
						group.icons.map( function ( icon ) {
							return el(
								components.Button,
								{
									key: icon.name,
									style: STYLES.item,
									label: icon.name,
									showTooltip: false,
									isPressed: icon.name === props.value,
									onClick: function () {
										props.onSelect( icon.name );
									},
								},
								el( IconImage, { content: icon.content } ),
								el( 'span', null, icon.label )
							);
						} )
					)
				);
			} );
		}

		return el(
			components.Modal,
			{ title: __( 'Choose an icon', 'sideicon' ), size: 'large', onRequestClose: props.onClose },
			el( components.SearchControl, {
				__nextHasNoMarginBottom: true,
				label: __( 'Search icons', 'sideicon' ),
				placeholder: __( 'Search icons', 'sideicon' ),
				value: search[ 0 ],
				onChange: search[ 1 ],
			} ),
			body
		);
	}

	function hasText( text ) {
		return String( text || '' ).replace( /<[^>]*>/g, '' ).replace( /&nbsp;/g, ' ' ).trim() !== '';
	}

	function IconSettings( props ) {
		var settings = props.attributes.sideicon || {};
		var position = settings.position || 'before';
		var picker = useState( false );
		var data = useIcons( !! settings.icon );
		var icon = settings.icon ? findIcon( data.icons, settings.icon ) : null;

		function update( changes ) {
			var next = Object.assign( {}, settings, changes );
			props.setAttributes( { sideicon: next.icon ? next : undefined } );
		}

		function remove() {
			props.setAttributes( { sideicon: undefined } );
		}

		function openPicker() {
			picker[ 1 ]( true );
		}

		var panel = [];
		if ( settings.icon && data.loaded && ! icon ) {
			panel.push(
				el(
					components.Notice,
					{
						key: 'missing',
						status: 'warning',
						isDismissible: false,
						actions: [
							{ label: __( 'Choose another', 'sideicon' ), onClick: openPicker },
							{ label: __( 'Remove', 'sideicon' ), onClick: remove },
						],
					},
					/* translators: %s: icon name, such as core/search. */
					sprintf( __( 'The icon %s is not available on this site, so the button shows its text without an icon.', 'sideicon' ), settings.icon )
				)
			);
		} else if ( settings.icon ) {
			panel.push(
				el(
					'div',
					{ key: 'current', style: STYLES.current },
					el( 'div', { style: STYLES.tile }, icon ? el( IconImage, { content: icon.content } ) : el( components.Spinner ) ),
					el(
						'div',
						{ style: STYLES.name },
						el( 'strong', null, icon ? icon.label : settings.icon ),
						el( 'span', { style: STYLES.slug }, settings.icon ),
						el(
							'div',
							{ style: STYLES.actions },
							el( components.Button, { variant: 'secondary', size: 'small', onClick: openPicker }, __( 'Change', 'sideicon' ) ),
							el( components.Button, { variant: 'tertiary', size: 'small', isDestructive: true, onClick: remove }, __( 'Remove', 'sideicon' ) )
						)
					)
				)
			);
		} else {
			panel.push( el( components.Button, { key: 'add', variant: 'secondary', icon: TOOLBAR_ICON, onClick: openPicker }, __( 'Add icon', 'sideicon' ) ) );
		}

		if ( settings.icon ) {
			panel.push(
				el(
					ToggleGroupControl,
					{
						key: 'position',
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
						isBlock: true,
						label: __( 'Position', 'sideicon' ),
						value: position,
						onChange: function ( value ) {
							update( { position: value } );
						},
					},
					el( ToggleGroupControlOption, { value: 'before', label: __( 'Before text', 'sideicon' ) } ),
					el( ToggleGroupControlOption, { value: 'after', label: __( 'After text', 'sideicon' ) } ),
					el( ToggleGroupControlOption, { value: 'only', label: __( 'Icon only', 'sideicon' ) } )
				)
			);
			if ( 'only' === position && ! hasText( props.attributes.text ) ) {
				panel.push(
					el(
						components.Notice,
						{ key: 'text', status: 'warning', isDismissible: false },
						__( 'Add button text. It stays hidden next to the icon, and it is what screen readers announce for this button.', 'sideicon' )
					)
				);
			}
		}

		return el(
			Fragment,
			null,
			el(
				blockEditor.BlockControls,
				{ group: 'block' },
				el( components.ToolbarButton, {
					icon: TOOLBAR_ICON,
					label: __( 'Icon', 'sideicon' ),
					isPressed: !! settings.icon,
					onClick: openPicker,
				} )
			),
			el(
				blockEditor.InspectorControls,
				null,
				el( components.PanelBody, { title: __( 'Icon', 'sideicon' ) }, panel )
			),
			picker[ 0 ] &&
				el( IconPicker, {
					value: settings.icon,
					onClose: function () {
						picker[ 1 ]( false );
					},
					onSelect: function ( name ) {
						update( { icon: name, position: position } );
						picker[ 1 ]( false );
					},
				} )
		);
	}

	var withIconSettings = wp.compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name !== BLOCK ) {
				return el( BlockEdit, props );
			}
			return el( Fragment, null, el( BlockEdit, props ), props.isSelected && el( IconSettings, props ) );
		};
	}, 'withSideiconSettings' );

	wp.hooks.addFilter( 'editor.BlockEdit', 'sideicon/icon-settings', withIconSettings );

	// The canvas draws the icon as a CSS mask, because the Button's text field has no slot for markup.
	function maskUrl( content ) {
		// The registry's sanitizer lowercases viewBox, which a standalone SVG image ignores.
		var svg = content.trim().replace( /(<svg\b[^>]*?\s)viewbox=/i, '$1viewBox=' );
		if ( svg.indexOf( 'xmlns=' ) === -1 ) {
			svg = svg.replace( /^<svg/i, '<svg xmlns="http://www.w3.org/2000/svg"' );
		}
		return 'url("data:image/svg+xml,' + encodeURIComponent( svg ) + '")';
	}

	var withIconPreview = wp.compose.createHigherOrderComponent( function ( BlockListBlock ) {
		function PreviewedBlock( props ) {
			var settings = props.attributes.sideicon;
			var data = useIcons( true );
			var icon = findIcon( data.icons, settings.icon );
			if ( ! icon ) {
				return el( BlockListBlock, props );
			}

			var position = [ 'before', 'after', 'only' ].indexOf( settings.position ) === -1 ? 'before' : settings.position;
			var wrapperProps = props.wrapperProps || {};
			return el( BlockListBlock, Object.assign( {}, props, {
				className: [ props.className, 'sideicon-has-icon', 'sideicon-is-' + position ].filter( Boolean ).join( ' ' ),
				wrapperProps: Object.assign( {}, wrapperProps, {
					style: Object.assign( {}, wrapperProps.style, { '--sideicon-mask': maskUrl( icon.content ) } ),
				} ),
			} ) );
		}

		return function ( props ) {
			var settings = props.attributes.sideicon;
			return el( props.name === BLOCK && settings && settings.icon ? PreviewedBlock : BlockListBlock, props );
		};
	}, 'withSideiconPreview' );

	wp.hooks.addFilter( 'editor.BlockListBlock', 'sideicon/icon-preview', withIconPreview );
} )( window.wp );
