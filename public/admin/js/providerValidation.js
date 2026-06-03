document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('providerForm');
    const nameInput = document.getElementById('providerName');
    const emailInput = document.getElementById('providerEmail');
    const phoneInput = document.getElementById('providerPhone');

    // Función para mostrar mensajes de error
    function showError(input, message) {
        const formGroup = input.parentElement;
        const errorElement = formGroup.querySelector('.error-message');
        if (!errorElement) {
            const newErrorElement = document.createElement('div');
            newErrorElement.className = 'error-message text-danger';
            newErrorElement.textContent = message;
            formGroup.appendChild(newErrorElement);
        } else {
            errorElement.textContent = message;
        }
    }

    // Función para limpiar mensajes de error
    function clearError(input) {
        const formGroup = input.parentElement;
        const errorElement = formGroup.querySelector('.error-message');
        if (errorElement) {
            errorElement.remove();
        }
    }

    // Validación del campo "Nombre"
    function validateName() {
        const value = nameInput.value.trim();
        if (value === '') {
            showError(nameInput, 'El nombre es obligatorio.');
            return false;
        } else if (value.length < 3) {
            showError(nameInput, 'El nombre debe tener al menos 3 caracteres.');
            return false;
        } else {
            clearError(nameInput);
            return true;
        }
    }

    // Validación del campo "Email"
    function validateEmail() {
        const value = emailInput.value.trim();
        if (value === '') {
            showError(emailInput, 'El email es obligatorio.');
            return false;
        } else if (!isValidEmail(value)) {
            showError(emailInput, 'El email debe tener un formato válido.');
            return false;
        } else {
            clearError(emailInput);
            return true;
        }
    }

    // Validación del campo "Teléfono"
    function validatePhone() {
        const value = phoneInput.value.trim();
        if (value === '') {
            showError(phoneInput, 'El teléfono es obligatorio.');
            return false;
        } else if (isNaN(value) || value.length !== 10 || parseInt(value) < 0) {
            showError(phoneInput, 'El teléfono debe ser numérico, tener 10 caracteres y no ser negativo.');
            return false;
        } else {
            clearError(phoneInput);
            return true;
        }
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validar cada campo
        if (!validateName()) isValid = false;
        if (!validateEmail()) isValid = false;
        if (!validatePhone()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario empieza a escribir
    nameInput.addEventListener('input', function () {
        clearError(nameInput);
    });

    emailInput.addEventListener('input', function () {
        clearError(emailInput);
    });

    phoneInput.addEventListener('input', function () {
        clearError(phoneInput);
    });

    // Función para validar el formato del email
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
});