<!DOCTYPE html>
<html class="light" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Gestión de Citas - Clínica Veterinaria del Norte S.A.C.</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <link href="css/citas_admin.css" rel="stylesheet" type="text/css"/>
    <style>
        /* Reset HTML5 */
        html, body, div, span, applet, object, iframe, h1, h2, h3, h4, h5, h6, p, blockquote, pre, a, abbr, acronym, address, big, cite, code, del, dfn, em, img, ins, kbd, q, s, samp, small, strike, strong, sub, sup, tt, var, b, u, i, center, dl, dt, dd, ol, ul, li, fieldset, form, label, legend, table, caption, tbody, td, tfoot, th, thead, tr, article, aside, canvas, details, embed, figure, figcaption, footer, header, hgroup, menu, nav, output, ruby, section, summary, time, mark, audio, video {
            margin: 0;
            padding: 0;
            border: 0;
            font-size: 100%;
            font: inherit;
            vertical-align: baseline;
        }
    </style>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#005A9C",
                        "secondary": "#4DB6AC",
                        "accent": "#FFA726",
                        "background-light": "#F4F6F8",
                        "background-dark": "#101d22",
                        "text-light": "#333333",
                        "text-dark": "#F4F6F8",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    
    <script src="../Controller/citas_admin_controller.php"></script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-text-light dark:text-text-dark" style="margin: 0; padding: 0; height: 100vh; overflow: hidden;">
    <div class="relative flex min-h-screen w-full" style="height: 100vh;">
        <!-- SIDEBAR -->
        <aside class="flex flex-col w-64 bg-white dark:bg-gray-800 shadow-md" style="height: 100vh; overflow-y: auto;">
            <div class="flex items-center justify-center h-20 border-b dark:border-gray-700 flex-shrink-0">
                <h1 class="text-xl font-bold text-primary dark:text-white">Clínica Veterinaria</h1>
            </div>
            <div class="flex-1 overflow-y-auto">
                <nav class="p-4">
                    <ul>
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">dashboard</span><span>Dashboard</span></a></li>
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">group</span><span>Clientes</span></a></li>
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">pets</span><span>Mascotas</span></a></li>
                        
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-primary dark:text-white font-bold transition-all duration-200" href="#"><span class="material-symbols-outlined">calendar_month</span><span>Citas</span></a></li>
                        
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">medical_services</span><span>Servicios</span></a></li>
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">storefront</span><span>Productos</span></a></li>
                        <li class="mb-2"><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">manage_accounts</span><span>Usuarios</span></a></li>
                        <li><a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">monitoring</span><span>Reportes</span></a></li>
                    </ul>
                </nav>
            </div>
            
            <div class="p-4 border-t dark:border-gray-700 flex-shrink-0">
                <a class="flex items-center gap-3 px-3 py-2 mb-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">settings</span><span>Configuración</span></a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 transition-all duration-200" href="#"><span class="material-symbols-outlined">logout</span><span>Cerrar Sesión</span></a>
            </div>
        </aside>
        
        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col" style="height: 100vh; overflow: hidden;">
            <!-- HEADER -->
            <header class="flex items-center justify-end h-20 bg-white dark:bg-gray-800 shadow-md px-6 flex-shrink-0 border-b dark:border-gray-700">
                <div class="flex items-center gap-4">
                    <button class="relative text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-white transition-colors duration-200">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-0 right-0 flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-accent"></span>
                        </span>
                    </button>
                    <div class="flex items-center gap-3">
                        <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Foto de perfil del administrador" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAEV7tayX1TwsWuCls-qYPvbi5kjTI6fQqDol4X-CmJ4Joo1dIyNvRr4Srh4Uc7Cstd2z7gjcUUN81PnajXbeR-ZC1__T5hpIW7tfHoyAmp6FJy0eXqeywz3g1CuYcbFshH2XPv9FxdWi2f0nqA-5mTJeXiz2fqRR6SaKnX-AXIQSLC-JePepVIeUrpVCKkbQXEAt-ggTiw6Wid9D65N9JSSDwY5IPYcibPnAy39Y8YmOAHUH_51AvTEIYX6W8MWjG8F0QmZDu3LG0');"></div>
                        <div class="flex flex-col">
                            <h1 class="text-sm font-bold">Dr. Eva Brown</h1>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Administrador</p>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- MAIN CONTENT AREA -->
            <main class="flex-1 p-6 overflow-y-auto bg-background-light dark:bg-background-dark">
                <div class="flex flex-col lg:flex-row gap-6">
                    
                    <!-- CALENDAR SECTION -->
                    <div class="lg:w-2/3 flex-shrink-0">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                                <div class="flex items-center gap-4">
                                    <button id="prev-month-btn" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200" title="Mes anterior">
                                        <span class="material-symbols-outlined">chevron_left</span>
                                    </button>
                                    
                                    <h2 id="calendar-title" class="text-xl font-bold min-w-max"></h2>
                                    
                                    <button id="next-month-btn" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200" title="Próximo mes">
                                        <span class="material-symbols-outlined">chevron_right</span>
                                    </button>
                                </div>
                                

                            </div>
                            
                            <div id="main-calendar-grid" class="grid grid-cols-7 gap-px text-center text-sm font-medium border border-gray-200 dark:border-gray-700">
                                
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Dom</div>
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Lun</div>
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Mar</div>
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Mié</div>
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Jue</div>
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Vie</div>
                                <div class="py-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 font-bold border-r border-b border-gray-200 dark:border-gray-600">Sáb</div>
                                
                            </div>
                        </div>
                    </div>
                    
                    <!-- SIDEBAR DETALLES -->
                    <div class="lg:w-1/3 flex-shrink-0">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                            <h3 id="citas-detail-title" class="text-xl font-bold mb-4">Últimas tres citas</h3>
                            <div class="space-y-4">
                                
                                <div class="p-4 border rounded-lg dark:border-gray-700 bg-blue-50 dark:bg-blue-900/20" data-cita-id="cita-1">
                                    <div class="flex justify-between items-start gap-2">
                                        <div>
                                            <p class="font-bold text-gray-800 dark:text-gray-200">Max (Carlos Pérez)</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">10:00 AM - 10:45 AM</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">Dr. Alan Garcia / Consultorio 1</p>
                                        </div>
                                        <span class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-200 rounded-full dark:bg-blue-900 dark:text-blue-300 flex-shrink-0">Confirmada</span>
                                    </div>
                                    <div class="mt-3 pt-3 border-t dark:border-gray-600 flex justify-end gap-2">
                                        <button class="p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors btn-view-appointment" data-cita-id="cita-1" title="Ver detalles"><span class="material-symbols-outlined text-base">visibility</span></button>
                                        <button class="p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors btn-open-crud-edit" data-cita-id="cita-1" title="Editar"><span class="material-symbols-outlined text-base">edit</span></button>
                                        <button class="p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors btn-open-crud-delete" data-cita-id="cita-1" title="Cancelar"><span class="material-symbols-outlined text-base">cancel</span></button>
                                    </div>
                                </div>
                                
                                <div class="p-4 border-2 border-dashed rounded-lg dark:border-gray-600 text-center text-gray-500 dark:text-gray-400">
                                    <p class="font-semibold">10:45 AM - 11:30 AM</p>
                                    <p>Disponible</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <!-- MODAL CRUD -->
    <div id="crud-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 dark:bg-black/80 flex items-center justify-center p-4" style="backdrop-filter: blur(4px);">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto p-6" id="crud-modal-content" style="animation: slideDown 0.3s ease;">
            <div class="flex justify-between items-center border-b pb-4 mb-4 sticky top-0 bg-white dark:bg-gray-800">
                <h3 class="text-2xl font-bold" id="crud-modal-title">Gestión de Cita</h3>
                <button id="close-modal-btn" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors" title="Cerrar">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <form id="cita-form" class="space-y-6">
                <input type="hidden" id="current-cita-id" name="id_cita" value="">

                <!-- CLIENTE REGISTRADO (Solo opción disponible) -->
                <div class="space-y-4">
                    <h4 class="text-lg font-bold border-b pb-3 mb-4 text-gray-800 dark:text-gray-100">Cliente y Mascota Registrados</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="id_usuario_registrado" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Cliente Registrado</label>
                            <select id="id_usuario_registrado" name="id_usuario_registrado" required class="w-full px-3 py-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                <option value="">Cargando Clientes...</option>
                            </select>
                        </div>
                        <div>
                            <label for="id_mascota_registrada" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Mascota Registrada</label>
                            <select id="id_mascota_registrada" name="id_mascota_registrada" required disabled class="w-full px-3 py-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-primary focus:ring-primary bg-gray-100 dark:bg-gray-600/50">
                                <option value="">Seleccione un Cliente primero</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- DETALLES DE LA CITA -->
                <div class="space-y-4">
                    <h4 class="text-lg font-bold border-b pb-3 mb-4 text-gray-800 dark:text-gray-100">Detalles de la Cita</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="fecha_cita" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Fecha de la Cita</label>
                            <input type="date" id="fecha_cita" name="fecha_cita" required class="w-full px-3 py-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label for="hora_cita" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Hora de la Cita</label>
                            <input type="time" id="hora_cita" name="hora_cita" required class="w-full px-3 py-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        <div>
                            <label for="id_servicio" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Servicio</label>
                            <select id="id_servicio" name="id_servicio" required class="w-full px-3 py-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-primary focus:ring-primary">
                                <option value="">Seleccione un Servicio</option>
                                <option value="1">Consulta General</option>
                                <option value="2">Vacunación</option>
                                <option value="3">Cirugía</option>
                            </select>
                        </div>
                        <!-- Veterinario eliminado (se asigna más adelante si es necesario) -->
                    </div>

                    <div>
                        <label for="motivo" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Motivo/Notas</label>
                        <textarea id="motivo" name="motivo" rows="3" class="w-full px-3 py-2 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:border-primary focus:ring-primary"></textarea>
                    </div>

                    <!-- Estado eliminado: por defecto se guardará como 'Pendiente' -->
                </div>
                
                <p class="text-xs text-gray-500 dark:text-gray-400">Acción actual: <span id="crud-action-text" class="font-semibold text-primary">Agregar</span></p>

            </form>
            
            <div class="mt-6 flex justify-end gap-3 border-t pt-4">
                <button id="delete-crud-btn" class="hidden px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold transition-colors duration-200">Eliminar</button>
                <button id="confirm-crud-btn" type="submit" form="cita-form" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 font-bold transition-colors duration-200">
                    <span id="confirm-btn-text">Confirmar</span>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL DE OPCIONES DEL DÍA -->
    <div id="day-options-modal" class="hidden fixed inset-0 z-50 bg-transparent" onclick="if(event.target.id === 'day-options-modal') closeDayOptionsModal()">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-4 w-64 absolute" id="day-options-content">
            <h4 class="font-bold mb-4 text-lg text-gray-800 dark:text-gray-100">Opciones para el <span id="selected-day-date" class="text-primary"></span></h4>
            
            <button id="option-add" data-action="add" class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 text-primary dark:text-white font-semibold transition-colors duration-200">
                <span class="material-symbols-outlined text-base">add_box</span>
                <span>Agendar Nueva Cita</span>
            </button>
            <button id="option-edit" data-action="edit" class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary/10 dark:hover:bg-gray-700 text-primary dark:text-white transition-colors duration-200">
                <span class="material-symbols-outlined text-base">edit</span>
                <span>Editar Cita Existente</span>
            </button>
            <button id="option-delete" data-action="delete" class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-red-100 dark:hover:bg-red-700/50 text-red-600 transition-colors duration-200">
                <span class="material-symbols-outlined text-base">delete</span>
                <span>Eliminar Cita</span>
            </button>

            <button id="close-day-options" class="mt-4 w-full flex justify-center text-sm text-gray-500 hover:text-gray-800 dark:hover:text-gray-300 transition-colors">Cerrar</button>
        </div>
    </div>
</body>
</html>
