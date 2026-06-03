document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productForm');
    const nameInput = document.getElementById('productName');
    const descriptionInput = document.getElementById('productDescription');
    const priceInput = document.getElementById('productPrice');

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

    // Validación del campo "Descripción"
    function validateDescription() {
        const value = descriptionInput.value.trim();
        if (value === '') {
            showError(descriptionInput, 'La descripción es obligatoria.');
            return false;
        } else if (value.length < 10) {
            showError(descriptionInput, 'La descripción debe tener al menos 10 caracteres.');
            return false;
        } else {
            clearError(descriptionInput);
            return true;
        }
    }

    // Validación del campo "Precio"
    function validatePrice() {
        const value = priceInput.value.trim();
        if (value === '') {
            showError(priceInput, 'El precio es obligatorio.');
            return false;
        } else if (isNaN(value) || parseFloat(value) <= 0) {
            showError(priceInput, 'El precio debe ser un número mayor que cero.');
            return false;
        } else {
            clearError(priceInput);
            return true;
        }
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validar cada campo
        if (!validateName()) isValid = false;
        if (!validateDescription()) isValid = false;
        if (!validatePrice()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario empieza a escribir
    nameInput.addEventListener('input', function () {
        clearError(nameInput);
    });

    descriptionInput.addEventListener('input', function () {
        clearError(descriptionInput);
    });

    priceInput.addEventListener('input', function () {
        clearError(priceInput);
    });
});