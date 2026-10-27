import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';

import { Livewire } from '../../../../vendor/livewire/livewire/dist/livewire.esm';

const TYPE_SUCCESS = 'success';
const TYPE_WARNING = 'warning';
const TYPE_DANGER = 'error';
const TYPE_INFO = 'info';

const TYPES = [
    TYPE_SUCCESS,
    TYPE_WARNING,
    TYPE_DANGER,
    TYPE_INFO
];

const notyf = new Notyf({
    duration: 5000,
    position: {
        x: 'right',
        y: 'top',
    },
    dismissible: true,
    types: [
        {
            type: 'success',
            className: 'bg-success',
            icon: {
                className: 'bi bi-check-circle text-white',
                tagName: 'i',
            }
        },
        {
            type: 'warning',
            className: 'bg-warning',
            icon: {
                className: 'bi bi-exclamation-circle text-white',
                tagName: 'i',
            }
        },
        {
            type: 'error',
            className: 'bg-danger',
            icon: {
                className: 'bi bi-x-circle text-white',
                tagName: 'i',
            }
        },
        {
            type: 'info',
            className: 'bg-info',
            icon: {
                className: 'bi bi-info-circle text-white',
                tagName: 'i',
            }
        },
    ]
});

Livewire.on('create-notification', (options) => {
    options = options[0]


    if (TYPES.includes(options.type) && options.message) {
        notyf.open({
            ...{
                type: options.type,
                message: options.message
            },
            ...options.options
        })
    }
})