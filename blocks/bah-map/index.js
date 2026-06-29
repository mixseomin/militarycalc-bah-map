/* global wp */
( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var c = wp.components;

	var STATES = [
		{ value: '', label: 'Auto-detect the visitor' },
		{ value: 'AL', label: 'Alabama' }, { value: 'AK', label: 'Alaska' }, { value: 'AZ', label: 'Arizona' },
		{ value: 'AR', label: 'Arkansas' }, { value: 'CA', label: 'California' }, { value: 'CO', label: 'Colorado' },
		{ value: 'CT', label: 'Connecticut' }, { value: 'DE', label: 'Delaware' }, { value: 'DC', label: 'District of Columbia' },
		{ value: 'FL', label: 'Florida' }, { value: 'GA', label: 'Georgia' }, { value: 'HI', label: 'Hawaii' },
		{ value: 'ID', label: 'Idaho' }, { value: 'IL', label: 'Illinois' }, { value: 'IN', label: 'Indiana' },
		{ value: 'IA', label: 'Iowa' }, { value: 'KS', label: 'Kansas' }, { value: 'KY', label: 'Kentucky' },
		{ value: 'LA', label: 'Louisiana' }, { value: 'ME', label: 'Maine' }, { value: 'MD', label: 'Maryland' },
		{ value: 'MA', label: 'Massachusetts' }, { value: 'MI', label: 'Michigan' }, { value: 'MN', label: 'Minnesota' },
		{ value: 'MS', label: 'Mississippi' }, { value: 'MO', label: 'Missouri' }, { value: 'MT', label: 'Montana' },
		{ value: 'NE', label: 'Nebraska' }, { value: 'NV', label: 'Nevada' }, { value: 'NH', label: 'New Hampshire' },
		{ value: 'NJ', label: 'New Jersey' }, { value: 'NM', label: 'New Mexico' }, { value: 'NY', label: 'New York' },
		{ value: 'NC', label: 'North Carolina' }, { value: 'ND', label: 'North Dakota' }, { value: 'OH', label: 'Ohio' },
		{ value: 'OK', label: 'Oklahoma' }, { value: 'OR', label: 'Oregon' }, { value: 'PA', label: 'Pennsylvania' },
		{ value: 'RI', label: 'Rhode Island' }, { value: 'SC', label: 'South Carolina' }, { value: 'SD', label: 'South Dakota' },
		{ value: 'TN', label: 'Tennessee' }, { value: 'TX', label: 'Texas' }, { value: 'UT', label: 'Utah' },
		{ value: 'VT', label: 'Vermont' }, { value: 'VA', label: 'Virginia' }, { value: 'WA', label: 'Washington' },
		{ value: 'WV', label: 'West Virginia' }, { value: 'WI', label: 'Wisconsin' }, { value: 'WY', label: 'Wyoming' }
	];
	var GRADES = [ 'E-3', 'E-4', 'E-5', 'E-6', 'E-7', 'O-1', 'O-2', 'O-3', 'O-4' ].map( function ( g ) {
		return { value: g, label: g };
	} );

	registerBlockType( 'militarycalc/bah-map', {
		edit: function ( props ) {
			var a = props.attributes;
			function set( key ) {
				return function ( v ) {
					var u = {};
					u[ key ] = v;
					props.setAttributes( u );
				};
			}
			return el(
				'div',
				{},
				el(
					InspectorControls,
					{},
					el(
						c.PanelBody,
						{ title: 'BAH Map settings', initialOpen: true },
						el( c.SelectControl, { label: 'Default state', value: a.state || '', options: STATES, onChange: set( 'state' ) } ),
						el( c.SelectControl, { label: 'Paygrade', value: a.grade || 'E-5', options: GRADES, onChange: set( 'grade' ) } ),
						el( c.ToggleControl, { label: 'With dependents', checked: a.deps !== false, onChange: set( 'deps' ) } ),
						el( c.RangeControl, { label: 'Height (px)', value: a.height || 560, min: 360, max: 1200, step: 10, onChange: set( 'height' ) } )
					)
				),
				el(
					'div',
					{ style: { padding: '28px 20px', border: '1px dashed #c3c4c7', borderRadius: '8px', textAlign: 'center', background: '#fff' } },
					el( 'strong', { style: { fontSize: '15px' } }, '📍 MilitaryCalc BAH Map' ),
					el( 'div', { style: { fontSize: '12px', color: '#646970', marginTop: '4px' } }, 'The interactive 2026 BAH map shows here on your published page.' )
				)
			);
		},
		save: function () {
			return null; // dynamic block - rendered by PHP
		}
	} );
} )( window.wp );
