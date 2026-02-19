<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Panel de Control</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <span class="text-muted me-3"><i class="bi bi-calendar3"></i> <?= date('d/m/Y') ?></span>
    </div>
</div>

<!-- Alerta de Permisos -->
<div class="alert alert-info border-0 shadow-sm d-flex align-items-center" role="alert">
    <i class="bi bi-shield-lock-fill fs-4 me-3"></i>
    <div>
        Sesión iniciada como <strong><?= strtoupper($_SESSION['user_role']) ?></strong>. 
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border-start border-primary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Total Vehículos</p>
                        <h3 class="fw-bold"><?= $stats['total_cars'] ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-car-front text-primary fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Ventas Totales</p>
                        <h3 class="fw-bold"><?= $stats['total_sales'] ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="bi bi-graph-up text-success fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Ingresos Totales</p>
                        <h3 class="fw-bold">$<?= number_format($stats['total_revenue'], 2) ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="bi bi-currency-dollar text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100 border-start border-info border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Clientes</p>
                        <h3 class="fw-bold"><?= $stats['total_clients'] ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="bi bi-people text-info fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Ventas Recientes -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 py-3">
                <h5 class="card-title mb-0 fw-bold">Ventas Recientes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Fecha</th>
                                <th>Cliente</th>
                                <th>Vehículo</th>
                                <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                                <th>Monto</th>
                                <?php endif; ?>
                                <th>Vendedor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentSales as $sale): ?>
                            <tr>
                                <td class="ps-4"><?= date('d/m/Y', strtotime($sale['FECHA_VENTA'])) ?></td>
                                <td><?= $sale['cliente'] ?></td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-dark"><?= $sale['auto'] ?></span></td>
                                <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                                <td class="fw-bold text-success">$<?= number_format($sale['PRECIO_FINAL'], 2) ?></td>
                                <?php endif; ?>
                                <td><?= $sale['empleado'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Autos Disponibles -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 py-3">
                <h5 class="card-title mb-0 fw-bold">Stock Disponible</h5>
            </div>
            <div class="card-body">
                <?php foreach($availableCars as $car): ?>
                <div class="d-flex align-items-center mb-3 p-2 border rounded">
                    <div class="flex-shrink-0 bg-light p-2 rounded">
                        <i class="bi bi-car-front fs-4"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0 fw-bold"><?= $car['modelo'] ?></h6>
                        <small class="text-muted"><?= $car['COLOR'] ?></small>
                    </div>
                    <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                    <div class="text-end">
                        <span class="text-primary fw-bold">$<?= number_format($car['PRECIO_LISTA'], 0) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <div class="d-grid mt-3">
                    <a href="<?= url('autos') ?>" class="btn btn-outline-primary btn-sm">Ver todo el inventario</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>