function validarCaracteresEspeciales(input) {
    var pattern = /[<>;]/; 
    return !pattern.test(input.value);
}

function validarNumeroPositivo(input) {
    return input.value >= 0; 
}

function validarLongitudMaxima(input, maxLength) {
    return input.value.length <= maxLength;
}

function validarFormulario(formulario) {
    var camposTexto = formulario.querySelectorAll('input[type="text"], textarea');
    var camposNumericos = formulario.querySelectorAll('input[type="number"]');

    for (var campo of camposTexto) {
        if (!validarCaracteresEspeciales(campo)) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "Los campos no pueden contener caracteres especiales como <, >, ;",
            });
            return false; 
        }
    }

    for (var campo of camposNumericos) {
        if (!validarNumeroPositivo(campo)) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "Los valores numéricos no pueden ser negativos.",
            });
            return false; 
        }

        if (!validarLongitudMaxima(campo, 10)) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "No se permiten más de 10 dígitos en los campos numéricos.",
            });
            return false;
        }
    }

    return true; 
}

document.querySelectorAll('form').forEach(function (formulario) {
    formulario.addEventListener('submit', function (event) {
        if (!validarFormulario(formulario)) {
            event.preventDefault(); 
        }
    });
});

document.querySelectorAll('input[type="number"]').forEach(function (campo) {
    campo.addEventListener('input', function () {
        if (campo.value.length > 10) {
            campo.value = campo.value.slice(0, 10); 
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "No se permiten más de 10 dígitos.",
            });
        }

        if (campo.value < 0) {
            campo.value = ''; 
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "No se permiten números negativos.",
            });
        }
    });
});

document.querySelectorAll('input[type="text"]').forEach(function (campo) {
    campo.addEventListener('input', function () {
        if (campo.value.length > 25) {
            campo.value = campo.value.slice(0, 25); 
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "No se permiten más de 25 caracteres.",
            });
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (formulario) {
        formulario.addEventListener('submit', function (event) {
            let camposInvalidos = false;

            formulario.querySelectorAll('input[type="text"]').forEach(function (campo) {
                if (campo.value.trim() === '') {
                    camposInvalidos = true;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: "No se permiten campos vacíos o solo con espacios.",
                    });
                    campo.focus();  
                }
            });

            if (camposInvalidos) {
                event.preventDefault();
            }
        });
    });
});
