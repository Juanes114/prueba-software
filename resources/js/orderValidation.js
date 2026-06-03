// public/js/order-validation.js

document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('orderform');
    const userSelect = document.getElementById('userSelect'); // Campo <select> (opcional)
    const ordersTable = document.getElementById('ordersTable'); // Tabla de productos/recetas

    // Función para mostrar mensajes de error
    function showError(element, message) {
        const parent = element.closest('td') || element.parentElement;
        const errorElement = parent.querySelector('.error-message');
        if (!errorElement) {
            const newErrorElement = document.createElement('div');
            newErrorElement.className = 'error-message text-danger';
            newErrorElement.textContent = message;
            parent.appendChild(newErrorElement);
        } else {
            errorElement.textContent = message;
        }
    }

    // Función para limpiar mensajes de error
    function clearError(element) {
        const parent = element.closest('td') || element.parentElement;
        const errorElement = parent.querySelector('.error-message');
        if (errorElement) {
            errorElement.remove();
        }
    }

    // Validación del campo "Usuario" (solo si existe)
    function validateUser() {
        if (userSelect) {
            const value = userSelect.value.trim();
            if (value === '') {
                showError(userSelect, 'Debe seleccionar un usuario.');
                return false;
            } else {
                clearError(userSelect);
                return true;
            }
        }
        return true; // Si no existe el campo <select>, la validación es válida por defecto
    }

    // Validación de las cantidades en la tabla
    function validateQuantities() {
        let isValid = true;

        // Iterar sobre cada fila de la tabla
        const rows = ordersTable ? ordersTable.querySelectorAll('tbody tr') : [];
        rows.forEach(row => {
            const checkbox = row.querySelector('input[type="checkbox"]');
            const quantityInput = row.querySelector('input[type="number"]');

            if (checkbox && checkbox.checked) {
                const quantityValue = quantityInput.value.trim();
                if (quantityValue === '' || isNaN(quantityValue) || parseFloat(quantityValue) <= 0) {
                    showError(quantityInput, 'La cantidad debe ser mayor que cero.');
                    isValid = false;
                } else {
                    clearError(quantityInput);
                }
            } else if (quantityInput && !checkbox) {
                // Para la vista de edición, donde no hay checkbox
                const quantityValue = quantityInput.value.trim();
                if (quantityValue === '' || isNaN(quantityValue) || parseFloat(quantityValue) <= 0) {
                    showError(quantityInput, 'La cantidad debe ser mayor que cero.');
                    isValid = false;
                } else {
                    clearError(quantityInput);
                }
            }
        });

        return isValid;
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validar el campo <select> (si existe)
        if (!validateUser()) isValid = false;

        // Validar las cantidades en la tabla
        if (!validateQuantities()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario interactúa
    if (userSelect) {
        userSelect.addEventListener('change', function () {
            clearError(userSelect);
        });
    }

    if (ordersTable) {
        ordersTable.addEventListener('input', function (event) {
            const target = event.target;
            if (target.tagName === 'INPUT' && target.type === 'number') {
                clearError(target);
            }
        });

        ordersTable.addEventListener('change', function (event) {
            const target = event.target;
            if (target.tagName === 'INPUT' && target.type === 'checkbox') {
                const row = target.closest('tr');
                const quantityInput = row.querySelector('input[type="number"]');
                if (!target.checked) {
                    clearError(quantityInput);
                }
            }
        });
    }
});