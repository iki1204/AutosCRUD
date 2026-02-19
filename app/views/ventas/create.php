<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Registrar Nueva Venta</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('ventas/create') ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Empleado</label>
                            <select name="id_empleado" class="form-select">
                                <?php foreach($empleados as $e): ?>
                                    <option value="<?= $e['ID_EMPLEADO'] ?>"><?= $e['NOMBRE'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cliente</label>
                            <select name="id_cliente" class="form-select">
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['ID_CLIENTE'] ?>"><?= $c['NOMBRE'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Auto</label>
                            <select name="id_auto" class="form-select">
                                <?php foreach($autos as $a): ?>
                                    <option value="<?= $a['ID_AUTO'] ?>"><?= $a['VID'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Venta</label>
                            <input type="date" name="fecha_venta" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Precio Final</label>
                            <input type="number" name="precio_final" class="form-control" placeholder="Ej: 2500.00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Metodo de Pago</label>
                            <input type="text" name="metodo_pago" class="form-control" placeholder="Ej: Transferencia">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Guardar Venta</button>
                            <a href="<?= url('ventas') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>