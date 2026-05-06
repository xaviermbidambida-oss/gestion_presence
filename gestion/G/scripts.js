// scripts.js

document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('form');
    var inputs = form.querySelectorAll('input, select');

    form.addEventListener('submit', function(event) {
        var valid = true;

        inputs.forEach(function(input) {
            if (!input.checkValidity()) {
                valid = false;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!valid) {
            event.preventDefault();
        }
    });

    inputs.forEach(function(input) {
        input.addEventListener('input', function() {
            if (input.checkValidity()) {
                input.classList.remove('is-invalid');
            }
        });
    });
});
