<?php
// 1. 🏁 Iniciar sesión y conexión
session_start();
require '../Modelo/conexion.php'; // Debe retornar un objeto $conexion (PDO)

// 2. 🛡️ Seguridad de la página
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header("Location: login.php");
    exit;
}
$id_usuario_logueado = $_SESSION['usuario_id'];

$mensaje = ""; // Para mostrar mensajes de éxito o error

// 3. 🐶 Cargar las mascotas del usuario para el dropdown (usando PDO)
try {
    $stmt_mascotas = $conexion->prepare("SELECT id, nombre FROM mascotas_cliente WHERE id_usuario = :id_usuario");
    $stmt_mascotas->bindParam(':id_usuario', $id_usuario_logueado, PDO::PARAM_INT);
    $stmt_mascotas->execute();
    $resultado_mascotas = $stmt_mascotas->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensaje = "<div class='alert-message' style='background-color: #f8d7da; border-color: #f5c6cb; margin-bottom: 20px;'>
                    <p class='alert-text' style='color: #721c24;'>Error al cargar mascotas: " . $e->getMessage() . "</p>
                </div>";
}

// 4. 🧠 Lógica para GUARDAR la cita
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_mascota = $_POST['id_mascota'];
    $servicio = $_POST['servicio'];
    $fecha_cita = $_POST['fecha_cita'];
    $hora_cita = $_POST['hora_cita'];
    $motivo = $_POST['motivo'];

    try {
        $stmt_insert = $conexion->prepare("INSERT INTO citas 
            (id_usuario, id_mascota, servicio, fecha_cita, hora_cita, motivo, estado)
            VALUES (:id_usuario, :id_mascota, :servicio, :fecha_cita, :hora_cita, :motivo, 'Pendiente')");
        
        $stmt_insert->bindParam(':id_usuario', $id_usuario_logueado, PDO::PARAM_INT);
        $stmt_insert->bindParam(':id_mascota', $id_mascota, PDO::PARAM_INT);
        $stmt_insert->bindParam(':servicio', $servicio, PDO::PARAM_STR);
        $stmt_insert->bindParam(':fecha_cita', $fecha_cita, PDO::PARAM_STR);
        $stmt_insert->bindParam(':hora_cita', $hora_cita, PDO::PARAM_STR);
        $stmt_insert->bindParam(':motivo', $motivo, PDO::PARAM_STR);

        if ($stmt_insert->execute()) {
            $mensaje = "<div class='alert-message' style='background-color: #d4edda; border-color: #c3e6cb; margin-bottom: 20px;'>
                            <p class='alert-text' style='color: #155724;'>¡Cita confirmada con éxito!</p>
                        </div>";
        } else {
            $mensaje = "<div class='alert-message' style='background-color: #f8d7da; border-color: #f5c6cb; margin-bottom: 20px;'>
                            <p class='alert-text' style='color: #721c24;'>Error al guardar la cita.</p>
                        </div>";
        }
    } catch (PDOException $e) {
        $mensaje = "<div class='alert-message' style='background-color: #f8d7da; border-color: #f5c6cb; margin-bottom: 20px;'>
                        <p class='alert-text' style='color: #721c24;'>Error: " . $e->getMessage() . "</p>
                    </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Reserva de Citas - Clínica Veterinaria del Norte S.A.C</title>
    <link rel="stylesheet" href="css/reserva.css">
</head>

<body style="font-family: 'Manrope', sans-serif; background-color: #f6f8f8; color: #111618;">

<header class="main-header">
    <div class="header-content-simple">
        <div class="logo-group">
            <a href="INICIO.PHP" class="logo-link">
                <img src="img/veterinarialogo.png" alt="Logo Veterinaria" class="logo-image">
            </a>
            <a href="dashboard.php" class="header-title-link">
                <span class="header-title-text">Veterinaria del Norte</span>
            </a>
        </div>
    </div>
</header>

<div class="layout-wrapper">
    <div class="layout-container">
        <form method="POST" action="reserva.php">
            <div class="main-content-area">
                <div class="content-header">
                    <div class="header-text">
                        <p class="title">Reserva tu Cita en Línea</p>
                        <p class="subtitle">Sigue los pasos para agendar tu visita de manera rápida y sencilla.</p>
                    </div>
                </div>

                <?php if (!empty($mensaje)) echo $mensaje; ?>

                <h2 class="section-title">Paso 1: Selecciona el Servicio</h2>
                <div class="service-grid">
                    <!-- 🔽 Tarjetas de servicios (sin cambios visuales) -->
                    <div class="service-card" data-service="Consulta General">
                        <div class="card-image" style='background-image: url("img/general.jpg");'></div>
                        <div><p class="card-title">Consulta General</p><p class="card-subtitle">Examen completo para tu mascota.</p></div>
                        <button type="button" class="read-more-btn" data-action="toggle-details">Leer más <span class="arrow">▼</span></button>
                    </div>

                    <div class="service-card" data-service="Vacunación">
                        <div class="card-image" style='background-image: url("img/vacunacion.webp");'></div>
                        <div><p class="card-title">Vacunación</p><p class="card-subtitle">Protege a tu mascota de enfermedades.</p></div>
                        <button type="button" class="read-more-btn" data-action="toggle-details">Leer más <span class="arrow">▼</span></button>
                    </div>

                    <div class="service-card" data-service="Control Post-operatorio">
                        <div class="card-image" style='background-image: url("img/post.jpeg");'></div>
                        <div><p class="card-title">Control Post-operatorio</p><p class="card-subtitle">Seguimiento después de una cirugía.</p></div>
                        <button type="button" class="read-more-btn" data-action="toggle-details">Leer más <span class="arrow">▼</span></button>
                    </div>
                    <!-- (Se mantienen las demás tarjetas como en tu código original) -->
                </div>
                
                <div id="step-2-container" class="step-container">
                    <h2 class="section-title">Paso 2: Elige Fecha y Hora</h2>
                    <div class="datetime-selection-simple">
                        <div class="form-group datetime-group">
                            <label for="cita-date" class="form-label select-label">Selecciona una Fecha</label>
                            <input id="cita-date" name="fecha_cita" type="date" class="form-input date-input" required />
                        </div>

                        <div class="form-group datetime-group">
                            <h3 class="time-title">Elige un Horario</h3>
                            <div class="time-grid-simple">
                                <button type="button" class="time-slot available-slot" data-time="09:00">9:00 AM</button>
                                <button type="button" class="time-slot available-slot" data-time="09:30">9:30 AM</button>
                                <button type="button" class="time-slot available-slot" data-time="10:00">10:00 AM</button>
                                <button type="button" class="time-slot unavailable-slot" disabled>10:30 AM</button>
                                <button type="button" class="time-slot available-slot" data-time="11:00">11:00 AM</button>
                            </div>
                        </div>
                    </div>
                </div> 
                
                <div id="step-3-container" class="step-container">
                    <h2 class="section-title">Paso 3: Confirma tu Cita</h2>
                    <div class="confirmation-section">
                        <div class="form-column">
                            <div class="form-group">
                                <label for="id_mascota" class="form-label">¿Para qué mascota es la cita?</label>
                                <select id="id_mascota" name="id_mascota" class="form-input" required>
                                    <option value="">Selecciona una de tus mascotas...</option>
                                    <?php
                                    if (!empty($resultado_mascotas)) {
                                        foreach ($resultado_mascotas as $mascota) {
                                            echo "<option value='" . htmlspecialchars($mascota['id']) . "'>" . htmlspecialchars($mascota['nombre']) . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="reason" class="form-label">Motivo de la consulta</label>
                                <textarea id="reason" name="motivo" placeholder="Describe brevemente el motivo" rows="3" class="form-textarea"></textarea>
                            </div>
                        </div>

                        <div class="summary-column">
                            <h3 class="summary-title">Resumen de tu Cita</h3>
                            <div class="summary-details">
                                <div class="detail-row"><span class="detail-label">Servicio:</span><span id="summary-service">No seleccionado</span></div>
                                <div class="detail-row"><span class="detail-label">Fecha:</span><span id="summary-date">-- / -- / --</span></div>
                                <div class="detail-row"><span class="detail-label">Hora:</span><span id="summary-time">-- : --</span></div>
                                <div class="detail-row"><span class="detail-label">Paciente:</span><span id="summary-patient">Sin datos</span></div>
                            </div>
                            <div class="alert-message"><p class="alert-text">Por favor, llega 10 minutos antes de tu cita.</p></div>
                            <input type="hidden" name="servicio" id="hidden-service" value="">
                            <input type="hidden" name="hora_cita" id="hidden-time" value="">
                            <button type="submit" class="confirm-button">Confirmar Cita</button>
                        </div>
                    </div>
                </div> 
            </div>
        </form>
    </div>
</div>

<script>
// Tu JavaScript original sin cambios estructurales
document.addEventListener('DOMContentLoaded', function() {
    const serviceCards = document.querySelectorAll('.service-card');
    const timeSlots = document.querySelectorAll('.time-slot:not(.unavailable-slot)');
    const petSelect = document.getElementById('id_mascota');
    const citaDateInput = document.getElementById('cita-date'); 
    const summaryService = document.getElementById('summary-service');
    const summaryDate = document.getElementById('summary-date');
    const summaryTime = document.getElementById('summary-time');
    const summaryPatient = document.getElementById('summary-patient');
    const hiddenService = document.getElementById('hidden-service');
    const hiddenTime = document.getElementById('hidden-time');

    function updateSummary() {
        const selectedService = document.querySelector('.service-card.selected-service');
        const selectedTime = document.querySelector('.time-slot.selected-slot');
        if (selectedService) {
            const serviceName = selectedService.getAttribute('data-service');
            summaryService.textContent = serviceName;
            hiddenService.value = serviceName;
        }
        const dateValue = citaDateInput.value;
        if (dateValue) summaryDate.textContent = dateValue.split('-').reverse().join(' / ');
        if (selectedTime) {
            summaryTime.textContent = selectedTime.textContent;
            hiddenTime.value = selectedTime.dataset.time;
        }
        const selectedPet = petSelect.options[petSelect.selectedIndex];
        summaryPatient.textContent = selectedPet && selectedPet.value ? selectedPet.text : 'Sin datos';
    }

    serviceCards.forEach(card => {
        card.addEventListener('click', () => {
            serviceCards.forEach(c => c.classList.remove('selected-service'));
            card.classList.add('selected-service');
            updateSummary();
        });
    });
    timeSlots.forEach(slot => slot.addEventListener('click', () => {
        timeSlots.forEach(s => s.classList.remove('selected-slot'));
        slot.classList.add('selected-slot');
        updateSummary();
    }));
    citaDateInput.addEventListener('change', updateSummary);
    petSelect.addEventListener('change', updateSummary);
});
</script>

</body>
</html>
