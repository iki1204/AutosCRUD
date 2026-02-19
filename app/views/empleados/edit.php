<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Empleado</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('empleados/edit/' . $empleado['ID_EMPLEADO']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="<?= $empleado['NOMBRE'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Apellido</label>
                            <input type="text" name="apellido" class="form-control" value="<?= $empleado['APELLIDO'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cargo</label>
                            <input type="text" name="cargo" class="form-control" value="<?= $empleado['CARGO'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Ingreso</label>
                            <input type="date" name="fecha_de_ingreso" class="form-control" value="<?= $empleado['FECHA_DE_INGRESO'] ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Actualizar Empleado</button>
                            <a href="<?= url('empleados') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>