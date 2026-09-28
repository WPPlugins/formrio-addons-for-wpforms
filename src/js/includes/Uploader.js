export default function Uploader({ media, onChange }) {

    const openUploader = (e) => {
        e.preventDefault();


        // Create the media frame.
        const fileFrame = wp.media.frames.fileFrame = wp.media({
            title: wp.i18n.__('Insert image', 'formrio-addons-for-wpforms'),
            library: {
                type: 'image'
            },
            button: {
                text: wp.i18n.__('Insert', 'formrio-addons-for-wpforms'),
            },
            multiple: false
        });

        console.log(fileFrame);

        fileFrame.on('select', () => {
            const attachment = fileFrame.state().get('selection').first().toJSON();

            onChange(attachment.url);
        });

        // Finally, open the modal
        fileFrame.open();
    }

    const deleteMedia = (e) => {
        e.preventDefault();

        onChange('')
    }

    return (
        <div className={`fawpf-upload-wrap thumbnail-uploader-wrap`}>
            {media && <img src={media} className="thumbnail-preview" />}

            <div className="input-wrap">
                <input type="text"
                    id="thumbnail"
                    name="thumbnail"
                    placeholder={wp.i18n.__('Enter image url or select image', 'formrio-addons-for-wpforms')}
                    value={media}
                    onChange={e => onChange(e.target.value)}
                />

                {media &&
                    <button type={'button'} className="button remove-file-btn" onClick={deleteMedia}>
                        <i className="dashicons dashicons-trash"> </i>
                    </button>
                }
            </div>

            <button type={'button'} className="button select-file-btn" onClick={openUploader}>
                <i className="dashicons dashicons-cloud-upload"> </i>
            </button>
        </div>
    )

}