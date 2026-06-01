<?php
// 1. REPORTE DE ERRORES VISUALES CONTROLADO
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. INICIAR SESIÓN GLOBAL UNA SOLA VEZ AL PRINCIPIO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. CONTROL DE SEGURIDAD: Expulsar si no se ha logueado
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}

// 4. RECUPERAR INFORMACIÓN DEL USUARIO LOGUEADO
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Usuario';
$roleId   = isset($_SESSION['role_id']) ? $_SESSION['role_id'] : 0;

// Lista de los 4 roles oficiales solicitados por la guía
$rolesList = [
    1 => 'Administrador',
    2 => 'Chef',
    3 => 'Camarero',
    4 => 'Cliente'
];
$roleName = isset($rolesList[$roleId]) ? $rolesList[$roleId] : 'Invitado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gourmet Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-custom {
            background-color: #1a1d20;
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="#">🍳 Gourmet Control</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3 d-none d-sm-inline">
                Bienvenido: <strong><?php echo htmlspecialchars($userName); ?></strong> (<span class="text-warning"><?php echo $roleName; ?></span>)
            </span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm fw-bold">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark">Panel de Control del Restaurante</h2>
            <p class="text-muted">Módulos operativos autorizados según tu perfil y permisos dentro del sistema.</p>
            <hr>
        </div>
    </div>

    <div class="row g-4">
        
        <?php if ($roleId == 1): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom border-start border-danger border-4 h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-danger">📋 Gestión del Menú</h5>
                            <p class="card-text text-muted small">Acceso exclusivo para dar de alta nuevos platillos, ajustar precios del restaurante y configurar la disponibilidad gastronómica.</p>
                        </div>
                        <a href="ver_menu.php" class="btn btn-danger btn-sm w-100 fw-bold mt-3">Administrar Menú</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($roleId == 2): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom border-start border-primary border-4 h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-primary">👨‍🍳 Órdenes de Cocina</h5>
                            <p class="card-text text-muted small">Módulo operativo para visualizar los pedidos de las mesas y actualizar los estados de los platos en tiempo real.</p>
                        </div>
                        <a href="gestionar_pedidos.php" class="btn btn-primary btn-sm w-100 fw-bold mt-3">Ver Pedidos Pendientes</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($roleId == 3): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom border-start border-success border-4 h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-success">📝 Comandas y Mesas</h5>
                            <p class="card-text text-muted small">Toma de pedidos en mesas de forma digital y envío automático de la orden directa a los monitores de cocina.</p>
                        </div>
                        <a href="#" class="btn btn-success btn-sm w-100 fw-bold mt-3 disabled">Nueva Comanda (Próximamente)</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($roleId == 4): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom border-start border-info border-4 h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title fw-bold text-info">🍽️ Carta Digital</h5>
                            <p class="card-text text-muted small">Explora nuestra amplia variedad de platos, consulta ingredientes, precios vigentes y solicita tu servicio a la mesa.</p>
                        </div>
                        <a href="#" class="btn btn-info btn-sm text-white w-100 fw-bold mt-3 disabled">Explorar Carta</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>