(function (wp) {
  var registerBlockType = wp.blocks.registerBlockType;
  var el = wp.element.createElement;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;

  registerBlockType('sinoev/vin-decoder', {
    edit: function (props) {
      var attrs = props.attributes;
      return [
        el(
          InspectorControls,
          { key: 'controls' },
          el(
            PanelBody,
            { title: 'Decoder Settings', initialOpen: true },
            el(SelectControl, {
              label: 'Language',
              value: attrs.lang,
              options: [
                { label: 'Auto (site locale)', value: 'auto' },
                { label: 'English', value: 'en' },
                { label: 'Ukrainian', value: 'uk' },
                { label: 'Russian', value: 'ru' },
                { label: 'Arabic (RTL)', value: 'ar' },
                { label: 'Polish', value: 'pl' },
                { label: 'German', value: 'de' }
              ],
              onChange: function (val) { props.setAttributes({ lang: val }); }
            }),
            el(SelectControl, {
              label: 'Theme',
              value: attrs.theme,
              options: [
                { label: 'Light', value: 'light' },
                { label: 'Dark', value: 'dark' }
              ],
              onChange: function (val) { props.setAttributes({ theme: val }); }
            })
          )
        ),
        el(
          'div',
          {
            key: 'preview',
            style: {
              padding: '18px 20px',
              borderRadius: '10px',
              border: '1px solid #dedde2',
              background: attrs.theme === 'dark' ? '#100e1b' : '#f7f6f8',
              color: attrs.theme === 'dark' ? '#ffffff' : '#211f25',
              fontFamily: 'system-ui, -apple-system, sans-serif'
            }
          },
          el('div', { style: { fontWeight: 700, fontSize: '15px', marginBottom: '4px' } }, 'SinoEV China EV VIN Decoder'),
          el('div', { style: { fontSize: '12.5px', opacity: 0.78 } }, 'Interactive 17-character China L/H VIN lookup (' + attrs.lang + ' / ' + attrs.theme + ')')
        )
      ];
    },
    save: function () {
      return null;
    }
  });
})(window.wp);
