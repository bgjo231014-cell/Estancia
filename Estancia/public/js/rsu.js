document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 RSU System initialized');

    // ======= INICIALIZAR COMPONENTES =======
    inicializarBusqueda();
    inicializarBotonesEditar();
    inicializarGraficas();
    inicializarValidaciones();
    inicializarEfectosVisuales();
    manejarNotificacionesURL();

    // ======= BÚSQUEDA POR MES =======
    function inicializarBusqueda() {
        const searchInput = document.getElementById('searchInput');
        const rows = document.querySelectorAll('.tabla-rsu-1 tbody tr, .tabla-rsu-2 tbody tr, .tabla-metricas tbody tr');

        if (searchInput && rows.length > 0) {
            searchInput.addEventListener('input', function() {
                const searchValue = this.value;
                let resultados = 0;

                rows.forEach(row => {
                    const mes = row.getAttribute('data-mes');
                    if (searchValue === '' || mes.includes(searchValue)) {
                        row.style.display = '';
                        resultados++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                console.log(`🔍 Filtro aplicado: ${searchValue}, Resultados: ${resultados}`);
                
                // Actualizar gráfica con los registros filtrados
                inicializarGraficas();
            });
        }
    }

    // ======= BOTONES EDITAR =======
    function inicializarBotonesEditar() {
        const editButtons = document.querySelectorAll('.btnEditar');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                console.log('✏️ Editando registro RSU...');
                
                // Llenar formulario con datos del registro
                document.getElementById('edit_id').value = this.getAttribute('data-id');
                document.getElementById('edit_mes').value = this.getAttribute('data-mes');
                document.getElementById('edit_papel_kg').value = this.getAttribute('data-papel_kg');
                document.getElementById('edit_periodico_kg').value = this.getAttribute('data-periodico_kg');
                document.getElementById('edit_toalla_manos_kg').value = this.getAttribute('data-toalla_manos_kg');
                document.getElementById('edit_carton_kg').value = this.getAttribute('data-carton_kg');
                document.getElementById('edit_pet_kg').value = this.getAttribute('data-pet_kg');
                document.getElementById('edit_otros_plasticos_kg').value = this.getAttribute('data-otros_plasticos_kg');
                document.getElementById('edit_vidrio_kg').value = this.getAttribute('data-vidrio_kg');
                document.getElementById('edit_aluminio_kg').value = this.getAttribute('data-aluminio_kg');
                document.getElementById('edit_hojalata_kg').value = this.getAttribute('data-hojalata_kg');
                document.getElementById('edit_fierro_kg').value = this.getAttribute('data-fierro_kg');
            });
        });
    }

    // ======= GRÁFICAS INTERACTIVAS =======
    function inicializarGraficas() {
        const ctx = document.getElementById('graficaMateriales');
        if (!ctx) {
            console.error('❌ No se encontró el elemento canvas para la gráfica');
            return;
        }

        const datos = obtenerDatosDeTablas();
        console.log('📊 Datos obtenidos para gráfica:', datos);

        if (datos.totalGeneral > 0) {
            crearGraficaMateriales(ctx, datos);
        } else {
            ctx.parentNode.innerHTML = '<div class="alert alert-info text-center">📝 No hay datos suficientes para mostrar la gráfica.</div>';
            console.log('📝 No hay datos suficientes para la gráfica');
        }
    }

    function obtenerDatosDeTablas() {
        const rowsTabla1 = document.querySelectorAll('.tabla-rsu-1 tbody tr:not([style*="display: none"])');
        const rowsTabla2 = document.querySelectorAll('.tabla-rsu-2 tbody tr:not([style*="display: none"])');

        console.log(`📋 Filas encontradas - Tabla1: ${rowsTabla1.length}, Tabla2: ${rowsTabla2.length}`);

        let datos = {
            papel: 0,
            periodico: 0,
            toallas: 0,
            carton: 0,
            pet: 0,
            otrosPlasticos: 0,
            vidrio: 0,
            aluminio: 0,
            hojalata: 0,
            fierro: 0,
            totalGeneral: 0
        };

        // Primera tabla (hasta aluminio)
        rowsTabla1.forEach(row => {
            const celdas = row.querySelectorAll('td');
            console.log('📄 Procesando fila tabla 1:', celdas.length + ' celdas');
            
            if (celdas.length >= 9) {
                datos.papel         += parseFloat(celdas[1].textContent) || 0;
                datos.periodico     += parseFloat(celdas[2].textContent) || 0;
                datos.toallas       += parseFloat(celdas[3].textContent) || 0;
                datos.carton        += parseFloat(celdas[4].textContent) || 0;
                datos.pet           += parseFloat(celdas[5].textContent) || 0;
                datos.otrosPlasticos+= parseFloat(celdas[6].textContent) || 0;
                datos.vidrio        += parseFloat(celdas[7].textContent) || 0;
                datos.aluminio      += parseFloat(celdas[8].textContent) || 0;
            }
        });

        // Segunda tabla (resto)
        rowsTabla2.forEach(row => {
            const celdas = row.querySelectorAll('td');
            console.log('📄 Procesando fila tabla 2:', celdas.length + ' celdas');
            
            if (celdas.length >= 3) {
                datos.hojalata      += parseFloat(celdas[0].textContent) || 0;
                datos.fierro        += parseFloat(celdas[1].textContent) || 0;
                datos.totalGeneral  += parseFloat(celdas[2].textContent) || 0;
            }
        });

        console.log('📊 Totales calculados:', datos);
        return datos;
    }

    function crearGraficaMateriales(ctx, datos) {
        // Destruir gráfica anterior si existe
        if (window.graficaMateriales) {
            window.graficaMateriales.destroy();
        }

        // Verificar que hay datos para mostrar
        const datosArray = [
            datos.papel,
            datos.periodico,
            datos.toallas,
            datos.carton,
            datos.pet,
            datos.otrosPlasticos,
            datos.vidrio,
            datos.aluminio,
            datos.hojalata,
            datos.fierro
        ];

        const tieneDatos = datosArray.some(valor => valor > 0);
        
        if (!tieneDatos) {
            ctx.parentNode.innerHTML = '<div class="alert alert-info text-center">📝 No hay datos de materiales reciclados para mostrar en la gráfica.</div>';
            return;
        }

        window.graficaMateriales = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: [
                    '📄 Papel', 
                    '📰 Periódico', 
                    '🧻 Toallas', 
                    '📦 Cartón', 
                    '🥤 PET', 
                    '🔄 Otros Plásticos', 
                    '🍶 Vidrio', 
                    '🥫 Aluminio', 
                    '🥫 Hojalata', 
                    '🔩 Fierro'
                ],
                datasets: [{
                    data: datosArray,
                    backgroundColor: [
                        '#3498db', '#2980b9', '#1abc9c', '#27ae60',
                        '#f1c40f', '#f39c12', '#e74c3c', '#e67e22',
                        '#9b59b6', '#34495e'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { 
                            font: { 
                                size: 12, 
                                family: 'system-ui, -apple-system, sans-serif',
                                weight: '600' 
                            },
                            padding: 15
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const porcentaje = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value.toFixed(2)} kg (${porcentaje}%)`;
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Distribución de Materiales Reciclados',
                        font: { 
                            family: 'system-ui, -apple-system, sans-serif', 
                            size: 16, 
                            weight: 'bold' 
                        },
                        color: '#2c3e50',
                        padding: 20
                    }
                },
                animation: { 
                    animateScale: true, 
                    animateRotate: true,
                    duration: 1000
                }
            }
        });

        console.log('📈 Gráfica creada exitosamente');
    }

    // ======= VALIDACIONES =======
    function inicializarValidaciones() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validarFormulario(this)) {
                    e.preventDefault();
                }
            });
        });
    }

    function validarFormulario(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = 'red';
                isValid = false;
            } else {
                field.style.borderColor = '';
            }
        });
        return isValid;
    }

    // ======= EFECTOS VISUALES =======
    function inicializarEfectosVisuales() {
        const cards = document.querySelectorAll('.impacto-card');
        cards.forEach((card, index) => {
            setTimeout(() => card.classList.add('fade-in'), index * 200);
        });
    }

    // ======= NOTIFICACIONES =======
    function manejarNotificacionesURL() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            let mensaje = '';
            switch(urlParams.get('success')) {
                case 'creado': mensaje = 'Registro creado exitosamente'; break;
                case 'editado': mensaje = 'Registro actualizado exitosamente'; break;
                case 'eliminado': mensaje = 'Registro eliminado exitosamente'; break;
            }
            if (mensaje) {
                // Usar alert temporalmente
                alert('✅ ' + mensaje);
            }
        }
    }

    console.log('🎯 Sistema RSU completamente inicializado');
});