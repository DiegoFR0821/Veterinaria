/* ESTE ES CÓDIGO JAVASCRIPT/PHP PARA EL CONTROLADOR */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- Referencias de Elementos de Modal y Opciones (CRUD) ---
    const crudModal = document.getElementById('crud-modal'); // Modal principal
    const crudModalContent = document.getElementById('crud-modal-content');
    
    // Elementos del Nuevo Modal de Opciones por Día
    const dayOptionsModal = document.getElementById('day-options-modal'); 
    const dayOptionsContent = document.getElementById('day-options-content');
    const selectedDayDateSpan = document.getElementById('selected-day-date');
    const optionEditBtn = document.getElementById('option-edit');
    const optionDeleteBtn = document.getElementById('option-delete');

    // --- Referencias a los campos de Cliente/Mascota (solo clientes registrados) ---
    const selectMascotaRegistrada = document.getElementById('id_mascota_registrada');
    const selectUsuarioRegistrado = document.getElementById('id_usuario_registrado');

    
    // --- LÓGICA DE GESTIÓN DE CLIENTES/MASCOTAS DINÁMICOS ---
    
    function setupClientRegisteredOnly() {
        // Lógica para cargar mascotas cuando se selecciona un cliente registrado
        if (selectUsuarioRegistrado) {
            selectUsuarioRegistrado.addEventListener('change', function() {
                const userId = this.value;
                if (selectMascotaRegistrada) selectMascotaRegistrada.innerHTML = '<option value="">Cargando Mascotas...</option>';

                if (userId) {
                    // Llamada al endpoint para obtener mascotas del usuario
                    fetch('../Controller/citas_api.php?action=get_mascotas&id_usuario=' + encodeURIComponent(userId))
                        .then(r => r.json())
                        .then(data => {
                            if (!selectMascotaRegistrada) return;
                            if (data.ok) {
                                const mascotas = data.mascotas || [];
                                if (mascotas.length === 0) {
                                    selectMascotaRegistrada.disabled = true;
                                    selectMascotaRegistrada.classList.add('bg-gray-100', 'dark:bg-gray-600/50');
                                    selectMascotaRegistrada.innerHTML = '<option value="">No tiene mascotas registradas</option>';
                                } else {
                                    selectMascotaRegistrada.disabled = false;
                                    selectMascotaRegistrada.classList.remove('bg-gray-100', 'dark:bg-gray-600/50');
                                    selectMascotaRegistrada.innerHTML = '<option value="">Seleccione una Mascota</option>';
                                    mascotas.forEach(m => {
                                        const opt = document.createElement('option');
                                        opt.value = m.id;
                                        opt.textContent = m.nombre;
                                        selectMascotaRegistrada.appendChild(opt);
                                    });
                                }
                            } else {
                                selectMascotaRegistrada.disabled = true;
                                selectMascotaRegistrada.innerHTML = '<option value="">Error cargando mascotas</option>';
                            }
                        })
                        .catch(err => {
                            if (selectMascotaRegistrada) selectMascotaRegistrada.innerHTML = '<option value="">Error al conectar</option>';
                            console.error('Error fetching mascotas:', err);
                        });
                } else {
                    if (selectMascotaRegistrada) {
                        selectMascotaRegistrada.disabled = true;
                        selectMascotaRegistrada.classList.add('bg-gray-100', 'dark:bg-gray-600/50');
                        selectMascotaRegistrada.innerHTML = '<option value="">Seleccione un Cliente primero</option>';
                    }
                }
            });
        }

        // Cargar clientes y servicios desde la API
        function loadInitialData() {
            // Clientes
            if (selectUsuarioRegistrado) {
                selectUsuarioRegistrado.innerHTML = '<option value="">Cargando clientes...</option>';
                fetch('../Controller/citas_api.php?action=get_clients')
                    .then(r => r.json())
                    .then(data => {
                        if (!selectUsuarioRegistrado) return;
                        if (data.ok) {
                            selectUsuarioRegistrado.innerHTML = '<option value="">Seleccione un Cliente</option>';
                            data.clients.forEach(c => {
                                const opt = document.createElement('option');
                                opt.value = c.id;
                                opt.textContent = c.nombres_completos;
                                selectUsuarioRegistrado.appendChild(opt);
                            });
                        } else {
                            selectUsuarioRegistrado.innerHTML = '<option value="">Error cargando clientes</option>';
                        }
                    }).catch(err => {
                        console.error('Error cargando clientes:', err);
                        if (selectUsuarioRegistrado) selectUsuarioRegistrado.innerHTML = '<option value="">Error al conectar</option>';
                    });
            }

            // Servicios
            const selectServicio = document.getElementById('id_servicio');
            if (selectServicio) {
                selectServicio.innerHTML = '<option value="">Cargando servicios...</option>';
                fetch('../Controller/citas_api.php?action=get_servicios')
                    .then(r => r.json())
                    .then(data => {
                        if (!selectServicio) return;
                        if (data.ok) {
                            selectServicio.innerHTML = '<option value="">Seleccione un Servicio</option>';
                            data.servicios.forEach(s => {
                                const opt = document.createElement('option');
                                opt.value = s.id;
                                opt.textContent = s.nombre;
                                selectServicio.appendChild(opt);
                            });
                        } else {
                            selectServicio.innerHTML = '<option value="">Error cargando servicios</option>';
                        }
                    }).catch(err => {
                        console.error('Error cargando servicios:', err);
                        if (selectServicio) selectServicio.innerHTML = '<option value="">Error al conectar</option>';
                    });
            }
        }

        return {
            load: loadInitialData
        };
    }

    const clientToggleUtility = setupClientRegisteredOnly();

    // Función para abrir el modal principal (CRUD) - MODIFICADA para recibir fecha y aplicar transición
    function openModal(action, title, initialDate = null) {
        closeDayOptionsModal(); 
        
        // Reiniciar el formulario y el estado del modal (para Add)
        document.getElementById('cita-form').reset();
        document.getElementById('crud-modal-title').textContent = title;
        document.getElementById('crud-action-text').textContent = action.charAt(0).toUpperCase() + action.slice(1);
        
        // Lógica para el botón de eliminar y la acción
        if (action === 'delete') {
            document.getElementById('delete-crud-btn').classList.remove('hidden');
            document.getElementById('confirm-btn-text').textContent = 'Confirmar Eliminación';
        } else if (action === 'edit') {
            document.getElementById('delete-crud-btn').classList.remove('hidden');
            document.getElementById('confirm-btn-text').textContent = 'Guardar Cambios';
            // Lógica para cargar los datos de la cita a editar (Simulación)
        } else { // action === 'add' || action === 'view'
            document.getElementById('delete-crud-btn').classList.add('hidden');
            document.getElementById('confirm-btn-text').textContent = 'Confirmar Cita';
        }

        // Inicializar datos dinámicos (clientes y mascotas)
        clientToggleUtility.load();

        // Pre-llenar fecha si viene del calendario
        if (initialDate) {
            document.getElementById('fecha_cita').value = initialDate;
            document.getElementById('hora_cita').value = '09:00'; // Hora por defecto
        }

        // Mostrar el modal con transición
        crudModal.classList.remove('hidden');
        setTimeout(() => {
            crudModalContent.classList.remove('scale-95', 'opacity-0');
            crudModalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        
        console.log(`Abriendo modal para la acción: ${action}`);
    }

    // Función para cerrar el modal de opciones de día
    function closeDayOptionsModal() {
        dayOptionsModal.classList.add('hidden');
    }

    // --- Lógica del Calendario y Navegación ---
    
    let currentYear;
    let currentMonth; // 0 = Enero, 11 = Diciembre
    const MIN_YEAR = 2022;
    const MONTH_NAMES = [
        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
    ];
    
    const calendarTitle = document.getElementById('calendar-title');
    const calendarGrid = document.getElementById('main-calendar-grid');
    const prevBtn = document.getElementById('prev-month-btn');

    // **NUEVA FUNCIÓN** para manejar el clic en cualquier casilla de día del calendario
    function handleDayClick(event) {
        const cell = event.currentTarget;
        const day = cell.getAttribute('data-day');
        const month = cell.getAttribute('data-month');
        const year = cell.getAttribute('data-year');
        
        // Formatear la fecha a ISO (YYYY-MM-DD) para el input type="date"
        const dateStringISO = `${year}-${String(parseInt(month) + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        
        // Determinar si la celda tiene citas
        const hasAppointments = cell.getAttribute('data-has-appointments') === 'true';
        
        const dateString = `${day} de ${MONTH_NAMES[parseInt(month)]} del ${year}`;
        selectedDayDateSpan.textContent = dateString;

        // Almacenar la fecha en el botón de Agregar
        document.getElementById('option-add').setAttribute('data-date', dateStringISO);

        // Lógica de Opciones: Mostrar u ocultar Editar/Eliminar
        if (hasAppointments) {
            optionEditBtn.classList.remove('hidden');
            optionDeleteBtn.classList.remove('hidden');
            // Almacenar la fecha en los otros botones también para referencia
            optionEditBtn.setAttribute('data-date', dateStringISO);
            optionDeleteBtn.setAttribute('data-date', dateStringISO); 

            // Simulación: le pasamos una ID temporal
            optionEditBtn.setAttribute('data-cita-id', 'cita-temp-1'); 
            optionDeleteBtn.setAttribute('data-cita-id', 'cita-temp-1'); 
        } else {
            optionEditBtn.classList.add('hidden');
            optionDeleteBtn.classList.add('hidden');
        }

        // Mostrar el modal de opciones
        openDayOptionsModal(event);
    }

    // **NUEVA FUNCIÓN** para abrir y posicionar el modal de opciones de día
    function openDayOptionsModal(event) {
        const rect = event.currentTarget.getBoundingClientRect();
        
        // Posicionar el modal cerca de la celda clickeada
        const posX = rect.left + window.scrollX;
        const posY = rect.bottom + window.scrollY + 5;
        
        dayOptionsContent.style.position = 'absolute';
        dayOptionsContent.style.top = `${posY}px`;
        dayOptionsContent.style.left = `${posX}px`;
        
        dayOptionsModal.classList.remove('hidden');
    }

    // Función principal para renderizar el calendario (Mantenida)
    function renderCalendar(year, month) {
        
        // 1. Actualizar Título
        calendarTitle.textContent = `${MONTH_NAMES[month]} ${year}`;

        // 2. Limpiar días (manteniendo las cabeceras de días de la semana)
        while (calendarGrid.children.length > 7) {
            calendarGrid.removeChild(calendarGrid.lastChild);
        }
        
        // 3. Cálculos de fechas
        const firstDayOfMonth = new Date(year, month, 1).getDay(); // 0 = Domingo, 6 = Sábado
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();
        
        // Días del mes anterior (de gris)
        for (let i = 0; i < firstDayOfMonth; i++) {
            const dayNum = daysInPrevMonth - firstDayOfMonth + i + 1;
            const cell = document.createElement('div');
            cell.className = 'h-28 p-1 text-gray-400 border-r border-b border-gray-200 dark:border-gray-700';
            cell.textContent = dayNum;
            calendarGrid.appendChild(cell);
        }

        // Días del mes actual
        for (let day = 1; day <= daysInMonth; day++) {
            const cell = document.createElement('div');
            
            // Añadir atributos para que el click handler funcione
            cell.setAttribute('data-day', day);
            cell.setAttribute('data-month', month);
            cell.setAttribute('data-year', year);

            // Simulación de día activo (Día 25 de Mayo, 2025)
            if (day === 25 && year === 2025 && month === 4) { // Month 4 is May
                cell.setAttribute('data-has-appointments', 'true'); // <-- Cita registrada
                cell.className = 'calendar-day h-28 p-1 border-r border-b border-gray-200 dark:border-gray-700 bg-blue-100 dark:bg-blue-900/40 font-bold text-lg flex flex-col items-start hover:bg-blue-200 cursor-pointer';
                cell.innerHTML = `
                    ${day}
                    <div class="w-full text-xs mt-1 space-y-0.5 pointer-events-none">
                        <div class="px-1 py-0.5 rounded text-white bg-blue-500 truncate text-xs">Max - 10:00</div>
                        <div class="px-1 py-0.5 rounded text-white bg-yellow-500 truncate text-xs">Luna - 11:30</div>
                        <div class="px-1 py-0.5 rounded text-white bg-green-500 truncate text-xs">Rocky - 13:00</div>
                    </div>
                `;
            } else {
                cell.setAttribute('data-has-appointments', 'false'); // <-- Casilla vacía
                cell.className = 'calendar-day h-28 p-1 border-r border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer';
                cell.textContent = day;
            }

            // **AGREGAR EL EVENT LISTENER PARA MANEJAR EL CLIC**
            cell.addEventListener('click', handleDayClick);

            calendarGrid.appendChild(cell);
        }
        
        // Días del mes siguiente (de gris)
        const totalCells = calendarGrid.children.length - 7;
        const remainder = totalCells % 7;
        const cellsToAdd = remainder === 0 ? 0 : 7 - remainder;
        
        for (let i = 1; i <= cellsToAdd; i++) {
            const cell = document.createElement('div');
            cell.className = 'h-28 p-1 text-gray-400 border-r border-b border-gray-200 dark:border-gray-700';
            cell.textContent = i;
            calendarGrid.appendChild(cell);
        }

        // 4. Actualizar estado global
        currentYear = year;
        currentMonth = month;
        
        // 5. Aplicar límite de retroceso (MIN_YEAR)
        const isMinYear = currentYear === MIN_YEAR && currentMonth === 0;
        
        prevBtn.disabled = isMinYear;
        prevBtn.classList.toggle('opacity-50', isMinYear);
        prevBtn.classList.toggle('cursor-not-allowed', isMinYear);
    }

    // Handler de navegación
    function navigateCalendar(direction) {
        let newMonth = currentMonth + direction;
        let newYear = currentYear;

        if (newMonth > 11) {
            newMonth = 0;
            newYear++;
        } else if (newMonth < 0) {
            newMonth = 11;
            newYear--;
        }

        // Aplicar el límite de retroceso (Enero 2022)
        if (newYear < MIN_YEAR) {
            newYear = MIN_YEAR;
            newMonth = 0;
        }
        
        renderCalendar(newYear, newMonth);
    }

    // Inicialización del Calendario (Mes y Año Actual)
    const today = new Date();
    renderCalendar(today.getFullYear(), today.getMonth()); 
    
    // Event Listeners para Navegación
    prevBtn.addEventListener('click', () => {
        navigateCalendar(-1);
    });
    
    document.getElementById('next-month-btn').addEventListener('click', () => {
        navigateCalendar(1);
    });
    
    // --- Lógica de Botones de Cabecera (CRUD) ---
    
    // Botones de cabecera (si existen) — se protegen para evitar errores si fueron eliminados en el HTML
    const btnOpenCrudAdd = document.getElementById('btn-open-crud-add');
    if (btnOpenCrudAdd) {
        btnOpenCrudAdd.addEventListener('click', () => openModal('add', 'Agendar Nueva Cita', null));
    }

    const btnOpenCrudEdit = document.getElementById('btn-open-crud-edit');
    if (btnOpenCrudEdit) {
        btnOpenCrudEdit.addEventListener('click', () => alert('Se debe seleccionar una cita del calendario o la lista de la derecha para poder Editar.'));
    }

    const btnOpenCrudDeleteMain = document.getElementById('btn-open-crud-delete-main');
    if (btnOpenCrudDeleteMain) {
        btnOpenCrudDeleteMain.addEventListener('click', () => alert('Se debe seleccionar una cita del calendario o la lista de la derecha para poder Eliminar.'));
    }
    
    // Simulación de cierre de modal (para demostración)
    document.getElementById('close-modal-btn').addEventListener('click', () => {
        crudModalContent.classList.remove('scale-100', 'opacity-100');
        crudModalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            crudModal.classList.add('hidden');
        }, 300); // Esperar que termine la transición
    });
    
    // Botón de Confirmación/Guardar — envía a API para crear la cita
    document.getElementById('confirm-crud-btn').addEventListener('click', (e) => {
        e.preventDefault();

        const form = document.getElementById('cita-form');
        if (!form.reportValidity()) return;

        // Recolectar datos
        const id_usuario = (document.getElementById('id_usuario_registrado') || {}).value;
        const id_mascota = (document.getElementById('id_mascota_registrada') || {}).value;
        const id_servicio = (document.getElementById('id_servicio') || {}).value;
        const fecha_cita = (document.getElementById('fecha_cita') || {}).value;
        const hora_cita = (document.getElementById('hora_cita') || {}).value;
        const motivo = (document.getElementById('motivo') || {}).value;

        if (!id_usuario || !id_mascota || !id_servicio || !fecha_cita || !hora_cita) {
            alert('Por favor complete todos los campos obligatorios.');
            return;
        }

        const payload = new FormData();
        payload.append('id_usuario', id_usuario);
        payload.append('id_mascota', id_mascota);
        payload.append('id_servicio', id_servicio);
        payload.append('fecha_cita', fecha_cita);
        payload.append('hora_cita', hora_cita);
        payload.append('motivo', motivo);

        // Enviar al endpoint
        fetch('../Controller/citas_api.php?action=create_cita', {
            method: 'POST',
            body: payload
        }).then(r => r.json())
        .then(data => {
            if (data.ok) {
                alert('Cita guardada correctamente.');
                document.getElementById('close-modal-btn').click();
                // Opcional: refrescar el calendario (volver a renderizar con nuevas citas)
                // Por ahora sólo dejamos la lógica para que el desarrollador la implemente según cómo quiera obtener citas
            } else {
                alert('Error: ' + (data.msg || 'No se pudo guardar la cita'));
            }
        }).catch(err => {
            console.error('Error al crear cita:', err);
            alert('Error al conectar con el servidor.');
        });
    });


    // Eventos para los botones de las tarjetas de citas 
    document.querySelectorAll('.btn-view-appointment').forEach(button => {
        button.addEventListener('click', () => openModal('view', 'Ver Detalles de Cita'));
    });
    document.querySelectorAll('.btn-open-crud-edit').forEach(button => {
        button.addEventListener('click', () => openModal('edit', 'Editar Cita'));
    });
    document.querySelectorAll('.btn-open-crud-delete').forEach(button => {
        button.addEventListener('click', () => openModal('delete', 'Eliminar Cita'));
    });

    // --- LÓGICA DEL NUEVO MODAL DE OPCIONES DE DÍA ---

    document.getElementById('close-day-options').addEventListener('click', closeDayOptionsModal);
    
    // Opción: AGREGAR NUEVA CITA (ahora usa la fecha guardada en el atributo data-date)
    document.getElementById('option-add').addEventListener('click', (e) => {
        const initialDate = e.currentTarget.getAttribute('data-date'); 
        openModal('add', 'Agendar Nueva Cita', initialDate);
    });

    // Opción: EDITAR CITA EXISTENTE
    optionEditBtn.addEventListener('click', (e) => {
        const citaId = e.currentTarget.getAttribute('data-cita-id');
        // Usar la fecha para pre-llenado si es necesario
        const initialDate = e.currentTarget.getAttribute('data-date'); 
        openModal('edit', `Editar Cita #${citaId}`, initialDate);
    });

    // Opción: ELIMINAR CITA
    optionDeleteBtn.addEventListener('click', (e) => {
        const citaId = e.currentTarget.getAttribute('data-cita-id');
        // Usar la fecha para pre-llenado si es necesario
        const initialDate = e.currentTarget.getAttribute('data-date'); 
        openModal('delete', `Eliminar Cita #${citaId}`, initialDate);
    });
    
    // Cierre del modal de opciones al hacer clic fuera
    dayOptionsModal.addEventListener('click', (e) => {
        if (e.target === dayOptionsModal) {
            closeDayOptionsModal();
        }
    });
});