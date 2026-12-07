(() => {
    'use strict';

    let strings = {};
    try {
        const node = document.getElementById('showcase-strings');
        strings = node ? JSON.parse(node.textContent) : {};
    } catch (error) {
        strings = {};
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    // Lowercase, strip diacritics, unify apostrophes. Keeps one output unit per input unit,
    // so match indexes map back onto the original text.
    const fold = (value) => value.split('').map((char) => {
        const base = char.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().replace(/[’ʼ`]/g, "'");
        return base.length === 1 ? base : char.toLowerCase();
    }).join('');

    const initShowcase = () => {
        const root = document.querySelector('[data-showcase]');
        if (!root) {
            return;
        }

        const input = root.querySelector('[data-showcase-search]');
        const clear = root.querySelector('[data-showcase-clear]');
        const status = root.querySelector('[data-showcase-status]');
        const empty = root.querySelector('[data-showcase-empty]');
        const reset = root.querySelector('[data-showcase-reset]');
        const filters = Array.from(root.querySelectorAll('[data-showcase-filter]'));
        const entries = Array.from(root.querySelectorAll('[data-showcase-tile]')).map((tile) => {
            const target = tile.querySelector('[data-match]');
            const original = target.textContent;
            return { tile, target, original, folded: fold(original), category: tile.dataset.category, lastQuery: null, timer: 0 };
        });
        let activeCategory = 'all';

        const setVisible = (entry, visible) => {
            clearTimeout(entry.timer);
            if (visible) {
                entry.tile.hidden = false;
                void entry.tile.offsetWidth;
                entry.tile.classList.remove('is-leaving');
                return;
            }
            entry.tile.classList.add('is-leaving');
            if (reduceMotion.matches) {
                entry.tile.hidden = true;
                return;
            }
            entry.timer = setTimeout(() => { entry.tile.hidden = true; }, 220);
        };

        const highlight = (entry, query) => {
            if (entry.lastQuery === query) {
                return;
            }
            entry.lastQuery = query;
            const ranges = [];
            if (query) {
                for (let at = entry.folded.indexOf(query); at !== -1; at = entry.folded.indexOf(query, at + query.length)) {
                    ranges.push([at, at + query.length]);
                }
            }
            if (!ranges.length) {
                entry.target.textContent = entry.original;
                return;
            }
            const fragment = document.createDocumentFragment();
            let cursor = 0;
            ranges.forEach(([start, end]) => {
                if (start > cursor) {
                    fragment.append(entry.original.slice(cursor, start));
                }
                const mark = document.createElement('mark');
                mark.textContent = entry.original.slice(start, end);
                fragment.append(mark);
                cursor = end;
            });
            if (cursor < entry.original.length) {
                fragment.append(entry.original.slice(cursor));
            }
            entry.target.replaceChildren(fragment);
        };

        const render = () => {
            const raw = input.value.trim().replace(/\s+/g, ' ');
            const query = fold(raw);
            clear.hidden = raw === '';

            const counts = { all: 0 };
            const matches = entries.map((entry) => {
                const hit = query === '' || entry.folded.includes(query);
                if (hit) {
                    counts.all += 1;
                    counts[entry.category] = (counts[entry.category] || 0) + 1;
                }
                return hit;
            });
            filters.forEach((button) => {
                const countNode = button.querySelector('[data-showcase-count]');
                countNode.textContent = String(counts[button.dataset.showcaseFilter] || 0);
            });

            let shown = 0;
            entries.forEach((entry, index) => {
                const visible = matches[index] && (activeCategory === 'all' || entry.category === activeCategory);
                if (visible) {
                    shown += 1;
                }
                setVisible(entry, visible);
                highlight(entry, query);
            });

            empty.hidden = shown > 0;
            status.textContent = (strings.status || ':shown / :total')
                .replace(':shown', String(shown))
                .replace(':total', String(entries.length));
        };

        const selectCategory = (category) => {
            activeCategory = category;
            filters.forEach((item) => item.setAttribute('aria-pressed', String(item.dataset.showcaseFilter === category)));
        };

        filters.forEach((button) => button.addEventListener('click', () => {
            selectCategory(button.dataset.showcaseFilter);
            render();
        }));
        input.addEventListener('input', render);
        clear.addEventListener('click', () => {
            input.value = '';
            render();
            input.focus();
        });
        reset.addEventListener('click', () => {
            input.value = '';
            selectCategory('all');
            render();
            input.focus();
        });
        render();
    };

    const lightbox = (() => {
        let dialog = null;
        const refs = {};
        let items = [];
        let index = 0;
        let opener = null;
        let swipe = null;

        const element = (tag, className, label) => {
            const node = document.createElement(tag);
            if (className) {
                node.className = className;
            }
            if (label) {
                node.textContent = label;
            }
            return node;
        };

        const iconButton = (className, label, path) => {
            const button = element('button', className);
            button.type = 'button';
            button.setAttribute('aria-label', label);
            button.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true"><path d="${path}"/></svg>`;
            return button;
        };

        const ICON_CLOSE = 'M6 6l12 12M18 6L6 18';
        const ICON_PREV = 'M15 5l-7 7 7 7';
        const ICON_NEXT = 'M9 5l7 7-7 7';

        const step = (delta) => {
            if (items.length < 2) {
                return;
            }
            index = (index + delta + items.length) % items.length;
            dialog.classList.remove('is-actual');
            render();
        };

        const render = () => {
            const item = items[index];
            const isPdf = item.type === 'pdf';
            const multi = items.length > 1;

            refs.img.hidden = isPdf;
            refs.pdf.hidden = !isPdf;
            if (isPdf) {
                refs.img.removeAttribute('src');
                refs.pdf.data = item.src;
            } else {
                refs.pdf.removeAttribute('data');
                refs.img.src = item.src;
                refs.img.alt = item.caption || strings.viewer || '';
            }
            refs.pdfLink.href = item.src;
            refs.open.href = item.src;
            refs.caption.textContent = item.caption;
            refs.caption.hidden = !item.caption;
            refs.counter.textContent = `${index + 1} / ${items.length}`;
            refs.counter.hidden = !multi;
            refs.prev.hidden = !multi;
            refs.next.hidden = !multi;
            refs.zoom.hidden = isPdf;
            refs.zoom.textContent = dialog.classList.contains('is-actual') ? strings.fit : strings.zoomIn;
        };

        const onClose = () => {
            document.body.style.overflow = '';
            dialog.classList.remove('is-actual');
            refs.img.removeAttribute('src');
            refs.pdf.removeAttribute('data');
            if (opener && opener.isConnected) {
                opener.focus();
            }
        };

        const build = () => {
            dialog = element('dialog', 'scan-lightbox');
            dialog.setAttribute('aria-label', strings.viewer || '');

            const bar = element('div', 'scan-lightbox__bar');
            refs.counter = element('span', 'scan-lightbox__counter');
            refs.counter.setAttribute('aria-live', 'polite');
            refs.caption = element('span', 'scan-lightbox__caption');
            refs.zoom = element('button', 'scan-lightbox__btn');
            refs.zoom.type = 'button';
            refs.open = element('a', 'scan-lightbox__btn', strings.open);
            refs.open.target = '_blank';
            refs.open.rel = 'noopener noreferrer';
            refs.close = iconButton('scan-lightbox__btn scan-lightbox__btn--icon', strings.close, ICON_CLOSE);
            bar.append(refs.counter, refs.caption, refs.zoom, refs.open, refs.close);

            const stage = element('div', 'scan-lightbox__stage');
            refs.prev = iconButton('scan-lightbox__nav is-prev', strings.prev, ICON_PREV);
            refs.next = iconButton('scan-lightbox__nav is-next', strings.next, ICON_NEXT);
            const viewport = element('div', 'scan-lightbox__viewport');
            refs.img = element('img', 'scan-lightbox__img');
            refs.img.alt = '';
            refs.img.draggable = false;
            refs.pdf = element('object', 'scan-lightbox__pdf');
            refs.pdf.type = 'application/pdf';
            const fallback = element('div', 'scan-lightbox__fallback');
            fallback.append(element('p', '', strings.pdfFallback));
            refs.pdfLink = element('a', '', strings.open);
            refs.pdfLink.target = '_blank';
            refs.pdfLink.rel = 'noopener noreferrer';
            fallback.append(refs.pdfLink);
            refs.pdf.append(fallback);
            viewport.append(refs.img, refs.pdf);
            stage.append(refs.prev, viewport, refs.next);

            dialog.append(bar, stage);
            document.body.append(dialog);

            refs.zoom.addEventListener('click', () => {
                dialog.classList.toggle('is-actual');
                render();
            });
            refs.prev.addEventListener('click', () => step(-1));
            refs.next.addEventListener('click', () => step(1));
            refs.close.addEventListener('click', () => dialog.close());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog || event.target === stage || event.target === viewport) {
                    dialog.close();
                }
            });
            dialog.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    step(-1);
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    step(1);
                }
            });
            dialog.addEventListener('close', onClose);

            stage.addEventListener('touchstart', (event) => {
                swipe = null;
                if (event.touches.length !== 1 || items[index].type === 'pdf' || dialog.classList.contains('is-actual')) {
                    return;
                }
                swipe = { x: event.touches[0].clientX, y: event.touches[0].clientY };
            }, { passive: true });
            stage.addEventListener('touchend', (event) => {
                if (!swipe) {
                    return;
                }
                const touch = event.changedTouches[0];
                const dx = touch.clientX - swipe.x;
                const dy = touch.clientY - swipe.y;
                swipe = null;
                if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
                    step(dx < 0 ? 1 : -1);
                }
            });
        };

        const open = (trigger) => {
            const set = trigger.closest('[data-lightbox-set]');
            const nodes = set ? Array.from(set.querySelectorAll('[data-lightbox]')) : [trigger];
            items = nodes.map((node) => ({
                src: node.dataset.lightboxSrc || node.getAttribute('href'),
                type: node.dataset.lightboxType === 'pdf' ? 'pdf' : 'image',
                caption: node.dataset.lightboxCaption || '',
            }));
            index = Math.max(0, nodes.indexOf(trigger));
            opener = trigger;

            if (!dialog) {
                build();
            }
            dialog.classList.remove('is-actual');
            render();
            if (!dialog.open) {
                dialog.showModal();
            }
            document.body.style.overflow = 'hidden';
        };

        return { open };
    })();

    const enhanceCaseScans = () => {
        document.querySelectorAll('.case-document').forEach((figure) => {
            const link = figure.querySelector('a[href]');
            if (!link) {
                return;
            }
            figure.dataset.lightboxSet = '';
            link.dataset.lightbox = '';
            link.dataset.lightboxType = /\.pdf$/i.test(link.getAttribute('href')) ? 'pdf' : 'image';
            link.dataset.lightboxCaption = figure.querySelector('figcaption')?.textContent.trim() || '';
        });
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }
        const trigger = event.target.closest('[data-lightbox]');
        if (!trigger || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();
        lightbox.open(trigger);
    });

    const start = () => {
        initShowcase();
        enhanceCaseScans();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
