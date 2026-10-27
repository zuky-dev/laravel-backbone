import { Livewire, Alpine } from '../../../../vendor/livewire/livewire/dist/livewire.esm';
import mask from '@alpinejs/mask';
import Sortable from 'alpine-sortable';

Alpine.plugin(mask)
Alpine.plugin(Sortable)

window.Alpine = Alpine;

document.addEventListener('livewire:init', () => {
    Livewire.hook('request', ({ respond, fail }) => {
        window.dispatchEvent(
            new CustomEvent('loading', { detail: { loading: true } })
        );

        respond(() => {
            window.dispatchEvent(
                new CustomEvent('loading', { detail: { loading: false } })
            );
        });

        fail(({ status, content, preventDefault }) => {
            try {
                let exception = JSON.parse(content);

                Livewire.dispatch('create-notification', [{
                    type: exception.type,
                    message: exception.message,
                    options: {
                        duration: 0
                    }
                }]);

                preventDefault();
            } catch (e) {
            }
        });
    })


})

Livewire.start()