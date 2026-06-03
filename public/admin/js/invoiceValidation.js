document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('invoiceForm');
    const invoiceDate = document.getElementById('invoiceDate');
    const totalAmount = document.getElementById('totalAmount');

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

    // Validación del campo "Fecha de Factura"
    function validateInvoiceDate() {
        const value = invoiceDate.value.trim();
        if (value === '') {
            showError(invoiceDate, 'La fecha de factura es obligatoria.');
            return false;
        } else if (!isValidDate(value)) {
            showError(invoiceDate, 'La fecha de factura debe tener un formato válido (YYYY-MM-DD).');
            return false;
        } else {
            clearError(invoiceDate);
            return true;
        }
    }

    // Validación del campo "Monto Total"
    function validateTotalAmount() {
        const value = totalAmount.value.trim();
        if (value === '') {
            showError(totalAmount, 'El monto total es obligatorio.');
            return false;
        } else if (isNaN(value) || parseFloat(value) < 0) {
            showError(totalAmount, 'El monto total debe ser numérico y no negativo.');
            return false;
        } else {
            clearError(totalAmount);
            return true;
        }
    }

    // Manejador de eventos para el envío del formulario
    form.addEventListener('submit', function(event) {
        let isValid = true;

        // Validar cada campo
        if (!validateInvoiceDate()) isValid = false;
        if (!validateTotalAmount()) isValid = false;

        // Si algún campo no es válido, prevenir el envío del formulario
        if (!isValid) {
            event.preventDefault();
        }
    });

    // Limpiar errores cuando el usuario empieza a escribir

    invoiceDate.addEventListener('input', function() {
        clearError(invoiceDate);
    });

    totalAmount.addEventListener('input', function() {
        clearError(totalAmount);
    });

    // Función para validar el formato de la fecha
    function isValidDate(dateString) {
        const regex = /^\d{4}-\d{2}-\d{2}$/;
        if (!dateString.match(regex)) return false;

        const date = new Date(dateString);
        const timestamp = date.getTime();

        if (typeof timestamp !== 'number' || Number.isNaN(timestamp)) return false;

        return date.toISOString().startsWith(dateString);
    }
});