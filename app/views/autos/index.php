<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Gestión de Vehículos</h4>
                <p class="text-muted small mb-0">Administra los vehículos del concesionario</p>
            </div>
            <?php if($_SESSION['permissions']['can_insert']): ?>
                <a href="<?= url('autos/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Nuevo Vehículo 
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
                        <th>Modelo</th>
                        <th>VID</th>
                        <th>Color</th>
                        <th>kilometraje</th>
                        <th>Estado</th>
                        <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                            <th>Precio Lista</th>
                        <?php endif; ?>
                        <th>Disponibilidad</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($autos as $auto): ?>
                    <tr>
                        <td class="fw-bold"><?= $auto['marca_nombre'] ?> <?= $auto['modelo_nombre'] ?></td>
                        <td><?= $auto['VID'] ?></td>
                        <td><?= $auto['COLOR'] ?></td>
                        <td><?= $auto['KILOMETRAJE'] ?></td>
                        <td><?= $auto['ESTADO'] ?></td>
                        <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                            <td class="text-primary fw-bold">$<?= number_format($auto['PRECIO_LISTA'], 2) ?></td>
                        <?php endif; ?>
                        <td>
                            <span class="badge <?= $auto['DISPONIBILIDAD'] == 1 ? 'bg-success' : 'bg-danger' ?>">
                                <i class="bi <?= $auto['DISPONIBILIDAD'] == 1 ? 'bi-check' : 'bi-x' ?>"></i>
                            </span>
                        </td>
                        <td class="text-end">
                            <?php if($_SESSION['permissions']['can_update']): ?>
                            <a href="<?= url('autos/edit/'.$auto['ID_AUTO']) ?>" class="btn btn-sm btn-light border me-1">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($_SESSION['permissions']['can_delete']): ?>
                            <a href="<?= url('autos/delete/'.$auto['ID_AUTO']) ?>" 
                               class="btn btn-sm btn-light border" 
                               onclick="return confirm('¿Eliminar este vehículo?')">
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