document.addEventListener('DOMContentLoaded', function() {
  // === BÚSQUEDA POR MES ===
  const searchInput = document.getElementById('searchInput');
  const table = document.getElementById('tablaElectricidad');
  const rows = table.getElementsByTagName('tr');
  const noResults = document.getElementById('noResults');

  searchInput.addEventListener('input', (event) => {
    const searchTerm = event.target.value;
    let found = false;

    // Recorremos las filas (saltando la cabecera)
    for (let i = 1; i < rows.length; i++) {
      const monthCell = rows[i].getElementsByTagName('td')[1]; // columna 1 = Mes
      const monthText = monthCell.textContent.trim();

      if (searchTerm === '' || monthText.includes(searchTerm)) {
        rows[i].style.display = '';
        if (searchTerm !== '') found = true;
      } else {
        rows[i].style.display = 'none';
      }
    }

    // Mostrar mensaje si no hay resultados
    if (searchTerm !== '' && !found) {
      noResults.style.display = 'block';
    } else {
      noResults.style.display = 'none';
    }
  });

  // === CARGAR DATOS EN MODAL DE EDICIÓN ===
  const editButtons = document.querySelectorAll('.btnEditar');
  editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('edit_id').value = btn.dataset.id;
      document.getElementById('edit_mes').value = btn.dataset.mes;
      document.getElementById('edit_kw').value = btn.dataset.kw;
      document.getElementById('edit_costo').value = btn.dataset.costo;
      document.getElementById('edit_percap').value = btn.dataset.percap;
      document.getElementById('edit_sud1').value = btn.dataset.sud1;
      document.getElementById('edit_sl172').value = btn.dataset.sl172;
      document.getElementById('edit_scid').value = btn.dataset.scid;
    });
  });

  // === VALIDACIÓN DE NÚMEROS POSITIVOS ===
  function validarNumeroPositivo(input) {
    const value = parseFloat(input.value);
    if (value < 0) {
      input.classList.add('is-invalid');
      return false;
    } else {
      input.classList.remove('is-invalid');
      return true;
    }
  }

  // Validar todos los campos numéricos en tiempo real
  const camposNumericos = document.querySelectorAll('input[type="number"]');
  camposNumericos.forEach(input => {
    input.addEventListener('input', function() {
      validarNumeroPositivo(this);
    });
    
    input.addEventListener('blur', function() {
      validarNumeroPositivo(this);
    });
  });

  // Validar formulario de AGREGAR antes de enviar
  const formAgregar = document.getElementById('formAgregar');
  if (formAgregar) {
    formAgregar.addEventListener('submit', function(event) {
      let esValido = true;
      const campos = this.querySelectorAll('input[type="number"]');
      
      campos.forEach(campo => {
        if (!validarNumeroPositivo(campo)) {
          esValido = false;
        }
      });
      
      if (!esValido) {
        event.preventDefault();
        alert('Por favor, corrija los campos marcados en rojo. Todos los valores numéricos deben ser positivos.');
      }
    });
  }

  // Validar formulario de EDITAR antes de enviar
  const formEditar = document.getElementById('formEditar');
  if (formEditar) {
    formEditar.addEventListener('submit', function(event) {
      let esValido = true;
      const campos = this.querySelectorAll('input[type="number"]');
      
      campos.forEach(campo => {
        if (!validarNumeroPositivo(campo)) {
          esValido = false;
        }
      });
      
      if (!esValido) {
        event.preventDefault();
        alert('Por favor, corrija los campos marcados en rojo. Todos los valores numéricos deben ser positivos.');
      }
    });
  }
});