'use strict';

/*
 * Templates gallery: every template is shown as a live preview of its menu.
 * 'Use template' creates a new menu from the template and opens it in the editor.
 */
jQuery(document).ready(function ($) {

    const ajax = window.wowp_ajax_object;
    const dialog = document.getElementById('demoUpload');

    if (!ajax || !dialog || typeof window.wpiePreviewDocument !== 'function') {
        return;
    }

    // The page the thumbnails show: the menu keeps its real size relative to this viewport.
    const VIEWPORTS = {
        desktop: {width: 640, height: 420},
        mobile: {width: 375, height: 667},
    };
    const grid = dialog.querySelector('.wpie-templates__grid');
    const status = dialog.querySelector('.wpie-templates__status');
    let previews = null;
    let loading = false;
    let observer = null;

    $(document).on('click', '[data-wpie-templates]', (e) => {
        e.preventDefault();
        open();
    });
    dialog.querySelector('[data-wpie-templates-close]')?.addEventListener('click', () => dialog.close());

    // A click on the backdrop closes the gallery.
    dialog.addEventListener('click', (e) => {
        if (e.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('click', (e) => {
        const button = e.target.closest('button[data-menu]');
        if (button) {
            useTemplate(button);
        }

        const filter = e.target.closest('.wpie-templates__filter');
        if (filter) {
            filterBy(filter);
        }
    });

    function filterBy(button) {
        const category = button.dataset.category || '';
        dialog.querySelectorAll('.wpie-templates__filter').forEach((item) => {
            item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
        });
        dialog.querySelectorAll('.wpie-template').forEach((card) => {
            card.hidden = category !== '' && card.dataset.category !== category;
        });
        dialog.scrollTop = 0;
        scaleAll();
    }

    if (window.ResizeObserver) {
        new ResizeObserver(scaleAll).observe(grid);
    }

    function open() {
        if (!dialog.open) {
            dialog.showModal();
        }
        scaleAll();
        load();
    }

    function load() {
        if (previews || loading) {
            return;
        }
        loading = true;
        dialog.classList.add('is-loading');
        status.textContent = '';

        fetch(ajax.url, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                action: ajax.prefix + '_templates_preview',
                security: ajax.security,
            }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (!data?.success) {
                    throw new Error('templates');
                }
                previews = data.data?.templates || {};
                observe();
            })
            .catch(() => {
                status.textContent = dialog.dataset.loadError || '';
            })
            .finally(() => {
                loading = false;
                dialog.classList.remove('is-loading');
            });
    }

    // Frames are created when their card comes into view.
    function observe() {
        const cards = dialog.querySelectorAll('.wpie-template');

        if (!('IntersectionObserver' in window)) {
            cards.forEach(render);
            return;
        }

        observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    render(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, {root: dialog, rootMargin: '300px 0px'});

        cards.forEach((card) => observer.observe(card));
    }

    function render(card) {
        const html = previews?.[card.dataset.template];
        const box = card.querySelector('.wpie-template__preview');

        if (!html || !box || box.querySelector('iframe')) {
            return;
        }

        const viewport = viewportOf(box);
        const frame = document.createElement('iframe');
        frame.setAttribute('sandbox', 'allow-scripts allow-same-origin');
        frame.setAttribute('tabindex', '-1');
        frame.title = card.querySelector('.wpie-template__name')?.textContent.trim() || '';
        frame.style.width = `${viewport.width}px`;
        frame.style.height = `${viewport.height}px`;
        box.classList.toggle('is-mobile', viewport === VIEWPORTS.mobile);
        frame.addEventListener('load', () => box.classList.add('is-ready'), {once: true});
        frame.srcdoc = window.wpiePreviewDocument(html, {compact: true});
        box.appendChild(frame);
        scale(box);
    }

    function scaleAll() {
        dialog.querySelectorAll('.wpie-template__preview').forEach(scale);
    }

    function viewportOf(box) {
        return box.closest('.wpie-template')?.dataset.device === 'mobile' ? VIEWPORTS.mobile : VIEWPORTS.desktop;
    }

    // A desktop page fills the width of the card; a phone screen fits its height and is centered.
    function scale(box) {
        const frame = box.querySelector('iframe');
        if (!frame || !box.clientWidth) {
            return;
        }
        const viewport = viewportOf(box);
        if (viewport === VIEWPORTS.mobile) {
            const ratio = box.clientHeight / viewport.height;
            frame.style.transform = `scale(${ratio})`;
            frame.style.left = `${(box.clientWidth - viewport.width * ratio) / 2}px`;
        } else {
            frame.style.transform = `scale(${box.clientWidth / viewport.width})`;
            frame.style.left = '0';
        }
    }

    function useTemplate(button) {
        if (button.disabled) {
            return;
        }
        const label = button.textContent;
        button.disabled = true;
        button.textContent = dialog.dataset.creating || label;
        status.textContent = '';

        fetch(ajax.url, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({
                action: ajax.prefix + '_upload_demo',
                security: ajax.security,
                menu: button.dataset.menu,
            }),
        })
            .then((response) => response.json())
            .then((data) => {
                if (!data?.success) {
                    throw new Error('template');
                }
                // The new menu opens in the editor.
                window.location.href = data.data?.edit || window.location.href;
            })
            .catch(() => {
                button.disabled = false;
                button.textContent = label;
                status.textContent = dialog.dataset.error || '';
            });
    }
});
