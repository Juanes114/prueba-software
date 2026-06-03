document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('recipeForm');
    const productSelect = document.getElementById('productSelect'); // Campo <select> (opcional)
    const recipesTable = document.getElementById('recipesTable'); // Tabla de insumos/recetas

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

    // Validación del campo "Producto" (solo si existe)
    function validateProduct() {
        if (productSelect) {
            const value = productSelect.value.trim();
            if (value === '') {
                showError(productSelect, 'Debe seleccionar un producto.');
                return false;
            } else {
                clearError(productSelect);
                return true;
            }
        }
        return true; // Si no existe el campo <select>, la validación es válida por defecto
    }

    // Validación de las cantidades en la tabla
    function validateQuantities() {
        let isValid = true;

        // Iterar sobre cada fila de la tabla
        const rows = recipesTable.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const quantityInput = row.querySelector('input[type="number"]');
            const quantityValue = quantityInput.value.trim();

            if (quantityValue === '' || isNaN(quantityValue) || parseFloat(quantityValue) <= 0) {
                showError(quantityInput, 'La cantidad debe ser mayor que cero.');
                isValid = false;
            } else {
                clearError(quantityInput);
            }
        });

        return isValid;
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validar el campo <select> (si existe)
        if (!validateProduct()) isValid = false;

        // Validar las cantidades en la tabla
        if (!validateQuantities()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario interactúa
    if (productSelect) {
        productSelect.addEventListener('change', function () {
            clearError(productSelect);
        });
    }

    recipesTable.addEventListener('input', function (event) {
        const target = event.target;
        if (target.tagName === 'INPUT' && target.type === 'number') {
            clearError(target);
        }
    });
});