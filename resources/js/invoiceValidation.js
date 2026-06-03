document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('invoiceForm');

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
        const invoiceNumber = document.getElementById('invoiceNumber');
        const invoiceDate = document.getElementById('invoiceDate');
        const customerName = document.getElementById('customerName');
        const totalAmount = document.getElementById('totalAmount');

        // Limpiar mensajes de error previos
        clearErrors();

        // Validar número de factura (no vacío y numérico)
        if (!invoiceNumber.value || isNaN(invoiceNumber.value)) {
            showError(invoiceNumber, 'El número de factura es obligatorio y debe ser numérico.');
            isValid = false;
        }

        // Validar fecha de factura (no vacío y formato de fecha)
        if (!invoiceDate.value || !isValidDate(invoiceDate.value)) {
            showError(invoiceDate, 'La fecha de factura es obligatoria y debe tener un formato válido (YYYY-MM-DD).');
            isValid = false;
        }

        // Validar nombre del cliente (no vacío)
        if (!customerName.value) {
            showError(customerName, 'El nombre del cliente es obligatorio.');
            isValid = false;
        }

        // Validar monto total (no vacío y numérico)
        if (!totalAmount.value || isNaN(totalAmount.value)) {
            showError(totalAmount, 'El monto total es obligatorio y debe ser numérico.');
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

    function isValidDate(dateString) {
        const regex = /^\d{4}-\d{2}-\d{2}$/;
        if (!dateString.match(regex)) return false;

        const date = new Date(dateString);
        const timestamp = date.getTime();

        if (typeof timestamp !== 'number' || Number.isNaN(timestamp)) return false;

        return date.toISOString().startsWith(dateString);
    }
});