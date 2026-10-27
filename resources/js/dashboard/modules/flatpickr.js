import flatpickr from "flatpickr";
import { Slovak } from "flatpickr/dist/l10n/sk.js";
import { Livewire } from '../../../../vendor/livewire/livewire/dist/livewire.esm';

window.flatpickr = flatpickr;

const datetimeSettings = {
    enableTime: true,
    dateFormat: "Y-m-d H:i",
    altInput: true,
    altFormat: "j F, Y H:i",
    time_24hr: true,
    locale: Slovak,
};

const dateSettings = {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "j F, Y",
    locale: Slovak,
};

function reinitFlatpickr() {
    flatpickr(".flatpickr-datetime", datetimeSettings);
    flatpickr(".flatpickr-date", dateSettings);
}

document.addEventListener('DOMContentLoaded', () => {
    reinitFlatpickr();
});


document.addEventListener('reinitFlatpickr', () => {
    reinitFlatpickr();
});

Livewire.on('reinitFlatpickr', () => {
    console.log('Livewire event received: reinitFlatpickr');
    setTimeout(() => {
        reinitFlatpickr();
    }, 1);
});
