<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Si el usuario ya cuenta con una sesión activa, lo redirigimos al panel automáticamente
if (isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'dashboard.php';</script>";
    exit();
}

require_once 'db.php';
$error_message = "";

// Procesar datos al enviar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            // Validación directa para los usuarios de pruebas (clave: 123456)
            if ($user && $password === $user['password']) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role_id']   = $user['role_id'];

                // Redirección segura antibloqueos de servidor mediante JS
                echo "<script>window.location.href = 'dashboard.php';</script>";
                exit();
            } else {
                $error_message = "El correo electrónico o la contraseña son incorrectos.";
            }
        } catch (\PDOException $e) {
            $error_message = "Error en la base de datos: " . $e->getMessage();
        }
    } else {
        $error_message = "Por favor, complete todos los campos obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Control - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121416;
            color: #e9ecef;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background-color: #1a1d20;
            border: 1px solid #2b3035;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        .form-control {
            background-color: #212529;
            border: 1px solid #343a40;
            color: #ffffff;
        }
        .form-control:focus {
            background-color: #212529;
            border-color: #ffc107;
            color: #ffffff;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
        }
        .btn-warning-custom {
            background-color: #ffc107;
            color: #000000;
            font-weight: bold;
            transition: background-color 0.2s;
        }
        .btn-warning-custom:hover {
            background-color: #e0a800;
            color: #000000;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-9 col-md-6 col-lg-4">
            <div class="card login-card p-4">
                <div class="card-body">
                    <h2 class="text-center mb-1 fw-bold text-warning">🍳 Gourmet Control</h2>
                    <p class="text-muted text-center small mb-4">Gestión de Restaurante Inteligente</p>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger text-center p-2 small border-0" role="alert" style="background-color: #5c191e; color: #f8d7da;">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold">Correo Electrónico</label>
                            <input type="email" name="email" id="email" class="form-control py-2" placeholder="usuario@restaurante.com" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label small fw-bold">Contraseña</label>
                            <input type="password" name="password" id="password" class="form-control py-2" placeholder="******" required>
                        </div>
                        <button type="submit" class="btn btn-warning-custom w-100 py-2">Ingresar al Sistema</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>