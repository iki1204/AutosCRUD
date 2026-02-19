<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Gestión de Modelos</h4>
                <p class="text-muted small mb-0">Administra los modelos del concesionario</p>
            </div>
            <?php if($_SESSION['permissions']['can_insert']): ?>
                <a href="<?= url('modelos/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Nuevo Modelo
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
                        <th>Marca</th>
                        <th>Nombre</th>
                        <th>Año de lanzamiento</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($modelos as $modelo): ?>
                    <tr>
                        <td class="fw-bold"><?= $modelo['marca_nombre'] ?></td>
                        <td><?= $modelo['NOMBRE'] ?></td>
                        <td><?= $modelo['ANIO_LANZAMIENTO'] ?></td>
                        <td class="text-end">
                            <?php if($_SESSION['permissions']['can_update']): ?>
                            <a href="<?= url('modelos/edit/'.$modelo['ID_MODELO']) ?>" class="btn btn-sm btn-light border me-1">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($_SESSION['permissions']['can_delete']): ?>
                            <a href="<?= url('modelos/delete/'.$modelo['ID_MODELO']) ?>" 
                               class="btn btn-sm btn-light border" 
                               onclick="return confirm('¿Eliminar este modelo?')">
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