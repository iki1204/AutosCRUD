<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Gestión de Ventas</h4>
                <p class="text-muted small mb-0">Administra las Ventas del concesionario</p>
            </div>
            <?php if($_SESSION['permissions']['can_insert']): ?>
                <a href="<?= url('ventas/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Nueva Venta 
                </a>
            <?php endif; ?>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Buscar algo...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>Empleado</th>
                        <th>Cliente</th>
                        <th>Auto</th>
                        <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                            <th>Fecha de venta</th>
                            <th>Precio Final</th>
                            <th>Metodo de Pago</th>
                        <?php endif; ?>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($ventas as $venta): ?>
                    <tr>
                        <td class="fw-bold"><?= $venta['empleado_nombre'] ?></td>
                        <td class="fw-bold"><?= $venta['cliente_nombre'] ?></td>
                        <td class="fw-bold"><?= $venta['auto_vid'] ?></td>
                        <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                            <td><?= date('d/m/Y', strtotime($venta['FECHA_VENTA'])) ?></td>
                            <td class="text-primary fw-bold">$<?= number_format($venta['PRECIO_FINAL'], 2) ?></td>
                            <td><?= $venta['METODO_PAGO'] ?></td>
                        <?php endif; ?>
                        <td class="text-end">
                            <?php if($_SESSION['permissions']['can_update']): ?>
                            <a href="<?= url('ventas/edit/'.$venta['ID_VENTA']) ?>" class="btn btn-sm btn-light border me-1">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($_SESSION['permissions']['can_delete']): ?>
                            <a href="<?= url('ventas/delete/'.$venta['ID_VENTA']) ?>" 
                               class="btn btn-sm btn-light border" 
                               onclick="return confirm('¿Eliminar esta venta?')">
                                <i class="bi bi-trash text-danger"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                        
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#dataTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>