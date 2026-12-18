<?php

session_start();

require 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $gmail = trim($_POST["gmail"]);
    $contrasena = $_POST["contrasena"];

    if (
        empty($gmail) ||
        empty($contrasena)
    ) {

        $mensaje = "Complete todos los campos.";

    } else {

        try {

            $stmt = $conexion->prepare(

                "SELECT
                    id_usuario,
                    nombre,
                    gmail,
                    contrasena
                FROM usuarios
                WHERE gmail = ?"

            );

            $stmt->execute([$gmail]);

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                $usuario &&
                password_verify(
                    $contrasena,
                    $usuario['contrasena']
                )
            ) {

                $_SESSION['usuario_id']
                    = $usuario['id_usuario'];

                $_SESSION['usuario_nombre']
                    = $usuario['nombre'];

                header("Location: dashboard.php");
                exit();

            } else {

                $mensaje =
                "Gmail o contraseña incorrectos.";

            }

        } catch(PDOException $e) {

            $mensaje =
            "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Iniciar Sesión</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="login-container">

<h2>Iniciar Sesión</h2>

<?php if(!empty($mensaje)): ?>

<div class="error-box">
<?php echo $mensaje; ?>
</div>

<?php endif; ?>

<form action="login.php" method="POST">

<div class="input-group">

<input
type="email"
name="gmail"
placeholder="Gmail"
required>

</div>

<div class="input-group">

<input
type="password"
name="contrasena"
placeholder="Contraseña"
required>

</div>

<button type="submit">

Iniciar Sesión

</button>

<button
type="button"
class="btn-signup"
onclick="window.location.href='register.php';">

Registrarse

</button>

</form>

</div>

</body>
</html>