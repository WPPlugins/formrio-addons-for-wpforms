export default function FormSelector({ forms, activeFormId, onSelect, isLoading }) {

    const activeForm = forms.find(form => form.id === activeFormId);

    return (
        <div className="fawpf-entries-formbar">

            <label className="formbar-label" htmlFor="fawpf-entries-form-select">
                {wp.i18n.__('Select form', 'formrio-addons-for-wpforms')}
            </label>

            <div className="formbar-select-wrap">
                <select
                    id="fawpf-entries-form-select"
                    className="formbar-select"
                    value={activeFormId || ''}
                    disabled={isLoading}
                    onChange={e => onSelect(Number(e.target.value))}
                >
                    <option value="">{wp.i18n.__('Select form', 'formrio-addons-for-wpforms')}</option>

                    {forms.map(({ id, title, total }) => (
                        <option value={id} key={id}>
                            {(title || wp.i18n.__('(no title)', 'formrio-addons-for-wpforms')) + ' ( ' + total + ' )'}
                        </option>
                    ))}
                </select>

                <i className="dashicons dashicons-arrow-down-alt2 formbar-select-arrow"></i>
            </div>

            {!!activeForm && !!activeForm.unread &&
                <span className="formbar-unread">
                    {wp.i18n.sprintf(wp.i18n.__('%d unread', 'formrio-addons-for-wpforms'), activeForm.unread)}
                </span>
            }

        </div>
    );
}
