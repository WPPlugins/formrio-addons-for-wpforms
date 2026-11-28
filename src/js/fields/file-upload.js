$ = jQuery;

const FileUpload = {
    init: function () {
        $('.fawpf-file-upload-wrap').each(function () {
            const $wrap     = $(this);
            const $dropzone = $wrap.find('.fawpf-file-upload-dropzone');
            const $input    = $wrap.find('.fawpf-file-upload-input');
            const $list     = $wrap.find('.fawpf-file-upload-list');
            const $hidden   = $wrap.find('.fawpf-file-upload-hidden');

            const maxSize   = parseInt($wrap.data('max-size'), 10) || 10;
            const maxFiles  = parseInt($wrap.data('max-files'), 10) || 1;
            const extensions = ($wrap.data('extensions') || '').toString().toLowerCase().split(',').map(function (s) { return s.trim(); });

            // Track selected files via a DataTransfer object so we can
            // add/remove and assign back to the input before submit.
            let dt;
            try {
                dt = new DataTransfer();
            } catch (e) {
                // Fallback for browsers that don't support DataTransfer().
                dt = null;
            }

            // Click on dropzone triggers the file input.
            $dropzone.on('click', function () {
                $input.trigger('click');
            });

            // Keyboard accessibility.
            $dropzone.on('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $input.trigger('click');
                }
            });

            // Drag-and-drop events.
            $dropzone.on('dragover dragenter', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $dropzone.addClass('fawpf-file-upload-dragover');
            });

            $dropzone.on('dragleave drop', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $dropzone.removeClass('fawpf-file-upload-dragover');
            });

            $dropzone.on('drop', function (e) {
                const files = e.originalEvent.dataTransfer.files;
                if (files.length) {
                    handleFiles(files);
                }
            });

            // File input change.
            $input.on('change', function () {
                if (this.files.length) {
                    handleFiles(this.files);
                }
            });

            function handleFiles(files) {
                const currentCount = dt ? dt.files.length : 0;

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];

                    // Max files check.
                    if (dt && dt.files.length >= maxFiles) {
                        showError(
                            wp.i18n.sprintf(
                                wp.i18n.__('Maximum %d file(s) allowed.', 'formrio-addons-for-wpforms'),
                                maxFiles
                            )
                        );
                        break;
                    }

                    // Extension check.
                    const ext = file.name.split('.').pop().toLowerCase();
                    if (extensions.length && extensions[0] !== '' && extensions.indexOf(ext) === -1) {
                        showError(
                            wp.i18n.sprintf(
                                wp.i18n.__('File type ".%s" is not allowed.', 'formrio-addons-for-wpforms'),
                                ext
                            )
                        );
                        continue;
                    }

                    // Size check.
                    if (file.size > maxSize * 1024 * 1024) {
                        showError(
                            wp.i18n.sprintf(
                                wp.i18n.__('File "%s" exceeds the maximum size of %d MB.', 'formrio-addons-for-wpforms'),
                                file.name,
                                maxSize
                            )
                        );
                        continue;
                    }

                    if (dt) {
                        dt.items.add(file);
                    }

                    addFileRow(file, dt ? dt.files.length - 1 : i);
                }

                syncInput();
            }

            function addFileRow(file, index) {
                const sizeStr = formatFileSize(file.size);
                const $row = $('<div class="fawpf-file-upload-file" data-index="' + index + '">'
                    + '<span class="fawpf-file-upload-file-name">' + escapeHtml(file.name) + '</span>'
                    + '<span class="fawpf-file-upload-file-size">' + sizeStr + '</span>'
                    + '<button type="button" class="fawpf-file-upload-remove" aria-label="' + wp.i18n.__('Remove file', 'formrio-addons-for-wpforms') + '">&times;</button>'
                    + '</div>');

                $row.find('.fawpf-file-upload-remove').on('click', function () {
                    removeFile(index);
                });

                $list.append($row);
            }

            function removeFile(index) {
                if (dt) {
                    // Rebuild the DataTransfer without the removed file.
                    const newDt = new DataTransfer();
                    for (let i = 0; i < dt.files.length; i++) {
                        if (i !== index) {
                            newDt.items.add(dt.files[i]);
                        }
                    }
                    dt = newDt;
                }

                // Re-render the entire file list.
                $list.empty();
                if (dt) {
                    for (let i = 0; i < dt.files.length; i++) {
                        addFileRow(dt.files[i], i);
                    }
                }

                syncInput();
            }

            function syncInput() {
                if (dt) {
                    $input[0].files = dt.files;
                    // Update hidden field for required validation.
                    $hidden.val(dt.files.length > 0 ? '1' : '');
                }
            }

            function showError(msg) {
                const $err = $('<div class="fawpf-file-upload-error">' + escapeHtml(msg) + '</div>');
                $list.append($err);
                setTimeout(function () {
                    $err.fadeOut(300, function () { $err.remove(); });
                }, 4000);
            }

            function formatFileSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            }

            function escapeHtml(str) {
                const div = document.createElement('div');
                div.appendChild(document.createTextNode(str));
                return div.innerHTML;
            }
        });
    },
};

export default FileUpload;
