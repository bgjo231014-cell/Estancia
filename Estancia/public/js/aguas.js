document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistema de Gestión de Agua CECAM inicializado');
    
    // === BÚSQUEDA SINCRONIZADA PARA AMBAS TABLAS ===
    const searchInputRegistros = document.getElementById('searchInput');
    const tablaRegistros = document.querySelector('.table:first-of-type tbody');
    const tablaConsumos = document.getElementById('tablaConsumo');
    
    if (searchInputRegistros) {
        console.log(' Inicializando búsqueda sincronizada para ambas tablas');
        
        searchInputRegistros.addEventListener('input', function(event) {
            const searchTerm = event.target.value;
            console.log(`Buscando en ambas tablas para: ${searchTerm}`);
            
            // Buscar en tabla de REGISTROS (Descarga y Calidad)
            if (tablaRegistros) {
                buscarEnTabla(tablaRegistros, searchTerm, 0, 'noResultsRegistros', 11);
            }
            
            // Buscar en tabla de CONSUMOS
            if (tablaConsumos) {
                const tbodyConsumos = tablaConsumos.getElementsByTagName('tbody')[0];
                if (tbodyConsumos) {
                    buscarEnTabla(tbodyConsumos, searchTerm, 1, 'noResultsConsumos', 10);
                }
            }
        });
    }
    
    // === FUNCIÓN GENERALIZADA PARA BÚSQUEDA EN TABLAS ===
    function buscarEnTabla(tbody, searchTerm, columnaIndex, noResultsId, colspan) {
        const rows = tbody.getElementsByTagName('tr');
        let found = false;
        
        // Recorremos las filas
        for (let i = 0; i < rows.length; i++) {
            const dateCell = rows[i].getElementsByTagName('td')[columnaIndex];
            if (dateCell && dateCell.textContent) {
                const dateText = dateCell.textContent.trim();
                
                if (searchTerm === '' || dateText.includes(searchTerm)) {
                    rows[i].style.display = '';
                    rows[i].style.animation = 'fadeIn 0.3s ease';
                    if (searchTerm !== '') found = true;
                } else {
                    rows[i].style.display = 'none';
                }
            }
        }
        
        // Mostrar/ocultar mensaje de no resultados
        const noResults = document.getElementById(noResultsId);
        if (searchTerm !== '' && !found) {
            if (!noResults) {
                const noResultsRow = document.createElement('tr');
                noResultsRow.id = noResultsId;
                noResultsRow.innerHTML = `<td colspan="${colspan}" class="text-center text-muted py-4">
                    <i class="bi bi-search"></i> No se encontraron registros para "${searchTerm}"
                </td>`;
                tbody.appendChild(noResultsRow);
            }
        } else if (noResults) {
            noResults.remove();
        }
    }
    
    // === BÚSQUEDA INDIVIDUAL PARA CONSUMOS (backup) ===
    const searchInputConsumo = document.getElementById('searchInputConsumo');
    if (searchInputConsumo && tablaConsumos) {
        console.log(' Inicializando búsqueda individual para consumos');
        
        searchInputConsumo.addEventListener('input', function(event) {
            const searchTerm = event.target.value;
            const tbody = tablaConsumos.getElementsByTagName('tbody')[0];
            
            if (tbody) {
                buscarEnTabla(tbody, searchTerm, 1, 'noResultsConsumos', 10);
            }
        });
    }
    
    // === CARGAR DATOS EN MODAL DE EDICIÓN REGISTRO ===
    const editButtonsRegistro = document.querySelectorAll('.btnEditarRegistro');
    console.log(` Encontrados ${editButtonsRegistro.length} botones de edición para registros`);
    
    editButtonsRegistro.forEach(btn => {
        btn.addEventListener('click', () => {
            console.log(' Cargando datos en modal de edición de registro:', btn.dataset.id);
            
            document.getElementById('edit_id_registro').value = btn.dataset.id;
            document.getElementById('edit_periodo').value = btn.dataset.periodo;
            document.getElementById('edit_mc').value = btn.dataset.mc;
            document.getElementById('edit_dbo').value = btn.dataset.dbo;
            document.getElementById('edit_sst').value = btn.dataset.sst;
            document.getElementById('edit_nt').value = btn.dataset.nt;
            document.getElementById('edit_percap').value = btn.dataset.percap;
            
            const modal = new bootstrap.Modal(document.getElementById('modalEditarRegistro'));
            modal.show();
        });
    });
    
    // === CARGAR DATOS EN MODAL DE EDICIÓN CONSUMO ===
    const editButtonsConsumo = document.querySelectorAll('.btnEditarConsumo');
    console.log(`Encontrados ${editButtonsConsumo.length} botones de edición para consumos`);
    
    editButtonsConsumo.forEach(btn => {
        btn.addEventListener('click', () => {
            console.log('Cargando datos en modal de edición de consumo:', btn.dataset.id);
            
            document.getElementById('edit_id_consumo').value = btn.dataset.id;
            document.getElementById('edit_mes').value = btn.dataset.mes;
            document.getElementById('edit_mc_consumo').value = btn.dataset.mc;
            document.getElementById('edit_costo').value = btn.dataset.costo;
            document.getElementById('edit_percap_consumo').value = btn.dataset.percap;
            
            const modal = new bootstrap.Modal(document.getElementById('modalEditarConsumo'));
            modal.show();
        });
    });
    
    // === VALIDACIÓN MEJORADA DE FORMULARIOS ===
    const forms = document.querySelectorAll('form');
    console.log(` Encontrados ${forms.length} formularios para validación`);
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let valid = true;
            let firstInvalid = null;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add('is-invalid');
                    
                    if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('invalid-feedback')) {
                        const feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback';
                        feedback.textContent = 'Este campo es obligatorio';
                        input.parentNode.appendChild(feedback);
                    }
                    
                    if (!firstInvalid) firstInvalid = input;
                } else {
                    input.classList.remove('is-invalid');
                    const feedback = input.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.remove();
                    }
                }
            });
            
            if (!valid) {
                e.preventDefault();
                console.log(' Validación de formulario fallida');
                
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                    firstInvalid.focus();
                }
                
                showAlert('Por favor, complete todos los campos obligatorios.', 'warning');
            } else {
                console.log(' Formulario validado correctamente');
                showAlert('Procesando información...', 'success');
            }
        });
    });
    
    // === FUNCIÓN PARA MOSTRAR ALERTAS MEJORADAS ===
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
            border-radius: 8px;
        `;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
    
    // === MEJORAS EN LA INTERACCIÓN DE TABLAS ===
    const tables = document.querySelectorAll('.table');
    tables.forEach(table => {
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 4px 12px rgba(25, 135, 84, 0.15)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    });
    
    // === CONFIRMACIÓN MEJORADA PARA ELIMINACIÓN ===
    const deleteButtons = document.querySelectorAll('a[onclick*="confirm"]');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const message = this.getAttribute('onclick').match(/'([^']+)'/)[1];
            if (!confirm(message)) {
                e.preventDefault();
                console.log(' Eliminación cancelada por el usuario');
            } else {
                console.log(' Eliminación confirmada');
                showAlert('Registro eliminado correctamente', 'success');
            }
        });
    });
    
    console.log(' Todas las funcionalidades de gestión de agua han sido inicializadas');
});

// === FUNCIONES GLOBALES ADICIONALES ===
function formatNumber(value) {
    return new Intl.NumberFormat('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(value);
}

function calculatePercentage(partial, total) {
    if (total === 0) return 0;
    return (partial / total) * 100;
}