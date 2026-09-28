export function getMimeType(mime, returnGroup = false) {

    const mimes = {

        text: {
            'application/vnd.oasis.opendocument.text': 'Text',
            'text/plain': 'Text',
        },

        file: {
            'text/html': 'HTML',
            'text/php': 'PHP',
            'x-httpd-php': 'PHP',
            'text/css': 'CSS',
            'text/js': 'JavaScript',
            'application/javascript': 'JavaScript',
            'application/json': 'JSON',
            'application/xml': 'XML',
            'application/x-shockwave-flash': 'SWF',
            'video/x-flv': 'FLV',
            'application/vnd.google-apps.file': 'File',
        },

        // images
        image: {
            'application/vnd.google-apps.photo': 'Photo',
            'image/png': 'PNG',
            'image/jpeg': 'JPEG',
            'image/jpg': 'JPG',
            'image/gif': 'GIF',
            'image/bmp': 'BMP',
            'image/vnd.microsoft.icon': 'ICO',
            'image/tiff': 'TIFF',
            'image/tif': 'TIF',
            'image/svg+xml': 'SVG',
        },

        // archives
        zip: {
            'application/zip': 'ZIP',
            'application/x-rar-compressed': 'RAR',
            'application/x-msdownload': 'EXE',
            'application/vnd.ms-cab-compressed': 'CAB',
        },

        // audio/video
        audio: {
            'audio/mpeg': 'MP3',
            'video/quicktime': 'QT',
            'application/vnd.google-apps.audio': 'Audio',
            'audio/x-m4a': 'Audio',
        },

        video: {
            'application/vnd.google-apps.video': 'Video',
            'video/x-flv': 'Video',
            'video/mp4': 'Video',
            'video/webm': 'Video',
            'video/ogg': 'Video',
            'application/x-mpegURL': 'Video',
            'video/MP2T': 'Video',
            'video/3gpp': 'Video',
            'video/quicktime': 'Video',
            'video/x-msvideo': 'Video',
            'video/x-ms-wmv': 'Video',
        },

        // adobe
        pdf: {
            'application/pdf': 'PDF',
        },

        // ms office
        word: {
            'application/msword': 'MS Word',
        },

        doc: {
            'application/vnd.google-apps.document': 'Google Docs',
        },

        excel: {
            'application/vnd.ms-excel': 'Excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': 'Excel',
        },

        presentation: {
            'application/vnd.google-apps.presentation': 'Slide',
            'application/vnd.oasis.opendocument.presentation': 'Presentation'
        },

        powerpoint: {
            'application/vnd.ms-powerpoint': 'Powerpoint',
        },

        form: {
            'application/vnd.google-apps.form': 'Form',
        },

        folder: {
            'application/vnd.google-apps.folder': 'Folder',
        },

        drawing: {
            'application/vnd.google-apps.drawing': 'Drawing',
        },

        script: {
            'application/vnd.google-apps.script': 'Script',
        },

        sites: {
            'application/vnd.google-apps.sites': 'Sites',
        },

        spreadsheet: {
            'application/vnd.google-apps.spreadsheet': 'Spreadsheet',
            'application/vnd.oasis.opendocument.spreadsheet': 'Spreadsheet',
        }
    }

    let fileType = 'File';
    let groupType = 'file';

    Object.keys(mimes).map(group => {

        if (returnGroup && mimes[group][mime]) {
            groupType = group;
        } else {
            if (mimes[group][mime]) {
                fileType = mimes[group][mime];
            }
        }

    })

    return returnGroup ? groupType : fileType;

}

export function getTypeIcon(file) {
    const {type,} = file;

    let group = getMimeType(type, true);
    group = group ? group : 'file';

    let icon = `${fawpf.pluginUrl}/assets/images/file-types/${group}.png`;

    if (type?.startsWith('image/')) {
        icon = URL.createObjectURL(file.getNative());
    }

    return icon;
}

export function showNotification($text, $type = 'success') {
    Swal.fire({
        title: false,
        text: $text,
        icon: $type,
        toast: true,
        timer: 1500,
        timerProgressBar: true,
        showConfirmButton: false,
        position: 'top-end',
        customClass: {container: 'fawpf-swal fawpf-notification'},
    });
}

export function useMounted() {
    const [isMounted, setIsMounted] = React.useState(false)

    React.useEffect(() => {
        setIsMounted(true)
    }, [])

    return isMounted
}

export function openAddAccountWindow(width = '970', height = '850') {
    // Calculate the position of the new window
    const screenLeft = window.screenLeft || window.screenX;
    const screenTop = window.screenTop || window.screenY;
    const screenWidth = window.innerWidth || document.documentElement.clientWidth || screen.width;
    const screenHeight = window.innerHeight || document.documentElement.clientHeight || screen.height;

    const left = screenLeft + (screenWidth / 2) - (width / 2);
    const top = screenTop + (screenHeight / 2) - (height / 2);

    // Open the new window
    const newWindow = window.open(fawpf.googleAuthUrl, 'newwindow', `width=${width},height=${height},left=${left},top=${top}`);

    // Bring the new window to the front
    if (newWindow.focus) {
        newWindow.focus();
    }
}

export function scanFormTags(form, filterType = null) {
    // Match all tags in the form
    const tagRegex = /\[(.+?)\]/g;
    const matches = form.match(tagRegex);

    const tags = [];

    if (matches) {
        matches.forEach((match) => {
            // Extract tag string
            const tagString = match.slice(1, -1); // Remove the square brackets
            const parts = tagString.split(/\s+/);
            let type = parts.shift();

            // Remove any trailing asterisk (*) from type
            type = type.replace(/\*$/, '');

            //skip submit
            if (type === 'submit') {
                return;
            }

            // Skip closing tags
            if (type.startsWith('/')) {
                return;
            }

            // Apply type filter if specified
            if (filterType && type !== filterType) {
                return;
            }

            let name = null;
            const attributes = {};

            // Process each part of the tag
            parts.forEach((part) => {
                const attrMatch = part.match(/^(.+?)="(.+?)"$/);
                if (attrMatch) {
                    attributes[attrMatch[1]] = attrMatch[2];
                } else if (part.includes(':')) {
                    const [key, value] = part.split(':', 2);
                    attributes[key] = value;
                } else {
                    if (!name) {
                        name = part;
                    }
                }
            });

            // Add the parsed tag to the tags array
            tags.push({
                type: type,
                name: name,
                attributes: attributes,
            });
        });
    }

    return tags;
}

export function buildStyle(data, formElement = '.fawpf-form-styler') {

    const {
        stylePreset = 'default',
        customizeStylePreset,
        containerBgColor = '',
        containerPadding = {},
        containerMargin = {},
        containerBorder = {},
        containerBoxShadow = {},
        labelTextColor = '#000',
        labelTypography = {},
        inputTextColor = '#000',
        inputBgColor = '',
        inputTypography = {},
        inputPadding = {},
        inputMargin = {},
        inputBorder = {},
        inputBoxShadow = {},
        placeholderTextColor = '#000',
        placeholderTypography = {},
        submitTextColor = '#000',
        submitBgColor = '',
        submitTypography = {},
        submitPadding = {},
        submitMargin = {},
        submitBorder = {},
        submitBoxShadow = {},
        customCss = '',
    } = data || {};

    const formId = document.querySelector(formElement)?.dataset?.form_id;

    if ('custom' !== stylePreset && !customizeStylePreset) {

        //if not custom style, remove all styles
        const styleSheet = document.getElementById(`fawpf-form-styler-${formId}`);
        if (styleSheet) {
            styleSheet.innerText = '';
        }

        return;
    }

    const convertToCSS = (values) => {
        const addPxIfNeeded = (value) => {
            return value ? (value.includes('px') ? value : `${value}px`) : '';
        };

        return `
        ${addPxIfNeeded(values?.top || '')} 
        ${addPxIfNeeded(values?.right || '')} 
        ${addPxIfNeeded(values?.bottom || '')} 
        ${addPxIfNeeded(values?.left || '')}
    `;
    };

    const convertBorderToCSS = (border) => {
        return `
            ${!!border.width && !isEmptyObject(border.width) ? `border-width: ${convertToCSS(border.width)};` : ''}
            ${!!border.type ? `border-style: ${border.type};` : (!!border.color || !isEmptyObject(border?.width) ? `border-style: solid;` : '')}
            ${!!border.color ? `border-color: ${border.color};` : (!isEmptyObject(border?.width) ? `border-color: #ddd;` : '')}
            ${!!border.radius && !isEmptyObject(border.radius) ? `border-radius: ${convertToCSS(border.radius)};` : ''}            
        `;
    };

    const convertBoxShadowToCSS = (boxShadow) => {
        return `box-shadow: ${boxShadow?.position || ''} ${boxShadow?.horizontal || '0'} ${boxShadow?.vertical || '0'} ${boxShadow?.blur || '0'} ${boxShadow?.spread || '0'} ${boxShadow?.color || '#000'}`;
    };

    const convertTypographyToCSS = (typography) => {
        return (
            `
            ${typography?.fontFamily ? `font-family: ${typography.fontFamily};` : ''}
            ${typography?.fontSize ? `font-size: ${typography.fontSize}px;` : ''}
            ${typography?.fontWeight ? `font-weight: ${typography.fontWeight};` : ''}
            ${typography?.fontStyle ? `font-style: ${typography.fontStyle};` : ''}
            ${typography?.lineHeight ? `line-height: ${typography.lineHeight};` : ''}
            ${typography?.letterSpacing ? `letter-spacing: ${typography.letterSpacing}px;` : ''}
            ${typography?.textTransform ? `text-transform: ${typography.textTransform};` : ''}
         `
        );
    }

    let styles = `
        ${formElement} {
            ${!!containerBgColor ? `background-color: ${containerBgColor};` : ''}
            ${!!containerPadding && !isEmptyObject(containerPadding) ? `padding: ${convertToCSS(containerPadding)} !important;` : ''}
            ${!!containerMargin && !isEmptyObject(containerMargin) ? `margin: ${convertToCSS(containerMargin)};` : ''}
            ${!!containerBorder && !isEmptyObject(containerBorder) ? convertBorderToCSS(containerBorder) : ''}
            ${!!containerBoxShadow && !isEmptyObject(containerBoxShadow) ? convertBoxShadowToCSS(containerBoxShadow) : ''}
        }
        
        ${formElement} label {
            ${!!labelTextColor ? `color: ${labelTextColor};` : ''}
            ${!!labelTypography && !isEmptyObject(labelTypography) ? convertTypographyToCSS(labelTypography) : ''}
        }
        
        ${formElement} input[type="text"],
        ${formElement} input[type="email"],
        ${formElement} input[type="tel"],
        ${formElement} textarea,
        ${formElement} select {
            ${!!inputTextColor ? `color: ${inputTextColor};` : ''}
            ${!!inputBgColor ? `background-color: ${inputBgColor};` : ''}
            ${!!inputTypography && !isEmptyObject(inputTypography) ? convertTypographyToCSS(inputTypography) : ''}
            ${!!inputPadding && !isEmptyObject(inputPadding) && `padding: ${convertToCSS(inputPadding)};`}
            ${!!inputMargin && !isEmptyObject(inputMargin) && `margin: ${convertToCSS(inputMargin)};`}
            ${!!inputBorder && !isEmptyObject(inputBorder) ? convertBorderToCSS(inputBorder) : ''}
            ${!!inputBoxShadow && !isEmptyObject(inputBoxShadow) ? convertBoxShadowToCSS(inputBoxShadow) : ''}
        }
        ${formElement} input::placeholder,
        ${formElement} textarea::placeholder {
            ${!!placeholderTextColor ? `color: ${placeholderTextColor};` : ''},
            ${!!placeholderTypography && !isEmptyObject(placeholderTypography) ? convertTypographyToCSS(placeholderTypography) : ''}
        }
        ${formElement} input[type="submit"] {
            ${!!submitTextColor ? `color: ${submitTextColor};` : ''},
            ${!!submitBgColor ? `background-color: ${submitBgColor};` : ''},
            ${!!submitTypography && !isEmptyObject(submitTypography) ? convertTypographyToCSS(submitTypography) : ''}
            ${!!submitPadding && !isEmptyObject(submitPadding) ? `padding: ${convertToCSS(submitPadding)};` : ''}
            ${!!submitMargin && !isEmptyObject(submitMargin) ? `margin: ${convertToCSS(submitMargin)};` : ''}
            ${!!submitBorder && !isEmptyObject(submitBorder) ? convertBorderToCSS(submitBorder) : ''}
            ${!!submitBoxShadow && !isEmptyObject(submitBoxShadow) ? convertBoxShadowToCSS(submitBoxShadow) : ''}
        }
        
        ${customCss}
    `;

    let styleSheet = document.getElementById(`fawpf-form-styler-${formId}`);
    if (!styleSheet) {
        styleSheet = document.createElement("style");
        styleSheet.type = "text/css";
        styleSheet.id = `fawpf-form-styler-${formId}`;
        document.head.appendChild(styleSheet);
    }

    styleSheet.innerText = styles;
}

/**
 * Typing Text
 * @param {string} data
 * @param {number} iteration
 * @returns
 */
export function typingText(data, iteration = 0) {
    // Check if data is defined and is a string or an array
    if (!data || (typeof data !== 'string' && !Array.isArray(data))) {
        return;
    }

    // Remove new line characters from the data
    data = data.replace(/\r/g, '');

    // Exit if all characters have been typed
    if (iteration >= data.length) {
        return;
    }

    setTimeout(() => {
        const textarea = $('.ai-code-block-content');
        textarea.val(textarea.val() + data[iteration++]);

        // Scroll to the bottom of the textarea
        textarea.scrollTop(textarea[0].scrollHeight);

        // Call the function recursively
        typingText(data, iteration);
    }, 5);
}

export function isEmptyObject(obj) {
    return typeof obj === 'object' && Object.values(obj).every((val) => !val);
}

export function formatDate(date, includeTime = false) {
    date = new Date(date);
    const year = date.getFullYear();
    const month = ('0' + (date.getMonth() + 1)).slice(-2); // Add 1 because getMonth() starts at 0
    const day = ('0' + date.getDate()).slice(-2);

    if (includeTime) {
        const hour24 = date.getHours();
        const amPm = hour24 < 12 ? 'AM' : 'PM';
        const hour12 = hour24 === 0 ? 12 : (hour24 > 12 ? hour24 - 12 : hour24); // Convert to 12-hour format
        const minutes = ('0' + date.getMinutes()).slice(-2);
        return `${year}-${month}-${day} ${('0' + hour12).slice(-2)}:${minutes} ${amPm}`;
    } else {
        return `${year}-${month}-${day}`;
    }
}

export function formatDateForSQL(dateStr) {
    const date = new Date(dateStr);
    const year = date.getFullYear();
    const month = ('0' + (date.getMonth() + 1)).slice(-2); // Months are 0-based in JavaScript
    const day = ('0' + date.getDate()).slice(-2);
    return `${year}-${month}-${day}`;
}