<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Marca</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('marcas/edit/' . $marca['ID_MARCA']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre de la Marca</label>
                            <input type="text" name="nombre" class="form-control" value="<?= $marca['NOMBRE'] ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Actualizar Marca</button>
                            <a href="<?= url('marcas') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>