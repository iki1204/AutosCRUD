<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Gestión de Clientes</h4>
                <p class="text-muted small mb-0">Administra los clientes del concesionario</p>
            </div>
            <?php if($_SESSION['permissions']['can_insert']): ?>
                <a href="<?= url('clientes/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Nuevo Cliente 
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
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                            <th>Cedula</th>
                            <th>Correo</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                        <?php endif; ?>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($clientes as $cliente): ?>
                    <tr>
                        <td><?= $cliente['NOMBRE'] ?></td>
                        <td><?= $cliente['APELLIDO'] ?></td>
                        <?php if(!$_SESSION['permissions']['hide_sensitive']): ?>
                            <td class="text-primary fw-bold"><?= $cliente['CEDULA'] ?></td>
                            <td><?= $cliente['CORREO'] ?></td>
                            <td><?= $cliente['DIRECCION'] ?></td>
                            <td><?= $cliente['TELEFONO'] ?></td>
                        <?php endif; ?>
                        <td class="text-end">
                            <?php if($_SESSION['permissions']['can_update']): ?>
                            <a href="<?= url('clientes/edit/'.$cliente['ID_CLIENTE']) ?>" class="btn btn-sm btn-light border me-1">
                                <i class="bi bi-pencil text-warning"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($_SESSION['permissions']['can_delete']): ?>
                            <a href="<?= url('clientes/delete/'.$cliente['ID_CLIENTE']) ?>" 
                               class="btn btn-sm btn-light border" 
                               onclick="return confirm('¿Eliminar este cliente?')">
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