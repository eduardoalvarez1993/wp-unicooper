(function () {
    var el               = wp.element.createElement;
    var Fragment         = wp.element.Fragment;
    var registerBlockType = wp.blocks.registerBlockType;
    var InspectorControls = wp.blockEditor.InspectorControls;
    var useBlockProps    = wp.blockEditor.useBlockProps;
    var PanelBody        = wp.components.PanelBody;
    var TextControl      = wp.components.TextControl;
    var TextareaControl  = wp.components.TextareaControl;
    var SelectControl    = wp.components.SelectControl;
    var ToggleControl    = wp.components.ToggleControl;
    var Button           = wp.components.Button;
    var SSR              = wp.serverSideRender;

    /* utilitário: painel de conteúdo padrão (eyebrow + title + description) */
    function headPanel(attr, set) {
        return el(PanelBody, { title: 'Cabeçalho', initialOpen: true },
            el(TextControl,     { label: 'Eyebrow',    value: attr.eyebrow     || '', onChange: function (v) { set({ eyebrow: v }); } }),
            el(TextControl,     { label: 'Título',     value: attr.title       || '', onChange: function (v) { set({ title: v }); } }),
            el(TextareaControl, { label: 'Descrição',  value: attr.description || '', onChange: function (v) { set({ description: v }); } })
        );
    }

    /* utilitário: painel de CTAs (principal + secundário) */
    function ctaPanel(attr, set) {
        return el(PanelBody, { title: 'Botões (CTA)', initialOpen: false },
            el(TextControl, { label: 'Botão principal — texto', value: attr.ctaPrimaryLabel   || '', onChange: function (v) { set({ ctaPrimaryLabel: v }); } }),
            el(TextControl, { label: 'Botão principal — URL',   value: attr.ctaPrimaryUrl     || '', onChange: function (v) { set({ ctaPrimaryUrl: v }); } }),
            el(TextControl, { label: 'Botão secundário — texto',value: attr.ctaSecondaryLabel || '', onChange: function (v) { set({ ctaSecondaryLabel: v }); } }),
            el(TextControl, { label: 'Botão secundário — URL',  value: attr.ctaSecondaryUrl   || '', onChange: function (v) { set({ ctaSecondaryUrl: v }); } })
        );
    }

    /* utilitário: painel Visual (toggle band) */
    function bandPanel(attr, set) {
        return el(PanelBody, { title: 'Visual', initialOpen: false },
            el(ToggleControl, { label: 'Fundo branco com borda (band)', checked: !!attr.band, onChange: function (v) { set({ band: v }); } })
        );
    }

    /* utilitário: canvas SSR */
    function ssrCanvas(blockName, attr) {
        return el('div', useBlockProps({ style: { padding: 0 } }),
            el(SSR, { block: blockName, attributes: attr })
        );
    }

    /* ──────────────────────────────────────────
       1. unicooper/hero
    ────────────────────────────────────────── */
    registerBlockType('unicooper/hero', {
        title:    'Hero',
        category: 'unicooper',
        icon:     'cover-image',
        attributes: {
            bgImage:           { type: 'string',  default: '' },
            eyebrow:           { type: 'string',  default: '' },
            title:             { type: 'string',  default: '' },
            description:       { type: 'string',  default: '' },
            ctaPrimaryLabel:   { type: 'string',  default: '' },
            ctaPrimaryUrl:     { type: 'string',  default: '' },
            ctaSecondaryLabel: { type: 'string',  default: '' },
            ctaSecondaryUrl:   { type: 'string',  default: '' },
            panelType:         { type: 'string',  default: 'none' },
            panelText:         { type: 'string',  default: '' },
            metric1Val:        { type: 'string',  default: '' },
            metric1Label:      { type: 'string',  default: '' },
            metric2Val:        { type: 'string',  default: '' },
            metric2Label:      { type: 'string',  default: '' },
            metric3Val:        { type: 'string',  default: '' },
            metric3Label:      { type: 'string',  default: '' },
            metric4Val:        { type: 'string',  default: '' },
            metric4Label:      { type: 'string',  default: '' },
        },
        edit: function (props) {
            var attr = props.attributes;
            var set  = props.setAttributes;
            return el(Fragment, null,
                el(InspectorControls, null,
                    el(PanelBody, { title: 'Conteúdo', initialOpen: true },
                        el(TextControl,     { label: 'Eyebrow',   value: attr.eyebrow     || '', onChange: function (v) { set({ eyebrow: v }); } }),
                        el(TextControl,     { label: 'Título',    value: attr.title       || '', onChange: function (v) { set({ title: v }); } }),
                        el(TextareaControl, { label: 'Descrição', value: attr.description || '', onChange: function (v) { set({ description: v }); } })
                    ),
                    ctaPanel(attr, set),
                    el(PanelBody, { title: 'Painel lateral', initialOpen: false },
                        el(SelectControl, {
                            label: 'Tipo de painel',
                            value: attr.panelType || 'none',
                            options: [
                                { label: 'Sem painel',       value: 'none' },
                                { label: 'Texto livre',      value: 'text' },
                                { label: 'Grid de métricas', value: 'metrics' },
                            ],
                            onChange: function (v) { set({ panelType: v }); }
                        }),
                        attr.panelType === 'text' && el(TextareaControl, {
                            label: 'Texto do painel', value: attr.panelText || '',
                            onChange: function (v) { set({ panelText: v }); }
                        }),
                        attr.panelType === 'metrics' && el(Fragment, null,
                            el(TextControl, { label: 'Métrica 1 — Valor',    value: attr.metric1Val   || '', onChange: function (v) { set({ metric1Val:   v }); } }),
                            el(TextControl, { label: 'Métrica 1 — Rótulo',   value: attr.metric1Label || '', onChange: function (v) { set({ metric1Label: v }); } }),
                            el(TextControl, { label: 'Métrica 2 — Valor',    value: attr.metric2Val   || '', onChange: function (v) { set({ metric2Val:   v }); } }),
                            el(TextControl, { label: 'Métrica 2 — Rótulo',   value: attr.metric2Label || '', onChange: function (v) { set({ metric2Label: v }); } }),
                            el(TextControl, { label: 'Métrica 3 — Valor',    value: attr.metric3Val   || '', onChange: function (v) { set({ metric3Val:   v }); } }),
                            el(TextControl, { label: 'Métrica 3 — Rótulo',   value: attr.metric3Label || '', onChange: function (v) { set({ metric3Label: v }); } }),
                            el(TextControl, { label: 'Métrica 4 — Valor',    value: attr.metric4Val   || '', onChange: function (v) { set({ metric4Val:   v }); } }),
                            el(TextControl, { label: 'Métrica 4 — Rótulo',   value: attr.metric4Label || '', onChange: function (v) { set({ metric4Label: v }); } })
                        )
                    ),
                    el(PanelBody, { title: 'Imagem de fundo', initialOpen: false },
                        el(TextControl, { label: 'URL da imagem', value: attr.bgImage || '', onChange: function (v) { set({ bgImage: v }); } })
                    )
                ),
                ssrCanvas('unicooper/hero', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       2. unicooper/cta-split
    ────────────────────────────────────────── */
    registerBlockType('unicooper/cta-split', {
        title:    '2 Colunas CTA',
        category: 'unicooper',
        icon:     'columns',
        attributes: {
            eyebrow:           { type: 'string',  default: '' },
            title:             { type: 'string',  default: '' },
            description:       { type: 'string',  default: '' },
            ctaPrimaryLabel:   { type: 'string',  default: '' },
            ctaPrimaryUrl:     { type: 'string',  default: '' },
            ctaSecondaryLabel: { type: 'string',  default: '' },
            ctaSecondaryUrl:   { type: 'string',  default: '' },
            band:              { type: 'boolean', default: false },
        },
        edit: function (props) {
            var attr = props.attributes;
            var set  = props.setAttributes;
            return el(Fragment, null,
                el(InspectorControls, null,
                    headPanel(attr, set),
                    ctaPanel(attr, set),
                    bandPanel(attr, set)
                ),
                ssrCanvas('unicooper/cta-split', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       3. unicooper/benefits
    ────────────────────────────────────────── */
    registerBlockType('unicooper/benefits', {
        title:    'Benefícios',
        category: 'unicooper',
        icon:     'star-filled',
        attributes: {
            eyebrow:     { type: 'string',  default: 'Benefícios' },
            title:       { type: 'string',  default: 'Vantagens para cooperados' },
            description: { type: 'string',  default: '' },
            band:        { type: 'boolean', default: true },
        },
        edit: function (props) {
            var attr = props.attributes;
            var set  = props.setAttributes;
            return el(Fragment, null,
                el(InspectorControls, null,
                    headPanel(attr, set),
                    bandPanel(attr, set)
                ),
                ssrCanvas('unicooper/benefits', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       4. unicooper/agreements
    ────────────────────────────────────────── */
    registerBlockType('unicooper/agreements', {
        title:    'Convênios',
        category: 'unicooper',
        icon:     'networking',
        attributes: {
            mode:        { type: 'string',  default: 'completo' },
            eyebrow:     { type: 'string',  default: 'Convênios' },
            title:       { type: 'string',  default: '' },
            description: { type: 'string',  default: '' },
            ctaLabel:    { type: 'string',  default: 'Ver todos os convênios' },
            ctaUrl:      { type: 'string',  default: '' },
            band:        { type: 'boolean', default: false },
        },
        edit: function (props) {
            var attr = props.attributes;
            var set  = props.setAttributes;
            return el(Fragment, null,
                el(InspectorControls, null,
                    el(PanelBody, { title: 'Modo de exibição', initialOpen: true },
                        el(SelectControl, {
                            label: 'Modo',
                            value: attr.mode || 'completo',
                            options: [
                                { label: 'Completo (todos + filtros)', value: 'completo' },
                                { label: 'Resumido (3 destaques)',     value: 'resumido' },
                            ],
                            onChange: function (v) { set({ mode: v }); }
                        })
                    ),
                    headPanel(attr, set),
                    attr.mode === 'resumido' && el(PanelBody, { title: 'Link "Ver todos"', initialOpen: false },
                        el(TextControl, { label: 'Texto do botão', value: attr.ctaLabel || '', onChange: function (v) { set({ ctaLabel: v }); } }),
                        el(TextControl, { label: 'URL',            value: attr.ctaUrl   || '', onChange: function (v) { set({ ctaUrl: v }); } })
                    ),
                    bandPanel(attr, set)
                ),
                ssrCanvas('unicooper/agreements', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       5. unicooper/cards
    ────────────────────────────────────────── */
    registerBlockType('unicooper/cards', {
        title:    'Cards',
        category: 'unicooper',
        icon:     'grid-view',
        attributes: {
            eyebrow: { type: 'string',  default: '' },
            title:   { type: 'string',  default: '' },
            band:    { type: 'boolean', default: false },
            cards:   { type: 'array',   default: [], items: { type: 'object' } },
        },
        edit: function (props) {
            var attr  = props.attributes;
            var set   = props.setAttributes;
            var cards = attr.cards || [];

            function updateCard(index, key, value) {
                var updated = cards.map(function (card, i) {
                    if (i !== index) return card;
                    var c = {}; Object.keys(card).forEach(function (k) { c[k] = card[k]; }); c[key] = value; return c;
                });
                set({ cards: updated });
            }

            function addCard() {
                set({ cards: cards.concat([{ tag: '', title: '', description: '', ctaLabel: '', ctaUrl: '' }]) });
            }

            function removeCard(index) {
                set({ cards: cards.filter(function (_, i) { return i !== index; }) });
            }

            function moveCard(index, dir) {
                var next = index + dir;
                if (next < 0 || next >= cards.length) return;
                var reordered = cards.slice();
                var tmp = reordered[index]; reordered[index] = reordered[next]; reordered[next] = tmp;
                set({ cards: reordered });
            }

            var cardEls = cards.map(function (card, index) {
                return el('div', {
                    key: index,
                    style: { background: '#f6f7f7', border: '1px solid #ddd', borderRadius: 4, padding: '12px', marginBottom: '8px' }
                },
                    el('div', { style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '10px' } },
                        el('strong', { style: { fontSize: '13px' } }, 'Card ' + (index + 1) + (card.title ? ': ' + card.title : '')),
                        el('div', { style: { display: 'flex', gap: '4px' } },
                            el(Button, { isSmall: true, onClick: function () { moveCard(index, -1); }, disabled: index === 0,          title: 'Mover para cima'  }, '↑'),
                            el(Button, { isSmall: true, onClick: function () { moveCard(index,  1); }, disabled: index === cards.length - 1, title: 'Mover para baixo' }, '↓'),
                            el(Button, { isSmall: true, isDestructive: true, onClick: function () { removeCard(index); } }, 'Remover')
                        )
                    ),
                    el(TextControl,     { label: 'Tag',        value: card.tag         || '', onChange: function (v) { updateCard(index, 'tag',         v); } }),
                    el(TextControl,     { label: 'Título',     value: card.title       || '', onChange: function (v) { updateCard(index, 'title',       v); } }),
                    el(TextareaControl, { label: 'Descrição',  value: card.description || '', onChange: function (v) { updateCard(index, 'description', v); } }),
                    el(TextControl,     { label: 'Botão — texto', value: card.ctaLabel || '', onChange: function (v) { updateCard(index, 'ctaLabel',    v); } }),
                    el(TextControl,     { label: 'Botão — URL',   value: card.ctaUrl   || '', onChange: function (v) { updateCard(index, 'ctaUrl',      v); } })
                );
            });

            return el(Fragment, null,
                el(InspectorControls, null,
                    el(PanelBody, { title: 'Cabeçalho', initialOpen: false },
                        el(TextControl, { label: 'Eyebrow',        value: attr.eyebrow || '', onChange: function (v) { set({ eyebrow: v }); } }),
                        el(TextControl, { label: 'Título da seção', value: attr.title   || '', onChange: function (v) { set({ title: v });   } })
                    ),
                    el(PanelBody, { title: 'Cards (' + cards.length + ')', initialOpen: true },
                        cardEls,
                        el(Button, {
                            isPrimary: true,
                            onClick: addCard,
                            style: { width: '100%', justifyContent: 'center', marginTop: cards.length ? '4px' : '0' }
                        }, '+ Adicionar card')
                    ),
                    bandPanel(attr, set)
                ),
                ssrCanvas('unicooper/cards', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       6. unicooper/calendar
    ────────────────────────────────────────── */
    registerBlockType('unicooper/calendar', {
        title:    'Calendário de Repasses',
        category: 'unicooper',
        icon:     'calendar-alt',
        attributes: {
            eyebrow:     { type: 'string', default: 'Calendário' },
            title:       { type: 'string', default: 'Calendário de Repasses' },
            description: { type: 'string', default: '' },
        },
        edit: function (props) {
            var attr = props.attributes;
            var set  = props.setAttributes;
            return el(Fragment, null,
                el(InspectorControls, null,
                    headPanel(attr, set)
                ),
                ssrCanvas('unicooper/calendar', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       7. unicooper/directors
    ────────────────────────────────────────── */
    registerBlockType('unicooper/directors', {
        title:    'Diretoria',
        category: 'unicooper',
        icon:     'businessperson',
        attributes: {
            title: { type: 'string', default: 'Diretoria' },
            term:  { type: 'string', default: '' },
        },
        edit: function (props) {
            var attr = props.attributes;
            var set  = props.setAttributes;
            return el(Fragment, null,
                el(InspectorControls, null,
                    el(PanelBody, { title: 'Diretoria', initialOpen: true },
                        el(TextControl, { label: 'Título (h2)',       value: attr.title || '', onChange: function (v) { set({ title: v }); } }),
                        el(TextControl, { label: 'Mandato (eyebrow)', value: attr.term  || '', onChange: function (v) { set({ term:  v }); } })
                    )
                ),
                ssrCanvas('unicooper/directors', attr)
            );
        },
        save: function () { return null; }
    });

    /* ──────────────────────────────────────────
       8. unicooper/contact
    ────────────────────────────────────────── */
    registerBlockType('unicooper/contact', {
        title:    'Contato',
        category: 'unicooper',
        icon:     'email',
        attributes: {},
        edit: function () {
            return ssrCanvas('unicooper/contact', {});
        },
        save: function () { return null; }
    });

})();
