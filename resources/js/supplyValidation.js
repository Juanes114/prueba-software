document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('supplyForm');
    const nameInput = document.getElementById('supplyName');
    const unitPriceInput = document.getElementById('supplyUnitPrice');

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

    // Validación del campo "Precio"
    function validateUnitPrice() {
        const value = unitPriceInput.value.trim();
        if (value === '') {
            showError(unitPriceInput, 'El precio es obligatorio.');
            return false;
        } else if (isNaN(value) || parseFloat(value) <= 0) {
            showError(unitPriceInput, 'El precio debe ser un número mayor que cero.');
            return false;
        } else {
            clearError(unitPriceInput);
            return true;
        }
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validar cada campo
        if (!validateName()) isValid = false;
        if (!validateUnitPrice()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario interactúa
    nameInput.addEventListener('input', function () {
        clearError(nameInput);
    });

    unitPriceInput.addEventListener('input', function () {
        clearError(unitPriceInput);
    });
});