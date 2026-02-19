<?php require_once __DIR__ . '/../../../config/app.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMax - Gestión de Concesionario de Autos</title>
    <link href="/AutosCRUD/app/assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/AutosCRUD/app/assets/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #667eea; --secondary-color: #764ba2; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: linear-gradient(135deg, #1a1a1a 0%, #333333 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .sidebar { min-height: calc(100vh - 56px); background: white; border-right: 1px solid #e0e0e0; }
        .nav-link { color: #555; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; transition: all 0.3s; }
        .nav-link:hover { background-color: #f0f2f5; color: var(--primary-color); }
        .nav-link.active { background: var(--primary-color); color: white !important; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3); }
        .nav-link i { margin-right: 10px; font-size: 1.1rem; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-primary { background: var(--primary-color); border: none; }
        .btn-primary:hover { background: var(--secondary-color); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= url('/') ?>">
                <i class="bi bi-car-front-fill me-2"></i>AutoMax
            </a>
            <div class="d-flex align-items-center">
                <span class="badge bg-light text-dark me-3 d-none d-md-inline">
                    ROL: <?= strtoupper($_SESSION['user_role']) ?>
                </span>
                <div class="dropdown">
                    <a class="text-white text-decoration-none dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i> <?= $_SESSION['user_name'] ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-0">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'home' ? 'active' : '' ?>" href="<?= url('home') ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-4 mt-4 mb-1 text-muted text-uppercase small fw-bold">
                            <span>Inventario</span>
                        </h6>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'marcas' ? 'active' : '' ?>" href="<?= url('marcas') ?>">
                                <i class="bi bi-tag"></i> Marcas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'modelos' ? 'active' : '' ?>" href="<?= url('modelos') ?>">
                                <i class="bi bi-layers"></i> Modelos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'autos' ? 'active' : '' ?>" href="<?= url('autos') ?>">
                                <i class="bi bi-car-front"></i> Vehículos
                            </a>
                        </li>
                        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-4 mt-4 mb-1 text-muted text-uppercase small fw-bold">
                            <span>Operaciones</span>
                        </h6>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'ventas' ? 'active' : '' ?>" href="<?= url('ventas') ?>">
                                <i class="bi bi-cart-check"></i> Ventas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'mantenimiento' ? 'active' : '' ?>" href="<?= url('mantenimiento') ?>">
                                <i class="bi bi-tools"></i> Mantenimiento
                            </a>
                        </li>
                        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-4 mt-4 mb-1 text-muted text-uppercase small fw-bold">
                            <span>Personas</span>
                        </h6>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'clientes' ? 'active' : '' ?>" href="<?= url('clientes') ?>">
                                <i class="bi bi-people"></i> Clientes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'empleados' ? 'active' : '' ?>" href="<?= url('empleados') ?>">
                                <i class="bi bi-person-badge"></i> Empleados
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">