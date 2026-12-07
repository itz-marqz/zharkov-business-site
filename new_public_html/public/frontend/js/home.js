(() => {
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion) {
        document.getElementById('heroCarousel')?.removeAttribute('data-bs-ride');
    }

    document.querySelectorAll('[data-ladder-btn]').forEach((button) => {
        button.addEventListener('click', () => {
            const expanded = button.getAttribute('aria-expanded') !== 'true';
            button.setAttribute('aria-expanded', String(expanded));
            document.getElementById(button.getAttribute('aria-controls')).hidden = !expanded;
        });
    });

    const detail = document.querySelector('[data-model-detail]');
    if (!detail) {
        return;
    }
    const detailTitle = detail.querySelector('h3');
    const detailText = detail.querySelector('p');
    const items = document.querySelectorAll('[data-model-item]');

    const show = (item) => {
        items.forEach((el) => el.setAttribute('aria-pressed', String(el === item)));
        detailTitle.textContent = item.dataset.title;
        detailText.textContent = item.dataset.text;
    };

    items.forEach((item) => {
        item.addEventListener('click', () => show(item));
        item.addEventListener('pointerenter', (event) => {
            if (event.pointerType === 'mouse') {
                show(item);
            }
        });
    });
})();
