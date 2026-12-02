'use strict'

jQuery(document).ready(function ($) {

    $('.wpie-tabs').on('click', '.wpie-tab-label', function () {
        $('.wpie-tabs .wpie-tab-label').removeClass('selected');
        $(this).addClass('selected');
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('notice')) {
        const notice = $('.wpie-notice');
        $(notice).addClass('is-active');
        setTimeout(function () {
            $(notice).removeClass('is-active');
        }, 5000);
    }

    $('.wpie-settings__main').on('click', '.wpie-tab__link', function () {
        const parent = $(this).closest('.wpie-tabs-wrapper');
        const links = $(parent).find('.wpie-tab__link');
        const settings = $(parent).find('.wpie-tab-settings');
        const index = $(links).index(this);

        $(links).removeClass('is-active');
        $(this).addClass('is-active');
        $(settings).removeClass('is-active');
        $(settings).eq(index).addClass('is-active');
    });

    // Copy with a fallback: navigator.clipboard is not available on sites without HTTPS.
    function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.cssText = 'position:fixed;top:0;left:0;opacity:0;';
        document.body.appendChild(textarea);
        textarea.select();
        const copied = document.execCommand('copy');
        textarea.remove();
        return copied ? Promise.resolve() : Promise.reject(new Error('copy'));
    }

    $(document).on('click', '[data-wpie-copy]', function () {
        const button = this;
        button.dataset.label = button.dataset.label || button.textContent;
        copyText(button.dataset.wpieCopy).then(() => {
            button.textContent = button.dataset.copied || 'Copied';
            clearTimeout(button.wpieCopyTimer);
            button.wpieCopyTimer = setTimeout(() => {
                button.textContent = button.dataset.label;
            }, 1500);
        }).catch(() => {});
    });

    $('.can-copy').on('click', function () {
        const parent = $(this).parent();
        const input = $(parent).find('input');
        const originalTooltip = $(this).attr("data-tooltip");
        const currentElement = $(this);

        copyText(input.val()).then(() => {
            currentElement.attr("data-tooltip", "Copied");
            setTimeout(function () {
                currentElement.attr("data-tooltip", originalTooltip);
            }, 1000);
        });
    });

    /*
     * Settings form -> {title, status, ..., param: {...}}. Used for saving and for the live preview.
     */
    window.wpieCollectSettings = function (form) {
        const formData = new FormData(form);
        let jsonObject = {param: {}};

        formData.forEach((value, key) => {

            if (!key.includes('param')) {
                jsonObject[key] = value;
                return;
            }
            let newKey = key.replace("param", "");
            let keys = newKey.match(/[^\[\]]+/g);
            let count = keys.length;

            if (count === 1) {
                if (!newKey.includes('[]')) {
                    jsonObject.param[`${keys[0]}`] = value;
                } else {
                    if (!jsonObject.param.hasOwnProperty(`${keys[0]}`)) {
                        jsonObject.param[`${keys[0]}`] = {};
                    }
                    const nextKey = Object.keys(jsonObject.param[`${keys[0]}`]).length;
                    jsonObject.param[`${keys[0]}`][nextKey] = value;
                }
            }

            if (count === 2) {
                if (!newKey.includes('[]')) {
                    if (!jsonObject.param.hasOwnProperty(`${keys[0]}`)) {
                        jsonObject.param[`${keys[0]}`] = {};
                    }
                    jsonObject.param[`${keys[0]}`][`${keys[1]}`] = value;
                } else {
                    if (!jsonObject.param.hasOwnProperty(`${keys[0]}`)) {
                        jsonObject.param[`${keys[0]}`] = {};
                    }
                    if (!jsonObject.param[`${keys[0]}`].hasOwnProperty(`${keys[1]}`)) {
                        jsonObject.param[`${keys[0]}`][`${keys[1]}`] = {};
                    }
                    const nextKey = Object.keys(jsonObject.param[`${keys[0]}`][`${keys[1]}`]).length;
                    jsonObject.param[`${keys[0]}`][`${keys[1]}`][nextKey] = value;
                }
            }
        });
        return jsonObject;
    };

    // A field switched off by the checkbox in its title is inactive: not reachable with the keyboard either.
    function syncToggleField(checkbox) {
        const box = checkbox.closest('.wpie-field');
        if (!box) {
            return;
        }
        box.querySelectorAll('.wpie-field__label input, .wpie-field__label select, .wpie-field__label textarea, .wp-picker-container button')
            .forEach((control) => {
                if (checkbox.checked) {
                    control.removeAttribute('tabindex');
                    control.removeAttribute('aria-disabled');
                } else {
                    control.setAttribute('tabindex', '-1');
                    control.setAttribute('aria-disabled', 'true');
                }
            });
    }

    document.querySelectorAll('.has-checked .wpie-field__title-label input[type="checkbox"]').forEach(syncToggleField);
    $(document).on('change', '.has-checked .wpie-field__title-label input[type="checkbox"]', function () {
        syncToggleField(this);
    });

    // Post options
    const form = document.getElementById('wpie-settings');
    const i18n = Object.assign({
        saveError: 'The changes were not saved. Please try again.',
        sessionExpired: 'Your session has expired. Copy your changes, reload the page and save again.',
        networkError: 'The changes were not saved: no connection to the server.',
    }, window.wowp_ajax_object?.i18n || {});
    // The settings as saved: unsaved changes are found by comparing the form with them.
    let savedSettings = null;
    let editorTyped = false;
    const FULL_EDITORS = 'textarea[id^="wpie-fulleditor-"]';

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            getTinymceContent();

            const jsonObject = window.wpieCollectSettings(form);

            const submit = document.getElementById('submit_settings');
            submit.setAttribute('disabled', 'disabled');

            const spinner = document.querySelector('.wpie-action__btn .spinner');
            spinner.classList.add('is-active');

            fetch(wowp_ajax_object.url + '?action=' + wowp_ajax_object.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    security: wowp_ajax_object.security,
                    info: jsonObject,
                }),

            })
                .then(response => response.json().catch(() => ({success: false})))
                .then(data => {

                    if (!data.success) {
                        const message = data?.data?.message === 'Invalid nonce' ? i18n.sessionExpired : i18n.saveError;
                        showSaveError(message);
                        return;
                    }

                    if (data.success) {

                        if (typeof tinymce !== 'undefined') {
                            tinymce.editors?.forEach((editor) => editor.setDirty(false));
                        }
                        document.querySelector('.wpie-notice-error')?.classList.remove('is-active');
                        const url = new URL(window.location);
                        const params = url.searchParams;

                        if (params.get('action') === 'new') {
                            params.set('action', 'update');
                            params.set('id', data.data.id);
                            $('#tool_id').val(data.data.id);
                            const newUrl = `${window.location.pathname}?${params.toString()}`;
                            history.pushState(null, '', newUrl);
                        }
                        rememberSettings();

                        const notice = $('.wpie-notice').not('.wpie-notice-error');
                        $(notice).addClass('is-active');

                        setTimeout(function () {
                            $(notice).removeClass('is-active');
                        }, 2000);


                    }
                })
                .catch(() => showSaveError(i18n.networkError))
                .finally(() => {
                    // The button is never left disabled, also when saving failed.
                    submit.removeAttribute('disabled');
                    spinner.classList.remove('is-active');
                });

        });

        // Unsaved changes: warn before leaving the page. The settings are remembered after all scripts
        // of the page have set up their fields (the icon picker changes its fields when it starts).
        if (document.readyState === 'complete') {
            setTimeout(rememberSettings, 0);
        } else {
            window.addEventListener('load', () => setTimeout(rememberSettings, 0));
        }
        // Typing in the 'Text' mode of a text editor ('input' comes from the keyboard only).
        form.addEventListener('input', (e) => {
            if (e.target.matches?.(FULL_EDITORS)) {
                editorTyped = true;
            }
        });

        // Leaving on purpose (e.g. the menu is deleted): no warning.
        let leaving = false;
        $(document).on('wpie:leave', () => {
            leaving = true;
        });

        window.addEventListener('beforeunload', (e) => {
            const editorDirty = typeof tinymce !== 'undefined' && tinymce.editors?.some((editor) => editor.isDirty());
            if (!leaving && (hasChanges() || editorDirty)) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // Ctrl+S / Cmd+S saves the menu.
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && !e.altKey && e.key.toLowerCase() === 's') {
                e.preventDefault();
                const submit = document.getElementById('submit_settings');
                if (submit && !submit.disabled) {
                    form.requestSubmit ? form.requestSubmit(submit) : submit.click();
                }
            }
        });
    }

    function rememberSettings() {
        savedSettings = formState();
        editorTyped = false;
    }

    function hasChanges() {
        return savedSettings !== null && (editorTyped || formState() !== savedSettings);
    }

    // The text editors are left out: TinyMCE rewrites their HTML (their changes: editor.isDirty() and editorTyped).
    function formState() {
        const data = new FormData(form);
        form.querySelectorAll(FULL_EDITORS).forEach((field) => {
            if (field.name) {
                data.delete(field.name);
            }
        });
        return JSON.stringify([...data.entries()].filter((entry) => typeof entry[1] === 'string'));
    }

    function showSaveError(message) {
        let notice = document.querySelector('.wpie-notice-error');
        if (!notice) {
            notice = document.createElement('div');
            notice.className = 'wpie-notice wpie-notice-error notice notice-error';
            notice.setAttribute('role', 'alert');
            document.body.appendChild(notice);
        }
        notice.textContent = message;
        notice.classList.add('is-active');
        clearTimeout(showSaveError.timer);
        showSaveError.timer = setTimeout(() => notice.classList.remove('is-active'), 8000);
    }

    window.wpieSyncEditors = getTinymceContent;

    function getTinymceContent() {
        $('[id^="wp-wpie-fulleditor-"]').each(function () {
            let editorWrapper = $(this);
            if (editorWrapper.hasClass('tmce-active')) {
                let editorId = editorWrapper.attr('id').replace(/^wp-/, '').replace(/-wrap$/, '');
                let content = tinyMCE.get(editorId)?.getContent();
                if (content !== undefined) {
                    $('#' + editorId).val(content);
                }
            }
        });
    }

    // Templates ('Use template') are handled in 8.templates.js.

});