<?php 
require_once __DIR__ . '/../../config/app.php'; 

$nombreEmpresa = "AutoMax"; 
$eslogan = "Gestión integral para concesionarios de vehículos";
$colorPrincipal = "#1e3a8a"; 
$colorSecundario = "#3b82f6"; 
?>

<!doctype html>
<html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $nombreEmpresa ?> · Concesionaria</title>
    <link href="/AutosCRUD/app/assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/AutosCRUD/app/assets/font/bootstrap-icons.css">
    <link href="<?= url('/assets/css/app.css') ?>" rel="stylesheet">
    <style>
            body { font-family: 'Inter', sans-serif; }
            
            .hero { 
                background: linear-gradient(135deg, <?php echo $colorPrincipal; ?> 0%, <?php echo $colorSecundario; ?> 100%); 
                color: white; 
                padding: 120px 0; 
                min-height: 80vh; 
                display: flex; 
                align-items: center; 
            }

            .navbar-brand { font-weight: bold; color: <?php echo $colorPrincipal; ?> !important; }
            
            .feature-icon {
                font-size: 2rem;
                color: <?php echo $colorSecundario; ?>;
                margin-bottom: 1rem;
            }

            .btn-custom {
                background-color: white;
                color: <?php echo $colorPrincipal; ?>;
                font-weight: bold;
                transition: transform 0.3s;
            }

            .btn-custom:hover {
                transform: scale(1.05);
            }
        </style>
    </head>

    <body class="landing-simple">
        <nav class="navbar navbar-expand-lg bg-white border-bottom">
            <div class="container py-2">
            <a class="navbar-brand fw-semibold" href="<?= url('/') ?>">
                <i class="bi bi-stars text-primary me-2"></i><?= $nombreEmpresa ?>
            </a>
            <div class="ms-auto">
                <a class="btn btn-outline-primary" href="<?= url('login') ?>">Ingresar</a>
            </div>
            </div>
        </nav>

        <main>
            <section class="hero text-center">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <h1 class="display-1 fw-bold mb-3"><?php echo $nombreEmpresa; ?></h1>
                            <p class="lead fs-3 mb-5 opacity-75"><?php echo $eslogan; ?></p>
                            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                                <a href="<?php echo url('login'); ?>" class="btn btn-custom btn-lg px-5 shadow">
                                    Entrar al Sistema
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="landing-simple__hero mt-5 mb-5">
            <div class="container">
                <div class="row align-items-center g-10">
                    <div class="col-12 col-lg-6">
                        <span class="badge text-bg-light border mb-3">Concesionaria · Nuevos autos</span>
                        <h1 class="display-5 fw-semibold">Autos de temporada.</h1>
                        <p class="lead text-muted">Modelos seleccionados, asesoría cercana y una experiencia de compra cálida.</p>
                        <div class="d-flex flex-wrap gap-3">
                        <img src="/AutosCRUD/app/assets/img/background.jpg" class="img-fluid rounded" alt="...">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="landing-simple__card">
                            <h3 class="fw-semibold">Lo esencial para tu próximo auto</h3>
                            <p class="text-muted">Encuentra el vehículo perfecto para cada necesidad y estilo de vida.</p>
                            <ul class="list-unstyled mb-0 landing-simple__list">
                                <li><i class="bi bi-check2"></i> Amplia variedad de marcas y modelos.</li>
                                <li><i class="bi bi-check2"></i> Financiamiento flexible y tasas competitivas.</li>
                                <li><i class="bi bi-check2"></i> Garantía extendida y servicio postventa.</li>
                            </ul>
                        </div>
                        <div class="container mt-4">
                            <div class="row g-4">
                                <div class="col-12 col-md-4">
                                    <div class="landing-simple__tile">
                                        <h5>Sedanes</h5>
                                        <p class="text-muted">Elegancia y confort para el día a día.</p>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="landing-simple__tile">
                                        <h5>SUVs</h5>
                                        <p class="text-muted">Espacio y versatilidad para aventuras.</p>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="landing-simple__tile">
                                        <h5>Deportivos</h5>
                                        <p class="text-muted">Potencia y diseño de alto rendimiento.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </section>
        <footer class="py-4 text-center text-muted border-top">
            <div class="container">
                <small>&copy; <?php echo date('Y'); ?> AutoMax - Sistema de Control Interno</small>
            </div>
        </footer>
    </body>
    <script src="/AutosCRUD/app/assets/js/bootstrap.bundle.min.js"></script>
</html>
