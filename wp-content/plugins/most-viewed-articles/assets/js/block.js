(function(blocks, element, components, blockEditor) {
    'use strict';
    
    var el = element.createElement;
    var registerBlockType = blocks.registerBlockType;
    var InspectorControls = blockEditor.InspectorControls;
    var PanelBody = components.PanelBody;
    var TextControl = components.TextControl;
    
    registerBlockType('most-viewed-articles/block', {
        title: 'Most Viewed Articles',
        icon: 'chart-bar',
        category: 'widgets',
        attributes: {
            title: {
                type: 'string',
                default: 'Most Viewed Articles'
            }
        },
        edit: function(props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;
            
            return [
                el(InspectorControls, {},
                    el(PanelBody, { title: 'Settings' },
                        el(TextControl, {
                            label: 'Title',
                            value: attributes.title,
                            onChange: function(value) {
                                setAttributes({ title: value });
                            }
                        })
                    )
                ),
                el('div', { className: 'mva-block-editor' },
                    el('h3', {}, attributes.title),
                    el('p', {}, 'Most Viewed Articles widget will appear here on the frontend.')
                )
            ];
        },
        save: function() {
            return null; // Server-side rendering
        }
    });
})(
    window.wp.blocks,
    window.wp.element,
    window.wp.components,
    window.wp.blockEditor
);
