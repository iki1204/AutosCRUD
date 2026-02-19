<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Registrar Nuevo Mantenimiento</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('mantenimiento/create') ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Auto</label>
                            <select name="id_auto" class="form-select">
                                <?php foreach($autos as $a): ?>
                                    <option value="<?= $a['ID_AUTO'] ?>"><?= $a['VID'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Mantenimiento</label>
                            <input type="date" name="fecha_mantenimiento" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripcion</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Ej: Mantenimiento preventivo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Costo</label>
                            <input type="number" name="costo" class="form-control" placeholder="Ej: 250.00">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Guardar Mantenimiento</button>
                            <a href="<?= url('mantenimiento') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>