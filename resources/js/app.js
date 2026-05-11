import './bootstrap';

import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import 'flowbite/dist/flowbite.min.js';
import DateRangePicker from 'flowbite-datepicker/DateRangePicker';
import { Tabs } from 'flowbite';
window.Tabs = Tabs;
window.Alpine = Alpine;

Alpine.start();

createIcons({ icons });
window.DateRangePicker = DateRangePicker;
window.lucide = { createIcons, icons };

document.addEventListener('change', function (e) {
    const target = e.target;
    if (!target) return;

    // match either id
    if (target.id === 'active_session') {
        const form = target.closest('form');
        if (!form) return;

        // prevent double submit
        if (form.dataset.submitting === 'true') return;
        form.dataset.submitting = 'true';

        form.submit();
    }
});

window.capitalizeString = function (str = "") {
    // return str ? str[0].toUpperCase() + str.slice(1) : "";
    return str ? str.replace(/\b\w/g, char => char.toUpperCase()) : "";
};

