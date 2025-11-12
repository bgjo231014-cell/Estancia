// ==============================
// comunidad.js
// ==============================

// Espera a que el DOM cargue
document.addEventListener('DOMContentLoaded', () => {

  // ==============================
  // FILTRO POR AÑO
  // ==============================
  const searchInput = document.getElementById('searchInput');
  const tables = document.querySelectorAll('.tabla-comunidad tbody');

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const year = searchInput.value.trim();
      let found = false;

      tables.forEach(tbody => {
        [...tbody.rows].forEach(row => {
          const rowYear = row.getAttribute('data-year') || '';
          if (!year || rowYear.startsWith(year)) {
            row.style.display = '';
            found = true;
          } else {
            row.style.display = 'none';
          }
        });
      });

      const noResults = document.getElementById('noResults');
      if (noResults) {
        noResults.style.display = (year && !found) ? 'block' : 'none';
      }
    });
  }

  // ==============================
  // RELLENAR MODAL DE EDITAR
  // ==============================
  const btnsEditar = document.querySelectorAll('.btnEditar');

  btnsEditar.forEach(btn => {
    btn.addEventListener('click', () => {
      const get = attr => btn.getAttribute('data-' + attr) || '';

      const fields = [
        'id', 'año',
        'mes_1', 'mes_2', 'mes_3',
        'admvo_1', 'admvo_2', 'admvo_3',
        'ptc_1', 'ptc_2', 'ptc_3',
        'honorarios_1', 'honorarios_2', 'honorarios_3',
        'pa_1', 'pa_2', 'pa_3',
        'jardin_1', 'jardin_2', 'jardin_3',
        'limpieza_1', 'limpieza_2', 'limpieza_3',
        'mantto_1', 'mantto_2', 'mantto_3',
        'vigilancia_1', 'vigilancia_2', 'vigilancia_3',
        'licenciatura_1', 'licenciatura_2', 'licenciatura_3',
        'posgrado_1', 'posgrado_2', 'posgrado_3'
      ];

      fields.forEach(f => {
        const el = document.getElementById('edit_' + f);
        if (el) el.value = get(f);
      });
    });
  });

  // ==============================
  // GRÁFICA DE PASTEL DE TOTALES
  // ==============================
  const tablas = document.querySelectorAll('.tabla-comunidad');
  if (tablas.length > 0) {
    const tablaTotales = tablas[tablas.length - 1]; // última
    const filasTotales = tablaTotales.querySelectorAll('tbody tr');

    if (filasTotales.length > 0) {
      const ultimaFila = filasTotales[filasTotales.length - 1];
      const celdas = ultimaFila.querySelectorAll('td');

      if (celdas.length >= 3) {
        const total1 = parseFloat(celdas[0].textContent) || 0;
        const total2 = parseFloat(celdas[1].textContent) || 0;
        const total3 = parseFloat(celdas[2].textContent) || 0;

        const canvas = document.getElementById('graficaTotales');

        if (canvas && typeof Chart !== 'undefined') {
          new Chart(canvas, {
            type: 'pie',
            data: {
              labels: ['Total Personal primer mes', 'Total Personal segundo mes', 'Total Personal tercer mes'],
              datasets: [{
                label: 'Totales de Personal',
                data: [total1, total2, total3],
                backgroundColor: [
                  'rgba(138, 233, 14, 0.96)',
                  'rgba(2, 63, 7, 0.6)',
                  'rgba(75, 192, 91, 0.6)'
                ],
                borderColor: ['#ffffff'],
                borderWidth: 2
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'right',
                  labels: {
                    font: { size: 14, family: 'Poppins, sans-serif' },
                    color: '#333'
                  }
                },
                title: {
                  display: true,
                  text: 'Comparativa de Totales por Grupo',
                  font: { size: 16, weight: 'bold' },
                  color: '#000'
                },
                tooltip: {
                  bodyFont: { size: 12 },
                  titleFont: { size: 14 }
                }
              }
            }
          });
        }
      }
    }
  }

  // ==============================
  // FUNCIONES PARA GESTIÓN DE MIEMBROS
  // ==============================
  // Agregar miembro
  const btnsAgregar = document.querySelectorAll('.btnAgregarMiembro');
  btnsAgregar.forEach(btn => {
    btn.addEventListener('click', () => {
      const comunidadId = btn.getAttribute('data-comunidad-id');
      const usuarioId = document.getElementById(`inputUsuario_${comunidadId}`).value;
      if (!usuarioId) return alert('Selecciona un usuario');

      fetch(`/api/comunidad/${comunidadId}/miembro`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ usuarioId })
      })
      .then(res => res.json())
      .then(data => {
        alert('Miembro agregado correctamente');
        location.reload();
      })
      .catch(err => console.error(err));
    });
  });

  // Remover miembro
  const btnsRemover = document.querySelectorAll('.btnRemoverMiembro');
  btnsRemover.forEach(btn => {
    btn.addEventListener('click', () => {
      const comunidadId = btn.getAttribute('data-comunidad-id');
      const usuarioId = btn.getAttribute('data-usuario-id');

      fetch(`/api/comunidad/${comunidadId}/miembro/${usuarioId}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => {
          alert('Miembro removido correctamente');
          location.reload();
        })
        .catch(err => console.error(err));
    });
  });

});
