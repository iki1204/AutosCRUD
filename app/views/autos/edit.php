<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Auto</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('autos/edit/' . $auto['ID_AUTO']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Modelo</label>
                            <select name="id_modelo" class="form-select">
                                <?php foreach($modelos as $m): ?>
                                    <option value="<?= $m['ID_MODELO'] ?>" <?= $m['ID_MODELO'] == $auto['ID_MODELO'] ? 'selected' : '' ?>>
                                        <?= $m['NOMBRE'] ?> (<?= $m['marca_nombre'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">VID</label>
                            <input type="text" name="vid" class="form-control" value="<?= $auto['VID'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Color</label>
                            <input type="text" name="color" class="form-control" value="<?= $auto['COLOR'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kilometraje</label>
                            <input type="number" name="kilometraje" class="form-control" value="<?= $auto['KILOMETRAJE'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="Nuevo" <?= $auto['ESTADO'] == 'Nuevo' ? 'selected' : '' ?>>Nuevo</option>
                                <option value="Usado" <?= $auto['ESTADO'] == 'Usado' ? 'selected' : '' ?>>Usado</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Disponibilidad</label>
                            <select name="disponibilidad" class="form-select">
                                <option value="1" <?= $auto['DISPONIBILIDAD'] == 1 ? 'selected' : '' ?>>Disponible</option>
                                <option value="0" <?= $auto['DISPONIBILIDAD'] == 0 ? 'selected' : '' ?>>No Disponible</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Precio Lista</label>
                            <input type="number" step="0.01" name="precio_lista" class="form-control" value="<?= $auto['PRECIO_LISTA'] ?>">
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