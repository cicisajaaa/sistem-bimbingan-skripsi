import './bootstrap';
import Alpine from 'alpinejs';
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.min.css';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.querySelector('#tanggal');
    const timeInput = document.querySelector('#waktu');

    if (dateInput) {
        flatpickr(dateInput, {
            dateFormat: 'Y-m-d',
            minDate: 'today',
            altInput: true,
            altFormat: 'l, d F Y',
        });
    }

    if (timeInput) {
        flatpickr(timeInput, {
            enableTime: true,
            noCalendar: true,
            dateFormat: 'H:i',
            time_24hr: true,
            altInput: true,
            altFormat: 'H:i',
        });
    }
});