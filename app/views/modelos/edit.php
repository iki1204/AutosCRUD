<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Modelos</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('modelos/edit/' . $modelo['ID_MODELO']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Marca</label>
                            <select name="id_marca" class="form-select">
                                <?php foreach($marcas as $m): ?>
                                    <option value="<?= $m['ID_MARCA'] ?>" <?= $m['ID_MARCA'] == $modelo['ID_MARCA'] ? 'selected' : '' ?>>
                                        <?= $m['NOMBRE'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="<?= $modelo['NOMBRE'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Año de Lanzamiento</label>
                            <input type="text" name="anio_lanzamiento" class="form-control" value="<?= $modelo['ANIO_LANZAMIENTO'] ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Actualizar Modelo</button>
                            <a href="<?= url('modelos') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>