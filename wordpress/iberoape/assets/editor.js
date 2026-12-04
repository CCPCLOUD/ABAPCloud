/* Bloques de IberoAPE para el editor (sin compilación). */
( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var ToggleControl = wp.components.ToggleControl;
	var ServerSideRender = wp.serverSideRender;

	function preview( name, attributes ) {
		// La vista previa no se puede enviar desde el editor.
		return el(
			'div',
			{ style: { pointerEvents: 'none' } },
			el( ServerSideRender, { block: name, attributes: attributes } )
		);
	}

	function formBlock( name, title, icon, help, defaults ) {
		registerBlockType( name, {
			apiVersion: 3,
			title: title,
			icon: icon,
			category: 'widgets',
			description: help,
			attributes: {
				nota: { type: 'string', default: '' },
				boton: { type: 'string', default: '' }
			},
			supports: { html: false, align: [ 'wide' ], spacing: { margin: true } },
			edit: function ( props ) {
				var a = props.attributes;
				return el(
					'div',
					useBlockProps(),
					el(
						InspectorControls,
						null,
						el(
							PanelBody,
							{ title: 'Textos del formulario' },
							el( TextareaControl, {
								label: 'Nota encima del botón',
								help: 'Déjalo vacío para usar el texto por defecto.',
								placeholder: defaults.nota,
								value: a.nota,
								onChange: function ( v ) { props.setAttributes( { nota: v } ); }
							} ),
							el( TextControl, {
								label: 'Texto del botón',
								placeholder: defaults.boton,
								value: a.boton,
								onChange: function ( v ) { props.setAttributes( { boton: v } ); }
							} ),
							el( 'p', { className: 'components-base-control__help' },
								'Las opciones de los desplegables y el correo de avisos se cambian en IberoAPE → Ajustes.' )
						)
					),
					preview( name, a )
				);
			},
			save: function () { return null; }
		} );
	}

	formBlock(
		'iberoape/formulario-solicitud',
		'Formulario: Solicitar aval',
		'clipboard',
		'Formulario de solicitud de evaluación. Lo enviado se guarda en IberoAPE → Solicitudes.',
		{ nota: 'El aval se otorga al proyecto evaluado y al alcance indicado en el dictamen.', boton: 'Solicitar evaluación' }
	);

	formBlock(
		'iberoape/formulario-contacto',
		'Formulario: Contacto',
		'email',
		'Formulario de contacto. Lo enviado se guarda en IberoAPE → Mensajes.',
		{ nota: '', boton: 'Enviar mensaje' }
	);

	registerBlockType( 'iberoape/registro', {
		apiVersion: 3,
		title: 'Buscador del registro',
		icon: 'search',
		category: 'widgets',
		description: 'Caja de búsqueda y fichas de los proyectos del registro (IberoAPE → Registro).',
		attributes: {
			placeholder: { type: 'string', default: '' },
			mostrarEjemplo: { type: 'boolean', default: true },
			mostrarTodos: { type: 'boolean', default: true },
			botonTodos: { type: 'string', default: '' }
		},
		supports: { html: false, align: [ 'wide' ], spacing: { margin: true } },
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Buscador' },
						el( TextControl, {
							label: 'Texto de ayuda de la caja',
							placeholder: 'Nombre del proyecto, institución o número de registro.',
							value: a.placeholder,
							onChange: function ( v ) { props.setAttributes( { placeholder: v } ); }
						} ),
						el( ToggleControl, {
							label: 'Mostrar ficha de ejemplo antes de buscar',
							checked: a.mostrarEjemplo,
							onChange: function ( v ) { props.setAttributes( { mostrarEjemplo: v } ); }
						} ),
						el( ToggleControl, {
							label: 'Mostrar el botón «Ver todos los registros»',
							checked: a.mostrarTodos,
							onChange: function ( v ) { props.setAttributes( { mostrarTodos: v } ); }
						} ),
						a.mostrarTodos && el( TextControl, {
							label: 'Texto del botón',
							placeholder: 'Ver todos los registros',
							value: a.botonTodos,
							onChange: function ( v ) { props.setAttributes( { botonTodos: v } ); }
						} )
					)
				),
				preview( 'iberoape/registro', a )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
