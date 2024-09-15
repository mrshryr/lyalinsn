import './bootstrap'; // Import bootstrap.js for setup
import toastr from 'toastr'; // Import toastr for notifications

document.addEventListener('livewire:load', function () {
    Livewire.on('productAdded', () => {
        toastr.success('Product added to cart!');
    });

    Livewire.on('productRemoved', () => {
        toastr.error('Product removed from cart!');
    });
});
