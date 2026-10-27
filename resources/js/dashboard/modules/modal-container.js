import 'bootstrap';

window.addEventListener('show-bs-modal', (event) => {
    console.log(event)
    const id = event.detail[0].id;
    const el = document.getElementById(id);
    const modal = new bootstrap.Modal(el);
    modal.show();
});

window.addEventListener('hide-bs-modal', (event) => {
    const id = event.detail[0].id;
    const el = document.getElementById(id);
    const modal = bootstrap.Modal.getInstance(el);
    modal?.hide();
});

document.addEventListener('hidden.bs.modal', function (event) {
    const id = event.target.id;
    Livewire.dispatch('modalHidden', { 'modalId': id });
});