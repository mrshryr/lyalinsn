import './bootstrap';
require('./bootstrap');
document.addEventListener('livewire:load', function () {
    Livewire.on('productAdded', () => {
        toastr.success('Product added to cart!');
    });
    Livewire.on('productRemoved', () => {
        toastr.error('Product removed from cart!');
    });
});
