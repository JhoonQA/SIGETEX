/* SIGETEX – comportamiento general de la interfaz */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // Menú lateral en pantallas pequeñas
    var toggle = document.querySelector('[data-sidebar-toggle]');
    var sidebar = document.getElementById('appSidebar');
    if (toggle && sidebar) {
      toggle.addEventListener('click', function () { sidebar.classList.toggle('open'); });
    }

    // Mostrar u ocultar contraseña
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
      button.addEventListener('click', function () {
        var input = document.getElementById(button.getAttribute('data-password-toggle'));
        if (!input) { return; }
        var visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        button.setAttribute('aria-pressed', String(!visible));
        button.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
      });
    });

    // Confirmación de acciones sensibles
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!window.confirm(form.getAttribute('data-confirm'))) { event.preventDefault(); }
      });
    });

    // Cierre automático de avisos
    document.querySelectorAll('[data-auto-dismiss]').forEach(function (alert) {
      window.setTimeout(function () {
        if (alert && alert.parentNode) { alert.parentNode.removeChild(alert); }
      }, 6000);
    });

    // Filas dinámicas del detalle del pedido
    var itemsBody = document.getElementById('orderItems');
    var addItem = document.getElementById('addItem');
    if (itemsBody && addItem) {
      addItem.addEventListener('click', function () {
        var template = itemsBody.querySelector('tr.item-row');
        if (!template) { return; }
        var clone = template.cloneNode(true);
        clone.querySelectorAll('input').forEach(function (input) { input.value = ''; });
        itemsBody.appendChild(clone);
      });
    }
  });
})();
