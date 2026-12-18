<?php
session_start();

require_once "conexion.php";

// Verificar que el usuario haya iniciado sesión
// Cambiar por la variable que utilices en tu login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Obtener nombre del usuario desde la sesión
$nombre = $_SESSION['usuario_nombre'] ?? 'Jugador';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>tourneyx | Inicio</title>

    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <!-- BARRA DE NAVEGACIÓN -->
    <header class="navbar">

        <div class="logo">
            TOURNE<span>YX</span>
        </div>

        <nav class="menu">
            <a href="dashboard.php" class="activo">INICIO</a>
            <a href="torneo.php">TORNEOS</a>
            <a href="crear_torneo.php">CREAR TORNEO</a>
            <a href="mis_torneos.php">MIS TORNEOS</a>
        </nav>

        <div class="usuario">
            <span class="nombre-usuario">
                <?php
                echo htmlspecialchars(
                    $nombre,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>
            </span>

            <a href="login.php" class="btn-salir">
                SALIR
            </a>
        </div>

    </header>


    <!-- SECCIÓN PRINCIPAL -->
    <main>

        <section class="bienvenida">

            <div class="etiqueta">
                PLATAFORMA DE TORNEOS
            </div>

            <h1>
                BIENVENIDO A
                <span>TOURNEYX</span>
            </h1>

            <p class="saludo">
                pefeeeto pefeto,
                <?php
                echo htmlspecialchars(
                    $nombre,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>
                !
            </p>

            <p class="descripcion">
                Tu lugar para competir, organizar y
                participar en torneos de tus deportes
                favoritos.
            </p>

        </section>


        <!-- OPCIONES PRINCIPALES -->
        <section class="opciones">

            <!-- BUSCAR TORNEOS -->
            <div class="tarjeta">

                <div class="icono">🏆</div>

                <h2>BUSCAR TORNEOS</h2>

                <p>
                    Explorá los torneos disponibles,
                    consultá sus fechas, ubicaciones,
                    horarios y costos de inscripción.
                </p>

                <a href="torneo.php" class="btn-principal">
                    EXPLORAR
                </a>

            </div>


            <!-- CREAR TORNEO -->
            <div class="tarjeta">

                <div class="icono">⚡</div>

                <h2>CREAR TORNEO</h2>

                <p>
                    Organizá tu propio torneo,
                    elegí el deporte, el lugar,
                    las reglas y los participantes.
                </p>

                <a href="crear_torneo.php" class="btn-principal">
                    CREAR
                </a>

            </div>


            <!-- MIS TORNEOS -->
            <div class="tarjeta">

                <div class="icono">🎮</div>

                <h2>MIS TORNEOS</h2>

                <p>
                    Administrá tus torneos,
                    revisá tus inscripciones
                    y seguí tus competencias.
                </p>

                <a href="mis_torneos.php" class="btn-principal">
                    VER TORNEOS
                </a>

            </div>

        </section>

    </main>


    <!-- PIE DE PÁGINA -->
    <footer>
        <p>
            © 2026 TOURNEYX |
            LA COMPETENCIA COMIENZA ACÁ
        </p>
    </footer>

</body>
</html>