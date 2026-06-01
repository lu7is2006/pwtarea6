<?php
// 1. REPORTE DE ERRORES VISUALES
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. CONTROL ANTIMULTIPLICACIÓN DE SESIÓN (ESTRICTO)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. SEGURIDAD: Solo el Administrador (Rol 1) puede ingresar aquí
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    echo "<script>alert('Acceso denegado: Permisos insuficientes.'); window.location.href = 'dashboard.php';</script>";
    exit();
}

// 4. INCLUSIÓN DE LA CONEXIÓN
require_once 'db.php';

try {
    // Consultar todos los platillos de la tabla menú
    $stmt = $pdo->query("SELECT * FROM menu");
    $platillos = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Error al consultar el menú: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Menú - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-custom { background-color: #1a1d20; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="dashboard.php">🍳 Gourmet Control</a>
        <a href="dashboard.php" class="btn btn-outline-warning btn-sm fw-bold">Volver al Panel</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">📋 Control Maestro de Menú</h2>
            <p class="text-muted mb-0">Vista de Administrador para supervisión de precios y disponibilidad gastronómica.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Nombre del Plato</th>
                            <th>Descripción</th>
                            <th>Precio Estándar</th>
                            <th class="pe-3 text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($platillos as $p): ?>
                        <tr>
                            <td class="ps-3 fw-bold"><?php echo $p['id']; ?></td>
                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($p['dish_name']); ?></td>
                            <td class="text-muted small"><?php echo htmlspecialchars($p['description']); ?></td>
                            <td class="fw-bold text-success">$<?php echo number_format($p['price'], 2); ?></td>
                            <td class="pe-3 text-center">
                                <?php if ($p['is_available'] == 1): ?>
                                    <span class="badge bg-success px-3 py-2">Disponible</span>
                                <?php else: ?>
                                    <span class="badge bg-danger px-3 py-2">Agotado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>