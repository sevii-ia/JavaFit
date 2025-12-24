<?php
// Iniciamos la sesión para manejar el inicio de sesión del usuario
session_start();
?>
<header>
    <nav style="display: flex; justify-content: space-between; align-items: center;">
        <ul style="display: flex; list-style: none; margin: 0; padding: 0;">
            <li style="margin-left: 40px;"><a href="index.php">Inicio</a></li>
            <li style="margin-left: 40px;"><a href="sobrenosotros.html">Sobre nosotros</a></li>
            <li style="margin-left: 40px;"><a href="planes.html">Planes</a></li>
            <li style="margin-left: 40px;"><a href="ejercicios.html">Ejercicios</a></li>
            <li style="margin-left: 40px;"><a href="rutina.html">Rutina</a></li>
            <li style="margin-left: 40px;"><a href="login.php">Iniciar Sesión (Test)</a></li>
            <li style="margin-left: 40px;"><a href="registrar.php">Registrar (Test)</a></li>
            <li style="margin-left: 40px;"><a href="changepassword.php">Cambiar Contraseña (Test)</a></li>
            <li style="margin-left: 40px;"><a href="perfil.php">Perfil (Test)</a></li>
        </ul>
        <?php if (isset($_SESSION['user_id'])): ?>
            <section style="margin-right: 40px;">
                <a href="perfil.php">
                    <?php
                    // Incluimos la conexión a la base de datos
                    require_once 'assets/php/connection.php';

                    $userId = $_SESSION['user_id']; // Obtenemos el ID del usuario de la sesión

                    // Preparamos la consulta para obtener el nombre y apellido del usuario
                    $sql = "SELECT nombre, apellido FROM usuarios WHERE id_usuario = ?";
                    if ($stmt = $conn->prepare($sql)) {
                        $stmt->bind_param('i', $userId); // Vinculamos el parámetro
                        $stmt->execute(); // Ejecutamos la consulta
                        $result = $stmt->get_result();
                        if ($result->num_rows === 1) {
                            $user = $result->fetch_assoc();
                            // Mostramos el nombre completo del usuario de forma segura
                            echo htmlspecialchars($user['nombre'] . ' ' . $user['apellido']);
                        }
                        $stmt->close();
                    }

                    // Cerramos la conexión
                    $conn->close();
                    ?>
                </a>
            </section>
        <?php else: ?>
            <button style="margin-right: 40px;" onclick="location.href='login.php'">Iniciar Sesión</button>
        <?php endif; ?>
    </nav>
</header>