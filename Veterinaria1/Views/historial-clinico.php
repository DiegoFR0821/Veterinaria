<?php
// 1. 🏁 Iniciar sesión y conexión
session_start();
require '../Modelo/conexion.php'; // Asegúrate que esta conexión use PDO

// 2. 🛡️ Verificar sesión del usuario
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header("Location: login.php");
    exit;
}

$id_usuario_logueado = $_SESSION['usuario_id'];
// Nuevo: Identificar si es administrador y obtener el ID de mascota de la URL
$es_admin = (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador');
$id_mascota_url = $_GET['id_mascota'] ?? null; 


// 3. 🗄️ Consultar citas
try {
    $sql = "
        SELECT 
            c.servicio, 
            c.fecha_cita, 
            c.hora_cita, 
            c.motivo, 
            c.estado,
            m.nombre AS nombre_mascota,
            m.imagen AS imagen_mascota
        FROM citas c
        JOIN mascotas_cliente m ON c.id_mascota = m.id
        WHERE 1=1 "; // Inicio neutral para facilitar la adición de condiciones

    $params = [];
    
    // Condición para ADMIN (busca por id_mascota) o CLIENTE (busca por id_usuario)
    if ($es_admin && $id_mascota_url) {
        // SOLUCIÓN: Si es ADMIN y hay ID de mascota, filtrar solo por mascota.
        $sql .= " AND c.id_mascota = :id_mascota";
        $params[':id_mascota'] = $id_mascota_url;
    } else {
        // Si es CLIENTE, se mantiene la lógica original: filtrar por usuario logueado.
        $sql .= " AND c.id_usuario = :id_usuario";
        $params[':id_usuario'] = $id_usuario_logueado;
    }

    $sql .= " ORDER BY c.fecha_cita DESC, c.hora_cita DESC";
    
    $stmt = $conexion->prepare($sql);
    $stmt->execute($params);
    $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al obtener historial: " . $e->getMessage());
}

// 4. 🧩 Funciones auxiliares
function getIconoServicio($servicio) {
    $servicio = strtolower($servicio);
    if (strpos($servicio, 'vacuna') !== false) return '💉';
    if (strpos($servicio, 'cirugía') !== false || strpos($servicio, 'operatorio') !== false) return '⚕️';
    return '💬';
}

function formatearFecha($fecha) {
    $date = new DateTime($fecha);
    $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    return $date->format('d') . ' de ' . $meses[$date->format('n') - 1] . ' de ' . $date->format('Y');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historial Clínico - Clínica Veterinaria del Norte S.A.C</title>
  <link rel="stylesheet" href="css/historial.css">
</head>
<body>
  <!-- ENCABEZADO -->
  <header class="header">
    <div class="header-left">
      <img src="img/logo.jpg" alt="Logo" class="logo">
      <span class="title">Clínica Veterinaria del Norte S.A.C</span>
    </div>
    <div class="header-right">
      <button class="btn-secondary">
        <a class="btn-link" href="dashboard.php">Volver al Dashboard</a>
      </button>
      <button class="btn-primary" onclick="window.print()">Imprimir</button>
    </div>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="container">
    <section class="historial">
      <h3>Historial Clínico de tus Mascotas</h3>
      <p class="descripcion">Un resumen de todas las consultas, recetas y procedimientos registrados.</p>

      <!-- Buscador (a futuro puedes hacerlo funcional con JS) -->
      <div class="buscador-filtros">
        <input type="text" placeholder="Buscar en el historial...">
        <div class="botones-filtro">
          <button class="filtro activo"><span class="icono">💬</span> Consultas</button>
          <button class="filtro"><span class="icono">💉</span> Vacunas</button>
          <button class="filtro"><span class="icono">⚕️</span> Cirugías</button>
        </div>
      </div>

      <!-- LÍNEA DE TIEMPO -->
      <div class="linea-tiempo">
        <?php if (!empty($citas)): ?>
          <?php foreach ($citas as $cita): ?>
            <?php
              $icono = getIconoServicio($cita['servicio']);
              $clase_icono = $icono === '💉' ? 'vacuna' : ($icono === '⚕️' ? 'cirugia' : 'consulta');
            ?>
            <div class="evento">
              <div class="icono-evento <?= $clase_icono; ?>"><?= $icono; ?></div>
              <div class="contenido">
                <h4><?= htmlspecialchars($cita['servicio']); ?></h4>
                <p class="nombre-mascota">
                  🐾 Para: <strong><?= htmlspecialchars($cita['nombre_mascota']); ?></strong>
                </p>
                <p><?= formatearFecha($cita['fecha_cita']); ?> a las <?= date('h:i A', strtotime($cita['hora_cita'])); ?></p>

                <?php if (!empty($cita['motivo'])): ?>
                  <p><strong>Motivo:</strong> <?= htmlspecialchars($cita['motivo']); ?></p>
                <?php endif; ?>

                <p><strong>Estado:</strong> <?= htmlspecialchars($cita['estado']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No tienes citas registradas en tu historial.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>
</body>
</html>
