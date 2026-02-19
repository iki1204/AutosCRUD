<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Cliente</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('clientes/edit/' . $cliente['ID_CLIENTE']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cedula</label>
                            <input type="text" name="cedula" class="form-control" value="<?= $cliente['CEDULA'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">NOMBRE</label>
                            <input type="text" name="nombre" class="form-control" value="<?= $cliente['NOMBRE'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Apellido</label>
                            <input type="text" name="apellido" class="form-control" value="<?= $cliente['APELLIDO'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo</label>
                            <input type="email" name="correo" class="form-control" value="<?= $cliente['CORREO'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Direccion</label>
                            <input type="text" name="direccion" class="form-control" value="<?= $cliente['DIRECCION'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Telefono</label>
                            <input type="text" name="telefono" class="form-control" value="<?= $cliente['TELEFONO'] ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Actualizar Cliente</button>
                            <a href="<?= url('clientes') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>