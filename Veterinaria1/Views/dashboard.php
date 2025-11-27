<?php
// 1. 🏁 Iniciar sesión
session_start();

// 2. 🛡️ Seguridad de la página
if (!isset($_SESSION['logueado']) || $_SESSION['tipo_usuario'] != 'cliente') {
    header("Location: login.php");
    exit;
}

// 3. 👩‍💻 Obtenemos los datos del usuario de la sesión
$nombre_usuario = $_SESSION['usuario_nombre'];
$id_usuario_logueado = $_SESSION['usuario_id'];

// 4. 🗄️ Incluimos la conexión a la BD (PDO)
require '../Modelo/conexion.php';

// 5. 🐶 Consultamos las mascotas del usuario logueado (con PDO)
$stmt = $conexion->prepare("SELECT * FROM mascotas_cliente WHERE id_usuario = ?");
$stmt->execute([$id_usuario_logueado]);
$mascotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link src="../img/veterinarialogo.png" rel="icon" type="image/png">
</head>
<body>
    <!-- Header -->
    <header class="encabezado">
        <div class="contenedor-encabezado">
            <img class="logo" src="../img/veterinarialogo.png" alt="Logo">
            <h1>Clínica Veterinaria del Norte S.A.C</h1>
            <nav class="nav-principal">
                <ul>
                    <li><a href="#">Mascotas</a></li>
                    <li><a href="#">Citas</a></li>
                    <li><a href="tienda.php">Tienda</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
             <!-- 🔔 Perfil y Campana -->
            <div class="perfil-usuario">
                <a href="anuncio_cliente.php" class="campana" title="Ver anuncios importantes">🔔</a>
                <span class="nombre-usuario">👤 <?php echo htmlspecialchars($nombre_usuario); ?></span>
                <a href="../Controller/cerrar_sesion.php" class="cerrar-sesion">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="principal">
        <section class="seccion-bienvenida">
            <h1>BIENVENIDO, <?php echo htmlspecialchars($nombre_usuario); ?></h1>
        </section>

        <section class="seccion-companeros">
            <h3>Tus Compañeros</h3>
            <div class="contenedor-companeros">
                <?php
                if (count($mascotas) > 0) {
                    foreach ($mascotas as $mascota) {
                        $ruta_imagen = "img/gato-siames.jpeg"; // Imagen por defecto
                        if (!empty($mascota['imagen'])) {
                            $ruta_imagen = "uploads/" . htmlspecialchars($mascota['imagen']);
                        }
                ?>
                        <div class="tarjeta-companero">
                            <img class="imagen-companero" src="<?php echo $ruta_imagen; ?>" alt="<?php echo htmlspecialchars($mascota['nombre']); ?>">
                            <h4><?php echo htmlspecialchars($mascota['nombre']); ?></h4>
                            <p><?php echo htmlspecialchars($mascota['especie']); ?>, <?php echo htmlspecialchars($mascota['raza']); ?></p>
                            <button onclick="location.href='perfilmascota1.php?id=<?php echo $mascota['id']; ?>'">Ver Perfil Completo</button>
                        </div>
                <?php
                    }
                } else {
                    echo "<p>No tienes mascotas registradas todavía.</p>";
                }
                ?>

                <!-- Tarjeta para añadir nueva mascota -->
                <div class="anadir-companero">
                    <a href="registrar_mascota.php" class="btn-anadir" style="text-decoration: none; color: var(--primary); font-weight: 600; font-size: 15px; text-align: center;">+ Añadir Nueva Mascota</a>
                </div>
            </div>
        </section>

        <section class="seccion-citas">
            <h3>Próximas Citas</h3>
            <div class="contenedor-citas">
                <div class="tarjeta-cita">
                    <p>Martes, 25 de Octubre - 10:00 AM</p>
                    <p>Consulta general para Max</p>
                    <p>Dr. Alan García</p>
                    <button>Reprogramar</button>
                    <button>Cancelar</button>
                </div>
                <div class="tarjeta-cita">
                    <p>Viernes, 28 de Octubre - 03:00 PM</p>
                    <p>Vacunación para Luna</p>
                    <p>Dr. Keiko Fujimori</p>
                    <button>Reprogramar</button>
                    <button>Cancelar</button>
                </div>
            </div>
        </section>

        <section class="seccion-recordatorios">
            <h3>Recordatorios Importantes</h3>
            <div class="contenedor-recordatorios">
                <div class="tarjeta-recordatorio">
                    <p>Vacuna anual de Max pendiente.</p>
                    <button>Agendar ahora</button>
                </div>
                <div class="tarjeta-recordatorio">
                    <p>Resultados de laboratorio de Luna disponibles.</p>
                    <button>Ver resultados</button>
                </div>
            </div>
        </section>

        <section class="seccion-accesos">
            <h3>Accesos Rápidos</h3>
            <div class="contenedor-accesos">
                <a class="accesos-rapidos" href="reserva.php">Reservar Nueva Cita</a>
                <a class="accesos-rapidos" href="historial-clinico.php">Ver Historial de Citas</a>
                <a class="accesos-rapidos" href="tienda.php">Ir a la Tienda Online</a>
                <a class="accesos-rapidos" href="contacto.php">Contactar a la Clínica</a>
            </div>
        </section>
        <section class="seccion-accesos">
    <h3>Accesos Rápidos</h3>
    <div class="contenedor-accesos">
        <a class="accesos-rapidos" href="reserva.php">Reservar Nueva Cita</a>
        <a class="accesos-rapidos" href="historial-clinico.php">Ver Historial de Citas</a>
        <a class="accesos-rapidos" href="tienda.php">Ir a la Tienda Online</a>
        <a class="accesos-rapidos" href="contacto.php">Contactar a la Clínica</a>
        <!-- Botón nuevo para Servicios con estrella dentro del mismo estilo -->
        <a class="accesos-rapidos" href="servicios.php">⭐ Servicios Disponibles</a>
    </div>
</section>
    </main>

    <!-- Footer -->
    <footer class="pie-pagina">
        <div class="contenedor-pie">
            <p>© 2025 Clínica Veterinaria del Norte S.A.C. Todos los derechos reservados.</p>
            <nav>
                <ul>
                    <li><a href="#">Términos de Servicio</a></li>
                    <li><a href="#">Política de Privacidad</a></li>
                    <li><a href="#">Contacto</a></li>
                </ul>
            </nav>
        </div>
    </footer>
</body>
</html>
