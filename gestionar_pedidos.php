<?php
// 1. REPORTE DE ERRORES VISUALES
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. CONTROL ANTIMULTIPLICACIÓN DE SESIÓN (ESTRICTO)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. SEGURIDAD: Solo el Chef (Rol 2) puede ingresar aquí
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    echo "<script>alert('Acceso denegado: Permisos insuficientes.'); window.location.href = 'dashboard.php';</script>";
    exit();
}

require_once 'db.php';

try {
    // Consultar pedidos activos de las mesas
    $stmt = $pdo->query("SELECT * FROM pedidos ORDER BY id DESC");
    $pedidos = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Error al consultar las comandas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor de Cocina - Chef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-custom { background-color: #1a1d20; }
        .order-card { border: none; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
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
    <div class="mb-4">
        <h2 class="fw-bold text-dark">👨‍🍳 Monitor de Pedidos en Cocina</h2>
        <p class="text-muted">Gestión de comandas activas recibidas desde el salón en tiempo real.</p>
        <hr>
    </div>

    <div class="row g-4">
        <?php if (count($pedidos) > 0): ?>
            <?php foreach ($pedidos as $ped): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card order-card h-100">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                            <span class="fw-bold">Comanda N° <?php echo $ped['id']; ?></span>
                            <span class="badge bg-warning text-dark fw-bold">Mesa <?php echo $ped['table_number']; ?></span>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <p class="card-text text-dark fw-medium mb-3 bg-light p-3 rounded" style="white-space: pre-line;">
                                    <?php echo htmlspecialchars($ped['details']); ?>
                                </p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <small class="text-muted"><?php echo $ped['created_at']; ?></small>
                                <?php 
                                    $badgeColor = 'bg-secondary';
                                    if ($ped['status'] == 'Pending' || $ped['status'] == 'Pendiente') $badgeColor = 'bg-danger';
                                    if ($ped['status'] == 'Preparing' || $ped['status'] == 'En Cocina') $badgeColor = 'bg-primary';
                                    if ($ped['status'] == 'Ready to serve' || $ped['status'] == 'Entregado') $badgeColor = 'bg-success';
                                ?>
                                <span class="badge <?php echo $badgeColor; ?> px-3 py-2"><?php echo htmlspecialchars($ped['status']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center my-5">
                <p class="text-muted fs-5">No existen órdenes pendientes en la barra de cocina.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>