document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('providerForm');

    if (form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            if (validateForm()) {
                form.submit();
            }
        });
    }

    function validateForm() {
        let isValid = true;

        // Ejemplo de campos a validar
        const providerName = document.getElementById('providerName');
        const providerEmail = document.getElementById('providerEmail');
        const providerPhone = document.getElementById('providerPhone');

        // Limpiar mensajes de error previos
        clearErrors();

        // Validar nombre del proveedor (no vacío)
        if (!providerName.value) {
            showError(providerName, 'El nombre del proveedor es obligatorio.');
            isValid = false;
        }

        // Validar email del proveedor (no vacío y formato de email)
        if (!providerEmail.value || !isValidEmail(providerEmail.value)) {
            showError(providerEmail, 'El email del proveedor es obligatorio y debe tener un formato válido.');
            isValid = false;
        }

        // Validar teléfono del proveedor (no vacío y numérico)
        if (!providerPhone.value || isNaN(providerPhone.value)) {
            showError(providerPhone, 'El teléfono del proveedor es obligatorio y debe ser numérico.');
            isValid = false;
        }

        return isValid;
    }

    function showError(element, message) {
        const error = document.createElement('div');
        error.className = 'error-message';
        error.innerText = message;
        element.parentElement.appendChild(error);
        element.classList.add('error');
    }

    function clearErrors() {
        const errors = document.querySelectorAll('.error-message');
        errors.forEach(error => error.remove());

        const errorFields = document.querySelectorAll('.error');
        errorFields.forEach(field => field.classList.remove('error'));
    }

    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
});