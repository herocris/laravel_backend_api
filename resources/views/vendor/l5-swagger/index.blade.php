<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $documentationTitle }}</title>
    <link rel="stylesheet" type="text/css" href="{{ l5_swagger_asset($documentation, 'swagger-ui.css') }}">
    <link rel="icon" type="image/png" href="{{ l5_swagger_asset($documentation, 'favicon-32x32.png') }}" sizes="32x32"/>
    <link rel="icon" type="image/png" href="{{ l5_swagger_asset($documentation, 'favicon-16x16.png') }}" sizes="16x16"/>
    <style>
    html
    {
        box-sizing: border-box;
        overflow: -moz-scrollbars-vertical;
        overflow-y: scroll;
    }
    *,
    *:before,
    *:after
    {
        box-sizing: inherit;
    }

    body {
      margin:0;
      background: #fafafa;
    }
    </style>
    @if(config('l5-swagger.defaults.ui.display.dark_mode'))
        <style>
            body#dark-mode,
            #dark-mode .scheme-container {
                background: #1b1b1b;
            }
            #dark-mode .scheme-container,
            #dark-mode .opblock .opblock-section-header{
                box-shadow: 0 1px 2px 0 rgba(255, 255, 255, 0.15);
            }
            #dark-mode .operation-filter-input,
            #dark-mode .dialog-ux .modal-ux,
            #dark-mode input[type=email],
            #dark-mode input[type=file],
            #dark-mode input[type=password],
            #dark-mode input[type=search],
            #dark-mode input[type=text],
            #dark-mode textarea{
                background: #343434;
                color: #e7e7e7;
            }
            #dark-mode .title,
            #dark-mode li,
            #dark-mode p,
            #dark-mode table,
            #dark-mode label,
            #dark-mode .opblock-tag,
            #dark-mode .opblock .opblock-summary-operation-id,
            #dark-mode .opblock .opblock-summary-path,
            #dark-mode .opblock .opblock-summary-path__deprecated,
            #dark-mode h1,
            #dark-mode h2,
            #dark-mode h3,
            #dark-mode h4,
            #dark-mode h5,
            #dark-mode .btn,
            #dark-mode .tab li,
            #dark-mode .parameter__name,
            #dark-mode .parameter__type,
            #dark-mode .prop-format,
            #dark-mode .loading-container .loading:after{
                color: #e7e7e7;
            }
            #dark-mode .opblock-description-wrapper p,
            #dark-mode .opblock-external-docs-wrapper p,
            #dark-mode .opblock-title_normal p,
            #dark-mode .response-col_status,
            #dark-mode table thead tr td,
            #dark-mode table thead tr th,
            #dark-mode .response-col_links,
            #dark-mode .swagger-ui{
                color: wheat;
            }
            #dark-mode .parameter__extension,
            #dark-mode .parameter__in,
            #dark-mode .model-title{
                color: #949494;
            }
            #dark-mode table thead tr td,
            #dark-mode table thead tr th{
                border-color: rgba(120,120,120,.2);
            }
            #dark-mode .opblock .opblock-section-header{
                background: transparent;
            }
            #dark-mode .opblock.opblock-post{
                background: rgba(73,204,144,.25);
            }
            #dark-mode .opblock.opblock-get{
                background: rgba(97,175,254,.25);
            }
            #dark-mode .opblock.opblock-put{
                background: rgba(252,161,48,.25);
            }
            #dark-mode .opblock.opblock-delete{
                background: rgba(249,62,62,.25);
            }
            #dark-mode .loading-container .loading:before{
                border-color: rgba(255,255,255,10%);
                border-top-color: rgba(255,255,255,.6);
            }
            #dark-mode svg:not(:root){
                fill: #e7e7e7;
            }
            #dark-mode .opblock-summary-description {
                color: #fafafa;
            }
        </style>
    @endif
</head>

<body @if(config('l5-swagger.defaults.ui.display.dark_mode')) id="dark-mode" @endif>
<div id="swagger-ui"></div>

<script src="{{ l5_swagger_asset($documentation, 'swagger-ui-bundle.js') }}"></script>
<script src="{{ l5_swagger_asset($documentation, 'swagger-ui-standalone-preset.js') }}"></script>
<script>
    function listingParametersPlugin({ React, Im }) {
        const { createElement, useRef, useState } = React;

        function FilterRows({ value, onChange, disabled }) {
            const [rows, setRows] = useState(() => Object.entries(JSON.parse(value || '{}'))
                .map(([key, text], id) => ({ id, key, text: String(text) })));
            const nextId = useRef(rows.length);
            const visibleRows = disabled ? [{ id: 0, key: 'identificador', text: '1' }] : rows;

            function updateRows(updatedRows) {
                setRows(updatedRows);
                const pairs = updatedRows
                    .filter(({ key, text }) => key.trim() && text.trim())
                    .map(({ key, text }) => [key.trim(), text]);

                onChange(JSON.stringify(Object.fromEntries(pairs)));
            }

            function editRow(id, field, text) {
                updateRows(rows.map(row => row.id === id ? { ...row, [field]: text } : row));
            }

            return createElement('div', { className: 'json-schema-array' },
                visibleRows.map(({ id, key, text }) => createElement('div', { key: id, className: 'json-schema-form-item' },
                    createElement('input', {
                        type: 'text', value: key, disabled, placeholder: 'Clave', 'aria-label': 'Clave del filtro',
                        onChange: event => editRow(id, 'key', event.target.value),
                    }),
                    createElement('input', {
                        type: 'text', value: text, disabled, placeholder: 'Valor', 'aria-label': 'Valor del filtro',
                        onChange: event => editRow(id, 'text', event.target.value),
                    }),
                    !disabled && createElement('button', {
                        type: 'button', className: 'btn btn-sm json-schema-form-item-remove',
                        'aria-label': 'Quitar filtro', onClick: () => updateRows(rows.filter(row => row.id !== id)),
                    }, '−'),
                )),
                !disabled && createElement('button', {
                    type: 'button', className: 'btn btn-sm json-schema-form-item-add',
                    onClick: () => setRows([...rows, { id: nextId.current++, key: '', text: '' }]),
                }, 'Añadir filtro'),
            );
        }

        function FieldsSelect({ schema, value, disabled, onChange }) {
            const fields = schema.getIn(['items', 'enum']).toArray();

            return createElement('select', {
                multiple: true,
                disabled,
                value: value?.toArray?.() ?? value ?? [],
                'aria-label': 'Campos del listado',
                onChange: event => {
                    const selected = Array.from(event.target.selectedOptions, option => option.value);
                    onChange(Im.List(selected.includes('') ? [] : selected));
                },
            },
            createElement('option', { value: '' }, '--'),
            fields.map(field => createElement('option', { key: field, value: field }, field)));
        }

        return {
            wrapComponents: {
                JsonSchema_object: Original => props => createElement(
                    props.schema?.get('x-filter-rows') ? FilterRows : Original,
                    props,
                ),
                JsonSchema_array: Original => props => createElement(
                    props.schema?.get('x-fields-empty-option') ? FieldsSelect : Original,
                    props,
                ),
            },
        };
    }

    window.onload = function() {
        const urls = [];

        @foreach($urlsToDocs as $title => $url)
            urls.push({name: "{{ $title }}", url: "{{ $url }}"});
            // urls.push({name: "{{ $title }}", url: "{{ str_replace('?', '/', $url) }}"});  cambiar a esto en produccion
        @endforeach

        // Build a system
        const ui = SwaggerUIBundle({
            dom_id: '#swagger-ui',
            urls: urls,
            "urls.primaryName": "{{ $documentationTitle }}",
            operationsSorter: {!! isset($operationsSorter) ? '"' . $operationsSorter . '"' : 'null' !!},
            configUrl: {!! isset($configUrl) ? '"' . $configUrl . '"' : 'null' !!},
            validatorUrl: {!! isset($validatorUrl) ? '"' . $validatorUrl . '"' : 'null' !!},
            oauth2RedirectUrl: "{{ route('l5-swagger.'.$documentation.'.oauth2_callback', [], $useAbsolutePath) }}",

            requestInterceptor: function(request) {
                request.headers['X-CSRF-TOKEN'] = '{{ csrf_token() }}';
                return request;
            },

            presets: [
                SwaggerUIBundle.presets.apis,
                SwaggerUIStandalonePreset
            ],

            plugins: [
                SwaggerUIBundle.plugins.DownloadUrl,
                listingParametersPlugin,
            ],

            layout: "StandaloneLayout",
            docExpansion : "{!! config('l5-swagger.defaults.ui.display.doc_expansion', 'none') !!}",
            deepLinking: true,
            filter: {!! config('l5-swagger.defaults.ui.display.filter') ? 'true' : 'false' !!},
            persistAuthorization: "{!! config('l5-swagger.defaults.ui.authorization.persist_authorization') ? 'true' : 'false' !!}",

        })

        window.ui = ui

        @if(in_array('oauth2', array_column(config('l5-swagger.defaults.securityDefinitions.securitySchemes'), 'type')))
        ui.initOAuth({
            usePkceWithAuthorizationCodeGrant: "{!! (bool)config('l5-swagger.defaults.ui.authorization.oauth2.use_pkce_with_authorization_code_grant') !!}"
        })
        @endif
    }
</script>
</body>
</html>
