const IMAGE_EXTENSIONS = ['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'bmp'];

// Recognized non-image file types — only these get the "Download File"
// treatment. A URL with no extension (or one we don't recognize, e.g. a
// plain Website URL field) renders as an ordinary link instead.
const FILE_EXTENSIONS = [
    'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'csv', 'txt', 'rtf',
    'zip', 'rar', '7z',
    'mp3', 'wav', 'ogg', 'm4a',
    'mp4', 'mov', 'avi', 'webm', 'mkv',
];

function getExtension(url) {
    try {
        const path = new URL(url).pathname;
        return path.split('.').pop().toLowerCase();
    } catch (e) {
        return '';
    }
}

function isUrl(value) {
    return 'string' === typeof value && /^https?:\/\//i.test(value);
}

function FieldValue({ type, value }) {

    if (Array.isArray(value)) {
        if (!value.length) {
            return <span className="value-empty">—</span>;
        }

        return (
            <div className="value-chips">
                {value.map((item, index) => (
                    <span className="value-chip" key={index}>{item}</span>
                ))}
            </div>
        );
    }

    if (isUrl(value)) {
        const ext = getExtension(value);

        if (IMAGE_EXTENSIONS.includes(ext)) {
            return (
                <a href={value} target="_blank" rel="noreferrer" className="value-image-link">
                    <img src={value} alt="" className="value-image-preview" />
                </a>
            );
        }

        if (FILE_EXTENSIONS.includes(ext)) {
            return (
                <a href={value} target="_blank" rel="noreferrer" className="value-file-link">
                    <i className="dashicons dashicons-media-default"></i>
                    {wp.i18n.__('Download File', 'formrio-addons-for-wpforms')}
                </a>
            );
        }

        // No recognized file extension (or none at all) — a plain URL, e.g.
        // a Website URL field. Link out to it instead of misrepresenting it
        // as a downloadable file.
        return (
            <a href={value} target="_blank" rel="noreferrer" className="value-link">
                <i className="dashicons dashicons-admin-links"></i>
                {value}
            </a>
        );
    }

    if ('' === value || null === value || undefined === value) {
        return <span className="value-empty">—</span>;
    }

    return <span className="value-text">{String(value)}</span>;
}

const { Spinner } = wp.components;

export default function EntryDetail({ isOpen, isLoading, entry, fields, onClose, onDelete }) {

    if (!isOpen) {
        return null;
    }

    return (
        <div className="fawpf-entry-detail-overlay" onClick={onClose}>
            <div className="fawpf-entry-detail" onClick={e => e.stopPropagation()}>

                <div className="detail-header">
                    <div>
                        <h3>{wp.i18n.__('Entry Details', 'formrio-addons-for-wpforms')}</h3>
                        {!isLoading && entry &&
                            <p className="detail-date">{entry.created_at}</p>
                        }
                    </div>

                    <button type="button" className="detail-close" onClick={onClose}>
                        <i className="dashicons dashicons-no-alt"></i>
                    </button>
                </div>

                {isLoading || !entry ?
                    <div className="detail-loading">
                        <Spinner />
                    </div>
                    :
                    <>
                        <div className="detail-body">
                            {fields.map(field => (
                                <div className="detail-field" key={field.id}>
                                    <div className="detail-field-label">{field.label}</div>
                                    <div className="detail-field-value">
                                        <FieldValue
                                            type={field.type}
                                            value={entry.form_data && entry.form_data[field.id] ? entry.form_data[field.id].value : ''}
                                        />
                                    </div>
                                </div>
                            ))}

                            {!fields.length &&
                                <p className="detail-empty">{wp.i18n.__('No field data available for this entry.', 'formrio-addons-for-wpforms')}</p>
                            }
                        </div>

                        <div className="detail-footer">
                            <button type="button" className="components-button is-danger" onClick={() => onDelete(entry.id)}>
                                <i className="dashicons dashicons-trash"></i>
                                {wp.i18n.__('Delete Entry', 'formrio-addons-for-wpforms')}
                            </button>
                        </div>
                    </>
                }

            </div>
        </div>
    );
}
