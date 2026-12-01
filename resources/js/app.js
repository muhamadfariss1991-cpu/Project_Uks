import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

document.querySelectorAll('[data-autocomplete]').forEach((container) => {
    const input = container.querySelector('[data-autocomplete-input]');
    const value = container.querySelector('[data-autocomplete-value]');
    const list = container.querySelector('[role="listbox"]');
    const options = Array.from(container.querySelectorAll('[data-autocomplete-option]'));
    const emptyMessage = container.querySelector('[data-autocomplete-empty]');
    let activeIndex = -1;

    const closeList = () => {
        list.classList.add('hidden');
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        activeIndex = -1;
    };

    const setValidity = () => {
        input.setCustomValidity(value.value ? '' : 'Pilih salah satu data dari saran yang tersedia.');
    };

    const filterOptions = () => {
        const query = input.value.trim().toLocaleLowerCase();
        let visibleCount = 0;

        options.forEach((option) => {
            const matches = option.dataset.search.toLocaleLowerCase().includes(query);
            option.classList.toggle('hidden', !matches);
            option.setAttribute('aria-selected', 'false');
            if (matches) visibleCount++;
        });

        emptyMessage.classList.toggle('hidden', visibleCount > 0);
        list.classList.remove('hidden');
        input.setAttribute('aria-expanded', 'true');
        input.removeAttribute('aria-activedescendant');
        activeIndex = -1;
    };

    const selectOption = (option) => {
        input.value = option.dataset.display;
        value.value = option.dataset.value;
        setValidity();
        closeList();
    };

    const visibleOptions = () => options.filter((option) => !option.classList.contains('hidden'));

    const setActiveOption = (index) => {
        const visible = visibleOptions();
        if (!visible.length) return;

        activeIndex = (index + visible.length) % visible.length;
        visible.forEach((option, optionIndex) => {
            option.setAttribute('aria-selected', String(optionIndex === activeIndex));
        });
        input.setAttribute('aria-activedescendant', visible[activeIndex].id);
    };

    input.addEventListener('focus', filterOptions);
    input.addEventListener('input', () => {
        value.value = '';
        setValidity();
        filterOptions();
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            if (list.classList.contains('hidden')) filterOptions();
            const startIndex = activeIndex < 0 && event.key === 'ArrowUp' ? 0 : activeIndex;
            setActiveOption(startIndex + (event.key === 'ArrowDown' ? 1 : -1));
            event.preventDefault();
        } else if (event.key === 'Enter' && activeIndex >= 0) {
            const visible = visibleOptions();
            if (visible[activeIndex]) {
                selectOption(visible[activeIndex]);
                event.preventDefault();
            }
        } else if (event.key === 'Escape') {
            closeList();
        }
    });

    options.forEach((option) => {
        option.addEventListener('pointerdown', (event) => event.preventDefault());
        option.addEventListener('click', () => selectOption(option));
    });

    input.addEventListener('blur', () => window.setTimeout(closeList, 150));
    document.addEventListener('click', (event) => {
        if (!container.contains(event.target)) closeList();
    });

    setValidity();
});
