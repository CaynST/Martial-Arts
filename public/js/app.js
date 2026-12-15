(function () {
  'use strict';

  // Validación de campos en el cliente: los mensajes definitivos los pone el servidor.
  document.querySelectorAll('form[data-validar]').forEach(function (form) {
    form.setAttribute('novalidate', 'novalidate');

    form.addEventListener('submit', function (evento) {
      var invalido = null;

      form.querySelectorAll('input, select, textarea').forEach(function (campo) {
        if (!campo.willValidate) return;

        var error = campo.closest('.campo')?.querySelector('[data-error-campo]');
        var mensaje = '';

        if (campo.validity.valueMissing) {
          mensaje = 'Este campo es obligatorio.';
        } else if (campo.validity.tooShort) {
          mensaje = 'Usá al menos ' + campo.minLength + ' caracteres.';
        } else if (campo.validity.tooLong) {
          mensaje = 'Usá como máximo ' + campo.maxLength + ' caracteres.';
        } else if (campo.validity.rangeUnderflow) {
          mensaje = 'El valor mínimo es ' + campo.min + '.';
        } else if (campo.validity.rangeOverflow) {
          mensaje = 'El valor máximo es ' + campo.max + '.';
        } else if (campo.validity.typeMismatch || campo.validity.patternMismatch) {
          mensaje = campo.dataset.errorFormato || 'Revisá el formato de este campo.';
        }

        if (mensaje) {
          campo.setAttribute('aria-invalid', 'true');
          if (error) error.textContent = mensaje;
          if (!invalido) invalido = campo;
        } else {
          campo.removeAttribute('aria-invalid');
          if (error) error.textContent = '';
        }
      });

      if (invalido) {
        evento.preventDefault();
        invalido.focus();
      }
    });

    form.querySelectorAll('input, select, textarea').forEach(function (campo) {
      campo.addEventListener('input', function () {
        if (!campo.validity.valid) return;
        campo.removeAttribute('aria-invalid');
        var error = campo.closest('.campo')?.querySelector('[data-error-campo]');
        if (error) error.textContent = '';
      });
    });
  });

  // Confirmación de acciones destructivas.
  document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
      if (!window.confirm(form.dataset.confirmar)) {
        evento.preventDefault();
      }
    });
  });

  // Contador de caracteres opcional.
  document.querySelectorAll('[data-contador]').forEach(function (campo) {
    var salida = document.getElementById(campo.dataset.contador);
    if (!salida) return;

    var actualizar = function () {
      salida.textContent = campo.value.length + ' / ' + campo.maxLength;
    };

    campo.addEventListener('input', actualizar);
    actualizar();
  });
})();
