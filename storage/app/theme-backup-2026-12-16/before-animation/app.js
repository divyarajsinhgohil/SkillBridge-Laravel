import './bootstrap';

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

function navigation() {
    const toggle = $('[data-nav-toggle]');
    const header = toggle?.closest('header, aside');
    const set = (open) => { header.classList.toggle('nav-open', open); toggle.setAttribute('aria-expanded', open); };
    toggle?.addEventListener('click', () => set(!header.classList.contains('nav-open')));
    $('[data-nav]')?.addEventListener('click', (e) => { if (toggle && e.target.closest('a')) set(false); });

    const menu = $('[data-menu]');
    document.addEventListener('click', (e) => { if (menu?.open && !menu.contains(e.target)) menu.open = false; });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (menu?.open) { menu.open = false; $('summary', menu).focus(); }
        if (header?.classList.contains('nav-open')) { set(false); toggle.focus(); }
    });

    const tabs = $('[data-index-tabs]');
    const active = tabs && $('.is-active', tabs);
    if (active) tabs.scrollLeft = active.offsetLeft - tabs.offsetLeft - 60;
    $('[data-flash-close]')?.addEventListener('click', (e) => e.target.closest('[data-flash]').remove());
}

/* Tear a tab off a flyer to open it. The title link does the same job for keyboard users. */
function tearTabs() {
    $$('[data-tear]').forEach((row) => row.addEventListener('click', (e) => {
        const tab = calm ? null : e.target.closest('.tab:not(.tab--torn)');
        tab?.classList.add('tab--gone');
        setTimeout(() => { location.href = row.dataset.tear; }, tab ? 320 : 0);
    }));
    addEventListener('pageshow', () => $$('.tab--gone').forEach((t) => t.classList.remove('tab--gone')));
}

/* "How it works": the flyer acts out whichever step is on screen. */
function howItWorks() {
    const stage = $('[data-stage]');
    if (!stage) return;
    const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) stage.dataset.step = entry.target.dataset.stepTrigger;
    }), { rootMargin: '-60% 0px -39% 0px' });
    $$('[data-step-trigger]').forEach((step) => observer.observe(step));
}

/* Explore: filters apply as soon as they change, and empty ones stay out of the URL. */
function filters() {
    const form = $('[data-finder]');
    if (!form) return;
    form.addEventListener('change', (e) => { if (e.target.matches('select, [type=radio]')) form.requestSubmit(); });
    form.addEventListener('submit', () => $$('input, select', form).forEach((f) => { if (!f.value) f.disabled = true; }));
    addEventListener('pageshow', () => $$(':disabled', form).forEach((f) => { f.disabled = false; }));
}

function chat() {
    const body = $('[data-chat]');
    if (body) body.scrollTop = body.scrollHeight;
    const input = $('[data-chat-input]');
    input?.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter' || e.shiftKey || e.isComposing) return;
        e.preventDefault();
        if (input.value.trim()) input.form.requestSubmit();
    });
    input?.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight + 3, 140)}px`;
    });
}

/* Offer a skill: the flyer fills in as you type. */
function writer() {
    const root = $('[data-writer]');
    if (!root) return;
    const flyer = $('[data-preview]', root);
    const part = (key) => $(`[data-show=${key}]`, flyer);
    const blank = { title: part('title').textContent, text: part('text').textContent, category: part('category').textContent };
    const update = {
        title(value) {
            const longest = Math.max(...value.split(/[\s/-]+/).map((word) => word.length));
            const size = value && value.length <= 20 && longest <= 8 ? 'xl' : value.length <= 31 && longest <= 10 ? 'lg' : 'md';
            part('title').textContent = value || blank.title;
            part('title').className = `flyer__title flyer__title--${size}`;
        },
        text(value) { part('text').textContent = value || blank.text; },
        level(value) { part('level').textContent = value; },
        category(value, el) {
            const option = el.selectedOptions[0];
            part('category').textContent = option.dataset.name || blank.category;
            flyer.className = flyer.className.replace(/paper-\w+/, `paper-${option.dataset.paper || 'canary'}`);
        },
        image(value) {
            const img = part('image');
            const show = (ok) => { img.parentNode.hidden = !ok; flyer.classList.toggle('flyer--plain', !ok); };
            img.onload = () => show(true);
            img.onerror = () => show(false);
            if (/^https?:\/\//.test(value)) img.src = value; else show(false);
        },
    };
    $$('[data-write]', root).forEach((el) => {
        const run = () => update[el.dataset.write](el.value.trim(), el);
        el.addEventListener('input', run);
        run();
    });
}

function smallThings() {
    $$('[data-range]').forEach((range) => range.addEventListener('input', () => { $('[data-range-out]', range.parentNode).textContent = `${range.value}%`; }));
    $$('[data-print]').forEach((button) => button.addEventListener('click', () => {
        const card = button.closest('[data-cert]');
        card.classList.add('is-printing');
        print();
        card.classList.remove('is-printing');
    }));
}

[navigation, tearTabs, howItWorks, filters, chat, writer, smallThings].forEach((start) => start());
