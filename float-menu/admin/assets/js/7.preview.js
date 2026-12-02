'use strict';

/*
 * Live preview of the menu in the editor.
 * The menu is rendered on the server from the current (unsaved) settings and shown in an iframe
 * with the front-end styles and script, on a sample page.
 */
jQuery(document).ready(function ($) {

    const ajax = window.wowp_ajax_object;
    const config = ajax?.preview;
    const form = document.getElementById('wpie-settings');
    const wrapper = document.querySelector('.wpie-settings__wrapper');
    const sidebar = document.querySelector('.wpie-settings__sidebar');
    const title = document.querySelector('.wpie-settings__sidebar .wpie-sidebar .wpie-title');

    if (!config || !form || !wrapper || !sidebar || !title || typeof window.wpieCollectSettings !== 'function') {
        return;
    }

    const i18n = config.i18n || {};
    const STORAGE_KEY = 'wpieFloatMenuPreview';
    const DELAY = 400;
    const DEVICES = {
        desktop: {width: 1280, height: 800},
        mobile: {width: 375, height: 667},
    };

    const state = Object.assign({open: false, device: 'desktop'}, readState());
    let timer = null;
    let controller = null;
    let requestId = 0;
    let active = 0;
    let rendered = false;

    // Toggle in the 'Publish' box.
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'button button-small wpie-preview-toggle';
    toggle.setAttribute('aria-controls', 'wpie-preview');
    title.appendChild(toggle);

    // Panel.
    const panel = document.createElement('section');
    panel.id = 'wpie-preview';
    panel.className = 'wpie-preview';
    panel.setAttribute('aria-label', i18n.title || 'Live Preview');
    panel.innerHTML = `
        <div class="wpie-preview__bar">
            <span class="wpie-preview__title"></span>
            <div class="wpie-preview__devices" role="group">
                <button type="button" data-device="desktop"><span class="dashicons dashicons-desktop" aria-hidden="true"></span></button>
                <button type="button" data-device="mobile"><span class="dashicons dashicons-smartphone" aria-hidden="true"></span></button>
            </div>
            <button type="button" class="wpie-preview__refresh"><span class="dashicons dashicons-update" aria-hidden="true"></span></button>
        </div>
        <div class="wpie-preview__stage"></div>
        <p class="wpie-preview__status" aria-live="polite"></p>`;
    sidebar.appendChild(panel);

    panel.querySelector('.wpie-preview__title').textContent = i18n.title || 'Live Preview';
    panel.querySelectorAll('[data-device]').forEach((button) => {
        const label = i18n[button.dataset.device] || button.dataset.device;
        button.setAttribute('aria-label', label);
        button.title = label;
    });
    const refresh = panel.querySelector('.wpie-preview__refresh');
    refresh.setAttribute('aria-label', i18n.refresh || 'Refresh');
    refresh.title = i18n.refresh || 'Refresh';

    const stage = panel.querySelector('.wpie-preview__stage');
    const status = panel.querySelector('.wpie-preview__status');

    // Two frames: the next render loads in the hidden one, so the preview does not blink.
    const frames = [createFrame(), createFrame()];
    frames.forEach((frame) => stage.appendChild(frame));

    toggle.addEventListener('click', () => setOpen(!state.open));
    refresh.addEventListener('click', () => update());
    panel.querySelector('.wpie-preview__devices').addEventListener('click', (e) => {
        const button = e.target.closest('[data-device]');
        if (button) {
            setDevice(button.dataset.device);
        }
    });

    // Changes in the form update the preview.
    // jQuery handlers also receive changes made with .trigger('change') (icon picker, selects).
    $(form).on('input change', schedule);
    $(document).on('wpie:change', schedule);
    watchEditors();

    if (window.ResizeObserver) {
        new ResizeObserver(layout).observe(stage);
    }
    window.addEventListener('resize', () => {
        fitHeight();
        layout();
        // The panel is shown again on a wider window: render the menu if nothing was rendered yet.
        if (!rendered && isVisible()) {
            update();
        }
    });
    window.addEventListener('scroll', fitHeight, {passive: true});

    setDevice(state.device, false);
    setOpen(state.open);

    function setOpen(open) {
        state.open = open;
        saveState();
        wrapper.classList.toggle('has-preview', open);
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.innerHTML = '<span class="dashicons dashicons-visibility" aria-hidden="true"></span>';
        toggle.append(open ? (i18n.hide || 'Hide preview') : (i18n.show || 'Preview'));
        fitHeight();
        if (open) {
            layout();
            update();
        }
    }

    // The preview column fits the visible part of the window, also before it sticks to the top.
    function fitHeight() {
        if (!state.open) {
            sidebar.style.removeProperty('--wpie-preview-height');
            return;
        }
        const top = Math.max(sidebar.getBoundingClientRect().top, 52);
        const height = `${Math.max(420, Math.round(window.innerHeight - top - 20))}px`;
        if (sidebar.style.getPropertyValue('--wpie-preview-height') !== height) {
            sidebar.style.setProperty('--wpie-preview-height', height);
        }
    }

    function setDevice(device, render = true) {
        state.device = DEVICES[device] ? device : 'desktop';
        saveState();
        panel.dataset.device = state.device;
        panel.querySelectorAll('[data-device]').forEach((button) => {
            button.setAttribute('aria-pressed', button.dataset.device === state.device ? 'true' : 'false');
        });
        layout();
        if (render) {
            update();
        }
    }

    function isVisible() {
        return state.open && panel.offsetParent !== null;
    }

    function schedule() {
        if (!isVisible()) {
            return;
        }
        clearTimeout(timer);
        timer = setTimeout(update, DELAY);
    }

    function update() {
        if (!isVisible()) {
            return;
        }
        clearTimeout(timer);

        if (typeof window.wpieSyncEditors === 'function') {
            window.wpieSyncEditors();
        }

        controller?.abort();
        controller = new AbortController();
        const id = ++requestId;
        panel.classList.add('is-loading');

        fetch(`${ajax.url}?action=${encodeURIComponent(config.action)}`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({security: ajax.security, info: window.wpieCollectSettings(form)}),
            signal: controller.signal,
        })
            .then((response) => response.json())
            .then((data) => {
                if (id !== requestId) {
                    return;
                }
                if (!data?.success) {
                    throw new Error('preview');
                }
                const html = data.data?.html || '';
                rendered = true;
                show(html);
                status.textContent = html ? (i18n.note || '') : (i18n.empty || '');
            })
            .catch((err) => {
                if (err?.name !== 'AbortError' && id === requestId) {
                    status.textContent = i18n.error || 'The preview could not be updated.';
                }
            })
            .finally(() => {
                if (id === requestId) {
                    panel.classList.remove('is-loading');
                }
            });
    }

    function show(html) {
        const next = frames[1 - active];
        next.onload = () => {
            next.classList.add('is-active');
            frames[active].classList.remove('is-active');
            active = frames.indexOf(next);
        };
        next.srcdoc = window.wpiePreviewDocument(html);
    }

    function layout() {
        const device = DEVICES[state.device];
        const width = stage.clientWidth;
        const height = stage.clientHeight;
        if (!width || !height) {
            return;
        }
        const scale = Math.min(width / device.width, height / device.height, 1);
        frames.forEach((frame) => {
            frame.style.width = `${device.width}px`;
            frame.style.height = `${device.height}px`;
            frame.style.transform = `scale(${scale})`;
            frame.style.left = `${Math.max(0, (width - device.width * scale) / 2)}px`;
            frame.style.top = `${Math.max(0, (height - device.height * scale) / 2)}px`;
        });
    }

    function createFrame() {
        const frame = document.createElement('iframe');
        frame.title = i18n.title || 'Live Preview';
        // No pop-ups, forms, dialogs or navigation of the editor page from the preview.
        frame.setAttribute('sandbox', 'allow-scripts allow-same-origin');
        return frame;
    }

    function watchEditors() {
        if (typeof tinymce === 'undefined') {
            return;
        }
        const watch = (editor) => editor.on('change keyup', schedule);
        tinymce.editors?.forEach(watch);
        tinymce.on('AddEditor', (e) => watch(e.editor));
    }

    function readState() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        } catch (err) {
            return {};
        }
    }

    function saveState() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({open: state.open, device: state.device}));
        } catch (err) {
            // The preview works without remembering its state.
        }
    }
});

/*
 * HTML document for a preview frame: the menu on a sample page, with the front-end styles and script.
 * Used by the live preview in the editor and by the templates gallery.
 * options.compact - a page without scrolling (thumbnails).
 */
window.wpiePreviewDocument = function (html, options = {}) {
    const config = window.wowp_ajax_object?.preview || {};
    const attr = (value) => String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;');
    const css = (config.css || []).map((url) => `<link rel="stylesheet" href="${attr(url)}">`).join('');
    const js = (config.js || []).map((url) => `<script src="${attr(url)}"><\/script>`).join('');
    const guard = `(${wpiePreviewGuard.toString()})(${JSON.stringify(config.i18n?.disabled || '')});`;
    const htmlClass = options.compact ? ' class="is-compact"' : '';

    return `<!doctype html><html${htmlClass}><head><meta charset="utf-8">`
        + '<meta name="viewport" content="width=device-width, initial-scale=1">'
        + css + `<style>${WPIE_PREVIEW_PAGE_CSS}</style><script>${guard}<\/script></head>`
        + `<body>${WPIE_PREVIEW_PAGE_HTML}${html || ''}${js}</body></html>`;
};

// Runs inside the preview frame: links and actions do not leave the preview.
function wpiePreviewGuard(message) {
    let shown = 0;
    const notify = () => {
        if (typeof FMToast !== 'undefined' && message && Date.now() - shown > 3000) {
            shown = Date.now();
            FMToast.show(message);
        }
    };
    window.open = () => {
        notify();
        return null;
    };
    window.print = notify;
    document.addEventListener('click', (e) => {
        const link = e.target.closest ? e.target.closest('a[href]') : null;
        if (!link || link.getAttribute('href') === '#') {
            return;
        }
        e.preventDefault();
        // The link of a submenu only opens the submenu.
        if (!link.parentElement?.classList.contains('fm-has-sub')) {
            notify();
        }
    }, true);
    document.addEventListener('submit', (e) => {
        e.preventDefault();
        notify();
    }, true);
}

// A sample page behind the menu.
const WPIE_PREVIEW_PAGE_CSS = `
html, body { margin: 0; min-height: 100%; }
body { background: #f6f7f9; color: #1d2327; font: 16px/1.5 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
.pv-header { display: flex; align-items: center; gap: 24px; height: 64px; padding: 0 5%; background: #fff; border-bottom: 1px solid #e3e5e8; }
.pv-logo { width: 110px; height: 22px; border-radius: 6px; background: #d5d9de; }
.pv-nav { display: flex; gap: 16px; margin-left: auto; }
.pv-nav span { width: 56px; height: 10px; border-radius: 5px; background: #e3e5e8; }
.pv-main { max-width: 760px; margin: 48px auto; padding: 0 5%; }
.pv-title { width: 60%; height: 30px; margin-bottom: 28px; border-radius: 8px; background: #d5d9de; }
.pv-line { height: 14px; margin: 14px 0; border-radius: 7px; background: #e3e5e8; }
.pv-line.is-short { width: 70%; }
.pv-image { height: 220px; margin: 28px 0; border-radius: 12px; background: #e9ecef; }
@media (max-width: 600px) { .pv-nav { display: none; } .pv-image { height: 150px; } }
html.is-compact, html.is-compact body { height: 100%; overflow: hidden; }
html.is-compact .pv-main { margin-top: 32px; }
`;

const WPIE_PREVIEW_PAGE_HTML = `
<div class="pv-header" aria-hidden="true"><div class="pv-logo"></div><div class="pv-nav"><span></span><span></span><span></span><span></span></div></div>
<div class="pv-main" aria-hidden="true">
<div class="pv-title"></div>
<div class="pv-line"></div><div class="pv-line"></div><div class="pv-line is-short"></div>
<div class="pv-image"></div>
<div class="pv-line"></div><div class="pv-line"></div><div class="pv-line"></div><div class="pv-line is-short"></div>
<div class="pv-line"></div><div class="pv-line is-short"></div>
</div>`;
