<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Gestión de Marcas</h4>
                <p class="text-muted small mb-0">Administra los fabricantes de vehículos</p>
            </div>
            <?php if($_SESSION['permissions']['can_insert']): ?>
            <a href="<?= url('marcas/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Nueva Marca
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
                        <th width="100">ID</th>
                        <th>Nombre de la Marca</th>
                        <th width="200" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($marcas as $marca): ?>
                    <tr>
                        <td class="fw-bold">#<?= $marca['ID_MARCA'] ?></td>
                        <td><?= htmlspecialchars($marca['NOMBRE']) ?></td>
                        <td class="text-end">
                            <?php if($_SESSION['permissions']['can_update']): ?>
                            <a href="<?= url('marcas/edit/'.$marca['ID_MARCA']) ?>" class="btn btn-sm btn-light border me-1">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($_SESSION['permissions']['can_delete']): ?>
                            <a href="<?= url('marcas/delete/'.$marca['ID_MARCA']) ?>" 
                               class="btn btn-sm btn-light border" 
                               onclick="return confirm('¿Eliminar esta marca?')">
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