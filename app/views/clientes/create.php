<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Registrar Nuevo Cliente</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('clientes/create') ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Apellido</label>
                            <input type="text" name="apellido" class="form-control" placeholder="Ej: Fernando">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cedula</label>
                            <input type="number" name="cedula" class="form-control" placeholder="Ej: 1726008541">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Correo</label>
                            <input type="email" name="correo" class="form-control" placeholder="Ej: juanfernando@gmail.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección</label>
                            <input type="text" name="direccion" class="form-control" placeholder="Ej: Av. 10 de agosto">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Ej: 0929384472">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Guardar Cliente</button>
                            <a href="<?= url('clientes') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>