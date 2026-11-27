/**
 * This file is part of Moodle - http://moodle.org/
 * Certificate help panel, adapted from the shared 108design panel.
 * @module local_bulkcertissue/context_help_legacy
 * @copyright 2026 Andreas Giesen
 * @license 108design Software License; see LICENSE.md.
 */
import {publish, subscribe} from 'core/pubsub';
import DrawerEvents from 'core/drawer_events';
import Drawers from 'theme_boost/drawers';
import jQuery from 'jquery';

/** Nonmodal contextual help; use native exclusive drawer coordination when available. */
export const init = config => {
    const panel = document.getElementById('local-bulkcertissue-context-help');
    if (!panel || panel.dataset.initialised) return;
    panel.dataset.initialised = '1';
    document.querySelectorAll('[data-bulkcertissue-control]').forEach(info => {
        const key = info.dataset.bulkcertissueControl;
        const input = document.getElementById('id_' + key);
        const field = document.getElementById('fitem_id_' + key);
        if (input?.matches('input[type="checkbox"]')) {
            document.querySelector('label[for="id_' + key + '"]')?.after(info);
        } else if (input?.matches('fieldset')) {
            input.querySelector('.fdate_selector')?.append(info);
        } else if (input) {
            input.after(info);
        } else {
            field?.querySelector('.form-control-static')?.append(info);
        }
    });
    document.body.append(panel);
    const navButton = document.querySelector('.local-bulkcertissue-help-navbar');
    const anchor = document.querySelector('.navbar .usermenu-container, .navbar .usermenu');
    if (navButton && anchor) {
        const previous = anchor.previousElementSibling;
        const divider = previous?.matches('.divider, .vr, .divider-vertical') ? previous : anchor;
        divider.before(navButton);
    }
    const heading = panel.querySelector('h2');
    const content = panel.querySelector('.local-bulkcertissue-help-content');
    const choice = panel.querySelector('select');
    const helpUrl = new URL(panel.dataset.bulkcertissueHelpUrl, location.href);
    const hasTopic = topic => [...choice.options].some(option => option.value === topic);
    let opener = null;
    let activeTopic = '';
    let ownsSpace = false;
    const exclusiveDrawers = Boolean(DrawerEvents.DRAWER_EXCLUSIVE_REQUESTED && DrawerEvents.DRAWER_EXCLUSIVE_RELEASED);
    document.body.classList.toggle('local-bulkcertissue-help-legacy-drawers', !exclusiveDrawers);

    const position = () => {
        const nav = document.querySelector('.navbar.fixed-top');
        const top = nav ? Math.max(0, nav.getBoundingClientRect().bottom) + 12 : 12;
        panel.style.setProperty('--local-bulkcertissue-help-top', `${top}px`);
    };
    const hide = (returnFocus = true, releaseSpace = true) => {
        if (panel.hidden) return;
        panel.hidden = true;
        document.body.classList.remove('local-bulkcertissue-help-open');
        document.querySelectorAll('[data-bulkcertissue-help-open]').forEach(button => button.setAttribute('aria-expanded', 'false'));
        if (ownsSpace) {
            ownsSpace = false;
            if (releaseSpace) publish(DrawerEvents.DRAWER_EXCLUSIVE_RELEASED, {region: 'right'});
        }
        if (returnFocus && opener?.isConnected) opener.focus();
    };
    const showTopic = topic => {
        const article = [...panel.querySelectorAll('[data-bulkcertissue-help-article]')]
            .find(node => node.dataset.bulkcertissueHelpArticle === topic);
        if (!article) return;
        panel.querySelectorAll('article').forEach(node => { node.hidden = node !== article; });
        choice.value = topic;
        if (activeTopic !== topic) content.scrollTop = 0;
        activeTopic = topic;
    };
    const show = (topic, trigger) => {
        if (topic && !hasTopic(topic)) return;
        if (trigger) opener = trigger;
        showTopic(topic || activeTopic || choice.value);
        position();
        if (panel.hidden) {
            if (exclusiveDrawers) {
                publish(DrawerEvents.DRAWER_EXCLUSIVE_REQUESTED, {region: 'right'});
                ownsSpace = true;
            }
            panel.hidden = false;
            document.body.classList.add('local-bulkcertissue-help-open');
        }
        document.querySelectorAll('[data-bulkcertissue-help-open]').forEach(button => button.setAttribute('aria-expanded', 'true'));
        (panel.querySelector('article:not([hidden]) h3') || heading).focus();
    };
    document.addEventListener('click', event => {
        // Native information controls inside labels/disclosures must not change their host control.
        if (event.target.closest('.local-bulkcertissue-context-help-icon')?.closest('label, summary')) {
            event.preventDefault();
        }
        const close = event.target.closest('[data-bulkcertissue-help-close]');
        if (close) { hide(); return; }
        const button = event.target.closest('[data-bulkcertissue-help-open]');
        const link = event.target.closest('a[href]');
        let topic = '';
        if (link) {
            const url = new URL(link.href, window.location.href);
            if (url.origin === location.origin && url.pathname === helpUrl.pathname) {
                const requested = url.searchParams.get('bulkcertissuehelp') || '';
                if (hasTopic(requested)) topic = requested;
            }
        }
        if (!button && !topic) return;
        event.preventDefault();
        if (button && !panel.hidden) { hide(); return; }
        const popover = link?.closest('.popover');
        // Moodle adapters may describe the outer popover or its body; match the actual trigger.
        const describedIds = [popover?.id, popover?.querySelector('.popover-body')?.id].filter(Boolean);
        const icon = [...document.querySelectorAll('.help-icon[aria-describedby]')]
            .find(candidate => candidate.getAttribute('aria-describedby').split(/\s+/)
                .some(id => describedIds.includes(id)));
        const trigger = button || icon || document.querySelector('[data-bulkcertissue-help-open]');
        if (topic) {
            jQuery('.local-bulkcertissue-context-help-icon').popover('hide');
        }
        show(topic, trigger);
    });
    choice.addEventListener('change', () => showTopic(choice.value));
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || panel.hidden || document.querySelector('.modal.show, dialog[open]')) return;
        event.preventDefault();
        hide();
    });
    // Native tools win when explicitly reopened. Their DOM and input state are never replaced.
    document.addEventListener(Drawers.eventTypes.drawerShow, event => {
        if (event.target.classList.contains('drawer-right') && !panel.hidden) hide(false);
    });
    // A second overlay now owns the native exclusive request; do not release its claim.
    if (exclusiveDrawers) subscribe(DrawerEvents.DRAWER_EXCLUSIVE_REQUESTED, ({region} = {}) => {
        if (region === 'right' && ownsSpace) hide(false, false);
    });
    document.addEventListener('show.bs.modal', () => hide(false));
    jQuery(document).on('show.bs.modal', () => hide(false));
    window.addEventListener('resize', position);
    if (config.topic) show(config.topic);
};
