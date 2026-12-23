/**
 * Listing Grid block (editor).
 *
 * Plain JavaScript using the global `wp` packages, so the plugin ships
 * without a build step. The preview is rendered by PHP via ServerSideRender,
 * exactly like the front end.
 *
 * @param {Object} wp Global WordPress packages.
 */
( function ( wp ) {
	const { registerBlockType } = wp.blocks;
	const { createElement: el, Fragment } = wp.element;
	const { __ } = wp.i18n;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, RangeControl, SelectControl, ToggleControl, Disabled } =
		wp.components;
	const { useSelect } = wp.data;
	const ServerSideRender = wp.serverSideRender;

	/**
	 * Term options for a taxonomy select ("Any" + every term).
	 *
	 * @param {string} taxonomy Taxonomy name.
	 * @param {string} anyLabel Label for the empty option.
	 * @return {Array} SelectControl options.
	 */
	function useTermOptions( taxonomy, anyLabel ) {
		const terms = useSelect(
			( select ) =>
				select( 'core' ).getEntityRecords( 'taxonomy', taxonomy, {
					per_page: 100,
					_fields: 'id,name,slug',
				} ),
			[ taxonomy ]
		);
		return [ { label: anyLabel, value: '' } ].concat(
			( terms || [] ).map( ( term ) => ( {
				label: term.name,
				value: term.slug,
			} ) )
		);
	}

	/**
	 * Block editor UI.
	 *
	 * @param {Object}   props               Block props.
	 * @param {Object}   props.attributes    Block attributes.
	 * @param {Function} props.setAttributes Attribute setter.
	 * @return {Element} Editor element.
	 */
	function Edit( { attributes, setAttributes } ) {
		const categories = useTermOptions(
			'listtrellis_category',
			__( 'All (visitor can filter)', 'listtrellis-listings-directory' )
		);
		const locations = useTermOptions(
			'listtrellis_location',
			__( 'All (visitor can filter)', 'listtrellis-listings-directory' )
		);

		return el(
			Fragment,
			null,
			el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: __( 'Layout', 'listtrellis-listings-directory' ) },
					el( RangeControl, {
						label: __( 'Listings per page', 'listtrellis-listings-directory' ),
						value: attributes.perPage,
						min: 1,
						max: 50,
						onChange: ( value ) =>
							setAttributes( { perPage: value || 9 } ),
					} ),
					el( RangeControl, {
						label: __( 'Columns', 'listtrellis-listings-directory' ),
						value: attributes.columns,
						min: 1,
						max: 4,
						onChange: ( value ) =>
							setAttributes( { columns: value || 3 } ),
					} ),
					el( ToggleControl, {
						label: __( 'Show filters', 'listtrellis-listings-directory' ),
						checked: attributes.showFilters,
						onChange: ( value ) =>
							setAttributes( { showFilters: value } ),
						__nextHasNoMarginBottom: true,
					} )
				),
				el(
					PanelBody,
					{ title: __( 'Listings to show', 'listtrellis-listings-directory' ) },
					el( SelectControl, {
						label: __( 'Category', 'listtrellis-listings-directory' ),
						help: __(
							'Pick one to show only that category. Its filter is then hidden.',
							'listtrellis-listings-directory'
						),
						value: attributes.category,
						options: categories,
						onChange: ( value ) =>
							setAttributes( { category: value } ),
						__nextHasNoMarginBottom: true,
					} ),
					el( SelectControl, {
						label: __( 'Location', 'listtrellis-listings-directory' ),
						value: attributes.location,
						options: locations,
						onChange: ( value ) =>
							setAttributes( { location: value } ),
						__nextHasNoMarginBottom: true,
					} ),
					el( SelectControl, {
						label: __( 'Default sort', 'listtrellis-listings-directory' ),
						value: attributes.orderby,
						options: [
							{
								label: __( 'Newest', 'listtrellis-listings-directory' ),
								value: 'newest',
							},
							{
								label: __(
									'Price: low to high',
									'listtrellis-listings-directory'
								),
								value: 'price_asc',
							},
							{
								label: __(
									'Price: high to low',
									'listtrellis-listings-directory'
								),
								value: 'price_desc',
							},
							{
								label: __( 'Name (A-Z)', 'listtrellis-listings-directory' ),
								value: 'title',
							},
						],
						onChange: ( value ) =>
							setAttributes( { orderby: value } ),
						__nextHasNoMarginBottom: true,
					} )
				)
			),
			el(
				'div',
				useBlockProps(),
				el(
					Disabled,
					null,
					el( ServerSideRender, {
						block: 'listtrellis/listing-grid',
						attributes,
					} )
				)
			)
		);
	}

	registerBlockType( 'listtrellis/listing-grid', {
		edit: Edit,
		save: () => null,
	} );
} )( window.wp );
