// Booking form: build a WhatsApp message from the form details
const form = document.getElementById('bookingForm');

if (form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault(); // stop the page from reloading

        const message =
            'New booking request%0A' +
            'Name: ' + encodeURIComponent(document.getElementById('name').value) + '%0A' +
            'Phone: ' + encodeURIComponent(document.getElementById('phone').value) + '%0A' +
            'Service: ' + encodeURIComponent(document.getElementById('service').value) + '%0A' +
            'Client type: ' + encodeURIComponent(document.getElementById('clientType').value) + '%0A' +
            'Date: ' + encodeURIComponent(document.getElementById('date').value) + '%0A' +
            'Location: ' + encodeURIComponent(document.getElementById('location').value) + '%0A' +
            'Details: ' + encodeURIComponent(document.getElementById('details').value);

        const phone = form.dataset.phone;
        window.open('https://wa.me/' + phone + '?text=' + message, '_blank');
    });
}