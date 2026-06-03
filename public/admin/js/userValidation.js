document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('userForm');
    const nameInput = document.getElementById('userName');
    const emailInput = document.getElementById('userEmail');
    const passwordInput = document.getElementById('userPassword');
    const confirmPasswordInput = document.getElementById('userConfirmPassword');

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

    // Validación del campo "Contraseña"
    function validatePassword() {
        const value = passwordInput.value.trim();
        if (value === '') {
            showError(passwordInput, 'La contraseña es obligatoria.');
            return false;
        } else if (value.length < 6) {
            showError(passwordInput, 'La contraseña debe tener al menos 6 caracteres.');
            return false;
        } else {
            clearError(passwordInput);
            return true;
        }
    }

    // Validación del campo "Confirmar Contraseña"
    function validateConfirmPassword() {
        const passwordValue = passwordInput.value.trim();
        const confirmPasswordValue = confirmPasswordInput.value.trim();
        if (confirmPasswordValue === '') {
            showError(confirmPasswordInput, 'Confirmar la contraseña es obligatorio.');
            return false;
        } else if (passwordValue !== confirmPasswordValue) {
            showError(confirmPasswordInput, 'Las contraseñas no coinciden.');
            return false;
        } else {
            clearError(confirmPasswordInput);
            return true;
        }
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validar cada campo
        if (!validateName()) isValid = false;
        if (!validateEmail()) isValid = false;
        if (!validatePassword()) isValid = false;
        if (!validateConfirmPassword()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario interactúa
    nameInput.addEventListener('input', function () {
        clearError(nameInput);
    });

    emailInput.addEventListener('input', function () {
        clearError(emailInput);
    });

    passwordInput.addEventListener('input', function () {
        clearError(passwordInput);
    });

    confirmPasswordInput.addEventListener('input', function () {
        clearError(confirmPasswordInput);
    });

    // Función para validar el formato del email
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
});