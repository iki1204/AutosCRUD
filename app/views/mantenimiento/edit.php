<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Mantenimiento</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('mantenimiento/edit/' . $mantenimiento['ID_MANTENIMIENTO']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Auto</label>
                            <select name="id_auto" class="form-select">
                                <?php foreach($autos as $a): ?>
                                    <option value="<?= $a['ID_AUTO'] ?>" <?= $a['ID_AUTO'] == $mantenimiento['ID_AUTO'] ? 'selected' : '' ?>>
                                        <?= $a['VID'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha Mantenimiento</label>
                            <input type="date" name="fecha_mantenimiento" class="form-control" value="<?= $mantenimiento['FECHA_MANTENIMIENTO'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripcion</label>
                            <input type="text" name="descripcion" class="form-control" value="<?= $mantenimiento['DESCRIPCION'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Costo</label>
                            <input type="number" name="costo" class="form-control" value="<?= $mantenimiento['COSTO'] ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Actualizar Auto</button>
                            <a href="<?= url('autos') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>