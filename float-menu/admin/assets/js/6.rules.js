'use strict';

jQuery(document).ready(function ($) {

    const selectors = {
        settings: '.wpie-settings__main',
        show: '[data-field="show"]',
        add_rules: '.wpie-add-rule',
        users: '[data-field="users"]',
        add_schedule: '.wpie-add-schedule',
        dates: '[data-field="dates"]',
        remove: '.wpie-remove',
        language_on: '[data-field="language_on"]',
        language: '[data-field="language"]',
    };

    // Fields shown only for some values of a select.
    const dependents = {
        referrer_type: {field: 'referrer_url', show: (value) => value === 'custom'},
        content_url_match: {field: 'content_url', show: (value) => value !== ''},
        cookie_rule: {field: 'cookie_name', show: (value) => value !== ''},
    };
    const dependentSelector = Object.keys(dependents).map((name) => `[data-field="${name}"]`).join(',');

    function set_up() {
        $(selectors.users).each(change_users);
        $(selectors.show).each(change_show);
        $(selectors.dates).each(change_dates);
        $(selectors.language_on).each(language_on);
        $(selectors.language).each(language);
        $(dependentSelector).each(toggle_dependent);
        update_summary();
    }

    function toggle_dependent() {
        const rule = dependents[$(this).attr('data-field')];
        if (rule) {
            $(`[data-field-box="${rule.field}"]`).toggleClass('is-hidden', !rule.show($(this).val()));
        }
    }

    /*
     * Active conditions of every section: a counter in the section heading and a summary
     * above the sections. The texts are taken from the labels of the fields.
     */
    function update_summary() {
        const summary = document.querySelector('.wpie-rules-summary__items');
        if (!summary) {
            return;
        }

        const chips = [];
        // Only the sections of the 'Targeting & Rules' tab.
        $(summary).closest('.wpie-tab-content').find('details.wpie-item').each(function () {
            const fieldset = $(this).find('.wpie-fieldset').first();
            const key = fieldset.attr('id');
            const items = describe(key, fieldset);
            const counter = $(this).find('.wpie-item_heading_type').first();

            if (key === 'rules') {
                counter.text(items.join(', ')).attr('title', items.join(', '));
            } else {
                counter.html(items.length ? `<span class="wpie-rules-count">${items.length}</span>` : '');
            }

            // Assets (Font Awesome) are not a condition of the display.
            if (key !== 'other') {
                items.forEach((text) => chips.push({key, text}));
            }
        });

        summary.replaceChildren(...chips.map(({key, text}) => {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'wpie-rules-chip';
            chip.dataset.section = key;
            chip.textContent = text;
            return chip;
        }));
    }

    function titleOf(box) {
        const title = box.find('.wpie-field__title-label span, .wpie-field__title').first().clone();
        title.find('sup').remove();
        return title.text().replace(/\s+/g, ' ').trim();
    }

    function selected(field) {
        return field.find('option:selected').text().trim() || field.val();
    }

    function describe(key, fieldset) {
        const items = [];

        if (key === 'rules') {
            fieldset.find('[data-field="show"]').each(function () {
                const row = $(this).closest('.wpie-fields');
                const negative = row.find('[data-field="operator"]').val() === '0' && !['everywhere', 'shortcode'].includes(this.value)
                    && !row.find('[data-field-box="operator"]').hasClass('is-hidden');
                items.push((negative ? '≠ ' : '') + selected($(this)));
            });
            return items;
        }

        if (key === 'schedule') {
            fieldset.find('[data-field="weekday"]').each(function () {
                const row = $(this).closest('.wpie-fields');
                const start = row.find('[data-field="time_start"]').val();
                const end = row.find('[data-field="time_end"]').val();
                const dates = row.find('[data-field="dates"]').val() === 'enabled';
                if (this.value !== 'none' || start || end || dates) {
                    const time = start || end ? ` ${start || '00:00'}–${end || '23:59'}` : '';
                    items.push(selected($(this)) + time);
                }
            });
            return items;
        }

        if (key === 'browsers') {
            const hidden = fieldset.find('input[type="checkbox"]:checked').map(function () {
                return titleOf($(this).closest('[data-field-box]'));
            }).get();
            return hidden.length ? [`${titleOf(fieldset.closest('details').find('.wpie-item_heading_label'))}: ${hidden.join(', ')}`] : [];
        }

        fieldset.find('[data-field-box]').each(function () {
            const box = $(this);
            const name = box.attr('data-field-box');
            const toggle = box.find('.has-checked input[type="checkbox"]');
            const field = box.find('[data-field]').not('[type="checkbox"]').first();

            // A field switched on by the checkbox in its title.
            if (toggle.length) {
                if (toggle.is(':checked')) {
                    const addon = box.find('.is-addon').first().text().trim();
                    items.push(`${titleOf(box)}: ${field.is('select') ? selected(field) : field.val() + (addon ? ' ' + addon : '')}`);
                }
                return;
            }

            // A checkbox field.
            const checkbox = box.find('input[type="checkbox"]');
            if (checkbox.length) {
                if (checkbox.is(':checked')) {
                    items.push(`${titleOf(box)}: ${box.find('.wpie-field__label span').last().text().trim()}`);
                }
                return;
            }

            if (box.hasClass('is-hidden') || !field.length || name === 'locale' || Object.values(dependents).some((rule) => rule.field === name)) {
                return;
            }

            const value = field.val();
            if (field.is('select') && value !== '' && value !== '1' && !(name === 'users' && value === '1')) {
                const dependent = Object.entries(dependents).find(([select]) => select === name);
                const extra = dependent ? $(`[data-field="${dependent[1].field}"]`).val().trim() : '';
                items.push(`${titleOf(box)}: ${selected(field)}${extra && dependent[1].show(value) ? ` “${extra}”` : ''}`);
            }

            if (name === 'page_views' && parseInt(value, 10) > 1) {
                items.push(`${titleOf(box)}: ${value}`);
            }
        });

        return items;
    }

    function initialize_events() {
        $(selectors.settings).on('click', selectors.add_rules, clone_rules);
        $(selectors.settings).on('change', selectors.show, change_show);
        $(selectors.settings).on('change', selectors.users, change_users);
        $(selectors.settings).on('click', selectors.add_schedule, clone_schedule);
        $(selectors.settings).on('change', selectors.dates, change_dates);
        $(selectors.settings).on('click', selectors.remove, remove_item);
        $(selectors.settings).on('change', selectors.language_on, language_on);
        $(selectors.settings).on('change', selectors.language, language);
        $(selectors.settings).on('change', dependentSelector, toggle_dependent);

        // The summary follows every change in the tab.
        $(selectors.settings).on('change input', '.wpie-tab-content', () => update_summary());
        $(selectors.settings).on('click', '.wpie-add-rule, .wpie-add-schedule, .wpie-remove', () => setTimeout(update_summary, 50));

        // A chip of the summary opens its section.
        $(selectors.settings).on('click', '.wpie-rules-chip', function () {
            const details = $(`#${$(this).data('section')}`).closest('details');
            details.attr('open', '');
            details.find('.wpie-item__toggle').first().val('1');
            details.get(0)?.scrollIntoView({behavior: 'smooth', block: 'start'});
        });

    }

    function clone_rules(e) {
        e.preventDefault();
        const parent = get_parent_fields($(this), '.wpie-fieldset');
        const selector = $(parent).find('hr');
        const template = $('#template-rules').clone().html();
        $(template).insertBefore($(selector));
    }

    function change_show() {
        const $this = $(this);
        const parent = get_parent_fields($this);
        const box = get_field_box($this);

        // making direct jQuery object of parent fields
        const fields = $('[data-field-box]', parent).not(box);
        fields.addClass('is-hidden');

        let type = $this.val();

        if (type.includes('custom_post_selected')) {
            type = 'post_selected';
        } else if (type.includes('custom_post_tax')) {
            type = 'post_category';
        }

        let selectorsToUnhide = [];

        switch (type) {
            case 'post_selected':
            case 'post_category':
            case 'post_tag':
            case 'page_selected':
            case '_is_category':
            case '_is_tag':
            case '_is_author':
                selectorsToUnhide = ['operator', 'ids'];
                break;
            case 'page_type':
                selectorsToUnhide = ['operator', 'page_type'];
                break;
            case 'url_contains':
            case 'url_referrer':
                selectorsToUnhide = ['operator', 'custom_url'];
                break;
            default:
                // Do nothing
                return;
        }

        selectorsToUnhide.forEach(selector => {
            $(`[data-field-box="${selector}"]`, parent).removeClass('is-hidden');
        });
    }
    function change_users() {
        const type = $(this).val();
        const fieldset = get_parent_fields($(this), '.wpie-fieldset');
        const fields = fieldset.find('.wpie-fields').eq(1);
        $(fields).addClass('is-hidden');
        if (type === '2') {
            $(fields).removeClass('is-hidden');
        }
    }

    function clone_schedule(e) {
        e.preventDefault();
        const parent = get_parent_fields($(this), '.wpie-fieldset');
        const selector = $(parent).find('hr');
        const template = $('#template-schedule').clone().html();
        $(template).insertBefore($(selector));
        $(selectors.dates).each(change_dates);
    }

    function change_dates() {
        const type = $(this).val();
        const parent = get_parent_fields($(this));
        const box = get_field_box($(this));
        const fields = $(parent).find('[data-field-box="date_start"], [data-field-box="date_end"]');
        $(fields).addClass('is-hidden');
        if (type === 'enabled') {
            $(fields).removeClass('is-hidden');
        }
    }

    function remove_item() {
        const userConfirmed = confirm("Are you sure you want to remove this element?");
        if (userConfirmed) {
            const parent = get_parent_fields($(this));
            $(parent).remove();
        }
    }

    function language_on() {
        if($(this).is(':checked')) {
            $(selectors.language).each(language);
        } else {
            const locale = $('[data-field-box="locale"]');
            locale.addClass('is-hidden');
        }
    }
    function language() {
        const type = $(this).val();
        const locale = $('[data-field-box="locale"]');
        locale.addClass('is-hidden');
        if (type === 'custom' && $('[data-field="language_on"]').is(':checked')) {
            locale.removeClass('is-hidden');
        }
    }

    function initialize() {
        set_up();
        initialize_events();
    }

    function get_parent_fields($el, $class = '.wpie-fields') {
        return $el.closest($class);
    }

    function get_field_box($el, $class = '.wpie-field') {
        return $el.closest($class);
    }

    initialize();
});